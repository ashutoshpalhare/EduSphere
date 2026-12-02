<?php
/**
 * The template for displaying all pages.
 *
 * Elementor's own Full Width and Canvas page templates remain available
 * through Elementor. For pages built with Elementor but using the theme's
 * Default template, render the builder content without the theme's narrow
 * generic-page wrapper or duplicate title/featured image.
 *
 * @package Trimurti
 */

$is_elementor_page = 'builder' === get_post_meta( get_queried_object_id(), '_elementor_edit_mode', true );

get_header();
?>

<main id="primary"<?php echo $is_elementor_page ? ' class="elementor-page-content"' : ''; ?>>
	<?php if ( ! $is_elementor_page ) : ?>
		<header class="page-header-simple">
			<div class="container-8xl">
				<?php while ( have_posts() ) : the_post(); ?>
					<h1><?php the_title(); ?></h1>
				<?php endwhile; ?>
			</div>
		</header>
	<?php endif; ?>

	<?php if ( $is_elementor_page ) : ?>
		<?php
		rewind_posts();
		while ( have_posts() ) :
			the_post();
			the_content();

			wp_link_pages( array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'trimurti' ),
				'after'  => '</div>',
			) );

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	<?php else : ?>
		<div class="container-8xl">
			<div class="content-wrap">
				<?php
				rewind_posts();
				while ( have_posts() ) :
					the_post();
					if ( has_post_thumbnail() ) {
						echo '<div class="img-zoom">';
						the_post_thumbnail( 'trimurti-wide' );
						echo '</div>';
					}
					the_content();

					wp_link_pages( array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'trimurti' ),
						'after'  => '</div>',
					) );

					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
				endwhile;
				?>
			</div>
		</div>
	<?php endif; ?>
</main>

<?php
get_footer();
