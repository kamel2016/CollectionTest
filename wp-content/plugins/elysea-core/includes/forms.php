<?php
/**
 * Formulaires de contact et de demande de rendez-vous.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

function elysea_moments(): array {
	return array(
		'matin'      => __( 'Matin (9h – 12h)', 'elysea-core' ),
		'apres-midi' => __( 'Après-midi (12h – 16h)', 'elysea-core' ),
		'fin'        => __( 'Fin de journée (16h – 19h)', 'elysea-core' ),
	);
}

/** Résultat du traitement en cours : [erreurs, valeurs]. */
function elysea_form_state( ?array $state = null ): array {
	static $current = array( 'errors' => array(), 'values' => array(), 'type' => '' );
	if ( null !== $state ) {
		$current = $state;
	}
	return $current;
}

/** Date valide, à partir de demain, un jour d'ouverture, à moins de six mois. */
function elysea_valid_date( string $date ): bool {
	$day = DateTimeImmutable::createFromFormat( '!Y-m-d', $date, wp_timezone() );
	if ( ! $day || $day->format( 'Y-m-d' ) !== $date ) {
		return false;
	}
	$today = new DateTimeImmutable( 'today', wp_timezone() );
	return $day > $today && $day <= $today->modify( '+6 months' ) && ! elysea_is_closed( $date );
}

/** Formulaires acceptés en ce moment. */
function elysea_form_types(): array {
	return array_keys(
		array_filter(
			array(
				'contact'   => true,
				'rdv'       => ! elysea_preopening(),
				'bon'       => elysea_vouchers_open(),
				'ouverture' => elysea_preopening(),
			)
		)
	);
}

/** Prestation publiée et formule désignées par « 12:3 ». */
function elysea_read_choice( string $choice ): array {
	[ $id, $index ] = array_map( 'absint', explode( ':', $choice . ':0' ) );
	$service        = $id ? get_post( $id ) : null;
	return $service && 'prestations' === $service->post_type && 'publish' === $service->post_status ? array( $id, $index ) : array( 0, 0 );
}

function elysea_check_booking( array &$values, array $post ): array {
	$errors = array();
	$option = elysea_option( $values['soin'], $values['rang'] );
	if ( ! $values['soin'] ) {
		$errors['soin'] = __( 'Choisissez une prestation.', 'elysea-core' );
	} elseif ( elysea_is_medical( $values['soin'] ) ) {
		// Aucun texte libre pour un acte médical : pas de donnée de santé dans ce formulaire.
		$values['message'] = '';
	}
	if ( ! elysea_valid_date( $values['date'] ) ) {
		$errors['date'] = __( 'Choisissez un jour d’ouverture, à partir de demain.', 'elysea-core' );
	}
	$values['formule'] = $option['label'] ?? '';
	$values['duree']   = (int) ( $option['min'] ?? 0 ) ?: 60;
	if ( $errors ) {
		return $errors;
	}
	if ( elysea_slots_for( $values['soin'] ) ) {
		$values['moment'] = '';
		$time             = is_string( $post['heure'] ?? null ) ? $post['heure'] : '';
		if ( ! $time ) {
			$errors['heure'] = __( 'Choisissez une heure.', 'elysea-core' );
		} elseif ( ! in_array( $time, elysea_free_slots( $values['soin'], $values['duree'], $values['date'] ), true ) ) {
			$errors['heure'] = __( 'Cette heure n’est plus libre. Choisissez-en une autre.', 'elysea-core' );
		} else {
			$values['debut'] = $values['date'] . 'T' . $time;
		}
	} elseif ( ! isset( elysea_moments()[ $values['moment'] ] ) ) {
		$errors['moment'] = __( 'Choisissez un moment de la journée.', 'elysea-core' );
	}
	return $errors;
}

