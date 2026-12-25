<?php
/**
 * Blocs dynamiques. Leur rendu suit les données : une section sans contenu réel n'affiche rien.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

function elysea_blocks(): array {
	$text = static fn( $default = '' ) => array( 'type' => 'string', 'default' => $default );
	return array(
		'prestations' => array(
			'title'      => 'Prestations',
			'attributes' => array(
				'category' => $text(),
				'featured' => array( 'type' => 'boolean', 'default' => false ),
				'limit'    => array( 'type' => 'number', 'default' => 0 ),
			),
		),
		'liens'       => array( 'title' => 'Liens vers les prestations', 'attributes' => array( 'category' => $text() ) ),
		'tarifs'      => array( 'title' => 'Tableau des tarifs', 'attributes' => array( 'category' => $text() ) ),
		'medical'     => array( 'title' => 'Médecine esthétique (si publiée)', 'attributes' => array( 'heading' => $text(), 'text' => $text() ) ),
		'avis'        => array( 'title' => 'Avis clients', 'attributes' => array( 'heading' => $text() ) ),
		'equipe'      => array( 'title' => 'Équipe', 'attributes' => array( 'heading' => $text() ) ),
		'signatures'  => array( 'title' => 'Soins phares en grand, puis liste des autres soins', 'attributes' => array( 'heading' => $text( '' ) ) ),
		'appel'       => array( 'title' => 'Appel à prendre rendez-vous', 'attributes' => array( 'heading' => $text(), 'text' => $text() ) ),
		'guide'       => array( 'title' => 'Quel soin pour moi ?', 'attributes' => array( 'compact' => array( 'type' => 'boolean', 'default' => false ), 'heading' => $text() ) ),
		'bon'         => array( 'title' => 'Demande de bon cadeau', 'attributes' => array() ),
		'rdv'         => array( 'title' => 'Prise de rendez-vous', 'attributes' => array() ),
		'contact'     => array( 'title' => 'Formulaire de contact', 'attributes' => array() ),
		'coordonnees' => array( 'title' => 'Coordonnées, horaires et plan', 'attributes' => array() ),
		'legal'       => array( 'title' => 'Identité légale', 'attributes' => array() ),
	);
}

add_action(
	'init',
	static function () {
		wp_register_script( 'elysea-editor', ELYSEA_URL . 'assets/editor.js', array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render' ), ELYSEA_VERSION, true );
		$definitions = array();
		foreach ( elysea_blocks() as $name => $block ) {
			register_block_type(
				'elysea/' . $name,
				array(
					'api_version'           => 3,
					'title'                 => $block['title'],
					'category'              => 'widgets',
					'attributes'            => $block['attributes'],
					'editor_script_handles' => array( 'elysea-editor' ),
					'render_callback'       => 'elysea_block_' . $name,
					'supports'              => array( 'html' => false, 'align' => array( 'wide', 'full' ) ),
				)
			);
			$definitions[] = array( 'name' => 'elysea/' . $name, 'title' => $block['title'], 'attributes' => (object) $block['attributes'] );
		}
		wp_add_inline_script( 'elysea-editor', 'window.elyseaBlocks=' . wp_json_encode( $definitions ) . ';', 'before' );
	},
	20
);

/** Carte d'une prestation. */
function elysea_card( WP_Post $post, string $heading = 'h3' ): string {
	$url     = get_permalink( $post );
	$summary = elysea_summary( $post->ID );
	$html    = '<li class="soin-card">';
	if ( has_post_thumbnail( $post ) ) {
		$html .= '<div class="soin-card__image">' . get_the_post_thumbnail( $post, 'elysea-card', array( 'sizes' => '(min-width: 1024px) 400px, (min-width: 640px) 45vw, 92vw', 'loading' => 'lazy' ) ) . '</div>';
	}
	$html .= sprintf( '<%1$s class="soin-card__title"><a href="%2$s">%3$s</a></%1$s>', tag_escape( $heading ), esc_url( $url ), esc_html( get_the_title( $post ) ) );
	$html .= '<p>' . esc_html( get_the_excerpt( $post ) ) . '</p>';
	if ( $summary ) {
		$html .= '<p class="soin-card__meta">' . esc_html( $summary ) . '</p>';
	}
	if ( ! elysea_preopening() && ! elysea_is_medical( $post->ID ) && elysea_booking_url( $post->ID ) ) {
		/* translators: %s: nom de la prestation */
		$label = sprintf( __( 'Réserver : %s', 'elysea-core' ), get_the_title( $post ) );
		$html .= sprintf( '<a class="link soin-card__book" href="%s" data-track="booking_click" aria-label="%s">%s</a>', esc_url( elysea_booking_url( $post->ID ) ), esc_attr( $label ), esc_html__( 'Réserver', 'elysea-core' ) );
	}
	return $html . '</li>';
}

