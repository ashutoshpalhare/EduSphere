<?php
/**
 * The template for displaying single blog posts.
 *
 * @package Trimurti
 */

get_header();
?>

<main id="primary">
	<?php while ( have_posts() ) : the_post(); ?>

		<header class="page-header-simple">
			<div class="container-8xl">
				<?php
				$cats = get_the_category();
				if ( ! empty( $cats ) ) {
					echo '<p class="eyebrow-light" style="margin-bottom:1rem;">' . esc_html( $cats[0]->name ) . '</p>';
				}
				?>
				<h1><?php the_title(); ?></h1>
				<p style="margin-top:1rem;color:rgba(250,245,236,0.7);font-size:0.875rem;">
					<?php trimurti_icon( 'calendar' ); ?>
					<?php echo esc_html( get_the_date() ); ?>
					&nbsp;&middot;&nbsp;
					<?php esc_html_e( 'By', 'trimurti' ); ?> <?php the_author(); ?>
				</p>
			</div>
		</header>

		<div class="container-8xl">
			<div class="content-wrap">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="img-zoom" style="margin-bottom:2rem;">
						<?php the_post_thumbnail( 'trimurti-wide' ); ?>
					</div>
				<?php endif; ?>

				<?php the_content(); ?>

				<?php
				wp_link_pages( array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'trimurti' ),
					'after'  => '</div>',
				) );
				?>

				<?php
				$tags = get_the_tags();
				if ( $tags ) {
					echo '<p style="margin-top:2rem;font-size:0.875rem;color:var(--navy-500);">' . esc_html__( 'Tagged:', 'trimurti' ) . ' ';
					$names = wp_list_pluck( $tags, 'name' );
					echo esc_html( implode( ', ', $names ) );
					echo '</p>';
				}
				?>
			</div>
		</div>

		<?php if ( comments_open() || get_comments_number() ) : ?>
			<?php comments_template(); ?>
		<?php endif; ?>

	<?php endwhile; ?>
</main>

<?php
get_footer();
