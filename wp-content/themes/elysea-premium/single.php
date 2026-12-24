<?php
/**
 * Article du journal.
 *
 * @package Elysea
 */

get_header();
while ( have_posts() ) :
	the_post();
	elysea_page_header( get_the_title(), has_excerpt() ? get_the_excerpt() : '', (int) get_post_thumbnail_id() );
	?>
	<article class="flow">
		<?php the_content(); ?>
		<?php
		$elysea_sources = function_exists( 'elysea_lines' ) ? elysea_lines( get_the_ID(), 'sources' ) : array();
		if ( $elysea_sources ) {
			echo '<h2>' . esc_html__( 'Sources', 'elysea-premium' ) . '</h2><ul>';
			foreach ( $elysea_sources as $elysea_source ) {
				[ $elysea_name, $elysea_link ] = array_map( 'trim', explode( '|', $elysea_source . '|' ) );
				echo '<li>' . ( $elysea_link ? '<a href="' . esc_url( $elysea_link ) . '" rel="noopener">' . esc_html( $elysea_name ) . '</a>' : esc_html( $elysea_name ) ) . '</li>';
			}
			echo '</ul>';
		}
		?>
		<p class="note">
			<?php
			/* translators: %s: date */
			echo esc_html( sprintf( __( 'Publié le %s', 'elysea-premium' ), get_the_date() ) . '. ' . elysea_dates( get_the_ID() ) );
			?>
		</p>
		<?php if ( elysea_theme_booking() ) : ?>
			<p><a class="button" href="<?php echo esc_url( elysea_theme_booking() ); ?>" data-track="booking_click"><?php esc_html_e( 'Prendre rendez-vous', 'elysea-premium' ); ?></a></p>
		<?php endif; ?>
	</article>
	<?php
endwhile;
get_footer();
