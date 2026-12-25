<?php
/**
 * Mode « ouverture prochaine » : le site annonce le centre sans prendre de rendez-vous.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

function elysea_preopening(): bool {
	return (bool) elysea_opt( 'preopening' );
}

/** « Ouverture prochaine à Bastogne », avec le mois s'il est connu et à venir. */
function elysea_opening_text(): string {
	$date = (string) elysea_opt( 'opening_date' );
	$time = $date ? strtotime( $date . ' 12:00' ) : 0;
	if ( $time && $time > time() ) {
		/* translators: 1: ville, 2: mois et année */
		return sprintf( __( 'Ouverture à %1$s en %2$s', 'elysea-core' ), elysea_opt( 'city' ), wp_date( 'F Y', $time ) );
	}
	/* translators: %s: ville */
	return sprintf( __( 'Ouverture prochaine à %s', 'elysea-core' ), elysea_opt( 'city' ) );
}

/** Libellé des boutons de rendez-vous. */
function elysea_booking_label( int $post_id = 0 ): string {
	if ( elysea_preopening() ) {
		return __( 'Être prévenu de l’ouverture', 'elysea-core' );
	}
	return $post_id && elysea_is_medical( $post_id ) ? __( 'Demander une consultation', 'elysea-core' ) : __( 'Prendre rendez-vous', 'elysea-core' );
}

function elysea_hours_title(): string {
	return elysea_preopening() ? __( 'Horaires prévus', 'elysea-core' ) : __( 'Horaires', 'elysea-core' );
}

function elysea_is_booking_page( int $id = 0 ): bool {
	return elysea_page_id( 'booking' ) && ( $id ?: (int) get_queried_object_id() ) === elysea_page_id( 'booking' );
}

add_action(
	'elysea_before_header',
	static function () {
		if ( elysea_preopening() && ! elysea_is_booking_page() ) {
			printf( '<p class="opening-bar">%s. <a href="%s">%s</a></p>', esc_html( elysea_opening_text() ), esc_url( elysea_page_url( 'booking' ) ), esc_html( elysea_booking_label() ) );
		}
	}
);

// Avant l'ouverture, la page de réservation devient la page d'inscription à l'annonce.
add_filter(
	'the_title',
	static fn( $title, $id = 0 ) => ! is_admin() && elysea_preopening() && $id && elysea_is_booking_page( (int) $id ) ? elysea_booking_label() : $title,
	10,
	2
);
add_filter(
	'get_the_excerpt',
	static fn( $text, $post = null ) => ! is_admin() && $post && elysea_preopening() && elysea_is_booking_page( $post->ID ) ? __( 'Le centre se prépare. Laissez votre adresse : vous recevrez un seul e-mail, le jour où les rendez-vous ouvrent.', 'elysea-core' ) : $text,
	10,
	2
);
add_filter(
	'the_content',
	static fn( $content ) => is_main_query() && in_the_loop() && elysea_preopening() && elysea_is_booking_page( (int) get_the_ID() ) ? '<!-- wp:elysea/rdv /-->' : $content,
	5
);

// Les boutons placés dans les pages vers la réservation suivent le même libellé.
add_filter(
	'render_block_core/button',
	static function ( $html ) {
		$url = elysea_preopening() ? elysea_page_url( 'booking' ) : '';
		return $url && str_contains( $html, 'href="' . esc_url( $url ) . '"' ) ? preg_replace( '#(<a [^>]*>).*?(</a>)#s', '$1' . esc_html( elysea_booking_label() ) . '$2', $html ) : $html;
	}
);
