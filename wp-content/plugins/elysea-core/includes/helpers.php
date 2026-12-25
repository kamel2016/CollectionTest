<?php
/**
 * Fonctions d'affichage partagées avec le thème.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

/** Espace insécable avant ? ! : ; et » : ces signes ne passent jamais seuls à la ligne. */
function elysea_french_spaces( string $text ): string {
	return (string) preg_replace( '/(?<=\S) (?=[?!:;»])/u', "\u{00A0}", $text );
}
foreach ( array( 'elysea-core', 'elysea-premium' ) as $elysea_domain ) {
	add_filter( 'gettext_' . $elysea_domain, static fn( $text ) => str_starts_with( determine_locale(), 'fr' ) ? elysea_french_spaces( $text ) : $text );
}

/** Code de la langue courante. */
function elysea_lang(): string {
	return function_exists( 'pll_current_language' ) && pll_current_language() ? pll_current_language() : 'fr';
}

/** ID d'une page de référence (booking, contact, prices, services) dans la langue courante. */
function elysea_page_id( string $name ): int {
	$id = (int) elysea_opt( 'page_' . $name );
	if ( $id && function_exists( 'pll_get_post' ) ) {
		$id = (int) ( pll_get_post( $id ) ?: $id );
	}
	return $id;
}

function elysea_page_url( string $name ): string {
	$id = elysea_page_id( $name );
	return $id ? (string) get_permalink( $id ) : '';
}

/** Lien « Prendre rendez-vous », avec prestation présélectionnée si possible. */
function elysea_booking_url( int $post_id = 0 ): string {
	if ( elysea_preopening() ) {
		return elysea_page_url( 'booking' );
	}
	$own = $post_id ? (string) elysea_meta( $post_id, 'booking_url' ) : '';
	if ( $own ) {
		return $own;
	}
	if ( 'external' === elysea_opt( 'booking_mode' ) && elysea_opt( 'booking_url' ) ) {
		return elysea_opt( 'booking_url' );
	}
	$url = elysea_page_url( 'booking' );
	return $url && $post_id ? add_query_arg( 'soin', $post_id, $url ) . '#demande' : $url;
}

function elysea_is_medical( int $post_id ): bool {
	return (bool) elysea_meta( $post_id, 'medical' );
}

function elysea_price( $value ): string {
	if ( '' === $value || null === $value ) {
		return __( 'Sur demande', 'elysea-core' );
	}
	if ( 0.0 === (float) $value ) {
		return __( 'Offert', 'elysea-core' );
	}
	$decimals = floor( (float) $value ) === (float) $value ? 0 : 2;
	return number_format( (float) $value, $decimals, ',', ' ' ) . "\u{00A0}€";
}

function elysea_duration( int $minutes ): string {
	return $minutes ? $minutes . "\u{00A0}min" : '';
}

function elysea_rows( int $post_id, string $key ): array {
	$rows = elysea_meta( $post_id, $key );
	return is_array( $rows ) ? $rows : array();
}

/** Résumé « À partir de 55 €, dès 30 min ». */
function elysea_summary( int $post_id ): string {
	if ( elysea_is_medical( $post_id ) ) {
		return '';
	}
	$rows   = elysea_rows( $post_id, 'tarifs' );
	$prices = array_filter( array_column( $rows, 'price' ), static fn( $price ) => is_numeric( $price ) && $price > 0 );
	$parts  = array();
	if ( $prices ) {
		/* translators: %s: prix */
		$parts[] = sprintf( count( $rows ) > 1 ? __( 'À partir de %s', 'elysea-core' ) : '%s', elysea_price( min( $prices ) ) );
	}
	$parts[] = elysea_length( $post_id );
	return implode( ', ', array_filter( $parts ) );
}

/** Durée la plus courte à la plus longue : « 45 – 60 min ». */
function elysea_length( int $post_id ): string {
	$times = array_filter( array_column( elysea_rows( $post_id, 'tarifs' ), 'min' ) );
	if ( ! $times ) {
		return '';
	}
	return min( $times ) === max( $times ) ? elysea_duration( min( $times ) ) : min( $times ) . ' – ' . elysea_duration( max( $times ) );
}

/** L'essentiel d'un soin en quatre lignes ; une ligne vide n'est pas affichée. */
function elysea_overview( int $post_id ): string {
	$lines = array(
		__( 'Durée', 'elysea-core' )       => elysea_length( $post_id ),
		__( 'Sensation', 'elysea-core' )   => elysea_meta( $post_id, 'sensation' ),
		__( 'Après le soin', 'elysea-core' ) => elysea_meta( $post_id, 'suites' ),
		__( 'Séances', 'elysea-core' )     => elysea_meta( $post_id, 'seances' ),
	);
	$html  = '';
	foreach ( array_filter( $lines ) as $label => $value ) {
		$html .= '<div><dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( $value ) . '</dd></div>';
	}
	return $html && ! elysea_is_medical( $post_id ) ? '<dl class="apercu">' . $html . '</dl>' : '';
}

