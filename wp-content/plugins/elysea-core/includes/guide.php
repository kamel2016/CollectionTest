<?php
/**
 * « Quel soin pour moi ? » : trois questions, aucune donnée enregistrée, aucun acte médical proposé.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

function elysea_guide_questions(): array {
	return array(
		'envie'    => array(
			__( 'De quoi avez-vous envie ?', 'elysea-core' ),
			array(
				'eclat'   => __( 'Un teint frais et reposé', 'elysea-core' ),
				'grain'   => __( 'Une peau plus lisse', 'elysea-core' ),
				'poils'   => __( 'Moins de poils', 'elysea-core' ),
				'detente' => __( 'Me détendre', 'elysea-core' ),
			),
		),
		'priorite' => array(
			__( 'Qu’est-ce qui compte le plus ?', 'elysea-core' ),
			array(
				'vite'   => __( 'Un effet dès la première séance', 'elysea-core' ),
				'dure'   => __( 'Un effet plus durable, en plusieurs séances', 'elysea-core' ),
				'moment' => __( 'Un vrai moment pour moi', 'elysea-core' ),
			),
		),
		'temps'    => array(
			__( 'Combien de temps avez-vous ?', 'elysea-core' ),
			array(
				'30'  => __( 'Une demi-heure', 'elysea-core' ),
				'60'  => __( 'Une heure', 'elysea-core' ),
				'180' => __( 'Plus d’une heure', 'elysea-core' ),
			),
		),
	);
}

/** Réponses valides de l'adresse. */
function elysea_guide_answers(): array {
	$answers = array();
	foreach ( elysea_guide_questions() as $name => [ , $options ] ) {
		$value = sanitize_key( $_GET[ $name ] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( isset( $options[ $value ] ) ) {
			$answers[ $name ] = $value;
		}
	}
	return $answers;
}

/** Soins conseillés, du plus au moins adapté : [ [prestation, rang de la formule ou null], … ]. */
function elysea_guide_results( array $answers ): array {
	$found = array();
	foreach ( elysea_services() as $order => $post ) {
		$words = preg_split( '/[\s,]+/', (string) elysea_meta( $post->ID, 'guide' ) );
		if ( elysea_is_medical( $post->ID ) || ! in_array( $answers['envie'], $words, true ) ) {
			continue;
		}
		$pick = null;
		$best = 0;
		$rows = elysea_rows( $post->ID, 'tarifs' );
		foreach ( $rows as $i => $row ) {
			if ( $row['min'] <= (int) $answers['temps'] && $row['min'] > $best ) {
				$best = $row['min'];
				$pick = $i;
			}
		}
		$score   = ( in_array( $answers['priorite'], $words, true ) ? 2 : 0 ) + ( null === $pick ? 0 : 1 );
		$found[] = array( $score, -$order, $post, 'poils' === $answers['envie'] ? null : $pick );
	}
	usort( $found, static fn( $a, $b ) => array( $b[0], $b[1] ) <=> array( $a[0], $a[1] ) );
	return array_map( static fn( $item ) => array( $item[2], $item[3] ), array_slice( $found, 0, 2 ) );
}

function elysea_guide_result_html( array $answers ): string {
	$results = elysea_guide_results( $answers );
	if ( ! $results ) {
		return '<p class="note" id="resultat">' . esc_html__( 'Aucun soin ne correspond exactement. Écrivez-nous, nous vous conseillerons.', 'elysea-core' ) . '</p>';
	}
	$html = '<section class="guide__result ecrin" id="resultat" tabindex="-1">';
	foreach ( $results as $i => [ $post, $index ] ) {
		$row   = null === $index ? array() : elysea_option( $post->ID, $index );
		$link  = '<a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a>';
		$facts = $row ? implode( ', ', array_filter( array( $row['label'], elysea_duration( (int) $row['min'] ), elysea_price( $row['price'] ) ) ) ) : elysea_summary( $post->ID );
		if ( $i ) {
			$html .= '<h3>' . esc_html__( 'Autre possibilité', 'elysea-core' ) . '</h3><p>' . $link . '. ' . esc_html( get_the_excerpt( $post ) ) . '</p>';
			continue;
		}
		$url   = elysea_booking_url( $post->ID );
		$url   = $row && ! elysea_preopening() && str_contains( $url, 'soin=' ) ? add_query_arg( 'formule', $index, $url ) : $url;
		$html .= '<h2>' . esc_html__( 'Notre conseil', 'elysea-core' ) . '</h2><p class="guide__name">' . $link . '</p><p>' . esc_html( get_the_excerpt( $post ) ) . '</p><p class="soin-card__meta">' . esc_html( $facts ) . '</p>';
		if ( ! $row && 'poils' !== $answers['envie'] ) {
			$html .= '<p>' . esc_html__( 'Ce soin demande un peu plus de temps que prévu.', 'elysea-core' ) . '</p>';
		}
		$html .= '<p class="actions">' . ( $url ? '<a class="button" href="' . esc_url( $url ) . '" data-track="booking_click">' . esc_html( elysea_booking_label() ) . '</a>' : '' ) . '<a class="button button--ghost" href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html__( 'Lire la fiche du soin', 'elysea-core' ) . '</a></p>';
	}
	return $html . '<p class="note">' . esc_html__( 'Ce conseil ne tient pas compte de votre santé. Lisez les contre-indications sur la fiche du soin ; nous en parlons ensemble avant de commencer.', 'elysea-core' ) . '</p></section>';
}

/** Version complète, ou première question seule sous forme de liens (page d'accueil). */
function elysea_block_guide( array $a ): string {
	$page = elysea_page_url( 'guide' );
	if ( ! empty( $a['compact'] ) ) {
		if ( ! $page ) {
			return '';
		}
		$html = '<h2>' . esc_html( ( $a['heading'] ?? '' ) ?: elysea_guide_questions()['envie'][0] ) . '</h2><p>' . esc_html__( 'Trois questions, et nous vous proposons un soin.', 'elysea-core' ) . '</p><ul class="envies">';
		foreach ( elysea_guide_questions()['envie'][1] as $value => $label ) {
			$html .= '<li><a href="' . esc_url( add_query_arg( 'envie', $value, $page ) ) . '">' . esc_html( $label ) . '</a></li>';
		}
		return elysea_wrap( 'guide-teaser', $html . '</ul>', $a );
	}
	$answers = elysea_guide_answers();
	$done    = count( $answers ) === count( elysea_guide_questions() );
	$html    = $done ? elysea_guide_result_html( $answers ) : '';
	$html   .= '<form class="guide" method="get" action="#resultat">';
	foreach ( elysea_guide_questions() as $name => [ $question, $options ] ) {
		$html .= '<fieldset><legend>' . esc_html( $question ) . '</legend><div class="choices">';
		foreach ( $options as $value => $label ) {
			$html .= sprintf( '<label><input type="radio" name="%s" value="%s" required%s><span>%s</span></label>', esc_attr( $name ), esc_attr( (string) $value ), checked( $answers[ $name ] ?? '', (string) $value, false ), esc_html( $label ) );
		}
		$html .= '</div></fieldset>';
	}
	return elysea_wrap( 'guide-wrap', $html . '<button type="submit" class="button">' . esc_html( $done ? __( 'Mettre à jour le conseil', 'elysea-core' ) : __( 'Voir le soin conseillé', 'elysea-core' ) ) . '</button></form>', $a );
}