function elysea_check_voucher( array &$values, string $choice ): array {
	$values['message'] = mb_substr( $values['message'], 0, 300 );
	if ( 'montant' === $choice ) {
		$values['soin'] = 0;
		return $values['montant'] >= 20 && $values['montant'] <= 1000 ? array() : array( 'montant' => __( 'Indiquez un montant entre 20 et 1 000 €.', 'elysea-core' ) );
	}
	$option = elysea_option( $values['soin'], $values['rang'] );
	if ( ! $option || elysea_is_medical( $values['soin'] ) || ! (float) $option['price'] ) {
		return array( 'soin' => __( 'Choisissez un montant ou un soin.', 'elysea-core' ) );
	}
	$values['formule'] = $option['label'];
	$values['montant'] = $option['price'];
	return array();
}

add_action(
	'template_redirect',
	static function () {
		$type = sanitize_key( $_POST['elysea_form'] ?? '' );
		if ( ! in_array( $type, elysea_form_types(), true ) ) {
			return;
		}
		$post   = wp_unslash( $_POST );
		$text   = static fn( $key ) => is_string( $post[ $key ] ?? null ) ? sanitize_text_field( $post[ $key ] ) : '';
		$choice = elysea_read_choice( $text( 'soin' ) );
		$values = array(
			'nom'          => mb_substr( $text( 'nom' ), 0, 100 ),
			'courriel'     => sanitize_email( $text( 'courriel' ) ),
			'telephone'    => mb_substr( $text( 'telephone' ), 0, 30 ),
			'soin'         => $choice[0],
			'rang'         => $choice[1],
			'date'         => $text( 'date' ),
			'moment'       => sanitize_key( $text( 'moment' ) ),
			'montant'      => absint( $post['montant'] ?? 0 ),
			'beneficiaire' => mb_substr( $text( 'beneficiaire' ), 0, 100 ),
			'message'      => is_string( $post['message'] ?? null ) ? mb_substr( sanitize_textarea_field( $post['message'] ), 0, 2000 ) : '',
		);
		// Sans JavaScript : le bouton « Voir les heures libres » recharge le formulaire, sans l'envoyer.
		if ( 'rdv' === $type && isset( $post['voir'] ) ) {
			elysea_form_state( array( 'errors' => array(), 'values' => $values, 'type' => $type ) );
			return;
		}

		$errors = array();
		if ( ! wp_verify_nonce( $text( 'elysea_nonce' ), 'elysea_form_' . $type ) ) {
			$errors['form'] = __( 'Le formulaire a expiré. Vérifiez vos informations, puis envoyez-le à nouveau.', 'elysea-core' );
		}
		if ( 'ouverture' !== $type && mb_strlen( $values['nom'] ) < 2 ) {
			$errors['nom'] = __( 'Indiquez votre nom.', 'elysea-core' );
		}
		if ( ! is_email( $values['courriel'] ) ) {
			$errors['courriel'] = __( 'Indiquez une adresse e-mail valide, par exemple nom@domaine.be.', 'elysea-core' );
		}
		if ( ( 'rdv' === $type || $values['telephone'] ) && ! preg_match( '/^\+?[\d\s().\/-]{8,}$/', $values['telephone'] ) ) {
			$errors['telephone'] = __( 'Indiquez un numéro de téléphone valide.', 'elysea-core' );
		}
		if ( 'contact' === $type && mb_strlen( $values['message'] ) < 10 ) {
			$errors['message'] = __( 'Écrivez votre message (10 caractères minimum).', 'elysea-core' );
		}
		if ( 'bon' === $type ) {
			$errors += elysea_check_voucher( $values, $text( 'soin' ) );
		}
		if ( empty( $post['accord'] ) ) {
			$errors['accord'] = __( 'Votre accord est nécessaire pour traiter votre demande.', 'elysea-core' );
		}
		if ( 'rdv' === $type ) {
			elysea_slot_lock( true );
			$errors += elysea_check_booking( $values, $post );
		}

		// Robots : champ piège rempli ou envoi en moins de trois secondes.
		$started = absint( $post['elysea_time'] ?? 0 );
		$is_bot  = ! empty( $post['site_web'] ) || time() - $started < 3;
		$key     = 'elysea_rate_' . substr( wp_hash( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) ) ), 0, 20 );
		$sent    = (int) get_transient( $key );
		if ( ! $errors && ( $is_bot || $sent >= 6 ) ) {
			$errors['form'] = __( 'L’envoi n’a pas abouti. Patientez un instant, puis réessayez.', 'elysea-core' );
		}

		$saved = false;
		if ( ! $errors ) {
			set_transient( $key, $sent + 1, HOUR_IN_SECONDS );
			$saved = elysea_store_request( $type, $values );
			if ( ! $saved ) {
				$errors['form'] = __( 'Votre demande n’a pas pu être enregistrée. Réessayez dans quelques minutes.', 'elysea-core' );
			}
		}
		if ( 'rdv' === $type ) {
			elysea_slot_lock( false );
		}
		if ( $saved ) {
			elysea_notify_request( $saved );
			wp_safe_redirect( add_query_arg( 'envoye', $type, get_permalink() ) . '#demande', 303 );
			exit;
		}
		$values['heure'] = $text( 'heure' );
		$values['choix'] = $text( 'soin' );
		elysea_form_state( compact( 'errors', 'values', 'type' ) );
	}
);

