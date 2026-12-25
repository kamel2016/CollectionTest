<?php
/**
 * Réglages du centre (Réglages › Centre esthétique).
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

/** Champs, groupés par section : clé => [libellé, type, défaut, aide]. */
function elysea_settings_fields(): array {
	return array(
		'Ouverture du centre'          => array(
			'preopening'   => array( 'Ouverture prochaine', 'checkbox', 1, 'Coché : le site annonce l’ouverture, ne prend ni rendez-vous ni bon cadeau, et propose aux visiteurs d’être prévenus par e-mail. À décocher le jour de l’ouverture.' ),
			'opening_date' => array( 'Date d’ouverture prévue', 'date', '', 'Facultatif. Seuls le mois et l’année sont affichés.' ),
		),
		'Identité et coordonnées'      => array(
			'name'     => array( 'Nom du centre', 'text', "L'Écrin des Ardennes", '' ),
			'street'   => array( 'Rue et numéro', 'text', '', 'Laissé vide : aucune adresse n’est affichée, seulement la ville.' ),
			'postcode' => array( 'Code postal', 'text', '6600', '' ),
			'city'     => array( 'Ville', 'text', 'Bastogne', 'Utilisée dans le pied de page, le contact et les données structurées. Les textes éditoriaux qui citent la ville se modifient dans chaque page.' ),
			'country'  => array( 'Code pays', 'text', 'BE', 'Deux lettres : BE, FR, LU…' ),
			'phone'    => array( 'Téléphone', 'text', '', 'Format international, par exemple +32 61 00 00 00. Vide : boutons d’appel masqués.' ),
			'email'    => array( 'E-mail public', 'email', '', '' ),
			'lat'      => array( 'Latitude', 'text', '', '' ),
			'lng'      => array( 'Longitude', 'text', '', '' ),
			'map_url'  => array( 'URL d’intégration de la carte', 'url', '', 'Adresse « embed » Google Maps ou OpenStreetMap. La carte ne se charge qu’après un clic du visiteur.' ),
			'whatsapp' => array( 'Numéro WhatsApp', 'text', '', 'Vide : bouton masqué.' ),
		),
		'Horaires'                     => array(
			'hours' => array( 'Ouverture', 'hours', array( 1 => '', 2 => '09:00-19:00', 3 => '09:00-19:00', 4 => '09:00-19:00', 5 => '09:00-19:00', 6 => '09:00-19:00', 7 => '09:00-19:00' ), 'Format 09:00-19:00. Vide : fermé.' ),
		),
		'Accès et accessibilité'       => array(
			'access_fr' => array( 'Venir au centre (français)', 'textarea', '', 'Une information par ligne : parking, bus, nombre de marches, cabine accessible en fauteuil, toilettes adaptées… Vide : rien n’est affiché.' ),
			'access_en' => array( 'Venir au centre (anglais)', 'textarea', '', '' ),
			'access_nl' => array( 'Venir au centre (néerlandais)', 'textarea', '', '' ),
		),
		'Rendez-vous'                  => array(
			'booking_mode'      => array( 'Système', 'select', 'request', '', array( 'request' => 'Demande de rendez-vous (intégré)', 'shortcode' => 'Extension, par shortcode (Amelia…)', 'external' => 'Lien externe (Planity, Treatwell…)' ) ),
			'booking_shortcode' => array( 'Shortcode', 'text', '', 'Par exemple [ameliastepbooking]' ),
			'booking_url'       => array( 'Lien externe', 'url', '', '' ),
			'slots'             => array( 'Proposer des heures précises', 'checkbox', 1, 'Le visiteur choisit parmi les heures libres. Décoché : il indique seulement matin, après-midi ou fin de journée.' ),
			'capacity'          => array( 'Professionnels disponibles en même temps', 'number', 1, 'Nombre de soins que l’équipe peut assurer au même moment, toutes prestations confondues.' ),
			'buffer'            => array( 'Battement entre deux rendez-vous (minutes)', 'number', 15, 'Temps de rangement et de préparation, ajouté après chaque rendez-vous.' ),
			'closures'          => array( 'Fermetures exceptionnelles', 'textarea', '', 'Une par ligne : 2027-12-25, ou une période 2027-08-01 2027-08-15.' ),
			'reminder'          => array( 'Rappel par e-mail la veille', 'checkbox', 1, 'Envoyé au client pour chaque rendez-vous confirmé.' ),
			'notify'            => array( 'Recevoir les demandes à', 'email', '', 'Vide : adresse de l’administrateur du site.' ),
			'retention'         => array( 'Conservation des demandes (mois)', 'number', 12, 'Les demandes plus anciennes sont supprimées chaque jour. 0 : jamais.' ),
			'page_booking'      => array( 'Page de réservation', 'page', 0, 'Version française ; les traductions sont retrouvées par Polylang.' ),
			'page_contact'      => array( 'Page de contact', 'page', 0, '' ),
			'page_prices'       => array( 'Page des tarifs', 'page', 0, '' ),
			'page_services'     => array( 'Page des prestations', 'page', 0, '' ),
			'page_guide'        => array( 'Page « Quel soin pour moi ? »', 'page', 0, '' ),
		),
		'Bons cadeaux'                 => array(
			'vouchers'       => array( 'Accepter les demandes de bons cadeaux', 'checkbox', 1, 'Aucun paiement en ligne : vous encaissez à votre façon, puis vous émettez le bon depuis la demande.' ),
			'voucher_months' => array( 'Durée de validité (mois)', 'number', 12, '' ),
			'page_vouchers'  => array( 'Page des bons cadeaux', 'page', 0, '' ),
		),
		'Tarifs'                       => array(
			'stock_photos' => array( 'Photos d’illustration', 'checkbox', 1, 'Affiche en bas de page que les photos ne montrent pas le centre. À décocher quand toutes les photos seront les vôtres.' ),
			'prices_final' => array( 'Tarifs validés', 'checkbox', 0, 'Décoché : la mention « tarifs indicatifs » s’affiche et les prix ne sont pas transmis aux moteurs de recherche.' ),
		),
		'Réseaux sociaux'              => array(
			'instagram' => array( 'Instagram', 'url', '', '' ),
			'facebook'  => array( 'Facebook', 'url', '', '' ),
			'tiktok'    => array( 'TikTok', 'url', '', '' ),
			'google'    => array( 'Fiche Google Business Profile', 'url', '', '' ),
		),
		'Informations légales'         => array(
			'company' => array( 'Dénomination sociale et forme juridique', 'text', '', '' ),
			'bce'     => array( 'Numéro d’entreprise (BCE)', 'text', '', '' ),
			'vat'     => array( 'Numéro de TVA', 'text', '', '' ),
			'host'    => array( 'Hébergeur (nom et adresse)', 'text', '', '' ),
		),
		'Référencement et mesure'      => array(
			'gsc'         => array( 'Code Google Search Console', 'text', '', 'Contenu de la balise google-site-verification.' ),
			'bing'        => array( 'Code Bing Webmaster Tools', 'text', '', 'Contenu de la balise msvalidate.01.' ),
			'ga4'         => array( 'Identifiant Google Analytics 4', 'text', '', 'G-XXXXXXX. Chargé uniquement après consentement.' ),
			'matomo_url'  => array( 'URL Matomo', 'url', '', 'Chargé uniquement après consentement.' ),
			'matomo_id'   => array( 'Identifiant de site Matomo', 'text', '', '' ),
			'ai_search'   => array( 'Autoriser les robots de recherche IA', 'checkbox', 1, 'OAI-SearchBot, ChatGPT-User, PerplexityBot, Claude-SearchBot, Claude-User.' ),
			'ai_training' => array( 'Autoriser les robots d’entraînement IA', 'checkbox', 0, 'GPTBot, ClaudeBot, Google-Extended, Applebot-Extended, CCBot.' ),
			'llms'        => array( 'Publier /llms.txt', 'checkbox', 1, 'Expérimental, sans garantie de prise en compte.' ),
		),
	);
}