function elysea_cards( array $posts, string $heading = 'h3' ): string {
	return $posts ? '<ul class="soin-grid">' . implode( '', array_map( static fn( $post ) => elysea_card( $post, $heading ), $posts ) ) . '</ul>' : '';
}

function elysea_wrap( string $class, string $html, array $attributes = array() ): string {
	if ( '' === $html ) {
		return '';
	}
	$align = empty( $attributes['align'] ) ? '' : ' align' . $attributes['align'];
	return '<div class="' . esc_attr( $class . $align ) . '">' . $html . '</div>';
}

function elysea_block_prestations( array $a ): string {
	$posts = elysea_services(
		array(
			'category' => $a['category'] ?? '',
			'featured' => $a['featured'] ?? false,
			'limit'    => empty( $a['limit'] ) ? -1 : (int) $a['limit'],
		)
	);
	if ( ! empty( $a['featured'] ) ) {
		$posts = array_filter( $posts, static fn( $post ) => ! elysea_is_medical( $post->ID ) );
	}
	return elysea_wrap( 'elysea-prestations', elysea_cards( array_values( $posts ) ), $a );
}

/** Soins mis en avant, en grand ; les autres dans une liste simple. */
function elysea_block_signatures( array $a ): string {
	$main = array();
	$rest = '';
	foreach ( elysea_services() as $post ) {
		if ( elysea_is_medical( $post->ID ) ) {
			continue;
		}
		$link  = '<a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a>';
		$facts = esc_html( elysea_summary( $post->ID ) );
		if ( elysea_meta( $post->ID, 'featured' ) ) {
			$image  = get_the_post_thumbnail( $post, 'large', array( 'sizes' => '(min-width: 900px) 600px, 128px', 'loading' => 'lazy' ) );
			$main[] = '<li><div class="vitrine__image">' . $image . '</div><div><h3>' . $link . '</h3><p>' . esc_html( get_the_excerpt( $post ) ) . '</p><p class="soin-card__meta">' . $facts . '</p></div></li>';
		} else {
			$rest .= '<li>' . $link . '<span>' . $facts . '</span></li>';
		}
	}
	if ( ! $main && ! $rest ) {
		return '';
	}
	$html  = empty( $a['heading'] ) ? '' : '<h2>' . esc_html( $a['heading'] ) . '</h2>';
	$html .= $main ? '<ul class="vitrine">' . implode( '', $main ) . '</ul>' : '';
	$html .= $rest ? '<div class="aussi"><h3>' . esc_html__( 'Aussi au centre', 'elysea-core' ) . '</h3><ul>' . $rest . '</ul></div>' : '';
	return elysea_wrap( 'signatures', $html, $a );
}

/** Dernière section de l'accueil : rendez-vous, ou inscription à l'annonce avant l'ouverture. */
function elysea_block_appel( array $a ): string {
	$soon = elysea_preopening();
	$gift = elysea_opt( 'vouchers' ) && ! $soon ? elysea_page_url( 'vouchers' ) : '';
	$html = '<h2>' . esc_html( $soon ? elysea_opening_text() : $a['heading'] ?? '' ) . '</h2><p>' . esc_html( $soon ? __( 'Laissez votre adresse : vous recevrez un seul e-mail, le jour où les rendez-vous ouvrent.', 'elysea-core' ) : $a['text'] ?? '' ) . '</p><p class="actions">';
	$html .= elysea_booking_url() ? '<a class="button" href="' . esc_url( elysea_booking_url() ) . '" data-track="booking_click">' . esc_html( elysea_booking_label() ) . '</a>' : '';
	$html .= $gift ? '<a class="button button--ghost" href="' . esc_url( $gift ) . '">' . esc_html__( 'Offrir un bon cadeau', 'elysea-core' ) . '</a>' : '';
	return elysea_wrap( 'home-section cta', $html . '</p>', $a );
}

function elysea_block_liens( array $a ): string {
	$html = '';
	foreach ( elysea_services( array( 'category' => $a['category'] ?? '' ) ) as $post ) {
		$html .= '<li><a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a></li>';
	}
	return $html ? '<ul class="wp-block-list">' . $html . '</ul>' : '';
}