function elysea_field( string $name, string $label, string $control, array $errors, string $help = '' ): string {
	$html = '<div class="field' . ( isset( $errors[ $name ] ) ? ' field--error' : '' ) . '"><label for="f-' . $name . '">' . esc_html( $label ) . '</label>' . $control;
	if ( $help ) {
		$html .= '<p class="field__help" id="h-' . $name . '">' . esc_html( $help ) . '</p>';
	}
	return $html . '<p class="field__error" id="e-' . $name . '">' . esc_html( $errors[ $name ] ?? '' ) . '</p></div>';
}

function elysea_input( string $name, string $type, array $state, string $extra = '' ): string {
	return sprintf( '<input type="%s" id="f-%s" name="%s" value="%s" aria-describedby="e-%s"%s %s>', $type, $name, $name, esc_attr( (string) ( $state['values'][ $name ] ?? '' ) ), $name, isset( $state['errors'][ $name ] ) ? ' aria-invalid="true"' : '', $extra );
}

/** Liste des soins, une ligne par formule. */
function elysea_service_select( array $state, int $selected, int $index, bool $voucher = false ): string {
	$invalid = isset( $state['errors']['soin'] ) ? ' aria-invalid="true"' : '';
	$html    = '<select id="f-soin" name="soin" required aria-describedby="e-soin"' . $invalid . '><option value="">' . esc_html__( 'Choisir', 'elysea-core' ) . '</option>';
	if ( $voucher ) {
		$html .= '<option value="montant"' . selected( $state['values']['choix'] ?? '', 'montant', false ) . '>' . esc_html__( 'Un montant au choix', 'elysea-core' ) . '</option>';
	}
	foreach ( elysea_services() as $service ) {
		$medical = elysea_is_medical( $service->ID );
		$title   = esc_html( get_the_title( $service ) );
		$rows    = $medical ? array() : elysea_rows( $service->ID, 'tarifs' );
		if ( ! $rows && ! $voucher ) {
			$html .= sprintf( '<option value="%d"%s%s>%s</option>', $service->ID, selected( $selected, $service->ID, false ), $medical ? ' data-medical' : '', $title );
		}
		foreach ( $rows as $i => $row ) {
			if ( $voucher && ! (float) $row['price'] ) {
				continue;
			}
			$label = implode( ', ', array_filter( array( $row['label'], elysea_duration( (int) $row['min'] ), elysea_price( $row['price'] ) ) ) );
			// Le nom du soin est répété : « Aisselles » existe au laser et à la cire.
			$html .= sprintf( '<option value="%d:%d"%s>%s : %s</option>', $service->ID, $i, selected( $selected === $service->ID && $index === $i, true, false ), $title, esc_html( $label ) );
		}
	}
	return $html . '</select>';
}

