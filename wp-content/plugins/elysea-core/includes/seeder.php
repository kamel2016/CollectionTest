<?php
/**
 * Contenu de départ : Réglages › Centre esthétique, ou « wp elysea seed ».
 * Réexécutable : un contenu déjà créé n'est jamais écrasé.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

final class Elysea_Seeder {

	private array $data;
	private array $texts  = array();
	private array $ids    = array();
	private array $images = array();
	private array $langs  = array( 'fr' );

	/** Les menus et le format des images dépendent du thème : il doit être actif avant la création. */
	public static function problem(): string {
		if ( 'elysea-premium' !== get_template() ) {
			return 'Activez d’abord le thème Élyséa Premium (Apparence › Thèmes), puis relancez.';
		}
		// Sans langue définie, Polylang ne se charge que dans l'administration.
		if ( defined( 'POLYLANG_VERSION' ) && ! ( function_exists( 'PLL' ) && PLL() ) ) {
			return 'Polylang n’est pas chargé : lancez la création depuis l’administration ou WP-CLI.';
		}
		return '';
	}

	public function run(): string {
		$this->data = require ELYSEA_DIR . 'seed/data.php';
		if ( function_exists( 'PLL' ) && PLL() ) {
			$this->languages();
		}
		foreach ( $this->langs as $lang ) {
			$this->texts[ $lang ] = require ELYSEA_DIR . "seed/{$lang}.php";
			if ( 'fr' === $lang ) {
				array_walk_recursive( $this->texts[ $lang ], static fn( &$text ) => $text = elysea_french_spaces( $text ) );
			}
		}
		// Avant toute création : les textes contiennent des liens vers les autres contenus.
		$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
		$this->images();
		$terms = $this->terms();
		$this->create( $terms );
		$this->fill();
		$this->configure();
		$this->menus();
		// Langues, pages d'accueil traduites et adresses sont recalculées à la prochaine visite.
		if ( function_exists( 'PLL' ) && PLL() ) {
			PLL()->model->languages->clean_cache();
		}
		delete_option( 'rewrite_rules' );
		return sprintf( '%d contenus disponibles en %d langue(s), %d image(s).', array_sum( array_map( 'count', $this->ids ) ), count( $this->langs ), count( $this->images ) );
	}

	private function languages(): void {
		$wanted = array(
			array( 'name' => 'Français', 'slug' => 'fr', 'locale' => 'fr_FR', 'flag' => 'be', 'rtl' => false, 'term_group' => 0 ),
			array( 'name' => 'English', 'slug' => 'en', 'locale' => 'en_GB', 'flag' => 'gb', 'rtl' => false, 'term_group' => 1 ),
			array( 'name' => 'Nederlands', 'slug' => 'nl', 'locale' => 'nl_NL', 'flag' => 'be', 'rtl' => false, 'term_group' => 2 ),
		);
		$languages = PLL()->model->languages;
		foreach ( $wanted as $language ) {
			if ( ! $languages->get( $language['slug'] ) ) {
				$languages->add( $language );
			}
		}
		$languages->clean_cache();
		PLL()->options['browser']        = false;
		PLL()->options['media_support']  = false;
		PLL()->options['redirect_lang']  = true;
		PLL()->options['default_lang']   = 'fr';
		PLL()->options->save();
		$this->langs = array( 'fr', 'en', 'nl' );
	}

	/** Langue du contenu en cours de création. */
	private string $lang = 'fr';

	/** Image du plugin versée une seule fois dans la médiathèque. */
	private function images(): void {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		foreach ( $this->data['images'] as $key => $alts ) {
			$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_elysea_seed', 'meta_value' => $key, 'fields' => 'ids', 'numberposts' => 1, 'lang' => '' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			if ( $found ) {
				$this->images[ $key ] = (int) $found[0];
				continue;
			}
			$file = ELYSEA_DIR . "seed/images/$key.webp";
			if ( ! is_readable( $file ) ) {
				continue;
			}
			$temp = wp_tempnam( $key );
			copy( $file, $temp );
			$id = media_handle_sideload( array( 'name' => "$key.webp", 'tmp_name' => $temp ), 0, $alts[0] );
			if ( is_wp_error( $id ) ) {
				wp_delete_file( $temp );
				continue;
			}
			update_post_meta( $id, '_wp_attachment_image_alt', $alts[0] );
			update_post_meta( $id, '_elysea_alt', array_combine( array( 'fr', 'en', 'nl' ), $alts ) );
			update_post_meta( $id, '_elysea_seed', $key );
			$this->images[ $key ] = $id;
		}
	}

	private function terms(): array {
		$out = array();
		foreach ( $this->data['terms'] as $slug => $names ) {
			$translations = array();
			foreach ( $this->langs as $i => $lang ) {
				$own  = 'fr' === $lang ? $slug : "$slug-$lang";
				$term = get_terms( array( 'taxonomy' => 'categories_prestations', 'slug' => $own, 'hide_empty' => false, 'lang' => '' ) );
				$id   = $term ? $term[0]->term_id : 0;
				if ( ! $id ) {
					$new = wp_insert_term( $names[ $i ], 'categories_prestations', array( 'slug' => $own ) );
					$id  = is_wp_error( $new ) ? (int) $new->get_error_data() : $new['term_id'];
					if ( function_exists( 'pll_set_term_language' ) ) {
						pll_set_term_language( $id, $lang );
					}
				}
				$translations[ $lang ] = $id;
				$out[ $lang ][ $slug ] = $id;
			}
			if ( function_exists( 'pll_save_term_translations' ) ) {
				pll_save_term_translations( $translations );
			}
		}
		return $out;
	}

	/** Crée les contenus vides afin de connaître leurs adresses avant d'écrire les liens. */
	private function create( array $terms ): void {
		foreach ( array( 'pages' => 'page', 'prestations' => 'prestations', 'articles' => 'post' ) as $group => $type ) {
			foreach ( $this->data[ $group ] as $order => $item ) {
				$key          = $item['key'];
				$translations = array();
				foreach ( $this->langs as $lang ) {
					$text  = $this->texts[ $lang ][ $group ][ $key ];
					$found = get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'meta_key' => '_elysea_seed', 'meta_value' => "$key:$lang", 'fields' => 'ids', 'numberposts' => 1, 'lang' => '' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
					$id    = $found ? (int) $found[0] : wp_insert_post(
						wp_slash(
							array(
								'post_type'    => $type,
								'post_status'  => empty( $item['medical'] ) ? 'publish' : 'draft',
								'post_title'   => $text['title'],
								'post_name'    => $text['slug'],
								'post_excerpt' => $text['excerpt'] ?? '',
								'menu_order'   => $order,
								'meta_input'   => array( '_elysea_seed' => "$key:$lang", '_elysea_a_remplir' => 1 ),
							)
						)
					);
					$this->ids[ $lang ][ $key ] = $id;
					$translations[ $lang ]      = $id;
					if ( ! $found && function_exists( 'pll_set_post_language' ) ) {
						pll_set_post_language( $id, $lang );
					}
					if ( ! $found && isset( $item['terms'] ) ) {
						wp_set_object_terms( $id, array_map( static fn( $slug ) => $terms[ $lang ][ $slug ], $item['terms'] ), 'categories_prestations' );
					}
				}
				if ( function_exists( 'pll_save_post_translations' ) ) {
					pll_save_post_translations( $translations );
				}
			}
		}
	}

	private function fill(): void {
		foreach ( array( 'pages', 'prestations', 'articles' ) as $group ) {
			foreach ( $this->data[ $group ] as $item ) {
				foreach ( $this->langs as $lang ) {
					$id = $this->ids[ $lang ][ $item['key'] ];
					if ( ! get_post_meta( $id, '_elysea_a_remplir', true ) ) {
						continue;
					}
					$text = $this->texts[ $lang ][ $group ][ $item['key'] ];
					$body = 'accueil' === $item['key'] ? $this->home( $this->texts[ $lang ]['home'], $lang ) : $this->with_photos( $this->blocks( $text['body'] ?? '', $lang ), $item['photos'] ?? array() );
					wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $body ) ) );
					if ( isset( $item['image'], $this->images[ $item['image'] ] ) ) {
						set_post_thumbnail( $id, $this->images[ $item['image'] ] );
					}
					$meta = array_intersect_key( $text, array_flip( array( 'seo_title', 'seo_desc', 'infos', 'precautions', 'contre', 'practitioner', 'sources', 'sensation', 'suites', 'seances' ) ) );
					if ( 'prestations' === $group ) {
						$meta['medical']  = empty( $item['medical'] ) ? '' : 1;
						$meta['featured'] = empty( $item['featured'] ) ? '' : 1;
						$meta['guide']    = $item['guide'] ?? '';
						$meta['autonome'] = empty( $item['autonome'] ) ? '' : 1;
						$meta['gallery']  = implode( ',', array_filter( array_map( fn( $key ) => $this->images[ $key ] ?? 0, $item['gallery'] ?? array() ) ) );
						$meta['tarifs']   = array();
						foreach ( $item['tarifs'] ?? array() as $i => [ $minutes, $price ] ) {
							$meta['tarifs'][] = array( 'label' => $text['tarifs'][ $i ], 'min' => $minutes, 'price' => $price );
						}
						$meta['faq'] = array_map( static fn( $row ) => array( 'q' => $row[0], 'a' => $row[1] ), $text['faq'] ?? array() );
					}
					foreach ( $meta as $key => $value ) {
						update_post_meta( $id, '_elysea_' . $key, wp_slash( $value ) );
					}
					delete_post_meta( $id, '_elysea_a_remplir' );
				}
			}
		}
	}

	/** Adresse avec sa langue. Au premier remplissage, Polylang ne l'ajoute pas encore de lui-même. */
	private function link( string $key, string $lang ): string {
		$url = (string) get_permalink( $this->ids[ $lang ][ $key ] );
		return function_exists( 'PLL' ) && PLL() && count( $this->langs ) > 1 ? PLL()->links_model->switch_language_in_link( $url, PLL()->model->get_language( $lang ) ) : $url;
	}

	private function inline( string $text, string $lang ): string {
		$text = esc_html( $text );
		$text = preg_replace( '/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text );
		return preg_replace_callback(
			'/\[([^\]]+)\]\(([^)]+)\)/',
			fn( $m ) => '<a href="' . esc_url( isset( $this->ids[ $lang ][ $m[2] ] ) ? $this->link( $m[2], $lang ) : $m[2] ) . '">' . $m[1] . '</a>',
			$text
		);
	}

	/** Convertit l'écriture légère des fichiers seed/ en blocs Gutenberg. */
	private function blocks( string $source, string $lang ): string {
		$out = '';
		foreach ( preg_split( '/\n\s*\n/', trim( $source ) ) as $chunk ) {
			$lines = array_map( 'trim', explode( "\n", trim( $chunk ) ) );
			$first = $lines[0];
			if ( str_starts_with( $first, '{' ) ) {
				$out .= '<!-- wp:elysea/' . substr( $first, 1, -1 ) . " /-->\n\n";
			} elseif ( preg_match( '/^(#{2,3}) (.+)$/', $first, $m ) ) {
				$level = strlen( $m[1] );
				$out  .= '<!-- wp:heading' . ( 3 === $level ? ' {"level":3}' : '' ) . " -->\n<h$level class=\"wp-block-heading\">" . $this->inline( $m[2], $lang ) . "</h$level>\n<!-- /wp:heading -->\n\n";
			} elseif ( preg_match( '/^(-|\d+\.) /', $first ) ) {
				$tag   = str_starts_with( $first, '-' ) ? 'ul' : 'ol';
				$items = '';
				foreach ( $lines as $line ) {
					$items .= "<!-- wp:list-item -->\n<li>" . $this->inline( preg_replace( '/^(-|\d+\.) /', '', $line ), $lang ) . "</li>\n<!-- /wp:list-item -->";
				}
				$out .= '<!-- wp:list' . ( 'ol' === $tag ? ' {"ordered":true}' : '' ) . " -->\n<$tag class=\"wp-block-list\">$items</$tag>\n<!-- /wp:list -->\n\n";
			} elseif ( str_starts_with( $first, '|' ) ) {
				$rows = array_map( fn( $line ) => array_map( fn( $cell ) => $this->inline( trim( $cell ), $lang ), explode( '|', trim( $line, '|' ) ) ), $lines );
				$head = '<thead><tr><th>' . implode( '</th><th>', array_shift( $rows ) ) . '</th></tr></thead>';
				$body = implode( '', array_map( static fn( $row ) => '<tr><td>' . implode( '</td><td>', $row ) . '</td></tr>', $rows ) );
				$out .= "<!-- wp:table -->\n<figure class=\"wp-block-table\"><table class=\"has-fixed-layout\">$head<tbody>$body</tbody></table></figure>\n<!-- /wp:table -->\n\n";
			} elseif ( str_starts_with( $first, '? ' ) ) {
				$out .= "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>" . $this->inline( substr( $first, 2 ), $lang ) . "</summary>" . $this->blocks( implode( ' ', array_slice( $lines, 1 ) ), $lang ) . "</details>\n<!-- /wp:details -->\n\n";
			} else {
				$out .= "<!-- wp:paragraph -->\n<p>" . $this->inline( implode( ' ', $lines ), $lang ) . "</p>\n<!-- /wp:paragraph -->\n\n";
			}
		}
		return $out;
	}

	private function heading( string $text, int $level = 2, string $url = '' ): string {
		$text = esc_html( $text );
		return '<!-- wp:heading' . ( 2 === $level ? '' : ' {"level":' . $level . '}' ) . " -->\n<h$level class=\"wp-block-heading\">" . ( $url ? '<a href="' . esc_url( $url ) . '">' . $text . '</a>' : $text ) . "</h$level>\n<!-- /wp:heading -->\n";
	}

	private function paragraph( string $text, string $lang ): string {
		return "<!-- wp:paragraph -->\n<p>" . $this->inline( $text, $lang ) . "</p>\n<!-- /wp:paragraph -->\n";
	}

	private function image( string $key, string $class = '' ): string {
		if ( empty( $this->images[ $key ] ) ) {
			return '';
		}
		$id = $this->images[ $key ];
		return sprintf(
			"<!-- wp:image {\"id\":%1\$d,\"sizeSlug\":\"large\",\"linkDestination\":\"none\"%2\$s} -->\n<figure class=\"wp-block-image size-large%3\$s\"><img src=\"%4\$s\" alt=\"%5\$s\" class=\"wp-image-%1\$d\"/></figure>\n<!-- /wp:image -->\n",
			$id,
			$class ? ',"className":"' . $class . '"' : '',
			$class ? ' ' . $class : '',
			esc_url( (string) wp_get_attachment_image_url( $id, 'large' ) ),
			esc_attr( elysea_image_alt( $id, $this->lang ) )
		);
	}

	/** Boutons : [ [libellé, url, contour ?], … ]. */
	private function buttons( array $buttons, bool $center = false ): string {
		$out = $center ? '<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->' : '<!-- wp:buttons -->';
		$out .= "\n<div class=\"wp-block-buttons\">";
		foreach ( $buttons as [ $label, $url, $outline ] ) {
			$out .= ( $outline ? '<!-- wp:button {"className":"is-style-outline"} -->' : '<!-- wp:button -->' ) . "\n<div class=\"wp-block-button" . ( $outline ? ' is-style-outline' : '' ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">' . esc_html( $label ) . "</a></div>\n<!-- /wp:button -->";
		}
		return $out . "</div>\n<!-- /wp:buttons -->\n";
	}

	private function cover( string $key, string $class, string $inner ): string {
		$id  = $this->images[ $key ] ?? 0;
		$url = $id ? (string) wp_get_attachment_image_url( $id, 'full' ) : '';
		$alt = $id ? elysea_image_alt( $id, $this->lang ) : '';
		$img = $id ? array( 'url' => $url, 'id' => $id, 'alt' => $alt ) : array();
		$att = wp_json_encode( $img + array( 'dimRatio' => 60, 'overlayColor' => 'noir', 'isUserOverlayColor' => true, 'align' => 'full', 'className' => $class . ' on-dark', 'textColor' => 'blanc' ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		$tag = $id ? sprintf( '<img class="wp-block-cover__image-background wp-image-%d" alt="%s" src="%s" data-object-fit="cover"/>', $id, esc_attr( $alt ), esc_url( $url ) ) : '';
		return "<!-- wp:cover $att -->\n<div class=\"wp-block-cover alignfull $class on-dark has-blanc-color has-text-color\">$tag<span aria-hidden=\"true\" class=\"wp-block-cover__background has-noir-background-color has-background-dim-60 has-background-dim\"></span><div class=\"wp-block-cover__inner-container\">\n$inner</div></div>\n<!-- /wp:cover -->\n\n";
	}

	private function section( string $inner, string $class = '' ): string {
		$class = trim( 'home-section ' . $class );
		return "<!-- wp:group {\"align\":\"full\",\"className\":\"$class\"} -->\n<div class=\"wp-block-group alignfull $class\">\n$inner</div>\n<!-- /wp:group -->\n\n";
	}

	private function columns( array $columns, string $class = '', string $align = '' ): string {
		$att = array_filter( array( 'verticalAlignment' => $align, 'className' => $class ) );
		$out = '<!-- wp:columns' . ( $att ? ' ' . wp_json_encode( $att ) : '' ) . " -->\n<div class=\"wp-block-columns" . ( $align ? " are-vertically-aligned-$align" : '' ) . ( $class ? " $class" : '' ) . '">';
		foreach ( $columns as $column ) {
			$out .= '<!-- wp:column' . ( $align ? ' {"verticalAlignment":"' . $align . '"}' : '' ) . " -->\n<div class=\"wp-block-column" . ( $align ? " is-vertically-aligned-$align" : '' ) . "\">$column</div>\n<!-- /wp:column -->";
		}
		return $out . "</div>\n<!-- /wp:columns -->\n";
	}

	private function home( array $t, string $lang ): string {
		$this->lang = $lang;
		$url   = fn( $key ) => $this->link( $key, $lang );
		$block = static fn( $name, $att = array() ) => "<!-- wp:elysea/$name " . ( $att ? wp_json_encode( $att, JSON_UNESCAPED_UNICODE ) . ' ' : '' ) . "/-->\n";

		$out = $this->cover(
			'hero',
			'hero',
			$this->heading( $t['hero'][0], 1 ) . $this->paragraph( $t['hero'][1], $lang )
			. $this->buttons( array( array( $t['hero'][2], $url( 'services' ), false ), array( $t['hero'][3], $url( 'reservation' ), true ) ) )
		);

		$intro = $this->heading( $t['intro'][0] );
		foreach ( $t['intro'][1] as $text ) {
			$intro .= $this->paragraph( $text, $lang );
		}
		$intro .= $this->buttons( array( array( $t['intro'][2], $url( 'centre' ), true ) ) );
		$out   .= $this->section( $this->columns( array( $intro, $this->image( 'accueil', 'has-ecrin' ) ), '', 'center' ) );
		$out   .= $this->section( $block( 'signatures', array( 'heading' => $t['signature'][0] ) ) . $this->buttons( array( array( $t['hero'][2], $url( 'services' ), true ) ) ) . $block( 'guide', array( 'compact' => true, 'heading' => $t['guide'][0] ) ), 'phares' );
		$out   .= $this->cover( 'spa', 'immersif', $this->heading( $t['spa'][0] ) . $this->paragraph( $t['spa'][1], $lang ) . $this->buttons( array( array( $t['spa'][2], $url( 'spa-bien-etre' ), true ) ), true ) );

		$points = array_map( fn( $point ) => $this->heading( $point[0], 3 ) . $this->paragraph( $point[1], $lang ), $t['expertise'][1] );
		$out   .= $this->section( $this->heading( $t['expertise'][0] ) . $this->columns( $points ), 'relief' );
		$out   .= $block( 'medical', array( 'heading' => $t['medical'][0], 'text' => $t['medical'][1], 'align' => 'full' ) );
		$out   .= $block( 'avis', array( 'align' => 'full' ) );
		return $out . $block( 'appel', array( 'heading' => $t['cta'][0], 'text' => $t['cta'][1], 'align' => 'full' ) );
	}

	/** Place des photos dans un texte, avant le énième intertitre. */
	private function with_photos( string $body, array $photos ): string {
		$parts = preg_split( '/(?=<!-- wp:heading -->)/', $body );
		foreach ( $photos as $rank => $key ) {
			// La première partie est vide lorsque le texte commence par un intertitre.
			$at = '' === trim( $parts[0] ) ? $rank : $rank - 1;
			if ( isset( $parts[ $at ] ) ) {
				$parts[ $at ] = $this->image( $key ) . "\n" . $parts[ $at ];
			}
		}
		return implode( '', $parts );
	}

	private function configure(): void {
		$fr = $this->ids['fr'];
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $fr['accueil'] );
		update_option( 'page_for_posts', $fr['journal'] );
		update_option( 'wp_page_for_privacy_policy', $fr['confidentialite'] );
		update_option( 'timezone_string', 'Europe/Brussels' );
		update_option( 'date_format', 'j F Y' );
		update_option( 'default_comment_status', 'closed' );
		update_option( 'default_ping_status', 'closed' );
		// Tous les réglages, valeurs par défaut comprises : le filtre du formulaire vide les champs absents.
		$settings = array();
		foreach ( elysea_settings_fields() as $fields ) {
			foreach ( array_keys( $fields ) as $name ) {
				$settings[ $name ] = elysea_opt( $name );
			}
		}
		foreach ( array( 'booking' => 'reservation', 'contact' => 'contact', 'prices' => 'tarifs', 'services' => 'services', 'guide' => 'guide', 'vouchers' => 'bons' ) as $name => $key ) {
			if ( empty( $settings[ 'page_' . $name ] ) ) {
				$settings[ 'page_' . $name ] = $fr[ $key ];
			}
		}
		update_option( 'elysea_settings', $settings );
		if ( function_exists( 'PLL' ) && PLL() ) {
			PLL()->model->languages->clean_cache();
		}
	}

	private function menus(): void {
		$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
		$assigned  = array();
		foreach ( $this->data['menus'] as $location => $tree ) {
			foreach ( $this->langs as $lang ) {
				$name = 'Écrin ' . $location . ' ' . strtoupper( $lang );
				$menu = wp_get_nav_menu_object( $name );
				$id   = $menu ? $menu->term_id : wp_create_nav_menu( $name );
				if ( ! $menu ) {
					foreach ( $tree as $key => $children ) {
						$parent = $this->menu_item( $id, $lang, is_array( $children ) ? $key : $children );
						foreach ( is_array( $children ) ? $children : array() as $child ) {
							$this->menu_item( $id, $lang, $child, $parent );
						}
					}
				}
				$assigned[ $location ][ $lang ] = $id;
				if ( 'fr' === $lang ) {
					$locations[ $location ] = $id;
				}
			}
		}
		set_theme_mod( 'nav_menu_locations', $locations );
		if ( function_exists( 'PLL' ) && PLL() ) {
			$menus = (array) PLL()->options['nav_menus'];
			$menus[ get_stylesheet() ] = $assigned;
			PLL()->options['nav_menus'] = $menus;
			PLL()->options->save();
		}
	}

	private function menu_item( int $menu, string $lang, string $key, int $parent = 0 ): int {
		$post = get_post( $this->ids[ $lang ][ $key ] );
		return (int) wp_update_nav_menu_item(
			$menu,
			0,
			array(
				'menu-item-title'     => $this->texts[ $lang ]['menu'][ $key ] ?? '',
				'menu-item-object'    => $post->post_type,
				'menu-item-object-id' => $post->ID,
				'menu-item-type'      => 'post_type',
				'menu-item-parent-id' => $parent,
				'menu-item-status'    => 'publish',
			)
		);
	}
}

add_action(
	'elysea_settings_after',
	static function () {
		?>
		<hr><h2>Contenu de départ</h2>
		<p>Crée les pages, prestations, articles, images et menus en français, anglais et néerlandais (activez d’abord Polylang). Les contenus déjà créés ne sont pas modifiés.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="elysea_seed">
			<?php wp_nonce_field( 'elysea_seed' ); ?>
			<button class="button">Installer le contenu de départ</button>
		</form>
		<?php
	}
);

add_action(
	'admin_post_elysea_seed',
	static function () {
		check_admin_referer( 'elysea_seed' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Accès refusé.', 403 );
		}
		if ( Elysea_Seeder::problem() ) {
			wp_die( esc_html( Elysea_Seeder::problem() ), '', array( 'back_link' => true ) );
		}
		( new Elysea_Seeder() )->run();
		wp_safe_redirect( admin_url( 'options-general.php?page=elysea&settings-updated=true' ) );
		exit;
	}
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'elysea seed', static function () {
		if ( Elysea_Seeder::problem() ) {
			WP_CLI::error( Elysea_Seeder::problem() );
		}
		WP_CLI::success( ( new Elysea_Seeder() )->run() );
	} );
}