/** Tableau des formules d'une prestation. */
function elysea_price_table( int $post_id, string $caption = '' ): string {
	$rows = elysea_rows( $post_id, 'tarifs' );
	if ( ! $rows || elysea_is_medical( $post_id ) ) {
		return '';
	}
	$html = '<table class="prices">' . ( $caption ? '<caption>' . $caption . '</caption>' : '' );
	$html .= '<thead><tr><th scope="col">' . esc_html__( 'Formule', 'elysea-core' ) . '</th><th scope="col">' . esc_html__( 'Durée', 'elysea-core' ) . '</th><th scope="col">' . esc_html__( 'Tarif', 'elysea-core' ) . '</th></tr></thead><tbody>';
	foreach ( $rows as $row ) {
		$html .= '<tr><th scope="row">' . esc_html( $row['label'] ) . '</th><td>' . esc_html( elysea_duration( (int) $row['min'] ) ) . '</td><td>' . esc_html( elysea_price( $row['price'] ) ) . '</td></tr>';
	}
	return $html . '</tbody></table>';
}

function elysea_price_note(): string {
	$text = elysea_opt( 'prices_final' )
		? __( 'Tarifs en euros, TVA comprise.', 'elysea-core' )
		: __( 'Tarifs indicatifs en euros, TVA comprise. Le montant exact vous est confirmé avant votre rendez-vous.', 'elysea-core' );
	return '<p class="note">' . esc_html( $text ) . '</p>';
}

function elysea_block_tarifs( array $a ): string {
	$html = '';
	foreach ( elysea_services( array( 'category' => $a['category'] ?? '' ) ) as $post ) {
		$html .= elysea_price_table( $post->ID, '<a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a>' );
	}
	return elysea_wrap( 'elysea-tarifs', $html ? $html . elysea_price_note() : '', $a );
}

function elysea_block_medical( array $a ): string {
	$posts = array_filter( elysea_services( array( 'category' => 'medecine-esthetique' ) ), static fn( $post ) => elysea_is_medical( $post->ID ) );
	if ( ! $posts ) {
		return '';
	}
	$html = '<div class="medical-note__inner"><h2>' . esc_html( $a['heading'] ?? '' ) . '</h2><div><p>' . esc_html( $a['text'] ?? '' ) . '</p><ul>';
	foreach ( $posts as $post ) {
		$html .= '<li><a class="link" href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a></li>';
	}
	return elysea_wrap( 'medical-note', $html . '</ul></div></div>', $a );
}

