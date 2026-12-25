<?php
/**
 * Consentement, mesure d'audience et script public.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

function elysea_has_trackers(): bool {
	return elysea_opt( 'ga4' ) || ( elysea_opt( 'matomo_url' ) && elysea_opt( 'matomo_id' ) );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_script( 'elysea-front', ELYSEA_URL . 'assets/front.js', array(), ELYSEA_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		$config = array(
			'trackers' => elysea_has_trackers(),
			'ga4'      => elysea_opt( 'ga4' ),
			'matomo'   => elysea_opt( 'matomo_id' ) ? trailingslashit( elysea_opt( 'matomo_url' ) ) : '',
			'site'     => elysea_opt( 'matomo_id' ),
			'hour'     => __( 'Choisissez une heure.', 'elysea-core' ),
			'full'     => __( 'Les heures n’ont pas pu être chargées. Réessayez, ou écrivez-nous.', 'elysea-core' ),
			'closed'   => __( 'Le centre est fermé ce jour-là. Choisissez un autre jour.', 'elysea-core' ),
		);
		wp_add_inline_script( 'elysea-front', 'window.elysea=' . wp_json_encode( $config ) . ';', 'before' );
	}
);

add_action(
	'wp_footer',
	static function () {
		$has = elysea_has_trackers();
		?>
		<dialog class="consent" id="consent" aria-labelledby="consent-title">
			<h2 id="consent-title"><?php esc_html_e( 'Gestion des cookies', 'elysea-core' ); ?></h2>
			<?php if ( $has ) : ?>
				<p><?php esc_html_e( 'Nous aimerions mesurer la fréquentation du site pour l’améliorer. Ces cookies ne sont déposés qu’avec votre accord, modifiable à tout moment en bas de page.', 'elysea-core' ); ?></p>
				<div class="consent__actions">
					<button type="button" class="button" data-consent="yes"><?php esc_html_e( 'Accepter', 'elysea-core' ); ?></button>
					<button type="button" class="button" data-consent="no"><?php esc_html_e( 'Refuser', 'elysea-core' ); ?></button>
				</div>
			<?php else : ?>
				<p><?php esc_html_e( 'Ce site n’utilise que les cookies nécessaires à son fonctionnement. Il n’y a rien à régler.', 'elysea-core' ); ?></p>
				<div class="consent__actions"><button type="button" class="button" data-consent="close"><?php esc_html_e( 'Fermer', 'elysea-core' ); ?></button></div>
			<?php endif; ?>
		</dialog>
		<?php
	}
);