/** Réglage du centre, avec sa valeur par défaut. */
function elysea_opt( string $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array();
		foreach ( elysea_settings_fields() as $fields ) {
			foreach ( $fields as $name => $field ) {
				$defaults[ $name ] = $field[2];
			}
		}
	}
	$saved = get_option( 'elysea_settings', array() );
	return $saved[ $key ] ?? $defaults[ $key ] ?? '';
}

function elysea_sanitize_settings( $input ): array {
	$input = is_array( $input ) ? $input : array();
	$clean = array();
	foreach ( elysea_settings_fields() as $fields ) {
		foreach ( $fields as $name => $field ) {
			$value = $input[ $name ] ?? '';
			switch ( $field[1] ) {
				case 'checkbox':
					$clean[ $name ] = empty( $value ) ? 0 : 1;
					break;
				case 'number':
				case 'page':
					$clean[ $name ] = absint( $value );
					break;
				case 'email':
					$clean[ $name ] = sanitize_email( $value );
					break;
				case 'url':
					$clean[ $name ] = esc_url_raw( trim( (string) $value ), array( 'https', 'http' ) );
					break;
				case 'select':
					$clean[ $name ] = isset( $field[4][ $value ] ) ? $value : $field[2];
					break;
				case 'hours':
					for ( $day = 1; $day <= 7; $day++ ) {
						$slot                   = preg_replace( '/\s+/', '', (string) ( $value[ $day ] ?? '' ) );
						$clean[ $name ][ $day ] = preg_match( '/^([01]\d|2[0-3]):[0-5]\d-([01]\d|2[0-3]):[0-5]\d$/', $slot ) ? $slot : '';
					}
					break;
				case 'textarea':
					$clean[ $name ] = sanitize_textarea_field( $value );
					break;
				case 'date':
					$clean[ $name ] = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $value ) ? $value : '';
					break;
				default:
					$clean[ $name ] = sanitize_text_field( $value );
			}
		}
	}
	return $clean;
}

