<?php
/**
 * Demandes : enregistrement, e-mails, suivi, conservation et droits des personnes.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

function elysea_request_types(): array {
	return array( 'rdv' => 'Rendez-vous', 'contact' => 'Message', 'bon' => 'Bon cadeau', 'ouverture' => 'À prévenir de l’ouverture' );
}

function elysea_statuses( string $type = '' ): array {
	return array(
		'nouvelle'  => 'Nouvelle',
		'confirmee' => 'bon' === $type ? 'Payé, bon émis' : 'Confirmée',
		'annulee'   => 'Annulée',
		'terminee'  => 'bon' === $type ? 'Bon utilisé' : 'Terminée',
	);
}

/** Enregistre une demande ; renvoie son identifiant, ou 0. */
function elysea_store_request( string $type, array $values ): int {
	if ( 'ouverture' === $type ) {
		foreach ( elysea_requests_of( $values['courriel'] ) as $id ) {
			if ( 'ouverture' === get_post_meta( $id, '_dem_type', true ) && 'private' === get_post_status( $id ) ) {
				return $id;
			}
		}
	}
	$id = wp_insert_post(
		array(
			'post_type'   => 'demandes',
			'post_status' => 'private',
			'post_title'  => wp_slash( $values['nom'] ?: $values['courriel'] ),
		)
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	$kept   = array_flip( array( 'courriel', 'telephone', 'soin', 'formule', 'date', 'moment', 'debut', 'duree', 'montant', 'beneficiaire', 'message' ) );
	$values = array_intersect_key( $values, $kept ) + array( 'type' => $type, 'statut' => 'nouvelle', 'langue' => elysea_lang(), 'locale' => determine_locale() );
	foreach ( $values as $key => $value ) {
		if ( '' !== $value && 0 !== $value ) {
			update_post_meta( $id, '_dem_' . $key, wp_slash( $value ) );
		}
	}
	return $id;
}

/** « 3 avril 2027 à 14:00 », ou la date seule. */
function elysea_request_when( int $id ): string {
	$start = (string) get_post_meta( $id, '_dem_debut', true );
	$date  = $start ? substr( $start, 0, 10 ) : (string) get_post_meta( $id, '_dem_date', true );
	$label = wp_date( 'j F Y', strtotime( $date . ' 12:00' ) );
	/* translators: 1: date, 2: heure */
	return $start ? sprintf( __( '%1$s à %2$s', 'elysea-core' ), $label, substr( $start, 11 ) ) : $label;
}

/** E-mail au client, dans la langue de sa demande. */
function elysea_mail_client( int $id, callable $write ): bool {
	$switched = switch_to_locale( (string) get_post_meta( $id, '_dem_locale', true ) ?: get_locale() );
	/* translators: %s: nom de la personne */
	$hello                = 'ouverture' === get_post_meta( $id, '_dem_type', true ) ? '' : sprintf( __( 'Bonjour %s,', 'elysea-core' ), get_post_field( 'post_title', $id, 'raw' ) ) . "\n\n";
	[ $subject, $body ]   = $write();
	$contact              = (int) elysea_opt( 'page_contact' );
	$lang                 = (string) get_post_meta( $id, '_dem_langue', true );
	$contact              = $contact && $lang && function_exists( 'pll_get_post' ) ? (int) ( pll_get_post( $contact, $lang ) ?: $contact ) : $contact;
	/* translators: %s: adresse de la page de contact */
	$foot = $contact ? "\n\n" . sprintf( __( 'Une question, un changement ? %s', 'elysea-core' ), get_permalink( $contact ) ) : '';
	$sent = wp_mail( get_post_meta( $id, '_dem_courriel', true ), $subject, $hello . $body . $foot . "\n\n" . elysea_opt( 'name' ) );
	if ( $switched ) {
		restore_previous_locale();
	}
	return $sent;
}

/** Prévient le centre et accuse réception auprès du client. */
function elysea_notify_request( int $id ): void {
	if ( get_post_meta( $id, '_dem_mail', true ) ) {
		return; // Adresse déjà inscrite à l'annonce d'ouverture.
	}
	$type = (string) get_post_meta( $id, '_dem_type', true );
	$to   = elysea_opt( 'notify' ) ?: get_option( 'admin_email' );
	$link = admin_url( 'post.php?post=' . $id . '&action=edit' );
	$ok   = 'ouverture' === $type || wp_mail( $to, elysea_request_types()[ $type ] . ' : ' . get_post_field( 'post_title', $id, 'raw' ), implode( "\n", elysea_request_lines( $id ) ) . "\n\n" . $link, array( 'Reply-To: ' . get_post_meta( $id, '_dem_courriel', true ) ) );

	elysea_mail_client(
		$id,
		static function () use ( $id, $type ) {
			[ $done ] = elysea_form_texts( $type );
			switch ( $type ) {
				case 'rdv':
					$service = implode( ', ', array_filter( array( get_post_field( 'post_title', (int) get_post_meta( $id, '_dem_soin', true ), 'raw' ), (string) get_post_meta( $id, '_dem_formule', true ) ) ) );
					/* translators: 1: prestation, 2: date */
					$body = sprintf( __( 'Nous avons bien reçu votre demande : %1$s, le %2$s.', 'elysea-core' ), $service, elysea_request_when( $id ) ) . "\n" . $done;
					break;
				case 'bon':
					/* translators: %s: valeur du bon */
					$body = sprintf( __( 'Nous avons bien reçu votre demande de bon cadeau : %s.', 'elysea-core' ), elysea_voucher_value( $id ) ) . "\n" . $done;
					break;
				case 'ouverture':
					return array( __( 'Votre inscription est enregistrée', 'elysea-core' ), $done . "\n" . __( 'Pour ne plus figurer sur cette liste, écrivez-nous.', 'elysea-core' ) );
				default:
					$body = __( 'Nous avons bien reçu votre message et vous répondrons dès que possible.', 'elysea-core' );
			}
			return array( __( 'Nous avons bien reçu votre demande', 'elysea-core' ), $body );
		}
	);

	// La demande est conservée même si l'e-mail échoue : l'échec est signalé dans l'administration.
	update_post_meta( $id, '_dem_mail', $ok ? 'ok' : 'echec' );
}

function elysea_request_lines( int $id ): array {
	$get   = static fn( $key ) => (string) get_post_meta( $id, '_dem_' . $key, true );
	$soin  = (int) $get( 'soin' );
	$lines = array(
		'Type'      => elysea_request_types()[ $get( 'type' ) ] ?? '',
		'Nom'       => get_post_field( 'post_title', $id, 'raw' ),
		'E-mail'    => $get( 'courriel' ),
		'Téléphone' => $get( 'telephone' ),
		'Soin'      => $soin ? get_post_field( 'post_title', $soin, 'raw' ) : '',
		'Formule'   => $get( 'formule' ),
		'Montant'   => $get( 'montant' ) ? elysea_price( $get( 'montant' ) ) : '',
		'Pour'      => $get( 'beneficiaire' ),
		'Date'      => $get( 'date' ),
		'Heure'     => substr( $get( 'debut' ), 11 ),
		'Moment'    => $get( 'moment' ),
		'Langue'    => $get( 'langue' ),
		'Message'   => $get( 'message' ),
		'Code'      => $get( 'code' ),
		'Échéance'  => $get( 'expire' ),
	);
	$out   = array();
	foreach ( array_filter( $lines ) as $label => $value ) {
		$out[] = $label . ' : ' . $value;
	}
	return $out;
}

add_filter(
	'manage_demandes_posts_columns',
	static fn() => array( 'cb' => '<input type="checkbox">', 'title' => 'Nom', 'statut' => 'Statut', 'soin' => 'Objet', 'souhait' => 'Souhait', 'rdv' => 'Rendez-vous', 'contact' => 'Contact', 'date' => 'Reçue le' )
);
add_action(
	'manage_demandes_posts_custom_column',
	static function ( $column, $id ) {
		$get = static fn( $key ) => (string) get_post_meta( $id, '_dem_' . $key, true );
		switch ( $column ) {
			case 'statut':
				echo esc_html( elysea_statuses( $get( 'type' ) )[ $get( 'statut' ) ] ?? '' ) . ( 'echec' === $get( 'mail' ) ? '<br><strong>Notification e-mail non envoyée</strong>' : '' );
				break;
			case 'soin':
				echo esc_html( implode( ', ', array_filter( array( 'rdv' === $get( 'type' ) ? '' : elysea_request_types()[ $get( 'type' ) ] ?? '', $get( 'soin' ) ? get_the_title( (int) $get( 'soin' ) ) : '', $get( 'formule' ) ) ) ) );
				break;
			case 'souhait':
				echo esc_html( trim( $get( 'date' ) . ' ' . ( $get( 'moment' ) ?: substr( $get( 'debut' ), 11 ) ) ) );
				break;
			case 'rdv':
				echo esc_html( $get( 'code' ) ?: ( 'confirmee' !== $get( 'statut' ) ? '' : str_replace( 'T', ' ', $get( 'debut' ) ) . ( $get( 'praticien' ) ? ', ' . $get( 'praticien' ) : '' ) ) );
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
	foreach ( elysea_statuses( $get( 'type' ) ) as $key => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $get( 'statut' ), $key, false ), esc_html( $label ) );
	}
	echo '</select></label></p>';
	if ( 'bon' === $get( 'type' ) ) {
		echo '<p class="description">Une fois le règlement reçu, choisissez « Payé, bon émis » : le site crée un code et envoie le bon au client.</p>';
		echo $get( 'code' ) ? '<p><a href="' . esc_url( elysea_voucher_url( $get( 'code' ) ) ) . '" target="_blank">Voir et imprimer le bon</a></p>' : '';
	}
	if ( 'rdv' !== $get( 'type' ) ) {
		return;
	}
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
	$type   = (string) get_post_meta( $id, '_dem_type', true );
	$is_rdv = 'rdv' === $type;

	if ( ! $is_rdv ) {
		update_post_meta( $id, '_dem_statut', $status );
		if ( 'bon' === $type && 'confirmee' === $status && ! get_post_meta( $id, '_dem_code', true ) ) {
			$code = elysea_issue_voucher( $id );
			$ok   = elysea_mail_client(
				$id,
				static fn() => array(
					__( 'Votre bon cadeau', 'elysea-core' ),
					/* translators: 1: valeur, 2: date, 3: adresse */
					sprintf( __( 'Merci. Voici votre bon cadeau (%1$s), valable jusqu’au %2$s. Ouvrez ce lien pour l’imprimer ou le transférer : %3$s', 'elysea-core' ), elysea_voucher_value( $id ), wp_date( 'j F Y', strtotime( get_post_meta( $id, '_dem_expire', true ) . ' 12:00' ) ), elysea_voucher_url( $code ) ),
				)
			);
			return $ok ? '' : 'Bon émis, mais l’e-mail au client n’est pas parti. Imprimez le bon depuis cette page.';
		}
		return '';
	}

	if ( 'confirmee' === $status ) {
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
	if ( 'confirmee' !== $status || ( $old === $status && ! $moved ) ) {
		return '';
	}
	// Date de confirmation : le rappel est inutile si elle précède de peu le rendez-vous.
	update_post_meta( $id, '_dem_confirme', time() );
	delete_post_meta( $id, '_dem_rappel' );
	if ( ! empty( $input['prevenir'] ) ) {
		$ok = elysea_mail_client(
			$id,
			static fn() => array(
				__( 'Votre rendez-vous est confirmé', 'elysea-core' ),
				/* translators: 1: prestation, 2: date et heure */
				sprintf( __( 'Votre rendez-vous est confirmé : %1$s, le %2$s.', 'elysea-core' ), get_post_field( 'post_title', (int) get_post_meta( $id, '_dem_soin', true ), 'raw' ), elysea_request_when( $id ) ) . "\n" . implode( ', ', elysea_address_lines() ),
			)
		);
		if ( ! $ok ) {
			return 'Rendez-vous confirmé, mais l’e-mail au client n’est pas parti. Prévenez-le par téléphone et vérifiez l’envoi d’e-mails du site.';
		}
	}
	return '';
}

add_action(
	'save_post_demandes',
	'elysea_save_request'
);

function elysea_save_request( int $id ): void {
	$nonce = sanitize_key( $_POST['elysea_demande_nonce'] ?? '' );
	if ( ! wp_verify_nonce( $nonce, 'elysea_demande' ) || ! current_user_can( 'edit_post', $id ) || (int) ( $_POST['post_ID'] ?? 0 ) !== $id ) {
		return;
	}
	$error = elysea_update_request( $id, array_map( 'sanitize_text_field', wp_unslash( (array) ( $_POST['dem'] ?? array() ) ) ) );
	if ( $error ) {
		set_transient( 'elysea_demande_' . get_current_user_id(), $error, 5 * MINUTE_IN_SECONDS );
	}
}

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
				'numberposts' => -1,
				'fields'      => 'ids',
				'date_query'  => array( array( 'before' => $months . ' months ago' ) ),
			)
		);
		foreach ( $ids as $id ) {
			// Restent : les bons encore valables, et la liste d'attente jusqu'à l'ouverture.
			if ( ! elysea_voucher_active( $id ) && ! ( elysea_preopening() && 'ouverture' === get_post_meta( $id, '_dem_type', true ) ) ) {
				wp_delete_post( $id, true );
			}
		}
	}
);

