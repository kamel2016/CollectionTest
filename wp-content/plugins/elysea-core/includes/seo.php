<?php
/**
 * Métadonnées. S'efface devant Rank Math, Yoast SEO ou une extension équivalente.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

function elysea_seo_plugin_active(): bool {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

function elysea_seo_id(): int {
	return is_singular() || ( is_home() && ! is_front_page() ) ? (int) get_queried_object_id() : 0;
}

function elysea_seo_title(): string {
	$id = elysea_seo_id();
	if ( elysea_preopening() && elysea_is_booking_page( $id ) ) {
		return elysea_booking_label() . ' | ' . elysea_opt( 'name' );
	}
	return $id ? (string) elysea_meta( $id, 'seo_title' ) : '';
}

function elysea_seo_description(): string {
	$id = elysea_seo_id();
	if ( ! $id ) {
		return '';
	}
	if ( elysea_preopening() && ( is_front_page() || elysea_is_booking_page( $id ) ) ) {
		return elysea_opening_text() . '. ' . __( 'Soins du visage, épilation laser, massages, sauna et jacuzzi. Laissez votre e-mail pour être prévenu.', 'elysea-core' );
	}
	$text = (string) elysea_meta( $id, 'seo_desc' );
	if ( ! $text && has_excerpt( $id ) ) {
		$text = get_the_excerpt( $id );
	}
	return trim( wp_strip_all_tags( $text ) );
}

add_filter( 'pre_get_document_title', static fn( $title ) => elysea_seo_plugin_active() ? $title : ( elysea_seo_title() ?: $title ), 20 );

// Avec une extension SEO, nos champs servent de valeur par défaut tant que les siens sont vides.
add_filter( 'rank_math/frontend/title', static fn( $title ) => elysea_seo_id() && ! get_post_meta( elysea_seo_id(), 'rank_math_title', true ) ? ( elysea_seo_title() ?: $title ) : $title );
add_filter( 'rank_math/frontend/description', static fn( $desc ) => elysea_seo_id() && ! get_post_meta( elysea_seo_id(), 'rank_math_description', true ) ? ( elysea_seo_description() ?: $desc ) : $desc );
add_filter( 'wpseo_title', static fn( $title ) => elysea_seo_id() && ! get_post_meta( elysea_seo_id(), '_yoast_wpseo_title', true ) ? ( elysea_seo_title() ?: $title ) : $title );
add_filter( 'wpseo_metadesc', static fn( $desc ) => $desc ?: elysea_seo_description() );

add_action(
	'wp_head',
	static function () {
		foreach ( array( 'gsc' => 'google-site-verification', 'bing' => 'msvalidate.01' ) as $key => $name ) {
			if ( is_front_page() && elysea_opt( $key ) ) {
				printf( '<meta name="%s" content="%s">' . "\n", esc_attr( $name ), esc_attr( elysea_opt( $key ) ) );
			}
		}
		if ( elysea_seo_plugin_active() || is_404() || is_search() ) {
			return;
		}
		$id    = elysea_seo_id();
		$desc  = elysea_seo_description();
		$url   = $id ? (string) get_permalink( $id ) : '';
		if ( $id && ! is_singular() ) {
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( get_pagenum_link( max( 1, (int) get_query_var( 'paged' ) ) ) ) );
		}
		if ( $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		$tags = array(
			'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
			'og:site_name'   => elysea_opt( 'name' ),
			'og:locale'      => get_locale(),
			'og:title'       => wp_get_document_title(),
			'og:description' => $desc,
			'og:url'         => $url,
		);
		$image = $id ? get_post_thumbnail_id( $id ) : 0;
		$image = $image ?: get_post_thumbnail_id( (int) get_option( 'page_on_front' ) );
		$src   = $image ? wp_get_attachment_image_src( $image, 'large' ) : false;
		if ( $src ) {
			$tags += array( 'og:image' => $src[0], 'og:image:width' => $src[1], 'og:image:height' => $src[2], 'og:image:alt' => elysea_image_alt( (int) $image ) );
		}
		if ( is_singular( 'post' ) ) {
			$tags += array( 'article:published_time' => get_the_date( 'c', $id ), 'article:modified_time' => get_the_modified_date( 'c', $id ) );
		}
		foreach ( array_filter( $tags ) as $property => $content ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( (string) $content ) );
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	},
	5
);

// La page de remerciement et les présélections ne sont pas des pages à indexer.
add_filter(
	'wp_robots',
	static function ( $robots ) {
		if ( isset( $_GET['envoye'] ) || ! empty( $_GET['envie'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$robots['noindex'] = true;
		}
		return $robots;
	}
);

// Plan de site natif : ni auteurs, ni taxonomies sans page publique.
add_filter( 'wp_sitemaps_add_provider', static fn( $provider, $name ) => 'users' === $name ? false : $provider, 10, 2 );
add_filter(
	'wp_sitemaps_taxonomies',
	static function ( $taxonomies ) {
		unset( $taxonomies['categories_prestations'], $taxonomies['post_format'], $taxonomies['post_tag'], $taxonomies['category'] );
		return $taxonomies;
	}
);
// Les archives d'auteur dévoilent les identifiants et doublonnent le journal.
add_action(
	'template_redirect',
	static function () {
		if ( is_author() ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
);

// Langue par défaut pour les visiteurs hors FR, EN, NL.
add_filter(
	'pll_rel_hreflang_attributes',
	static function ( $links ) {
		if ( isset( $links['fr'] ) ) {
			$links['x-default'] = $links['fr'];
		}
		return $links;
	}
);