function elysea_collection( string $type, array $extra = array() ): array {
	$query = array(
		'post_type'        => $type,
		'numberposts'      => 12,
		'suppress_filters' => false,
		'orderby'          => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( function_exists( 'pll_current_language' ) ) {
		$query['lang'] = elysea_lang();
	}
	return get_posts( $query + $extra );
}

function elysea_block_avis( array $a ): string {
	$posts = elysea_collection( 'avis', array( 'meta_key' => '_elysea_consent', 'meta_value' => '1' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( ! $posts ) {
		return '';
	}
	$html = '<h2>' . esc_html( ( $a['heading'] ?? '' ) ?: __( 'Ils nous ont confié leur bien-être', 'elysea-core' ) ) . '</h2><div class="avis-list" role="region" tabindex="0" aria-label="' . esc_attr__( 'Avis clients', 'elysea-core' ) . '">';
	foreach ( $posts as $post ) {
		$source = elysea_meta( $post->ID, 'source' );
		$html  .= '<figure><blockquote>' . wp_kses_post( wpautop( $post->post_content ) ) . '</blockquote><figcaption>' . esc_html( get_the_title( $post ) ) . ', ' . esc_html( get_the_date( 'F Y', $post ) ) . ( $source ? ' <span>(' . esc_html( $source ) . ')</span>' : '' ) . '</figcaption></figure>';
	}
	return elysea_wrap( 'elysea-avis', $html . '</div>', $a );
}

function elysea_block_equipe( array $a ): string {
	$posts = elysea_collection( 'praticiens' );
	if ( ! $posts ) {
		return '';
	}
	$html = '<h2>' . esc_html( ( $a['heading'] ?? '' ) ?: __( 'Les professionnels du centre', 'elysea-core' ) ) . '</h2><ul class="equipe-list">';
	foreach ( $posts as $post ) {
		$html .= '<li>' . get_the_post_thumbnail( $post, 'elysea-card', array( 'loading' => 'lazy' ) ) . '<h3>' . esc_html( get_the_title( $post ) ) . '</h3><p>' . esc_html( elysea_meta( $post->ID, 'role' ) ) . '</p>' . wp_kses_post( wpautop( $post->post_content ) );
		$list  = elysea_lines( $post->ID, 'qualifications' );
		if ( elysea_meta( $post->ID, 'registration' ) ) {
			/* translators: %s: numéro d'agrément */
			$list[] = sprintf( __( 'Numéro d’agrément : %s', 'elysea-core' ), elysea_meta( $post->ID, 'registration' ) );
		}
		$html .= $list ? '<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $list ) ) . '</li></ul>' : '';
		$html .= '</li>';
	}
	return elysea_wrap( 'elysea-equipe', $html . '</ul>', $a );
}

function elysea_hours_table(): string {
	$html = '<dl class="hours">';
	foreach ( elysea_hours_rows() as [ $days, $slot ] ) {
		$html .= '<div><dt>' . esc_html( $days ) . '</dt><dd>' . esc_html( $slot ) . '</dd></div>';
	}
	return $html . '</dl>';
}

function elysea_block_coordonnees( array $a ): string {
	$html = '<div class="coordonnees__grid"><div><h2>' . esc_html__( 'Adresse', 'elysea-core' ) . '</h2><address>' . esc_html( elysea_opt( 'name' ) ) . '<br>' . implode( '<br>', array_map( 'esc_html', elysea_address_lines() ) ) . '</address>';
	if ( elysea_opt( 'phone' ) ) {
		$html .= '<p><a class="link" href="' . esc_attr( elysea_phone_href() ) . '" data-track="phone_click">' . esc_html( elysea_opt( 'phone' ) ) . '</a></p>';
	}
	if ( elysea_opt( 'email' ) ) {
		$html .= '<p><a class="link" href="mailto:' . esc_attr( antispambot( elysea_opt( 'email' ) ) ) . '">' . esc_html( antispambot( elysea_opt( 'email' ) ) ) . '</a></p>';
	}
	$html .= '</div><div><h2>' . esc_html( elysea_hours_title() ) . '</h2>' . elysea_hours_table() . '</div></div>';
	$access = array_filter( array_map( 'trim', explode( "\n", (string) elysea_opt( 'access_' . elysea_lang() ) ) ) );
	if ( $access ) {
		$html .= '<div class="acces"><h2>' . esc_html__( 'Venir au centre', 'elysea-core' ) . '</h2><ul class="lines"><li>' . implode( '</li><li>', array_map( 'esc_html', $access ) ) . '</li></ul></div>';
	}
	if ( elysea_opt( 'map_url' ) ) {
		$html .= '<div class="map" data-map="' . esc_url( elysea_opt( 'map_url' ) ) . '" data-title="' . esc_attr__( 'Plan d’accès', 'elysea-core' ) . '"><p>' . esc_html__( 'Afficher la carte transmet votre adresse IP à son fournisseur.', 'elysea-core' ) . '</p><button type="button" class="button button--ghost">' . esc_html__( 'Afficher la carte', 'elysea-core' ) . '</button></div>';
	}
	return elysea_wrap( 'coordonnees', $html, $a );
}

function elysea_block_legal(): string {
	$missing = __( 'À compléter avant la mise en ligne', 'elysea-core' );
	$rows    = array(
		__( 'Dénomination', 'elysea-core' )         => elysea_opt( 'company' ),
		__( 'Siège', 'elysea-core' )                => elysea_opt( 'street' ) ? implode( ', ', elysea_address_lines() ) : '',
		__( 'Numéro d’entreprise', 'elysea-core' )  => elysea_opt( 'bce' ),
		__( 'Numéro de TVA', 'elysea-core' )        => elysea_opt( 'vat' ),
		__( 'E-mail', 'elysea-core' )               => elysea_opt( 'email' ),
		__( 'Téléphone', 'elysea-core' )            => elysea_opt( 'phone' ),
		__( 'Hébergeur', 'elysea-core' )            => elysea_opt( 'host' ),
	);
	$html = '<dl class="hours">';
	foreach ( $rows as $label => $value ) {
		$html .= '<div><dt>' . esc_html( $label ) . '</dt><dd>' . ( $value ? esc_html( $value ) : '<mark>' . esc_html( $missing ) . '</mark>' ) . '</dd></div>';
	}
	return $html . '</dl>';
}
