<?php
/**
 * Page introuvable.
 *
 * @package Elysea
 */

get_header();
?>
<header class="page-header">
	<div class="page-header__text">
		<h1><?php esc_html_e( 'Cette page n’existe pas ou plus', 'elysea-premium' ); ?></h1>
		<p class="page-header__intro"><?php esc_html_e( 'Voici de quoi retrouver votre chemin.', 'elysea-premium' ); ?></p>
		<p class="actions">
			<a class="button" href="<?php echo esc_url( elysea_theme_url( 'services' ) ?: elysea_theme_home() ); ?>"><?php esc_html_e( 'Voir les prestations', 'elysea-premium' ); ?></a>
			<a class="button button--ghost" href="<?php echo esc_url( elysea_theme_home() ); ?>"><?php esc_html_e( 'Retour à l’accueil', 'elysea-premium' ); ?></a>
		</p>
	</div>
</header>
<?php
get_footer();
