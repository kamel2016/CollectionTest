<?php
/**
 * Fiche prestation.
 *
 * @package Elysea
 */

get_header();
while ( have_posts() ) :
	the_post();
	$elysea_id      = get_the_ID();
	$elysea_ready   = function_exists( 'elysea_meta' );
	$elysea_medical = $elysea_ready && elysea_is_medical( $elysea_id );
	$elysea_booking = elysea_theme_booking( $elysea_id );
	$elysea_prices  = $elysea_ready ? elysea_price_table( $elysea_id ) : '';
	$elysea_label   = elysea_theme_booking_label( $elysea_id );

	add_action(
		'elysea_page_header',
		static function () use ( $elysea_id, $elysea_ready, $elysea_medical, $elysea_booking, $elysea_label ) {
			if ( $elysea_ready ) {
				$facts = array_filter( array( elysea_summary( $elysea_id ), elysea_meta( $elysea_id, 'practitioner' ) ) );
				if ( $facts ) {
					echo '<ul class="facts"><li>' . implode( '</li><li>', array_map( 'esc_html', $facts ) ) . '</li></ul>';
				}
			}
			if ( $elysea_booking ) {
				printf( '<p><a class="button%s" href="%s" data-track="booking_click">%s</a></p>', $elysea_medical ? ' button--ghost' : '', esc_url( $elysea_booking ), esc_html( $elysea_label ) );
			}
		}
	);
	elysea_page_header( get_the_title(), has_excerpt() ? get_the_excerpt() : '', (int) get_post_thumbnail_id() );
	echo $elysea_ready ? elysea_overview( $elysea_id ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput
	?>
	<article class="soin">
		<div class="soin__main">
			<div class="soin__content"><?php the_content(); ?></div>
			<?php
			if ( $elysea_ready ) {
				elysea_list_section( __( 'Informations pratiques', 'elysea-premium' ), elysea_lines( $elysea_id, 'infos' ) );
				elysea_list_section( __( 'Précautions avant et après', 'elysea-premium' ), elysea_lines( $elysea_id, 'precautions' ) );
				elysea_list_section( __( 'Contre-indications', 'elysea-premium' ), elysea_lines( $elysea_id, 'contre' ) );
				$elysea_faq = elysea_rows( $elysea_id, 'faq' );
				if ( $elysea_faq ) {
					echo '<section><h2>' . esc_html__( 'Questions fréquentes', 'elysea-premium' ) . '</h2>';
					foreach ( $elysea_faq as $elysea_row ) {
						echo '<details><summary>' . esc_html( $elysea_row['q'] ) . '</summary>' . wp_kses_post( wpautop( esc_html( $elysea_row['a'] ) ) ) . '</details>';
					}
					echo '</section>';
				}
			}
			?>
			<p class="note"><?php echo esc_html( elysea_dates( $elysea_id ) ); ?></p>
		</div>
		<aside class="soin__aside">
			<div class="ecrin">
				<h2><?php echo esc_html( $elysea_prices ? __( 'Durées et tarifs', 'elysea-premium' ) : __( 'Rendez-vous', 'elysea-premium' ) ); ?></h2>
				<?php
				if ( $elysea_prices ) {
					echo $elysea_prices . elysea_price_note(); // phpcs:ignore WordPress.Security.EscapeOutput
				} elseif ( $elysea_medical ) {
					echo '<p>' . esc_html__( 'Les honoraires et les modalités vous sont communiqués par le médecin lors de la consultation.', 'elysea-premium' ) . '</p>';
				}
				if ( $elysea_booking ) {
					printf( '<p><a class="button" href="%s" data-track="booking_click">%s</a></p>', esc_url( $elysea_booking ), esc_html( $elysea_label ) );
				}
				if ( elysea_theme_url( 'contact' ) ) {
					printf( '<p><a class="link" href="%s">%s</a></p>', esc_url( elysea_theme_url( 'contact' ) ), esc_html__( 'Poser une question', 'elysea-premium' ) );
				}
				?>
			</div>
		</aside>
	</article>
	<?php
	$elysea_gallery = $elysea_ready ? wp_parse_id_list( elysea_meta( $elysea_id, 'gallery' ) ) : array();
	if ( $elysea_gallery ) {
		echo '<section class="gallery" aria-label="' . esc_attr__( 'Galerie', 'elysea-premium' ) . '">';
		foreach ( $elysea_gallery as $elysea_image ) {
			echo '<a href="' . esc_url( (string) wp_get_attachment_image_url( $elysea_image, 'full' ) ) . '" data-zoom>' . wp_get_attachment_image( $elysea_image, 'medium_large', false, array( 'sizes' => '(min-width: 800px) 33vw, 92vw' ) ) . '</a>';
		}
		echo '</section>';
	}
	$elysea_related = $elysea_ready ? elysea_related( $elysea_id ) : array();
	if ( $elysea_related ) {
		echo '<section class="section"><h2>' . esc_html__( 'À associer à ce soin', 'elysea-premium' ) . '</h2>' . elysea_cards( $elysea_related ) . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
endwhile;
get_footer();
