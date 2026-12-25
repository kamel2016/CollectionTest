<?php
/**
 * Règles des rendez-vous, bons cadeaux, rappels et guide, sans navigateur.
 * Usage : wp eval-file tests/logique.php   (site d'essai uniquement ; les réglages et demandes créés sont retirés à la fin)
 */

$before = get_option( 'elysea_settings' );
$made   = array();
$fail   = 0;
$mails  = array();
$ok     = static function ( $test, $label ) use ( &$fail ) {
	$fail += $test ? 0 : 1;
	echo ( $test ? 'ok    ' : 'ECHEC ' ) . $label . "\n";
};
$set    = static function ( array $values ) use ( $before ) {
	update_option( 'elysea_settings', array_merge( $before, array( 'preopening' => 0, 'slots' => 1, 'capacity' => 1, 'buffer' => 15, 'closures' => '', 'reminder' => 1, 'vouchers' => 1 ), $values ) );
};
add_filter( 'pre_wp_mail', static function ( $null, $mail ) use ( &$mails ) {
	$mails[] = $mail;
	return true;
}, 10, 2 );
$find   = static fn( $slug ) => get_page_by_path( $slug, OBJECT, 'prestations' )->ID;
$rdv    = static function ( $service, $date, $time, $minutes, $status = 'nouvelle', $locale = 'fr_FR' ) use ( &$made ) {
	$id = elysea_store_request( 'rdv', array( 'nom' => 'Essai', 'courriel' => 'essai@example.test', 'soin' => $service, 'date' => $date, 'debut' => $date . 'T' . $time, 'duree' => $minutes ) );
	update_post_meta( $id, '_dem_statut', $status );
	update_post_meta( $id, '_dem_locale', $locale );
	$made[] = $id;
	return $id;
};

$hydra   = $find( 'hydrafacial' );
$massage = $find( 'massages' );
$spa     = $find( 'spa-sauna-jacuzzi' );
$day     = new DateTimeImmutable( '+10 days', wp_timezone() );
while ( '3' !== $day->format( 'N' ) ) {
	$day = $day->modify( '+1 day' );
}
$wed = $day->format( 'Y-m-d' );
$mon = $day->modify( '+5 days' )->format( 'Y-m-d' );

