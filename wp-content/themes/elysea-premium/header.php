<?php
/**
 * En-tête.
 *
 * @package Elysea
 */

$elysea_booking = elysea_theme_booking();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenu"><?php esc_html_e( 'Aller au contenu', 'elysea-premium' ); ?></a>
<?php do_action( 'elysea_before_header' ); ?>
<header class="site-header">
	<div class="site-header__inner">
		<?php elysea_logo(); ?>
		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu"><span class="menu-toggle__bars" aria-hidden="true"></span><?php esc_html_e( 'Menu', 'elysea-premium' ); ?></button>
		<div class="site-header__panel" id="menu">
			<nav aria-label="<?php esc_attr_e( 'Navigation principale', 'elysea-premium' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'principal',
						'container'      => false,
						'menu_class'     => 'menu',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
			<?php elysea_language_switcher(); ?>
			<?php if ( $elysea_booking ) : ?>
				<a class="button site-header__book" href="<?php echo esc_url( $elysea_booking ); ?>" data-track="booking_click"><?php echo esc_html( function_exists( 'elysea_preopening' ) && elysea_preopening() ? __( 'Me prévenir', 'elysea-premium' ) : elysea_theme_booking_label() ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</header>
<main id="contenu" tabindex="-1">
