<?php
/**
 * Heures libres, calculées à partir des horaires, des durées et des demandes en cours.
 *
 * Une demande reçue occupe son créneau tant qu'elle n'est pas annulée : deux personnes
 * ne peuvent pas demander la même heure pour la même ressource.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

const ELYSEA_SLOT_STEP = 30;

function elysea_slots_for( int $service ): bool {
	return elysea_opt( 'slots' ) && ! elysea_is_medical( $service );
}

/** « 09:30 » en minutes depuis minuit. */
function elysea_minutes( string $time ): int {
	return 60 * (int) substr( $time, 0, 2 ) + (int) substr( $time, 3, 2 );
}

/** Formule choisie, ou tableau vide. */
function elysea_option( int $service, int $index ): array {
	return elysea_rows( $service, 'tarifs' )[ $index ] ?? array();
}

/** Identifiant commun aux traductions d'une prestation. */
function elysea_source_id( int $id ): int {
	return function_exists( 'pll_get_post' ) && function_exists( 'pll_default_language' ) ? (int) ( pll_get_post( $id, pll_default_language() ) ?: $id ) : $id;
}

function elysea_is_closed( string $date ): bool {
	$hours = (array) elysea_opt( 'hours' );
	if ( empty( $hours[ (int) gmdate( 'N', strtotime( $date . ' UTC' ) ) ] ) ) {
		return true;
	}
	foreach ( explode( "\n", (string) elysea_opt( 'closures' ) ) as $line ) {
		if ( preg_match_all( '/\d{4}-\d{2}-\d{2}/', $line, $found ) && $date >= $found[0][0] && $date <= end( $found[0] ) ) {
			return true;
		}
	}
	return false;
}

/** Rendez-vous demandés ou confirmés : date => [ [début, fin, prestation, professionnel mobilisé ?], … ]. */
function elysea_busy( string $from, string $to ): array {
	$ids = get_posts(
		array(
			'post_type'   => 'demandes',
			'post_status' => 'private',
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array( 'key' => '_dem_statut', 'value' => array( 'nouvelle', 'confirmee' ), 'compare' => 'IN' ),
				array( 'key' => '_dem_debut', 'value' => array( $from . 'T00:00', $to . 'T23:59' ), 'compare' => 'BETWEEN' ),
			),
		)
	);
	update_meta_cache( 'post', $ids );
	$busy = array();
	foreach ( $ids as $id ) {
		$start   = (string) get_post_meta( $id, '_dem_debut', true );
		$service = elysea_source_id( (int) get_post_meta( $id, '_dem_soin', true ) );
		$begin   = elysea_minutes( substr( $start, 11 ) );
		$length  = (int) get_post_meta( $id, '_dem_duree', true ) ?: 60;
		$busy[ substr( $start, 0, 10 ) ][] = array( $begin, $begin + $length + (int) elysea_opt( 'buffer' ), $service, ! elysea_meta( $service, 'autonome' ) );
	}
	return $busy;
}

/** Nombre maximal de rendez-vous simultanés pendant un intervalle. */
function elysea_peak( array $busy, int $start, int $end ): int {
	$peak = 0;
	foreach ( array_merge( array( $start ), array_column( $busy, 0 ) ) as $at ) {
		if ( $at >= $start && $at < $end ) {
			$peak = max( $peak, count( array_filter( $busy, static fn( $item ) => $item[0] <= $at && $at < $item[1] ) ) );
		}
	}
	return $peak;
}

/** Heures libres d'un jour : [ « 09:00 », … ]. */
function elysea_free_slots( int $service, int $minutes, string $date, ?array $busy = null ): array {
	if ( elysea_is_closed( $date ) ) {
		return array();
	}
	$busy    ??= elysea_busy( $date, $date );
	$service = elysea_source_id( $service );
	$minutes = $minutes ?: 60;
	$staffed = ! elysea_meta( $service, 'autonome' );
	$day     = $busy[ $date ] ?? array();
	$same    = array_filter( $day, static fn( $item ) => $item[2] === $service );
	$staff   = array_filter( $day, static fn( $item ) => $item[3] );
	$limit   = max( 1, (int) elysea_meta( $service, 'parallel' ) );
	$team    = max( 1, (int) elysea_opt( 'capacity' ) );

	[ $open, $close ] = array_map( 'elysea_minutes', explode( '-', ( (array) elysea_opt( 'hours' ) )[ (int) gmdate( 'N', strtotime( $date . ' UTC' ) ) ] ) );
	$free             = array();
	for ( $start = $open; $start + $minutes <= $close; $start += ELYSEA_SLOT_STEP ) {
		$end = $start + $minutes + (int) elysea_opt( 'buffer' );
		if ( elysea_peak( $same, $start, $end ) < $limit && ( ! $staffed || elysea_peak( $staff, $start, $end ) < $team ) ) {
			$free[] = sprintf( '%02d:%02d', intdiv( $start, 60 ), $start % 60 );
		}
	}
	return $free;
}

