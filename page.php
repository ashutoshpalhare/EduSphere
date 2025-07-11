<?php
/**
 * The template for displaying all pages.
 *
 * @package Trimurti
 */

get_header();
?>

<main id="primary">
	<header class="page-header-simple">
		<div class="container-8xl">
			<?php while ( have_posts() ) : the_post(); ?>
				<h1><?php the_title(); ?></h1>
			<?php endwhile; ?>
		</div>
	</header>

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
</main>

<?php
get_footer();