add_action(
	'admin_init',
	static function () {
		register_setting( 'elysea', 'elysea_settings', array( 'sanitize_callback' => 'elysea_sanitize_settings' ) );
	}
);

add_action(
	'admin_menu',
	static function () {
		add_options_page( 'Centre esthétique', 'Centre esthétique', 'manage_options', 'elysea', 'elysea_settings_page' );
	}
);

function elysea_settings_page(): void {
	$days = array( 1 => 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche' );
	echo '<div class="wrap"><h1>Centre esthétique</h1><form method="post" action="options.php">';
	settings_fields( 'elysea' );
	foreach ( elysea_settings_fields() as $section => $fields ) {
		echo '<h2>' . esc_html( $section ) . '</h2><table class="form-table" role="presentation">';
		foreach ( $fields as $name => $field ) {
			$value = elysea_opt( $name );
			$id    = 'elysea-' . $name;
			$attr  = 'elysea_settings[' . $name . ']';
			echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field[0] ) . '</label></th><td>';
			switch ( $field[1] ) {
				case 'checkbox':
					printf( '<input type="checkbox" id="%s" name="%s" value="1" %s>', esc_attr( $id ), esc_attr( $attr ), checked( $value, 1, false ) );
					break;
				case 'select':
					printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $attr ) );
					foreach ( $field[4] as $key => $label ) {
						printf( '<option value="%s" %s>%s</option>', esc_attr( $key ), selected( $value, $key, false ), esc_html( $label ) );
					}
					echo '</select>';
					break;
				case 'page':
					wp_dropdown_pages(
						array(
							'name'             => esc_attr( $attr ),
							'id'               => esc_attr( $id ),
							'selected'         => (int) $value,
							'show_option_none' => '—',
							'option_none_value' => 0,
						)
					);
					break;
				case 'hours':
					foreach ( $days as $day => $label ) {
						printf( '<p><label style="display:inline-block;width:6rem" for="%1$s-%2$d">%3$s</label><input type="text" id="%1$s-%2$d" name="%4$s[%2$d]" value="%5$s" placeholder="Fermé"></p>', esc_attr( $id ), (int) $day, esc_html( $label ), esc_attr( $attr ), esc_attr( $value[ $day ] ?? '' ) );
					}
					break;
				case 'textarea':
					printf( '<textarea class="large-text" rows="4" id="%s" name="%s">%s</textarea>', esc_attr( $id ), esc_attr( $attr ), esc_textarea( (string) $value ) );
					break;
				default:
					printf( '<input class="regular-text" type="%s" id="%s" name="%s" value="%s">', esc_attr( $field[1] ), esc_attr( $id ), esc_attr( $attr ), esc_attr( (string) $value ) );
			}
			if ( $field[3] ) {
				echo '<p class="description">' . esc_html( $field[3] ) . '</p>';
			}
			echo '</td></tr>';
		}
		echo '</table>';
	}
	submit_button();
	echo '</form>';
	do_action( 'elysea_settings_after' );
	echo '</div>';
}