/** Premier jour libre après une date, dans les soixante jours. */
function elysea_next_free( int $service, int $minutes, string $after ): string {
	$day  = new DateTimeImmutable( $after, wp_timezone() );
	$busy = elysea_busy( $after, $day->modify( '+60 days' )->format( 'Y-m-d' ) );
	for ( $i = 1; $i <= 60; $i++ ) {
		$date = $day->modify( "+$i days" )->format( 'Y-m-d' );
		if ( elysea_valid_date( $date ) && elysea_free_slots( $service, $minutes, $date, $busy ) ) {
			return $date;
		}
	}
	return '';
}

/** Verrou court : deux envois simultanés sont traités l'un après l'autre. */
function elysea_slot_lock( bool $take ): void {
	global $wpdb;
	$quiet = $wpdb->suppress_errors();
	$name  = $wpdb->prefix . 'elysea_creneaux';
	$wpdb->get_var( $take ? $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $name ) : $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $name ) );
	$wpdb->suppress_errors( $quiet );
}

/** Choix de l'heure, sous forme de boutons radio. */
function elysea_slots_html( int $service, int $minutes, string $date, string $selected = '' ): string {
	if ( ! $service || ! elysea_valid_date( $date ) ) {
		return '<p class="note">' . esc_html__( 'Choisissez un soin et un jour pour voir les heures libres.', 'elysea-core' ) . '</p>';
	}
	$free = elysea_free_slots( $service, $minutes, $date );
	if ( ! $free ) {
		$next = elysea_next_free( $service, $minutes, $date );
		$html = '<p class="note">' . esc_html__( 'Il n’y a plus d’heure libre ce jour-là.', 'elysea-core' );
		if ( $next ) {
			/* translators: %s: date */
			$html .= ' ' . esc_html( sprintf( __( 'Prochain jour disponible : %s.', 'elysea-core' ), wp_date( 'l j F', strtotime( $next . ' 12:00' ) ) ) ) . '</p><p><button type="button" class="link" data-day="' . esc_attr( $next ) . '">' . esc_html__( 'Voir ce jour', 'elysea-core' ) . '</button>';
		}
		return $html . '</p>';
	}
	$html = '<div class="slots">';
	foreach ( $free as $time ) {
		$html .= sprintf( '<label><input type="radio" name="heure" value="%1$s" required aria-describedby="e-heure"%2$s><span>%1$s</span></label>', $time, checked( $selected, $time, false ) );
	}
	return $html . '</div>';
}

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'elysea/v1',
			'/creneaux',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true', // Lecture seule : uniquement des heures libres, jamais de nom ni de demande.
				'args'                => array(
					'soin'    => array( 'type' => 'integer', 'required' => true ),
					'formule' => array( 'type' => 'integer', 'default' => 0 ),
					'date'    => array( 'type' => 'string', 'pattern' => '^\d{4}-\d{2}-\d{2}$', 'required' => true ),
				),
				'callback'            => static function ( WP_REST_Request $request ) {
					$service = get_post( $request['soin'] );
					if ( elysea_preopening() || ! $service || 'prestations' !== $service->post_type || 'publish' !== $service->post_status || ! elysea_slots_for( $service->ID ) ) {
						return new WP_Error( 'elysea_indisponible', 'Indisponible', array( 'status' => 404 ) );
					}
					if ( function_exists( 'pll_get_post_language' ) ) {
						switch_to_locale( pll_get_post_language( $service->ID, 'locale' ) ?: get_locale() );
					}
					$option   = elysea_option( $service->ID, $request['formule'] );
					$response = new WP_REST_Response( array( 'html' => elysea_slots_html( $service->ID, (int) ( $option['min'] ?? 60 ), $request['date'] ) ) );
					$response->header( 'Cache-Control', 'no-store' );
					return $response;
				},
			)
		);
	}
);