/** Soin, jour et heure. */
function elysea_booking_fields( array $state ): string {
	$errors   = $state['errors'];
	$values   = $state['values'];
	$selected = (int) ( $values['soin'] ?? absint( $_GET['soin'] ?? 0 ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$index    = (int) ( $values['rang'] ?? absint( $_GET['formule'] ?? 0 ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( $selected && function_exists( 'pll_get_post' ) ) {
		$selected = (int) ( pll_get_post( $selected ) ?: $selected );
	}
	$html   = elysea_field( 'soin', __( 'Prestation souhaitée', 'elysea-core' ), elysea_service_select( $state, $selected, $index ), $errors );
	$closed = array_keys( array_filter( (array) elysea_opt( 'hours' ), static fn( $slot ) => ! $slot ) );
	$range  = sprintf( 'required min="%s" max="%s" data-closed="%s"', wp_date( 'Y-m-d', time() + DAY_IN_SECONDS ), wp_date( 'Y-m-d', strtotime( '+6 months' ) ), esc_attr( implode( ',', $closed ) ) );
	$html  .= '<div class="form__pair">' . elysea_field( 'date', __( 'Jour souhaité', 'elysea-core' ), elysea_input( 'date', 'date', $state, $range ), $errors ) . '</div>';

	// Un seul des deux choix est actif : heures libres, ou moment de la journée (consultation médicale).
	$slots = $selected ? elysea_slots_for( $selected ) : (bool) elysea_opt( 'slots' );
	if ( elysea_opt( 'slots' ) ) {
		$option = $selected ? elysea_option( $selected, $index ) : array();
		$html  .= '<fieldset class="field' . ( isset( $errors['heure'] ) ? ' field--error' : '' ) . '" data-slots="' . esc_url( rest_url( 'elysea/v1/creneaux' ) ) . '"' . ( $slots ? '' : ' hidden disabled' ) . '><legend>' . esc_html__( 'Heure', 'elysea-core' ) . '</legend><div data-slots-list aria-live="polite">';
		$html  .= elysea_slots_html( $slots ? $selected : 0, (int) ( $option['min'] ?? 60 ), (string) ( $values['date'] ?? '' ), (string) ( $values['heure'] ?? '' ) );
		$html  .= '</div><noscript><p><button class="button button--ghost" name="voir" value="1" formnovalidate>' . esc_html__( 'Voir les heures libres', 'elysea-core' ) . '</button></p></noscript><p class="field__error" id="e-heure">' . esc_html( $errors['heure'] ?? '' ) . '</p></fieldset>';
	}
	$control = '<select id="f-moment" name="moment" required aria-describedby="e-moment"' . ( isset( $errors['moment'] ) ? ' aria-invalid="true"' : '' ) . '><option value="">' . esc_html__( 'Choisir', 'elysea-core' ) . '</option>';
	foreach ( elysea_moments() as $key => $label ) {
		$control .= '<option value="' . esc_attr( $key ) . '"' . selected( $values['moment'] ?? '', $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	return $html . '<fieldset class="plain" data-moment' . ( $slots ? ' hidden disabled' : '' ) . '>' . elysea_field( 'moment', __( 'Moment de la journée', 'elysea-core' ), $control . '</select>', $errors ) . '</fieldset>';
}

/** Textes propres à chaque formulaire : [message de confirmation, bouton, accord]. */
function elysea_form_texts( string $type ): array {
	$agree = __( 'J’accepte que ces informations servent à traiter ma demande.', 'elysea-core' );
	switch ( $type ) {
		case 'rdv':
			return array( __( 'Votre rendez-vous sera ferme dès que nous vous aurons confirmé l’horaire par e-mail ou par téléphone.', 'elysea-core' ), __( 'Envoyer ma demande', 'elysea-core' ), $agree );
		case 'bon':
			return array( __( 'Rien n’est encore payé. Nous vous écrivons pour convenir du règlement, puis vous recevez le bon par e-mail.', 'elysea-core' ), __( 'Demander ce bon cadeau', 'elysea-core' ), $agree );
		case 'ouverture':
			return array( __( 'Vous recevrez un e-mail quand les rendez-vous seront ouverts.', 'elysea-core' ), __( 'Me prévenir', 'elysea-core' ), __( 'J’accepte de recevoir un e-mail à l’ouverture du centre. Mon adresse ne servira à rien d’autre.', 'elysea-core' ) );
	}
	return array( __( 'Nous vous répondrons à l’adresse indiquée.', 'elysea-core' ), __( 'Envoyer le message', 'elysea-core' ), $agree );
}

function elysea_form( string $type ): string {
	[ $done, $submit, $agree ] = elysea_form_texts( $type );
	if ( ( $_GET['envoye'] ?? '' ) === $type ) { // phpcs:ignore WordPress.Security.NonceVerification
		$events = array( 'rdv' => 'booking_request', 'bon' => 'voucher_request', 'ouverture' => 'opening_signup', 'contact' => 'contact_sent' );
		return '<div class="form-done" id="demande" role="status" data-track-view="' . $events[ $type ] . '"><h2>' . esc_html__( 'Merci, nous avons bien reçu votre demande.', 'elysea-core' ) . '</h2><p>' . esc_html( $done ) . '</p></div>';
	}

	$state  = elysea_form_state();
	$state  = $state['type'] === $type ? $state : array( 'errors' => array(), 'values' => array() );
	$errors = $state['errors'];
	$html   = '<form class="form" id="demande" method="post" action="#demande" novalidate data-form="' . esc_attr( $type ) . '">';
	if ( $errors ) {
		$html .= '<p class="form__alert" role="alert" tabindex="-1">' . esc_html( $errors['form'] ?? __( 'Certaines informations sont à corriger. Elles sont signalées ci-dessous.', 'elysea-core' ) ) . '</p>';
	}

	$email = elysea_field( 'courriel', __( 'E-mail', 'elysea-core' ), elysea_input( 'courriel', 'email', $state, 'required autocomplete="email"' ), $errors );
	if ( 'ouverture' === $type ) {
		$html .= $email;
	} else {
		if ( 'rdv' === $type ) {
			$html .= elysea_booking_fields( $state );
		}
		if ( 'bon' === $type ) {
			$html .= elysea_field( 'soin', __( 'Que voulez-vous offrir ?', 'elysea-core' ), elysea_service_select( $state, (int) ( $state['values']['soin'] ?? 0 ), (int) ( $state['values']['rang'] ?? 0 ), true ), $errors );
			$state['values']['montant'] = ( $state['values']['montant'] ?? 0 ) ?: 100;
			$html .= '<div data-amount>' . elysea_field( 'montant', __( 'Montant en euros, si vous offrez un montant', 'elysea-core' ), elysea_input( 'montant', 'number', $state, 'min="20" max="1000" step="1" inputmode="numeric"' ), $errors ) . '</div>';
			$html .= elysea_field( 'beneficiaire', __( 'Prénom de la personne à qui vous l’offrez (facultatif)', 'elysea-core' ), elysea_input( 'beneficiaire', 'text', $state, 'maxlength="100" autocomplete="off"' ), $errors );
		}
		$html .= elysea_field( 'nom', 'bon' === $type ? __( 'Votre nom, tel qu’il figurera sur le bon', 'elysea-core' ) : __( 'Nom et prénom', 'elysea-core' ), elysea_input( 'nom', 'text', $state, 'required autocomplete="name"' ), $errors );
		$html .= '<div class="form__pair">' . $email . elysea_field( 'telephone', 'rdv' === $type ? __( 'Téléphone', 'elysea-core' ) : __( 'Téléphone (facultatif)', 'elysea-core' ), elysea_input( 'telephone', 'tel', $state, 'autocomplete="tel"' . ( 'rdv' === $type ? ' required' : '' ) ), $errors ) . '</div>';

		$labels  = array( 'rdv' => __( 'Précisions (facultatif)', 'elysea-core' ), 'contact' => __( 'Message', 'elysea-core' ), 'bon' => __( 'Votre mot sur le bon (facultatif)', 'elysea-core' ) );
		$limit   = 'bon' === $type ? 300 : 2000;
		$control = '<textarea id="f-message" name="message" rows="4" maxlength="' . $limit . '" aria-describedby="' . ( 'bon' === $type ? '' : 'h-message ' ) . 'e-message"' . ( 'contact' === $type ? ' required' : '' ) . '>' . esc_textarea( $state['values']['message'] ?? '' ) . '</textarea>';
		$html   .= '<div data-free-text>' . elysea_field( 'message', $labels[ $type ], $control, $errors, 'bon' === $type ? '' : __( 'N’indiquez aucune information de santé ici : nous en parlerons de vive voix.', 'elysea-core' ) ) . '</div>';
		if ( 'rdv' === $type ) {
			$html .= '<p class="note" data-medical-text hidden>' . esc_html__( 'Cette demande concerne une consultation avec un médecin. Votre situation de santé sera abordée uniquement pendant cette consultation.', 'elysea-core' ) . '</p>';
		}
	}

	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	$privacy = $privacy && function_exists( 'pll_get_post' ) ? (int) ( pll_get_post( $privacy ) ?: $privacy ) : $privacy;
	$html   .= '<div class="field field--check' . ( isset( $errors['accord'] ) ? ' field--error' : '' ) . '"><input type="checkbox" id="f-accord" name="accord" value="1" required aria-describedby="e-accord"><label for="f-accord">' . esc_html( $agree ) . '</label>';
	$html   .= $privacy ? ' <a href="' . esc_url( get_permalink( $privacy ) ) . '">' . esc_html( get_the_title( $privacy ) ) . '</a>' : '';
	$html   .= '<p class="field__error" id="e-accord">' . esc_html( $errors['accord'] ?? '' ) . '</p></div>';
	$html   .= '<div class="form__trap" aria-hidden="true"><label>Site web<input type="text" name="site_web" tabindex="-1" autocomplete="off"></label></div>';
	$html   .= '<input type="hidden" name="elysea_form" value="' . esc_attr( $type ) . '"><input type="hidden" name="elysea_time" value="' . time() . '">' . wp_nonce_field( 'elysea_form_' . $type, 'elysea_nonce', false, false );
	return $html . '<button type="submit" class="button">' . esc_html( $submit ) . '</button></form>';
}

/** Invitation à être prévenu, à la place des formulaires indisponibles avant l'ouverture. */
function elysea_opening_form(): string {
	return '<h2>' . esc_html( elysea_opening_text() ) . '</h2>' . elysea_form( 'ouverture' );
}

function elysea_block_bon( array $a ): string {
	if ( elysea_preopening() && elysea_opt( 'vouchers' ) ) {
		return elysea_wrap( 'booking', '<p>' . esc_html__( 'Les bons cadeaux seront disponibles à l’ouverture du centre.', 'elysea-core' ) . '</p>' . elysea_opening_form(), $a );
	}
	return elysea_vouchers_open() ? elysea_wrap( 'booking', elysea_form( 'bon' ), $a ) : elysea_wrap( 'booking', '<p>' . esc_html__( 'Les bons cadeaux ne sont pas disponibles pour le moment.', 'elysea-core' ) . '</p>', $a );
}

function elysea_block_rdv( array $a ): string {
	if ( elysea_preopening() ) {
		return elysea_wrap( 'booking', elysea_opening_form(), $a );
	}
	$mode = elysea_opt( 'booking_mode' );
	if ( 'external' === $mode && elysea_opt( 'booking_url' ) ) {
		return elysea_wrap( 'booking', '<p><a class="button" href="' . esc_url( elysea_opt( 'booking_url' ) ) . '" data-track="booking_click">' . esc_html__( 'Prendre rendez-vous', 'elysea-core' ) . '</a></p>', $a );
	}
	if ( 'shortcode' === $mode && elysea_opt( 'booking_shortcode' ) ) {
		return elysea_wrap( 'booking', do_shortcode( elysea_opt( 'booking_shortcode' ) ), $a );
	}
	return elysea_wrap( 'booking', elysea_form( 'rdv' ), $a );
}

function elysea_block_contact( array $a ): string {
	return elysea_wrap( 'booking', elysea_form( 'contact' ), $a );
}

// Pages à formulaire : jamais en cache, sinon le jeton de sécurité expire.
add_action(
	'template_redirect',
	static function () {
		if ( is_singular() && array_filter( array( 'rdv', 'contact', 'bon' ), static fn( $block ) => has_block( 'elysea/' . $block ) ) ) {
			nocache_headers();
			if ( ! defined( 'DONOTCACHEPAGE' ) ) {
				define( 'DONOTCACHEPAGE', true );
			}
		}
	},
	5
);
