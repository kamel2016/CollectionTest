<?php
/**
 * Données structurées JSON-LD, uniquement à partir d'informations saisies.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

/** Fil d'Ariane : [ [libellé, url], … ]. */
function elysea_breadcrumb(): array {
	$home  = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
	$items = array( array( __( 'Accueil', 'elysea-core' ), $home ) );
	$id    = (int) get_queried_object_id();
	if ( is_singular( 'prestations' ) && elysea_page_id( 'services' ) ) {
		$items[] = array( get_the_title( elysea_page_id( 'services' ) ), elysea_page_url( 'services' ) );
	} elseif ( is_singular( 'post' ) && get_option( 'page_for_posts' ) ) {
		$blog    = (int) get_option( 'page_for_posts' );
		$blog    = function_exists( 'pll_get_post' ) ? (int) ( pll_get_post( $blog ) ?: $blog ) : $blog;
		$items[] = array( get_the_title( $blog ), get_permalink( $blog ) );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( $id ) ) as $parent ) {
			$items[] = array( get_the_title( $parent ), get_permalink( $parent ) );
		}
	}
	if ( is_singular() || is_home() ) {
		$items[] = array( get_the_title( $id ), get_permalink( $id ) );
	}
	return $items;
}

function elysea_schema_business(): array {
	$home    = home_url( '/' );
	$address = array_filter(
		array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => elysea_opt( 'street' ),
			'postalCode'      => elysea_opt( 'postcode' ),
			'addressLocality' => elysea_opt( 'city' ),
			'addressCountry'  => elysea_opt( 'country' ),
		)
	);
	$hours   = array();
	$days    = array( 1 => 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' );
	// Avant l'ouverture, aucun horaire n'est annoncé aux moteurs de recherche.
	foreach ( elysea_preopening() ? array() : array_filter( (array) elysea_opt( 'hours' ) ) as $day => $slot ) {
		[ $open, $close ]            = explode( '-', $slot );
		$hours[ $slot ]            ??= array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => array(), 'opens' => $open, 'closes' => $close );
		$hours[ $slot ]['dayOfWeek'][] = $days[ $day ];
	}
	$logo = get_theme_mod( 'custom_logo' );
	$logo = $logo ? wp_get_attachment_image_url( $logo, 'full' ) : get_site_icon_url();
	$node = array(
		'@type'                     => array( 'BeautySalon', 'DaySpa' ),
		'@id'                       => $home . '#centre',
		'name'                      => elysea_opt( 'name' ),
		'url'                       => $home,
		'logo'                      => $logo,
		'image'                     => (string) get_the_post_thumbnail_url( (int) get_option( 'page_on_front' ), 'large' ),
		'telephone'                 => elysea_opt( 'phone' ),
		'email'                     => elysea_opt( 'email' ),
		'legalName'                 => elysea_opt( 'company' ),
		'vatID'                     => elysea_opt( 'vat' ),
		'address'                   => $address,
		'openingHoursSpecification' => array_values( $hours ),
		'sameAs'                    => array_values( elysea_socials() ),
	);
	if ( elysea_opt( 'lat' ) && elysea_opt( 'lng' ) ) {
		$node['geo'] = array( '@type' => 'GeoCoordinates', 'latitude' => (float) elysea_opt( 'lat' ), 'longitude' => (float) elysea_opt( 'lng' ) );
	}
	return array_filter( $node );
}

/** Questions d'une page : champ FAQ, sinon blocs « Détails » du contenu. */
function elysea_schema_questions( WP_Post $post ): array {
	$pairs = array();
	foreach ( elysea_rows( $post->ID, 'faq' ) as $row ) {
		$pairs[] = array( $row['q'], $row['a'] );
	}
	$walk = static function ( array $blocks ) use ( &$walk, &$pairs ) {
		foreach ( $blocks as $block ) {
			if ( 'core/details' === $block['blockName'] && preg_match( '#<summary>(.*?)</summary>#s', $block['innerHTML'], $match ) ) {
				$answer  = implode( ' ', array_map( static fn( $inner ) => wp_strip_all_tags( render_block( $inner ) ), $block['innerBlocks'] ) );
				$pairs[] = array( wp_strip_all_tags( $match[1] ), trim( $answer ) );
			} else {
				$walk( $block['innerBlocks'] );
			}
		}
	};
	$walk( parse_blocks( $post->post_content ) );
	return array_map(
		static fn( $pair ) => array(
			'@type'          => 'Question',
			'name'           => html_entity_decode( $pair[0], ENT_QUOTES ),
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => html_entity_decode( $pair[1], ENT_QUOTES ) ),
		),
		$pairs
	);
}