function elysea_voucher_active( int $id ): bool {
	return 'confirmee' === get_post_meta( $id, '_dem_statut', true ) && get_post_meta( $id, '_dem_expire', true ) >= wp_date( 'Y-m-d' );
}

/** Rappel aux clients dont le rendez-vous confirmé commence dans moins de 24 heures. */
add_action(
	'elysea_reminders',
	static function () {
		if ( ! elysea_opt( 'reminder' ) ) {
			return;
		}
		$now = current_datetime();
		$ids = get_posts(
			array(
				'post_type'   => 'demandes',
				'post_status' => 'private',
				'numberposts' => -1,
				'fields'      => 'ids',
				'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array( 'key' => '_dem_type', 'value' => 'rdv' ),
					array( 'key' => '_dem_statut', 'value' => 'confirmee' ),
					array( 'key' => '_dem_debut', 'value' => array( $now->modify( '+2 hours' )->format( 'Y-m-d\\TH:i' ), $now->modify( '+24 hours' )->format( 'Y-m-d\\TH:i' ) ), 'compare' => 'BETWEEN' ),
					array( 'key' => '_dem_rappel', 'compare' => 'NOT EXISTS' ),
				),
			)
		);
		foreach ( $ids as $id ) {
			update_post_meta( $id, '_dem_rappel', time() ); // Avant l'envoi : jamais deux rappels.
			if ( time() - (int) get_post_meta( $id, '_dem_confirme', true ) < 12 * HOUR_IN_SECONDS ) {
				continue;
			}
			elysea_mail_client(
				$id,
				static fn() => array(
					__( 'Rappel de votre rendez-vous', 'elysea-core' ),
					/* translators: 1: prestation, 2: date et heure */
					sprintf( __( 'Nous vous attendons bientôt : %1$s, le %2$s.', 'elysea-core' ), get_post_field( 'post_title', (int) get_post_meta( $id, '_dem_soin', true ), 'raw' ), elysea_request_when( $id ) ) . "\n" . implode( ', ', elysea_address_lines() ),
				)
			);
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
				$ids  = elysea_requests_of( $email );
				$kept = array_filter( $ids, 'elysea_voucher_active' );
				foreach ( array_diff( $ids, $kept ) as $id ) {
					wp_delete_post( $id, true );
				}
				return array( 'items_removed' => count( $ids ) - count( $kept ), 'items_retained' => (bool) $kept, 'messages' => $kept ? array( 'Un bon cadeau encore valable est conservé jusqu’à son échéance. Annulez-le pour pouvoir l’effacer.' ) : array(), 'done' => true );
			},
		);
		return $erasers;
	}
);