/** Prestations publiées dans la langue courante. */
function elysea_services( array $args = array() ): array {
	$query = array(
		'post_type'        => 'prestations',
		'post_status'      => 'publish',
		'numberposts'      => $args['limit'] ?? -1,
		'orderby'          => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'suppress_filters' => false,
		'exclude'          => $args['exclude'] ?? array(),
	);
	if ( function_exists( 'pll_current_language' ) ) {
		$query['lang'] = elysea_lang();
	}
	if ( ! empty( $args['featured'] ) ) {
		$query['meta_query'] = array( array( 'key' => '_elysea_featured', 'value' => '1' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	if ( ! empty( $args['category'] ) ) {
		$terms = array();
		foreach ( array_map( 'trim', explode( ',', $args['category'] ) ) as $slug ) {
			$found = get_terms( array( 'taxonomy' => 'categories_prestations', 'slug' => $slug, 'hide_empty' => false, 'lang' => '' ) );
			if ( $found && ! is_wp_error( $found ) ) {
				$terms[] = function_exists( 'pll_get_term' ) ? (int) ( pll_get_term( $found[0]->term_id ) ?: $found[0]->term_id ) : $found[0]->term_id;
			}
		}
		if ( ! $terms ) {
			return array();
		}
		$query['tax_query'] = array( array( 'taxonomy' => 'categories_prestations', 'terms' => $terms ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	return get_posts( $query );
}

/** Prestations complémentaires : même catégorie d'abord, puis soins mis en avant. */
function elysea_related( int $post_id, int $limit = 3 ): array {
	$terms = wp_get_post_terms( $post_id, 'categories_prestations', array( 'fields' => 'slugs' ) );
	$posts = $terms && ! is_wp_error( $terms ) ? elysea_services( array( 'category' => implode( ',', $terms ), 'exclude' => array( $post_id ) ) ) : array();
	foreach ( elysea_services( array( 'featured' => true, 'exclude' => array_merge( array( $post_id ), wp_list_pluck( $posts, 'ID' ) ) ) ) as $post ) {
		$posts[] = $post;
	}
	$posts = array_filter( $posts, static fn( $post ) => ! elysea_is_medical( $post->ID ) );
	return array_slice( array_values( $posts ), 0, $limit );
}

function elysea_phone_href(): string {
	return 'tel:' . preg_replace( '/[^+\d]/', '', (string) elysea_opt( 'phone' ) );
}

function elysea_whatsapp_url(): string {
	$number = preg_replace( '/\D/', '', (string) elysea_opt( 'whatsapp' ) );
	return $number ? 'https://wa.me/' . $number : '';
}

/** Horaires regroupés : [ [libellé des jours, plage], … ]. */
function elysea_hours_rows(): array {
	global $wp_locale;
	$hours = (array) elysea_opt( 'hours' );
	$rows  = array();
	for ( $day = 1; $day <= 7; $day++ ) {
		$slot = $hours[ $day ] ?? '';
		$name = ucfirst( $wp_locale->get_weekday( $day % 7 ) );
		$last = count( $rows ) - 1;
		if ( $last >= 0 && $rows[ $last ]['slot'] === $slot ) {
			$rows[ $last ]['to'] = $name;
		} else {
			$rows[] = array( 'from' => $name, 'to' => '', 'slot' => $slot );
		}
	}
	return array_map(
		static fn( $row ) => array(
			$row['to'] ? $row['from'] . ' – ' . $row['to'] : $row['from'],
			$row['slot'] ? str_replace( array( '-', ':' ), array( ' – ', 'h' ), $row['slot'] ) : __( 'Fermé', 'elysea-core' ),
		),
		$rows
	);
}

function elysea_address_lines(): array {
	return array_filter( array( elysea_opt( 'street' ), trim( elysea_opt( 'postcode' ) . ' ' . elysea_opt( 'city' ) ) ) );
}

function elysea_socials(): array {
	$out = array();
	foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'google' => 'Google' ) as $key => $label ) {
		if ( elysea_opt( $key ) ) {
			$out[ $label ] = elysea_opt( $key );
		}
	}
	return $out;
}

/** Texte alternatif d'une image dans une langue (fr par défaut). */
function elysea_image_alt( int $id, string $lang = '' ): string {
	$alt    = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
	$others = get_post_meta( $id, '_elysea_alt', true );
	$lang   = $lang ?: substr( determine_locale(), 0, 2 );
	// Un texte modifié dans la médiathèque l'emporte sur les traductions de départ.
	return is_array( $others ) && $alt === ( $others['fr'] ?? '' ) ? ( $others[ $lang ] ?? $alt ) : $alt;
}

add_filter(
	'wp_get_attachment_image_attributes',
	static function ( array $attr, WP_Post $image ): array {
		if ( ! is_admin() && get_post_meta( $image->ID, '_elysea_alt', true ) ) {
			$attr['alt'] = elysea_image_alt( $image->ID );
		}
		return $attr;
	},
	10,
	2
);
