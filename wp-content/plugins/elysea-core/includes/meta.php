<?php
/**
 * Champs métier et leurs écrans d'édition.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

/** Champs par type de contenu : clé => [libellé, type, aide]. */
function elysea_meta_fields( string $post_type ): array {
	$seo = array(
		'seo_title' => array( 'Titre pour les moteurs de recherche', 'text', '60 caractères environ. Vide : titre de la page.' ),
		'seo_desc'  => array( 'Description pour les moteurs de recherche', 'textarea', '155 caractères environ. Vide : extrait.' ),
	);
	switch ( $post_type ) {
		case 'prestations':
			return array(
				'medical'      => array( 'Acte médical, ou soin qui traverse la peau', 'checkbox', 'Affiche un parcours sobre : ni tarif, ni mise en avant, ni bouton promotionnel (loi belge du 23 mai 2013, art. 20/1).' ),
				'validated'    => array( 'Contenu validé par le professionnel compétent', 'checkbox', 'Obligatoire pour publier un acte médical : sinon la page est remise en brouillon.' ),
				'featured'     => array( 'Mettre en avant dans les soins signature', 'checkbox', '' ),
				'practitioner' => array( 'Réalisé par', 'text', 'Par exemple : Esthéticienne' ),
				'tarifs'       => array( 'Formules, durées et tarifs', 'tarifs', 'Durées et prix sont recopiés dans les autres langues lorsque le nombre de lignes est identique. Prix vide : « Sur demande ».' ),
				'sensation'    => array( 'En bref : sensation pendant le soin', 'text', 'Quelques mots. Par exemple : Frais, légère aspiration' ),
				'suites'       => array( 'En bref : après le soin', 'text', 'Par exemple : Reprise immédiate' ),
				'seances'      => array( 'En bref : nombre de séances', 'text', 'Par exemple : 6 à 8, toutes les 4 à 8 semaines' ),
				'parallel'     => array( 'Rendez-vous possibles en même temps pour ce soin', 'number', 'Vide : 1. Par exemple 2 si vous avez deux cabines de massage.' ),
				'autonome'     => array( 'Le client est autonome (aucun professionnel mobilisé)', 'checkbox', 'Par exemple pour l’accès au spa.' ),
				'guide'        => array( 'Mots-clés pour « Quel soin pour moi ? »', 'text', 'Parmi : eclat, grain, poils, detente, vite, dure, moment. Vide : soin jamais proposé.' ),
				'infos'        => array( 'Informations pratiques', 'lines', 'Une information par ligne.' ),
				'precautions'  => array( 'Précautions avant et après', 'lines', 'Une par ligne.' ),
				'contre'       => array( 'Contre-indications', 'lines', 'Une par ligne. À faire valider avant publication.' ),
				'faq'          => array( 'Questions fréquentes', 'faq', '' ),
				'gallery'      => array( 'Galerie', 'gallery', '' ),
				'booking_url'  => array( 'Lien de réservation spécifique', 'url', 'Vide : réservation générale du centre.' ),
				'reviewer'     => array( 'Contenu relu par', 'text', 'Nom et titre réels uniquement.' ),
			) + $seo;
		case 'post':
			return array(
				'reviewer' => array( 'Contenu relu par', 'text', 'Nom et titre réels uniquement.' ),
				'sources'  => array( 'Sources', 'lines', 'Une par ligne : intitulé | https://adresse' ),
			) + $seo;
		case 'page':
			return $seo;
		case 'avis':
			return array(
				'consent' => array( 'Avis authentique, publication autorisée par son auteur', 'checkbox', 'Sans cette confirmation, l’avis n’est jamais affiché.' ),
				'source'  => array( 'Origine', 'text', 'Par exemple : Livre d’or, Google' ),
			);
		case 'praticiens':
			return array(
				'role'           => array( 'Fonction', 'text', '' ),
				'qualifications' => array( 'Diplômes et formations', 'lines', 'Un par ligne, vérifiables.' ),
				'registration'   => array( 'Numéro INAMI ou d’agrément', 'text', '' ),
			);
	}
	return array();
}

function elysea_meta( int $post_id, string $key ) {
	return get_post_meta( $post_id, '_elysea_' . $key, true );
}

/** Champ multiligne sous forme de liste. */
function elysea_lines( int $post_id, string $key ): array {
	return array_values( array_filter( array_map( 'trim', explode( "\n", (string) elysea_meta( $post_id, $key ) ) ) ) );
}

