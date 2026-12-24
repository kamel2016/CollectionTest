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
	$hours = (array) elysea_opt( 'hours' );
	return $day > $today && $day <= $today->modify( '+6 months' ) && ! empty( $hours[ (int) $day->format( 'N' ) ] );
}

add_action(
	'template_redirect',
	static function () {
		$type = sanitize_key( $_POST['elysea_form'] ?? '' );
		if ( ! in_array( $type, array( 'rdv', 'contact' ), true ) ) {
			return;
		}
		$post   = wp_unslash( $_POST );
		$text   = static fn( $key ) => is_string( $post[ $key ] ?? null ) ? sanitize_text_field( $post[ $key ] ) : '';
		$values = array(
			'nom'       => mb_substr( $text( 'nom' ), 0, 100 ),
			'courriel'  => sanitize_email( $text( 'courriel' ) ),
			'telephone' => mb_substr( $text( 'telephone' ), 0, 30 ),
			'soin'      => absint( $post['soin'] ?? 0 ),
			'date'      => $text( 'date' ),
			'moment'    => sanitize_key( $text( 'moment' ) ),
			'message'   => is_string( $post['message'] ?? null ) ? mb_substr( sanitize_textarea_field( $post['message'] ), 0, 2000 ) : '',
		);
		$errors = array();

		if ( ! wp_verify_nonce( $text( 'elysea_nonce' ), 'elysea_form_' . $type ) ) {
			$errors['form'] = __( 'Le formulaire a expiré. Vérifiez vos informations, puis envoyez-le à nouveau.', 'elysea-core' );
		}
		if ( mb_strlen( $values['nom'] ) < 2 ) {
			$errors['nom'] = __( 'Indiquez votre nom.', 'elysea-core' );
		}
		if ( ! is_email( $values['courriel'] ) ) {
			$errors['courriel'] = __( 'Indiquez une adresse e-mail valide, par exemple nom@domaine.be.', 'elysea-core' );
		}
		if ( ( 'rdv' === $type || $values['telephone'] ) && ! preg_match( '/^\+?[\d\s().\/-]{8,}$/', $values['telephone'] ) ) {
			$errors['telephone'] = __( 'Indiquez un numéro de téléphone valide.', 'elysea-core' );
		}
		if ( 'rdv' === $type ) {
			$service = $values['soin'] ? get_post( $values['soin'] ) : null;
			if ( ! $service || 'prestations' !== $service->post_type || 'publish' !== $service->post_status ) {
				$errors['soin'] = __( 'Choisissez une prestation.', 'elysea-core' );
			} elseif ( elysea_is_medical( $service->ID ) ) {
				// Aucun texte libre pour un acte médical : pas de donnée de santé dans ce formulaire.
				$values['message'] = '';
			}
			if ( ! elysea_valid_date( $values['date'] ) ) {
				$errors['date'] = __( 'Choisissez un jour d’ouverture, à partir de demain.', 'elysea-core' );
			}
			if ( ! isset( elysea_moments()[ $values['moment'] ] ) ) {
				$errors['moment'] = __( 'Choisissez un moment de la journée.', 'elysea-core' );
			}
		} elseif ( mb_strlen( $values['message'] ) < 10 ) {
			$errors['message'] = __( 'Écrivez votre message (10 caractères minimum).', 'elysea-core' );
		}
		if ( empty( $post['accord'] ) ) {
			$errors['accord'] = __( 'Votre accord est nécessaire pour traiter votre demande.', 'elysea-core' );
		}

		// Robots : champ piège rempli ou envoi en moins de trois secondes.
		$started = absint( $post['elysea_time'] ?? 0 );
		$is_bot  = ! empty( $post['site_web'] ) || time() - $started < 3;
		$key     = 'elysea_rate_' . substr( wp_hash( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) ) ), 0, 20 );
		$sent    = (int) get_transient( $key );
		if ( ! $errors && ( $is_bot || $sent >= 6 ) ) {
			$errors['form'] = __( 'L’envoi n’a pas abouti. Patientez un instant, puis réessayez.', 'elysea-core' );
		}

		if ( ! $errors ) {
			set_transient( $key, $sent + 1, HOUR_IN_SECONDS );
			if ( elysea_store_request( $type, $values ) ) {
				wp_safe_redirect( add_query_arg( 'envoye', $type, get_permalink() ) . '#demande', 303 );
				exit;
			}
			$errors['form'] = __( 'Votre demande n’a pas pu être enregistrée. Réessayez dans quelques minutes.', 'elysea-core' );
		}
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

