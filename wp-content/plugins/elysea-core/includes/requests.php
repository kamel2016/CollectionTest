<?php
/**
 * Demandes : enregistrement, e-mails, suivi, conservation et droits des personnes.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

function elysea_statuses(): array {
	return array(
		'nouvelle'  => 'Nouvelle',
		'confirmee' => 'Confirmée',
		'annulee'   => 'Annulée',
		'terminee'  => 'Terminée',
	);
}

function elysea_store_request( string $type, array $values ): bool {
	$id = wp_insert_post(
		array(
			'post_type'   => 'demandes',
			'post_status' => 'private',
			'post_title'  => wp_slash( $values['nom'] ),
		)
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return false;
	}
	$values += array( 'type' => $type, 'statut' => 'nouvelle', 'langue' => elysea_lang(), 'locale' => determine_locale() );
	foreach ( $values as $key => $value ) {
		if ( '' !== $value && 0 !== $value ) {
			update_post_meta( $id, '_dem_' . $key, wp_slash( $value ) );
		}
	}

	$to      = elysea_opt( 'notify' ) ?: get_option( 'admin_email' );
	$subject = ( 'rdv' === $type ? 'Demande de rendez-vous : ' : 'Message : ' ) . $values['nom'];
	$link    = admin_url( 'post.php?post=' . $id . '&action=edit' );
	$ok      = wp_mail( $to, $subject, implode( "\n", elysea_request_lines( $id ) ) . "\n\n" . $link, array( 'Reply-To: ' . $values['courriel'] ) );

	/* translators: %s: nom de la personne */
	$body = sprintf( __( 'Bonjour %s,', 'elysea-core' ), $values['nom'] ) . "\n\n";
	if ( 'rdv' === $type ) {
		/* translators: 1: prestation, 2: date */
		$body .= sprintf( __( 'Nous avons bien reçu votre demande : %1$s, le %2$s.', 'elysea-core' ), get_the_title( $values['soin'] ), wp_date( get_option( 'date_format' ), strtotime( $values['date'] . ' 12:00' ) ) ) . "\n" . __( 'Votre rendez-vous sera ferme dès que nous vous aurons confirmé l’horaire par e-mail ou par téléphone.', 'elysea-core' );
	} else {
		$body .= __( 'Nous avons bien reçu votre message et vous répondrons dès que possible.', 'elysea-core' );
	}
	wp_mail( $values['courriel'], __( 'Nous avons bien reçu votre demande', 'elysea-core' ), $body . "\n\n" . elysea_opt( 'name' ) );

	// La demande est conservée même si l'e-mail échoue : l'échec est signalé dans l'administration.
	update_post_meta( $id, '_dem_mail', $ok ? 'ok' : 'echec' );
	return true;
}

function elysea_request_lines( int $id ): array {
	$get   = static fn( $key ) => (string) get_post_meta( $id, '_dem_' . $key, true );
	$soin  = (int) $get( 'soin' );
	$lines = array(
		'Nom'       => get_post_field( 'post_title', $id, 'raw' ),
		'E-mail'    => $get( 'courriel' ),
		'Téléphone' => $get( 'telephone' ),
		'Soin'      => $soin ? get_post_field( 'post_title', $soin, 'raw' ) : '',
		'Date'      => $get( 'date' ),
		'Moment'    => $get( 'moment' ),
		'Langue'    => $get( 'langue' ),
		'Message'   => $get( 'message' ),
	);
	$out   = array();
	foreach ( array_filter( $lines ) as $label => $value ) {
		$out[] = $label . ' : ' . $value;
	}
	return $out;
}

add_filter(
	'manage_demandes_posts_columns',
	static fn() => array( 'cb' => '<input type="checkbox">', 'title' => 'Nom', 'statut' => 'Statut', 'soin' => 'Soin', 'souhait' => 'Souhait', 'rdv' => 'Rendez-vous', 'contact' => 'Contact', 'date' => 'Reçue le' )
);
add_action(
	'manage_demandes_posts_custom_column',
	static function ( $column, $id ) {
		$get = static fn( $key ) => (string) get_post_meta( $id, '_dem_' . $key, true );
		switch ( $column ) {
			case 'statut':
				echo esc_html( elysea_statuses()[ $get( 'statut' ) ] ?? '' ) . ( 'echec' === $get( 'mail' ) ? '<br><strong>Notification e-mail non envoyée</strong>' : '' );
				break;
			case 'soin':
				echo esc_html( $get( 'soin' ) ? get_the_title( (int) $get( 'soin' ) ) : 'Message' );
				break;
			case 'souhait':
				echo esc_html( trim( $get( 'date' ) . ' ' . $get( 'moment' ) ) );
				break;
			case 'rdv':
				echo esc_html( str_replace( 'T', ' ', $get( 'debut' ) ) . ( $get( 'praticien' ) ? ', ' . $get( 'praticien' ) : '' ) );
				break;
			case 'contact':
				echo esc_html( $get( 'telephone' ) ) . '<br><a href="mailto:' . esc_attr( $get( 'courriel' ) ) . '">' . esc_html( $get( 'courriel' ) ) . '</a>';
		}
	},
	10,
	2
);

