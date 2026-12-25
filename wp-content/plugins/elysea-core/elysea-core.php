<?php
/**
 * Plugin Name:       Élyséa Core
 * Description:       Prestations, demandes de rendez-vous, avis, équipe, SEO, données structurées et consentement pour L'Écrin des Ardennes.
 * Version:           1.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.2
 * License:           GPL-2.0-or-later
 * Text Domain:       elysea-core
 * Domain Path:       /languages
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

define( 'ELYSEA_VERSION', '1.1.0' );
define( 'ELYSEA_DIR', plugin_dir_path( __FILE__ ) );
define( 'ELYSEA_URL', plugin_dir_url( __FILE__ ) );

foreach ( array( 'settings', 'types', 'meta', 'helpers', 'opening', 'blocks', 'slots', 'forms', 'vouchers', 'guide', 'requests', 'seo', 'schema', 'robots', 'consent', 'seeder' ) as $elysea_file ) {
	require_once ELYSEA_DIR . "includes/{$elysea_file}.php";
}

add_action(
	'init',
	static function () {
		load_plugin_textdomain( 'elysea-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	},
	1
);

/** Tâches régulières ; vérifiées aussi dans l'administration, car une mise à jour ne réactive pas l'extension. */
function elysea_schedule(): void {
	foreach ( array( 'elysea_purge' => 'daily', 'elysea_reminders' => 'hourly' ) as $hook => $pace ) {
		if ( ! wp_next_scheduled( $hook ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, $pace, $hook );
		}
	}
}
add_action( 'admin_init', 'elysea_schedule' );

register_activation_hook(
	__FILE__,
	static function () {
		elysea_register_types();
		flush_rewrite_rules();
		elysea_schedule();
	}
);

register_deactivation_hook(
	__FILE__,
	static function () {
		wp_clear_scheduled_hook( 'elysea_purge' );
		wp_clear_scheduled_hook( 'elysea_reminders' );
		flush_rewrite_rules();
	}
);