try {
	$set( array() );
	$free = elysea_free_slots( $hydra, 60, $wed );
	$ok( '09:00' === $free[0] && '18:00' === end( $free ), 'journée vide : de 9h à la dernière heure qui finit avant 19h' );
	$ok( array() === elysea_free_slots( $hydra, 60, $mon ), 'lundi : aucune heure' );
	$ok( in_array( '17:30', elysea_free_slots( $hydra, 90, $wed ), true ) && ! in_array( '18:00', elysea_free_slots( $hydra, 90, $wed ), true ), 'soin de 90 min : dernière heure à 17h30' );

	$first = $rdv( $hydra, $wed, '11:00', 60 );
	$free  = elysea_free_slots( $hydra, 60, $wed );
	$ok( ! array_intersect( array( '10:00', '10:30', '11:00', '11:30', '12:00' ), $free ), 'une demande bloque son heure et le battement' );
	$ok( in_array( '09:30', $free, true ) && in_array( '12:30', $free, true ), 'les heures voisines restent libres' );
	$ok( ! in_array( '11:00', elysea_free_slots( $massage, 60, $wed ), true ), 'un seul professionnel : massage indisponible en même temps' );
	$ok( in_array( '11:00', elysea_free_slots( $spa, 60, $wed ), true ), 'le spa, sans professionnel, reste libre' );
	$set( array( 'capacity' => 2 ) );
	$ok( in_array( '11:00', elysea_free_slots( $massage, 60, $wed ), true ), 'deux professionnels : massage possible en même temps' );
	$ok( ! in_array( '11:00', elysea_free_slots( $hydra, 60, $wed ), true ), 'mais un seul Hydrafacial à la fois' );
	if ( function_exists( 'pll_get_post' ) ) {
		$ok( ! in_array( '11:00', elysea_free_slots( pll_get_post( $hydra, 'nl' ), 60, $wed ), true ), 'la version néerlandaise voit la même occupation' );
	}
	$set( array() );
	elysea_update_request( $first, array( 'statut' => 'annulee' ) );
	$ok( in_array( '11:00', elysea_free_slots( $hydra, 60, $wed ), true ), 'une annulation libère l’heure' );
	$ok( 2 === elysea_peak( array( array( 0, 60 ), array( 30, 90 ), array( 60, 120 ) ), 0, 120 ), 'rendez-vous qui se suivent : non comptés comme simultanés' );
	$set( array( 'closures' => "$wed\n2027-08-01 2027-08-15" ) );
	$ok( ! elysea_valid_date( $wed ) && elysea_is_closed( '2027-08-10' ) && ! elysea_is_closed( '2027-08-17' ), 'fermetures exceptionnelles, jour et période' );
	$ok( elysea_next_free( $hydra, 60, $wed ) > $wed, 'prochain jour libre proposé' );
	$set( array() );
	$low  = array( 'soin' => 0, 'rang' => 0, 'montant' => 5, 'message' => '' );
	$free = array( 'soin' => $find( 'epilation-laser' ), 'rang' => 0, 'montant' => 0, 'message' => '' );
	$good = array( 'soin' => $massage, 'rang' => 1, 'montant' => 5, 'message' => '' );
	$ok( elysea_check_voucher( $low, 'montant' ) && elysea_check_voucher( $free, '1:0' ) && ! elysea_check_voucher( $good, '1:1' ) && 80.0 === (float) $good['montant'], 'bon : montant minimal, séance offerte refusée, prix pris sur la fiche' );

	// Bons cadeaux.
	$id     = elysea_store_request( 'bon', array( 'nom' => 'Anne', 'courriel' => 'anne@example.test', 'soin' => 0, 'montant' => 100, 'beneficiaire' => 'Luc', 'message' => 'Bon anniversaire' ) );
	$made[] = $id;
	$ok( '' === get_post_meta( $id, '_dem_code', true ), 'bon : aucun code avant règlement' );
	$mails = array();
	elysea_update_request( $id, array( 'statut' => 'confirmee' ) );
	$code = get_post_meta( $id, '_dem_code', true );
	$ok( elysea_voucher_find( $code ) === $id && 1 === count( $mails ) && str_contains( $mails[0]['message'], $code ), 'bon : code créé et envoyé après règlement' );
	elysea_update_request( $id, array( 'statut' => 'confirmee' ) );
	$ok( 1 === count( $mails ) && get_post_meta( $id, '_dem_code', true ) === $code, 'bon : un second enregistrement ne change rien' );
	$ok( elysea_voucher_active( $id ) && 'private' === get_post_status( $id ), 'bon : actif et privé' );
	wp_update_post( array( 'ID' => $id, 'post_date' => '2020-01-01 10:00:00', 'post_date_gmt' => '2020-01-01 09:00:00' ) );
	$old = $rdv( $hydra, '2020-01-02', '10:00', 60 );
	wp_update_post( array( 'ID' => $old, 'post_date' => '2020-01-01 10:00:00', 'post_date_gmt' => '2020-01-01 09:00:00' ) );
	do_action( 'elysea_purge' );
	$ok( get_post( $id ) && ! get_post( $old ), 'purge : ancienne demande supprimée, bon valable gardé' );

	// Rappels.
	$mails = array();
	$near  = current_datetime()->modify( '+20 hours' );
	$far   = current_datetime()->modify( '+40 hours' );
	$soon  = $rdv( $hydra, $near->format( 'Y-m-d' ), $near->format( 'H:i' ), 60, 'confirmee', 'nl_NL' );
	$rdv( $hydra, $far->format( 'Y-m-d' ), $far->format( 'H:i' ), 60, 'confirmee' );
	$rdv( $hydra, $near->format( 'Y-m-d' ), $near->format( 'H:i' ), 60, 'nouvelle' );
	do_action( 'elysea_reminders' );
	$ok( 1 === count( $mails ), 'rappel : uniquement le rendez-vous confirmé du lendemain' );
	$ok( ( ! function_exists( 'pll_get_post' ) ) || str_contains( $mails[0]['subject'] ?? '', 'Herinnering' ), 'rappel : dans la langue du client' );
	do_action( 'elysea_reminders' );
	$ok( 1 === count( $mails ), 'rappel : envoyé une seule fois' );

	// Annonce d'ouverture.
	$set( array( 'preopening' => 1 ) );
	$one    = elysea_store_request( 'ouverture', array( 'nom' => '', 'courriel' => 'curieux@example.test' ) );
	$two    = elysea_store_request( 'ouverture', array( 'nom' => '', 'courriel' => 'curieux@example.test' ) );
	$made[] = $one;
	$ok( $one === $two, 'ouverture : une adresse n’est inscrite qu’une fois' );
	$ok( ! array_intersect( array( 'rdv', 'bon' ), elysea_form_types() ), 'ouverture : ni rendez-vous ni bon acceptés' );
	$ok( ! isset( elysea_schema_business()['openingHoursSpecification'] ), 'ouverture : aucun horaire transmis aux moteurs' );

	// Guide.
	$set( array() );
	$names = static fn( $envie, $priorite, $temps ) => array_map( static fn( $r ) => $r[0]->post_name, elysea_guide_results( compact( 'envie', 'priorite', 'temps' ) ) );
	$ok( 'hydrafacial' === $names( 'eclat', 'vite', '60' )[0], 'guide : éclat tout de suite' );
	$ok( 'peeling' === $names( 'grain', 'dure', '60' )[0], 'guide : grain de peau' );
	$ok( 'epilation-laser' === $names( 'poils', 'dure', '60' )[0] && 'epilation-cire' === $names( 'poils', 'vite', '60' )[0], 'guide : laser ou cire' );
	$ok( 'massages' === $names( 'detente', 'moment', '30' )[0], 'guide : détente en une demi-heure' );
	$medical = get_posts( array( 'post_type' => 'prestations', 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => '_elysea_medical', 'meta_value' => '1', 'lang' => '' ) );
	foreach ( $medical as $post ) {
		update_post_meta( $post->ID, '_elysea_guide', 'eclat vite' );
	}
	$GLOBALS['wpdb']->query( "UPDATE {$GLOBALS['wpdb']->posts} SET post_status='publish' WHERE ID IN (" . implode( ',', wp_list_pluck( $medical, 'ID' ) ) . ')' );
	wp_cache_flush();
	$ok( ! array_filter( elysea_guide_results( array( 'envie' => 'eclat', 'priorite' => 'vite', 'temps' => '60' ) ), static fn( $r ) => elysea_is_medical( $r[0]->ID ) ), 'guide : jamais d’acte médical' );
	$GLOBALS['wpdb']->query( "UPDATE {$GLOBALS['wpdb']->posts} SET post_status='draft' WHERE ID IN (" . implode( ',', wp_list_pluck( $medical, 'ID' ) ) . ')' );
	foreach ( $medical as $post ) {
		update_post_meta( $post->ID, '_elysea_guide', '' );
	}
	wp_cache_flush();
} finally {
	foreach ( $made as $id ) {
		wp_delete_post( $id, true );
	}
	update_option( 'elysea_settings', $before );
}
echo $fail ? "$fail échec(s)\n" : "Tout est conforme.\n";