add_action(
	'add_meta_boxes_demandes',
	static function () {
		add_meta_box( 'elysea-demande', 'Demande', 'elysea_request_box', 'demandes', 'normal', 'high' );
	}
);

function elysea_request_box( WP_Post $post ): void {
	$get = static fn( $key ) => (string) get_post_meta( $post->ID, '_dem_' . $key, true );
	wp_nonce_field( 'elysea_demande', 'elysea_demande_nonce' );
	echo '<p>' . nl2br( esc_html( implode( "\n", elysea_request_lines( $post->ID ) ) ) ) . '</p><hr><p><label>Statut <select name="dem[statut]">';
	foreach ( elysea_statuses() as $key => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $get( 'statut' ), $key, false ), esc_html( $label ) );
	}
	echo '</select></label></p>';
	printf( '<p><label>Début du rendez-vous <input type="datetime-local" name="dem[debut]" value="%s"></label></p>', esc_attr( $get( 'debut' ) ) );
	printf( '<p><label>Durée (minutes) <input type="number" min="5" max="480" name="dem[duree]" value="%s"></label></p>', esc_attr( $get( 'duree' ) ?: '60' ) );
	printf( '<p><label>Praticien ou salle <input type="text" name="dem[praticien]" value="%s"></label></p>', esc_attr( $get( 'praticien' ) ) );
	echo '<p><label><input type="checkbox" name="dem[prevenir]" value="1" checked> Envoyer un e-mail au client lors de la confirmation</label></p>';
}

/** Cherche un rendez-vous confirmé qui chevauche ce créneau pour le même praticien ou la même salle. */
function elysea_conflict( int $id, string $start, int $minutes, string $who ): int {
	$from  = strtotime( $start );
	$until = $from + $minutes * 60;
	$ids   = get_posts(
		array(
			'post_type'   => 'demandes',
			'post_status' => 'private',
			'numberposts' => -1,
			'fields'      => 'ids',
			'exclude'     => array( $id ),
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array( 'key' => '_dem_statut', 'value' => 'confirmee' ),
				array( 'key' => '_dem_praticien', 'value' => $who ),
				array( 'key' => '_dem_debut', 'value' => substr( $start, 0, 10 ), 'compare' => 'LIKE' ),
			),
		)
	);
	foreach ( $ids as $other ) {
		$begin = strtotime( (string) get_post_meta( $other, '_dem_debut', true ) );
		$end   = $begin + 60 * (int) get_post_meta( $other, '_dem_duree', true );
		if ( $from < $end && $begin < $until ) {
			return $other;
		}
	}
	return 0;
}

/** Met à jour une demande ; renvoie un message d'erreur ou une chaîne vide. */
function elysea_update_request( int $id, array $input ): string {
	$old    = (string) get_post_meta( $id, '_dem_statut', true );
	$status = isset( elysea_statuses()[ $input['statut'] ?? '' ] ) ? $input['statut'] : $old;
	$start  = preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $input['debut'] ?? '' ) ? $input['debut'] : '';
	$length = min( 480, max( 5, absint( $input['duree'] ?? 60 ) ) );
	$who    = sanitize_text_field( $input['praticien'] ?? '' );
	$is_rdv = 'rdv' === get_post_meta( $id, '_dem_type', true );

	if ( 'confirmee' === $status && $is_rdv ) {
		if ( ! $start || ! $who ) {
			return 'Pour confirmer, indiquez le début du rendez-vous et le praticien ou la salle. La demande n’a pas été modifiée.';
		}
		$conflict = elysea_conflict( $id, $start, $length, $who );
		if ( $conflict ) {
			return sprintf( 'Créneau déjà pris par %s (%s). La demande n’a pas été modifiée.', get_post_field( 'post_title', $conflict, 'raw' ), str_replace( 'T', ' à ', (string) get_post_meta( $conflict, '_dem_debut', true ) ) );
		}
	}
	$moved = $start !== (string) get_post_meta( $id, '_dem_debut', true );
	foreach ( array( 'statut' => $status, 'debut' => $start, 'duree' => $length, 'praticien' => $who ) as $key => $value ) {
		update_post_meta( $id, '_dem_' . $key, wp_slash( $value ) );
	}
	if ( 'confirmee' === $status && $is_rdv && ( $old !== $status || $moved ) && ! empty( $input['prevenir'] ) ) {
		$locale   = (string) get_post_meta( $id, '_dem_locale', true );
		$switched = $locale && switch_to_locale( $locale );
		$when     = new DateTimeImmutable( $start, wp_timezone() );
		/* translators: %s: nom de la personne */
		$body  = sprintf( __( 'Bonjour %s,', 'elysea-core' ), get_post_field( 'post_title', $id, 'raw' ) ) . "\n\n";
		/* translators: 1: prestation, 2: date, 3: heure */
		$body .= sprintf( __( 'Votre rendez-vous est confirmé : %1$s, le %2$s à %3$s.', 'elysea-core' ), get_post_field( 'post_title', (int) get_post_meta( $id, '_dem_soin', true ), 'raw' ), wp_date( 'j F Y', $when->getTimestamp() ), $when->format( 'H:i' ) );
		$body .= "\n" . implode( ', ', elysea_address_lines() ) . "\n\n" . elysea_opt( 'name' );
		$ok    = wp_mail( get_post_meta( $id, '_dem_courriel', true ), __( 'Votre rendez-vous est confirmé', 'elysea-core' ), $body );
		if ( $switched ) {
			restore_previous_locale();
		}
		if ( ! $ok ) {
			return 'Rendez-vous confirmé, mais l’e-mail au client n’est pas parti. Prévenez-le par téléphone et vérifiez l’envoi d’e-mails du site.';
		}
	}
	return '';
}

