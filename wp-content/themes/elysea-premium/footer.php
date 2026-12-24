<?php
/**
 * Pied de page.
 *
 * @package Elysea
 */

$elysea_booking  = elysea_theme_booking();
$elysea_phone    = elysea_theme_opt( 'phone' );
$elysea_whatsapp = function_exists( 'elysea_whatsapp_url' ) ? elysea_whatsapp_url() : '';
$elysea_socials  = function_exists( 'elysea_socials' ) ? elysea_socials() : array();
?>
</main>
<footer class="site-footer">
	<div class="site-footer__inner">
		<div class="site-footer__brand">
			<?php elysea_logo(); ?>
			<?php if ( function_exists( 'elysea_address_lines' ) ) : ?>
				<address>
					<?php echo implode( '<br>', array_map( 'esc_html', elysea_address_lines() ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php if ( $elysea_phone ) : ?>
						<br><a href="<?php echo esc_attr( elysea_phone_href() ); ?>" data-track="phone_click"><?php echo esc_html( $elysea_phone ); ?></a>
					<?php endif; ?>
				</address>
			<?php endif; ?>
			<?php if ( elysea_theme_url( 'contact' ) ) : ?>
				<p><a class="link" href="<?php echo esc_url( elysea_theme_url( 'contact' ) ); ?>"><?php esc_html_e( 'Nous contacter', 'elysea-premium' ); ?></a></p>
			<?php endif; ?>
		</div>
		<?php if ( function_exists( 'elysea_hours_table' ) ) : ?>
			<div>
				<h2><?php esc_html_e( 'Horaires', 'elysea-premium' ); ?></h2>
				<?php echo elysea_hours_table(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		<?php endif; ?>
		<nav aria-label="<?php esc_attr_e( 'Prestations', 'elysea-premium' ); ?>">
			<h2><?php esc_html_e( 'Prestations', 'elysea-premium' ); ?></h2>
			<?php wp_nav_menu( array( 'theme_location' => 'pied', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) ); ?>
		</nav>
		<?php if ( $elysea_socials ) : ?>
			<div>
				<h2><?php esc_html_e( 'Nous suivre', 'elysea-premium' ); ?></h2>
				<ul>
					<?php foreach ( $elysea_socials as $elysea_label => $elysea_url ) : ?>
						<li><a href="<?php echo esc_url( $elysea_url ); ?>" rel="me noopener"><?php echo esc_html( $elysea_label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
	<div class="site-footer__legal">
		<p>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . ( elysea_theme_opt( 'name' ) ?: get_bloginfo( 'name' ) ) ); ?><?php if ( elysea_theme_opt( 'stock_photos' ) ) : ?><br><?php esc_html_e( 'Les photos sont des illustrations et ne montrent pas le centre.', 'elysea-premium' ); ?><?php endif; ?></p>
		<nav aria-label="<?php esc_attr_e( 'Informations légales', 'elysea-premium' ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) ); ?>
			<?php if ( function_exists( 'elysea_has_trackers' ) ) : ?>
				<button type="button" class="link" data-consent-open><?php esc_html_e( 'Gestion des cookies', 'elysea-premium' ); ?></button>
			<?php endif; ?>
		</nav>
	</div>
</footer>
<?php if ( $elysea_whatsapp ) : ?>
	<a class="whatsapp" href="<?php echo esc_url( $elysea_whatsapp ); ?>" data-track="whatsapp_click" rel="noopener">WhatsApp</a>
<?php endif; ?>
<?php if ( $elysea_booking && ! is_page( function_exists( 'elysea_page_id' ) ? elysea_page_id( 'booking' ) : 0 ) ) : ?>
	<div class="mobile-bar">
		<?php if ( $elysea_phone ) : ?>
			<a href="<?php echo esc_attr( elysea_phone_href() ); ?>" data-track="phone_click"><?php esc_html_e( 'Appeler', 'elysea-premium' ); ?></a>
		<?php endif; ?>
		<a class="mobile-bar__book" href="<?php echo esc_url( $elysea_booking ); ?>" data-track="booking_click"><?php esc_html_e( 'Prendre rendez-vous', 'elysea-premium' ); ?></a>
	</div>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
