<?php
/**
 * Désinstallation : les réglages sont retirés, les contenus et demandes sont conservés.
 *
 * @package Elysea
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'elysea_settings' );
wp_clear_scheduled_hook( 'elysea_purge' );