add_action(
	'add_meta_boxes',
	static function ( $post_type ) {
		if ( elysea_meta_fields( $post_type ) ) {
			$title = in_array( $post_type, array( 'page', 'post' ), true ) ? 'Référencement et fiabilité' : 'Informations';
			add_meta_box( 'elysea-meta', $title, 'elysea_meta_box', $post_type, 'normal', 'high' );
		}
	}
);

add_action(
	'admin_enqueue_scripts',
	static function () {
		$screen = get_current_screen();
		if ( $screen && 'post' === $screen->base && elysea_meta_fields( $screen->post_type ) ) {
			wp_enqueue_media();
			wp_enqueue_style( 'elysea-admin', ELYSEA_URL . 'assets/admin.css', array(), ELYSEA_VERSION );
			wp_enqueue_script( 'elysea-admin', ELYSEA_URL . 'assets/admin.js', array(), ELYSEA_VERSION, true );
		}
	}
);

function elysea_meta_row( string $type, string $name, array $row ): void {
	echo '<div class="elysea-row">';
	if ( 'faq' === $type ) {
		printf( '<input type="text" name="%s[q][]" value="%s" aria-label="Question" placeholder="Question">', esc_attr( $name ), esc_attr( $row['q'] ?? '' ) );
		printf( '<textarea name="%s[a][]" rows="2" aria-label="Réponse" placeholder="Réponse">%s</textarea>', esc_attr( $name ), esc_textarea( $row['a'] ?? '' ) );
	} else {
		printf( '<input type="text" name="%s[label][]" value="%s" aria-label="Formule" placeholder="Formule">', esc_attr( $name ), esc_attr( $row['label'] ?? '' ) );
		printf( '<input type="number" min="0" name="%s[min][]" value="%s" aria-label="Durée en minutes" placeholder="Minutes">', esc_attr( $name ), esc_attr( $row['min'] ?? '' ) );
		printf( '<input type="number" min="0" step="0.01" name="%s[price][]" value="%s" aria-label="Prix en euros" placeholder="Prix €">', esc_attr( $name ), esc_attr( $row['price'] ?? '' ) );
	}
	echo '<button type="button" class="button-link-delete" data-remove>Retirer</button></div>';
}

function elysea_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'elysea_meta', 'elysea_meta_nonce' );
	foreach ( elysea_meta_fields( $post->post_type ) as $key => $field ) {
		$value = elysea_meta( $post->ID, $key );
		$name  = 'elysea[' . $key . ']';
		$id    = 'elysea-' . $key;
		echo '<div class="elysea-field">';
		if ( 'checkbox' === $field[1] ) {
			printf( '<label><input type="checkbox" name="%s" value="1" %s> <strong>%s</strong></label>', esc_attr( $name ), checked( $value, 1, false ), esc_html( $field[0] ) );
		} else {
			printf( '<label for="%s"><strong>%s</strong></label>', esc_attr( $id ), esc_html( $field[0] ) );
		}
		switch ( $field[1] ) {
			case 'checkbox':
				break;
			case 'textarea':
			case 'lines':
				printf( '<textarea id="%s" name="%s" rows="%d">%s</textarea>', esc_attr( $id ), esc_attr( $name ), 'lines' === $field[1] ? 5 : 2, esc_textarea( (string) $value ) );
				break;
			case 'tarifs':
			case 'faq':
				printf( '<div id="%s" class="elysea-rows elysea-rows--%s">', esc_attr( $id ), esc_attr( $field[1] ) );
				foreach ( is_array( $value ) ? $value : array() as $row ) {
					elysea_meta_row( $field[1], $name, $row );
				}
				echo '<template>';
				elysea_meta_row( $field[1], $name, array() );
				echo '</template></div><button type="button" class="button" data-add="' . esc_attr( $id ) . '">Ajouter une ligne</button>';
				break;
			case 'gallery':
				printf( '<input type="hidden" id="%s" name="%s" value="%s"><div class="elysea-gallery">', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ) );
				foreach ( wp_parse_id_list( $value ) as $image_id ) {
					echo wp_get_attachment_image( $image_id, 'thumbnail' );
				}
				echo '</div><button type="button" class="button" data-gallery="' . esc_attr( $id ) . '">Choisir les images</button>';
				break;
			default:
				printf( '<input type="%s" id="%s" name="%s" value="%s">', esc_attr( $field[1] ), esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ) );
		}
		if ( $field[2] ) {
			echo '<p class="description">' . esc_html( $field[2] ) . '</p>';
		}
		echo '</div>';
	}
}