// Filtre par type et export des adresses.
add_action(
	'restrict_manage_posts',
	static function ( $post_type ) {
		if ( 'demandes' !== $post_type ) {
			return;
		}
		$current = sanitize_key( $_GET['type_demande'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification
		echo '<select name="type_demande" aria-label="Type de demande"><option value="">Tous les types</option>';
		foreach ( elysea_request_types() as $key => $label ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $current, $key, false ), esc_html( $label ) );
		}
		echo '</select>';
	}
);
add_action(
	'pre_get_posts',
	static function ( WP_Query $query ) {
		$type = sanitize_key( $_GET['type_demande'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( is_admin() && $query->is_main_query() && 'demandes' === $query->get( 'post_type' ) && isset( elysea_request_types()[ $type ] ) ) {
			$query->set( 'meta_query', array( array( 'key' => '_dem_type', 'value' => $type ) ) );
		}
	}
);
add_filter( 'bulk_actions-edit-demandes', static fn( $actions ) => $actions + array( 'elysea_csv' => 'Exporter en CSV' ) );
add_filter(
	'handle_bulk_actions-edit-demandes',
	static function ( $redirect, $action, $ids ) {
		if ( 'elysea_csv' !== $action || ! current_user_can( 'edit_others_posts' ) ) {
			return $redirect;
		}
		// Une cellule qui commence par =, +, - ou @ serait exécutée comme une formule par un tableur.
		$safe = static fn( $text ) => preg_match( '/^[=+\-@\t\r]/', $text ) ? "'" . $text : $text;
		$keys = array( 'type', 'courriel', 'telephone', 'langue', 'statut' );
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="demandes.csv"' );
		$file = fopen( 'php://output', 'w' );
		fwrite( $file, "\xEF\xBB\xBF" );
		fputcsv( $file, array( 'Nom', 'Type', 'E-mail', 'Téléphone', 'Langue', 'Statut', 'Reçue le' ), ';', '"', '' );
		foreach ( array_map( 'intval', $ids ) as $id ) {
			fputcsv( $file, array_map( $safe, array_merge( array( get_post_field( 'post_title', $id, 'raw' ) ), array_map( static fn( $key ) => (string) get_post_meta( $id, '_dem_' . $key, true ), $keys ), array( get_the_date( 'Y-m-d', $id ) ) ) ), ';', '"', '' );
		}
		exit;
	},
	10,
	3
);
