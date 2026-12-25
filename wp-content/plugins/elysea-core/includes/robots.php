<?php
/**
 * Fichiers robots.txt et llms.txt.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

const ELYSEA_AI_SEARCH   = array( 'OAI-SearchBot', 'ChatGPT-User', 'PerplexityBot', 'Claude-SearchBot', 'Claude-User' );
const ELYSEA_AI_TRAINING = array( 'GPTBot', 'ClaudeBot', 'Google-Extended', 'Applebot-Extended', 'CCBot' );

add_filter(
	'robots_txt',
	static function ( $output, $public ) {
		if ( ! $public ) {
			return $output;
		}
		$path = (string) wp_parse_url( site_url(), PHP_URL_PATH );
		foreach ( array( 'ai_search' => ELYSEA_AI_SEARCH, 'ai_training' => ELYSEA_AI_TRAINING ) as $option => $bots ) {
			$output .= "\n";
			foreach ( $bots as $bot ) {
				$output .= "User-agent: $bot\n";
			}
			$output .= elysea_opt( $option ) ? "Disallow: $path/wp-admin/\n" : "Disallow: /\n";
		}
		return $output;
	},
	20,
	2
);

/** Contenu de llms.txt, dans la langue par défaut. */
function elysea_llms(): string {
	$lang  = function_exists( 'pll_default_language' ) ? pll_default_language() : '';
	$fetch = static fn( $type, $extra = array() ) => get_posts(
		$extra + array( 'post_type' => $type, 'post_status' => 'publish', 'numberposts' => 100, 'orderby' => 'menu_order title', 'order' => 'ASC', 'suppress_filters' => false ) + ( $lang ? array( 'lang' => $lang ) : array() )
	);
	$clean = static fn( $text ) => trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES ) ) );
	$out   = '# ' . elysea_opt( 'name' ) . "\n\n> Centre esthétique et spa à " . elysea_opt( 'city' ) . " (Belgique). Soins du visage, épilation, massages, sauna et jacuzzi.\n\n";
	$out .= elysea_preopening() ? elysea_opening_text() . ". Horaires prévus :\n\n" : '';
	foreach ( elysea_hours_rows() as [ $days, $slot ] ) {
		$out .= "- $days : $slot\n";
	}
	$sections = array(
		'Prestations' => $fetch( 'prestations' ),
		'Pages'       => $fetch( 'page', array( 'exclude' => array( (int) get_option( 'wp_page_for_privacy_policy' ) ) ) ),
		'Articles'    => $fetch( 'post' ),
	);
	foreach ( $sections as $title => $posts ) {
		$out .= "\n## $title\n\n";
		foreach ( $posts as $post ) {
			$desc = elysea_meta( $post->ID, 'seo_desc' ) ?: $post->post_excerpt;
			$out .= '- [' . $clean( $post->post_title ) . '](' . get_permalink( $post ) . ')' . ( $desc ? ' : ' . $clean( $desc ) : '' ) . "\n";
		}
	}
	return $out;
}

add_action(
	'template_redirect',
	static function () {
		$path = (string) wp_parse_url( sanitize_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ) ), PHP_URL_PATH );
		$base = (string) wp_parse_url( home_url(), PHP_URL_PATH );
		if ( $base . '/llms.txt' === $path && elysea_opt( 'llms' ) && get_option( 'blog_public' ) ) {
			status_header( 200 );
			header( 'Content-Type: text/plain; charset=utf-8' );
			header( 'X-Robots-Tag: noindex' );
			echo elysea_llms(); // phpcs:ignore WordPress.Security.EscapeOutput -- texte brut.
			exit;
		}
	},
	1
);