/** Nettoie une valeur selon son type de champ. */
function elysea_sanitize_meta( string $type, $value ) {
	switch ( $type ) {
		case 'number':
			return $value ? absint( $value ) : '';
		case 'checkbox':
			return empty( $value ) ? '' : 1;
		case 'url':
			return esc_url_raw( (string) $value, array( 'https', 'http' ) );
		case 'textarea':
		case 'lines':
			return sanitize_textarea_field( (string) $value );
		case 'gallery':
			return implode( ',', wp_parse_id_list( $value ) );
		case 'faq':
		case 'tarifs':
			$rows  = array();
			$first = 'faq' === $type ? 'q' : 'label';
			foreach ( (array) ( $value[ $first ] ?? array() ) as $i => $text ) {
				$text = sanitize_text_field( $text );
				if ( '' === $text ) {
					continue;
				}
				if ( 'faq' === $type ) {
					$rows[] = array(
						'q' => $text,
						'a' => sanitize_textarea_field( $value['a'][ $i ] ?? '' ),
					);
				} else {
					$price  = str_replace( ',', '.', (string) ( $value['price'][ $i ] ?? '' ) );
					$rows[] = array(
						'label' => $text,
						'min'   => absint( $value['min'][ $i ] ?? 0 ),
						'price' => is_numeric( $price ) ? (float) $price : '',
					);
				}
			}
			return $rows;
	}
	return sanitize_text_field( (string) $value );
}

add_action(
	'save_post',
	static function ( $post_id, $post ) {
		$fields = elysea_meta_fields( $post->post_type );
		if ( ! $fields || wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
			return;
		}
		$nonce = sanitize_key( $_POST['elysea_meta_nonce'] ?? '' );
		if ( ! wp_verify_nonce( $nonce, 'elysea_meta' ) || ! current_user_can( 'edit_post', $post_id ) || (int) ( $_POST['post_ID'] ?? 0 ) !== $post_id ) {
			return;
		}
		// Chaque champ est nettoyé selon son type ci-dessous.
		$input = wp_unslash( $_POST['elysea'] ?? array() ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( $fields as $key => $field ) {
			update_post_meta( $post_id, '_elysea_' . $key, wp_slash( elysea_sanitize_meta( $field[1], $input[ $key ] ?? '' ) ) );
		}
		if ( 'prestations' === $post->post_type ) {
			elysea_sync_prices( $post_id );
		}
	},
	10,
	2
);

/** Recopie durées, prix et statuts dans les traductions. */
function elysea_sync_prices( int $post_id ): void {
	if ( ! function_exists( 'pll_get_post_translations' ) ) {
		return;
	}
	$rows = elysea_meta( $post_id, 'tarifs' );
	foreach ( pll_get_post_translations( $post_id ) as $other_id ) {
		if ( (int) $other_id === $post_id ) {
			continue;
		}
		foreach ( array( 'medical', 'featured', 'gallery', 'parallel', 'autonome', 'guide' ) as $key ) {
			update_post_meta( $other_id, '_elysea_' . $key, elysea_meta( $post_id, $key ) );
		}
		$other = elysea_meta( $other_id, 'tarifs' );
		if ( is_array( $rows ) && is_array( $other ) && count( $rows ) === count( $other ) ) {
			foreach ( $other as $i => $row ) {
				$other[ $i ]['min']   = $rows[ $i ]['min'];
				$other[ $i ]['price'] = $rows[ $i ]['price'];
			}
			update_post_meta( $other_id, '_elysea_tarifs', wp_slash( $other ) );
		}
	}
}

/**
 * Un acte médical non validé ne peut pas rester publié.
 * L'éditeur enregistre d'abord par REST puis envoie les champs : le contrôle a lieu à ce second passage.
 */
add_action(
	'wp_after_insert_post',
	static function ( $post_id, $post ) {
		if ( 'prestations' !== $post->post_type || ! in_array( $post->post_status, array( 'publish', 'future' ), true ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return;
		}
		if ( elysea_meta( $post_id, 'medical' ) && ! elysea_meta( $post_id, 'validated' ) ) {
			wp_update_post(
				array(
					'ID'          => $post_id,
					'post_status' => 'draft',
				)
			);
			set_transient( 'elysea_blocked_' . get_current_user_id(), $post->post_title, 5 * MINUTE_IN_SECONDS );
		}
	},
	20,
	2
);

add_action(
	'admin_notices',
	static function () {
		$key   = 'elysea_blocked_' . get_current_user_id();
		$title = get_transient( $key );
		if ( $title ) {
			delete_transient( $key );
			echo '<div class="notice notice-warning"><p>' . esc_html( sprintf( '« %s » est resté en brouillon : cochez « Contenu validé par le professionnel compétent », enregistrez, puis publiez.', $title ) ) . '</p></div>';
		}
	}
);