function elysea_schema_graph(): array {
	$post    = is_singular() ? get_queried_object() : null;
	$lang    = get_bloginfo( 'language' );
	$home    = home_url( '/' );
	$graph   = array( elysea_schema_business() );
	$has_seo = elysea_seo_plugin_active();

	if ( ! $has_seo ) {
		$graph[] = array( '@type' => 'WebSite', '@id' => $home . '#site', 'url' => $home, 'name' => elysea_opt( 'name' ), 'inLanguage' => $lang, 'publisher' => array( '@id' => $home . '#centre' ) );
		if ( ! is_front_page() && ( $post || is_home() ) ) {
			$list = array();
			foreach ( elysea_breadcrumb() as $i => [ $name, $url ] ) {
				$list[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => html_entity_decode( $name, ENT_QUOTES ), 'item' => $url );
			}
			$graph[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $list );
		}
	}
	if ( ! $post instanceof WP_Post ) {
		return $graph;
	}
	$url   = (string) get_permalink( $post );
	$title = html_entity_decode( get_the_title( $post ), ENT_QUOTES );
	$image = (string) get_the_post_thumbnail_url( $post, 'large' );

	if ( ! $has_seo && 'post' !== $post->post_type ) {
		$graph[] = array_filter(
			array(
				'@type'         => 'WebPage',
				'@id'           => $url . '#page',
				'url'           => $url,
				'name'          => $title,
				'description'   => elysea_seo_description(),
				'inLanguage'    => $lang,
				'datePublished' => get_the_date( 'c', $post ),
				'dateModified'  => get_the_modified_date( 'c', $post ),
				'isPartOf'      => array( '@id' => $home . '#site' ),
			)
		);
	}
	if ( ! $has_seo && 'post' === $post->post_type ) {
		$article = array(
			'@type'            => 'Article',
			'headline'         => $title,
			'description'      => elysea_seo_description(),
			'image'            => $image,
			'inLanguage'       => $lang,
			'datePublished'    => get_the_date( 'c', $post ),
			'dateModified'     => get_the_modified_date( 'c', $post ),
			'author'           => array( '@id' => $home . '#centre' ),
			'publisher'        => array( '@id' => $home . '#centre' ),
			'mainEntityOfPage' => $url,
		);
		if ( elysea_meta( $post->ID, 'reviewer' ) ) {
			$article['editor'] = array( '@type' => 'Person', 'name' => elysea_meta( $post->ID, 'reviewer' ) );
		}
		$graph[] = array_filter( $article );
	}
	if ( 'prestations' === $post->post_type ) {
		$service = array(
			'@type'       => 'Service',
			'@id'         => $url . '#service',
			'name'        => $title,
			'description' => get_the_excerpt( $post ),
			'image'       => $image,
			'url'         => $url,
			'provider'    => array( '@id' => $home . '#centre' ),
			'areaServed'  => elysea_opt( 'city' ),
		);
		if ( elysea_opt( 'prices_final' ) && ! elysea_is_medical( $post->ID ) ) {
			foreach ( elysea_rows( $post->ID, 'tarifs' ) as $row ) {
				if ( is_numeric( $row['price'] ) ) {
					$service['offers'][] = array( '@type' => 'Offer', 'name' => $row['label'], 'price' => (string) $row['price'], 'priceCurrency' => 'EUR' );
				}
			}
		}
		$graph[] = array_filter( $service );
	}
	$questions = elysea_schema_questions( $post );
	if ( $questions ) {
		$graph[] = array( '@type' => 'FAQPage', '@id' => $url . '#faq', 'inLanguage' => $lang, 'mainEntity' => $questions );
	}
	if ( has_block( 'elysea/equipe', $post ) ) {
		foreach ( elysea_collection( 'praticiens' ) as $person ) {
			$graph[] = array_filter(
				array(
					'@type'    => 'Person',
					'name'     => get_the_title( $person ),
					'jobTitle' => elysea_meta( $person->ID, 'role' ),
					'image'    => (string) get_the_post_thumbnail_url( $person, 'large' ),
					'worksFor' => array( '@id' => $home . '#centre' ),
				)
			);
		}
	}
	return $graph;
}

add_action(
	'wp_head',
	static function () {
		if ( is_404() || is_search() ) {
			return;
		}
		$data = array( '@context' => 'https://schema.org', '@graph' => elysea_schema_graph() );
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	},
	20
);