add_action(
	'save_post_demandes',
	static function ( $id ) {
		$nonce = sanitize_key( $_POST['elysea_demande_nonce'] ?? '' );
		if ( ! wp_verify_nonce( $nonce, 'elysea_demande' ) || ! current_user_can( 'edit_post', $id ) || (int) ( $_POST['post_ID'] ?? 0 ) !== $id ) {
			return;
		}
		$error = elysea_update_request( $id, array_map( 'sanitize_text_field', wp_unslash( (array) ( $_POST['dem'] ?? array() ) ) ) );
		if ( $error ) {
			set_transient( 'elysea_demande_' . get_current_user_id(), $error, 5 * MINUTE_IN_SECONDS );
		}
	}
);

// Les demandes restent privées, même après « Publier ».
add_filter(
	'wp_insert_post_data',
	static function ( $data ) {
		if ( 'demandes' === $data['post_type'] && ! in_array( $data['post_status'], array( 'trash', 'auto-draft' ), true ) ) {
			$data['post_status'] = 'private';
		}
		return $data;
	}
);

add_action(
	'admin_notices',
	static function () {
		$key   = 'elysea_demande_' . get_current_user_id();
		$error = get_transient( $key );
		if ( $error ) {
			delete_transient( $key );
			echo '<div class="notice notice-error"><p>' . esc_html( $error ) . '</p></div>';
		}
	}
);

/** Suppression quotidienne des demandes dépassant la durée de conservation. */
add_action(
	'elysea_purge',
	static function () {
		$months = (int) elysea_opt( 'retention' );
		if ( ! $months ) {
			return;
		}
		$ids = get_posts(
			array(
				'post_type'   => 'demandes',
				'post_status' => array( 'private', 'trash' ),
				'numberposts' => 200,
				'fields'      => 'ids',
				'date_query'  => array( array( 'before' => $months . ' months ago' ) ),
			)
		);
		foreach ( $ids as $id ) {
			wp_delete_post( $id, true );
		}
	}
);

function elysea_requests_of( string $email ): array {
	return get_posts(
		array(
			'post_type'   => 'demandes',
			'post_status' => array( 'private', 'trash' ),
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_key'    => '_dem_courriel', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $email, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

// Outils › Exporter / Effacer les données personnelles.
add_filter(
	'wp_privacy_personal_data_exporters',
	static function ( $exporters ) {
		$exporters['elysea'] = array(
			'exporter_friendly_name' => 'Demandes de rendez-vous et messages',
			'callback'               => static function ( $email ) {
				$data = array();
				foreach ( elysea_requests_of( $email ) as $id ) {
					$data[] = array(
						'group_id'    => 'elysea',
						'group_label' => 'Demandes',
						'item_id'     => 'demande-' . $id,
						'data'        => array( array( 'name' => 'Demande', 'value' => implode( "\n", elysea_request_lines( $id ) ) ) ),
					);
				}
				return array( 'data' => $data, 'done' => true );
			},
		);
		return $exporters;
	}
);
add_filter(
	'wp_privacy_personal_data_erasers',
	static function ( $erasers ) {
		$erasers['elysea'] = array(
			'eraser_friendly_name' => 'Demandes de rendez-vous et messages',
			'callback'             => static function ( $email ) {
				$ids = elysea_requests_of( $email );
				foreach ( $ids as $id ) {
					wp_delete_post( $id, true );
				}
				return array( 'items_removed' => count( $ids ), 'items_retained' => false, 'messages' => array(), 'done' => true );
			},
		);
		return $erasers;
	}
);