function elysea_form( string $type ): string {
	if ( ( $_GET['envoye'] ?? '' ) === $type ) { // phpcs:ignore WordPress.Security.NonceVerification
		return '<div class="form-done" id="demande" role="status" data-track-view="' . ( 'rdv' === $type ? 'booking_request' : 'contact_sent' ) . '"><h2>' . esc_html__( 'Merci, nous avons bien reçu votre demande.', 'elysea-core' ) . '</h2><p>' . esc_html( 'rdv' === $type ? __( 'Votre rendez-vous sera ferme dès que nous vous aurons confirmé l’horaire par e-mail ou par téléphone.', 'elysea-core' ) : __( 'Nous vous répondrons à l’adresse indiquée.', 'elysea-core' ) ) . '</p></div>';
	}

	$state  = elysea_form_state();
	$state  = $state['type'] === $type ? $state : array( 'errors' => array(), 'values' => array() );
	$errors = $state['errors'];
	$html   = '<form class="form" id="demande" method="post" action="#demande" novalidate data-form="' . esc_attr( $type ) . '">';
	if ( $errors ) {
		$html .= '<p class="form__alert" role="alert" tabindex="-1">' . esc_html( $errors['form'] ?? __( 'Certaines informations sont à corriger. Elles sont signalées ci-dessous.', 'elysea-core' ) ) . '</p>';
	}

	if ( 'rdv' === $type ) {
		$selected = (int) ( $state['values']['soin'] ?? absint( $_GET['soin'] ?? 0 ) ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( $selected && function_exists( 'pll_get_post' ) ) {
			$selected = (int) ( pll_get_post( $selected ) ?: $selected );
		}
		$control = '<select id="f-soin" name="soin" required aria-describedby="e-soin"' . ( isset( $errors['soin'] ) ? ' aria-invalid="true"' : '' ) . '><option value="">' . esc_html__( 'Choisir une prestation', 'elysea-core' ) . '</option>';
		foreach ( elysea_services() as $service ) {
			$control .= sprintf( '<option value="%d"%s%s>%s</option>', $service->ID, selected( $selected, $service->ID, false ), elysea_is_medical( $service->ID ) ? ' data-medical' : '', esc_html( get_the_title( $service ) ) );
		}
		$html .= elysea_field( 'soin', __( 'Prestation souhaitée', 'elysea-core' ), $control . '</select>', $errors );

		$tomorrow = wp_date( 'Y-m-d', time() + DAY_IN_SECONDS );
		$limit    = wp_date( 'Y-m-d', strtotime( '+6 months' ) );
		$closed   = array_keys( array_filter( (array) elysea_opt( 'hours' ), static fn( $slot ) => ! $slot ) );
		$html    .= '<div class="form__pair">' . elysea_field( 'date', __( 'Jour souhaité', 'elysea-core' ), elysea_input( 'date', 'date', $state, 'required min="' . $tomorrow . '" max="' . $limit . '" data-closed="' . esc_attr( implode( ',', $closed ) ) . '"' ), $errors );
		$control  = '<select id="f-moment" name="moment" required aria-describedby="e-moment"' . ( isset( $errors['moment'] ) ? ' aria-invalid="true"' : '' ) . '><option value="">' . esc_html__( 'Choisir', 'elysea-core' ) . '</option>';
		foreach ( elysea_moments() as $key => $label ) {
			$control .= '<option value="' . esc_attr( $key ) . '"' . selected( $state['values']['moment'] ?? '', $key, false ) . '>' . esc_html( $label ) . '</option>';
		}
		$html .= elysea_field( 'moment', __( 'Moment de la journée', 'elysea-core' ), $control . '</select>', $errors ) . '</div>';
	}

	$html .= elysea_field( 'nom', __( 'Nom et prénom', 'elysea-core' ), elysea_input( 'nom', 'text', $state, 'required autocomplete="name"' ), $errors );
	$html .= '<div class="form__pair">' . elysea_field( 'courriel', __( 'E-mail', 'elysea-core' ), elysea_input( 'courriel', 'email', $state, 'required autocomplete="email"' ), $errors );
	$html .= elysea_field( 'telephone', 'rdv' === $type ? __( 'Téléphone', 'elysea-core' ) : __( 'Téléphone (facultatif)', 'elysea-core' ), elysea_input( 'telephone', 'tel', $state, 'autocomplete="tel"' . ( 'rdv' === $type ? ' required' : '' ) ), $errors ) . '</div>';
	$html .= '<div data-free-text>' . elysea_field(
		'message',
		'rdv' === $type ? __( 'Précisions (facultatif)', 'elysea-core' ) : __( 'Message', 'elysea-core' ),
		'<textarea id="f-message" name="message" rows="4" maxlength="2000" aria-describedby="h-message e-message"' . ( 'contact' === $type ? ' required' : '' ) . '>' . esc_textarea( $state['values']['message'] ?? '' ) . '</textarea>',
		$errors,
		__( 'N’indiquez aucune information de santé ici : nous en parlerons de vive voix.', 'elysea-core' )
	) . '</div>';
	$html .= '<p class="note" data-medical-text hidden>' . esc_html__( 'Cette demande concerne une consultation avec un médecin. Votre situation de santé sera abordée uniquement pendant cette consultation.', 'elysea-core' ) . '</p>';

	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	$privacy = $privacy && function_exists( 'pll_get_post' ) ? (int) ( pll_get_post( $privacy ) ?: $privacy ) : $privacy;
	$html   .= '<div class="field field--check' . ( isset( $errors['accord'] ) ? ' field--error' : '' ) . '"><input type="checkbox" id="f-accord" name="accord" value="1" required aria-describedby="e-accord"><label for="f-accord">' . esc_html__( 'J’accepte que ces informations servent à traiter ma demande.', 'elysea-core' ) . '</label>';
	$html   .= $privacy ? ' <a href="' . esc_url( get_permalink( $privacy ) ) . '">' . esc_html( get_the_title( $privacy ) ) . '</a>' : '';
	$html   .= '<p class="field__error" id="e-accord">' . esc_html( $errors['accord'] ?? '' ) . '</p></div>';
	$html   .= '<div class="form__trap" aria-hidden="true"><label>Site web<input type="text" name="site_web" tabindex="-1" autocomplete="off"></label></div>';
	$html   .= '<input type="hidden" name="elysea_form" value="' . esc_attr( $type ) . '"><input type="hidden" name="elysea_time" value="' . time() . '">' . wp_nonce_field( 'elysea_form_' . $type, 'elysea_nonce', false, false );
	return $html . '<button type="submit" class="button">' . esc_html( 'rdv' === $type ? __( 'Envoyer ma demande', 'elysea-core' ) : __( 'Envoyer le message', 'elysea-core' ) ) . '</button></form>';
}

function elysea_block_rdv( array $a ): string {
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
		if ( is_singular() && ( has_block( 'elysea/rdv' ) || has_block( 'elysea/contact' ) ) ) {
			nocache_headers();
			if ( ! defined( 'DONOTCACHEPAGE' ) ) {
				define( 'DONOTCACHEPAGE', true );
			}
		}
	},
	5
);
