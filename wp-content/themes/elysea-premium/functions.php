<?php
/**
 * Élyséa Premium.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

define( 'ELYSEA_THEME_VERSION', wp_get_theme( 'elysea-premium' )->get( 'Version' ) );

require_once get_theme_file_path( 'inc/template-tags.php' );

add_action(
	'after_setup_theme',
	static function () {
		load_theme_textdomain( 'elysea-premium', get_theme_file_path( 'languages' ) );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/theme.css' );
		add_post_type_support( 'page', 'excerpt' );
		add_image_size( 'elysea-card', 800, 1000, true );
		register_nav_menus(
			array(
				'principal' => 'Menu principal',
				'pied'      => 'Pied de page : prestations',
				'legal'     => 'Pied de page : informations légales',
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style( 'elysea-theme', get_theme_file_uri( 'assets/css/theme.css' ), array(), ELYSEA_THEME_VERSION );
		wp_enqueue_script( 'elysea-theme', get_theme_file_uri( 'assets/js/theme.js' ), array(), ELYSEA_THEME_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
);

// Les deux polices visibles dès l'ouverture sont préchargées.
add_action(
	'wp_head',
	static function () {
		foreach ( array( 'cormorant-garamond-latin-wght-normal', 'manrope-latin-wght-normal' ) as $font ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( "assets/fonts/$font.woff2" ) ) );
		}
		echo '<meta name="theme-color" content="#F8F5F0">' . "\n";
	},
	2
);

// Ressources que le site n'utilise pas.
add_action(
	'init',
	static function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'rsd_link' );
	}
);

// Seules les feuilles des blocs présents sont chargées.
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

add_filter( 'excerpt_length', static fn() => 26 );
add_filter( 'excerpt_more', static fn() => '…' );

// Une prestation en brouillon disparaît des menus, et y revient d'elle-même une fois publiée.
add_filter(
	'wp_nav_menu_objects',
	static fn( $items ) => array_filter( $items, static fn( $item ) => 'post_type' !== $item->type || 'publish' === get_post_status( (int) $item->object_id ) )
);
