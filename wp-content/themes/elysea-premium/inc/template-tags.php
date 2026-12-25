<?php
/**
 * Fonctions d'affichage du thème. Chacune reste sûre si le plugin Élyséa Core est inactif.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

function elysea_theme_opt( string $key ): string {
	return function_exists( 'elysea_opt' ) ? (string) elysea_opt( $key ) : '';
}

function elysea_theme_url( string $page ): string {
	return function_exists( 'elysea_page_url' ) ? elysea_page_url( $page ) : '';
}

function elysea_theme_booking( int $post_id = 0 ): string {
	return function_exists( 'elysea_booking_url' ) ? elysea_booking_url( $post_id ) : '';
}

/** Libellé du bouton de rendez-vous, selon le soin et l'ouverture du centre. */
function elysea_theme_booking_label( int $post_id = 0 ): string {
	return function_exists( 'elysea_booking_label' ) ? elysea_booking_label( $post_id ) : __( 'Prendre rendez-vous', 'elysea-premium' );
}

function elysea_theme_home(): string {
	return function_exists( 'pll_home_url' ) ? (string) pll_home_url() : home_url( '/' );
}

/** Logo téléversé, sinon signature typographique. */
function elysea_logo(): void {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$name = elysea_theme_opt( 'name' ) ?: get_bloginfo( 'name' );
	printf(
		'<a class="logo" href="%s" rel="home"><svg viewBox="0 0 44 44" width="44" height="44" aria-hidden="true" focusable="false"><path d="M28 2H2v40h40V16" fill="none" stroke="currentColor" stroke-width="1.2"/><path d="M2 33c7 0 8-9 14-9s7 6 12 6 7-14 14-14" fill="none" stroke="#B89B72" stroke-width="1.6"/></svg><span>%s</span></a>',
		esc_url( elysea_theme_home() ),
		esc_html( $name )
	);
}

function elysea_language_switcher(): void {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return;
	}
	$languages = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) );
	if ( ! $languages || count( $languages ) < 2 ) {
		return;
	}
	echo '<ul class="languages" aria-label="' . esc_attr__( 'Langue', 'elysea-premium' ) . '">';
	foreach ( $languages as $language ) {
		printf(
			'<li><a href="%s" lang="%s" hreflang="%s"%s><span aria-hidden="true">%s</span><span class="screen-reader-text">%s</span></a></li>',
			esc_url( $language['url'] ),
			esc_attr( $language['locale'] ),
			esc_attr( $language['locale'] ),
			$language['current_lang'] ? ' aria-current="true"' : '',
			esc_html( strtoupper( $language['slug'] ) ),
			esc_html( $language['name'] )
		);
	}
	echo '</ul>';
}

function elysea_breadcrumb_nav(): void {
	if ( ! function_exists( 'elysea_breadcrumb' ) ) {
		return;
	}
	$items = elysea_breadcrumb();
	$last  = count( $items ) - 1;
	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Fil d’Ariane', 'elysea-premium' ) . '"><ol>';
	foreach ( $items as $i => [ $name, $url ] ) {
		if ( $i === $last ) {
			echo '<li aria-current="page">' . esc_html( $name ) . '</li>';
		} else {
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></li>';
		}
	}
	echo '</ol></nav>';
}

/** En-tête de page : fil d'Ariane, titre, chapô, image éventuelle. */
function elysea_page_header( string $title, string $intro = '', int $image_id = 0 ): void {
	echo '<header class="page-header' . ( $image_id ? ' page-header--image' : '' ) . '"><div class="page-header__text">';
	elysea_breadcrumb_nav();
	echo '<h1>' . wp_kses_post( $title ) . '</h1>';
	if ( $intro ) {
		echo '<p class="page-header__intro">' . wp_kses_post( $intro ) . '</p>';
	}
	do_action( 'elysea_page_header' );
	echo '</div>';
	if ( $image_id ) {
		echo '<div class="page-header__image">' . wp_get_attachment_image(
			$image_id,
			'large',
			false,
			array( 'sizes' => '(min-width: 900px) 46vw, 100vw', 'loading' => 'eager', 'fetchpriority' => 'high' )
		) . '</div>';
	}
	echo '</header>';
}

function elysea_list_section( string $title, array $lines ): void {
	if ( ! $lines ) {
		return;
	}
	echo '<section><h2>' . esc_html( $title ) . '</h2><ul class="lines"><li>' . implode( '</li><li>', array_map( 'esc_html', $lines ) ) . '</li></ul></section>';
}

function elysea_dates( int $post_id ): string {
	/* translators: %s: date */
	$text = sprintf( __( 'Mis à jour le %s', 'elysea-premium' ), get_the_modified_date( '', $post_id ) );
	$by   = function_exists( 'elysea_meta' ) ? elysea_meta( $post_id, 'reviewer' ) : '';
	/* translators: %s: nom du relecteur */
	return $text . ( $by ? '. ' . sprintf( __( 'Contenu relu par %s', 'elysea-premium' ), $by ) : '' );
}

function elysea_post_card(): void {
	?>
	<li class="post-card">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="post-card__image"><?php the_post_thumbnail( 'medium_large', array( 'sizes' => '(min-width: 1024px) 400px, (min-width: 640px) 45vw, 92vw' ) ); ?></div>
		<?php endif; ?>
		<h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	</li>
	<?php
}
