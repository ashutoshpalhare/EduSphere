<?php
/**
 * Search results template.
 *
 * Uses the main WordPress search query so native search exclusions,
 * pagination and query variables continue to work as configured.
 *
 * @package Trimurti
 */

get_header();
?>

<main id="primary">
	<header class="page-header-simple">
		<div class="container-8xl">
			<h1><?php esc_html_e( 'Search Results', 'trimurti' ); ?></h1>
			<p style="margin-top:1rem;color:rgba(250,245,236,0.7);">
				<?php
				printf(
					esc_html__( 'Results for: %s', 'trimurti' ),
					esc_html( get_search_query() )
				);
				?>
			</p>
		</div>
	</header>

	<div class="container-8xl">
		<div class="content-wrap wide">
			<div style="max-width:42rem;margin:0 auto 2rem;">
				<?php get_search_form(); ?>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="archive-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						$thumb = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'trimurti-blog-card' ) : '';
						?>
						<article class="blog-card">
							<a href="<?php the_permalink(); ?>" class="blog-card__image-wrap img-zoom">
								<?php if ( $thumb ) : ?>
									<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" />
								<?php endif; ?>
							</a>
							<div class="blog-card__body">
								<div class="blog-card__meta">
									<span><?php trimurti_icon( 'calendar' ); ?> <?php echo esc_html( get_the_date() ); ?></span>
								</div>
								<h2 class="blog-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="blog-card__excerpt"><?php echo esc_html( trimurti_trim( get_the_excerpt(), 24 ) ); ?></p>
								<a href="<?php the_permalink(); ?>" class="blog-card__link">
									<?php esc_html_e( 'Read More', 'trimurti' ); ?>
									<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
								</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<nav class="pagination-nav" aria-label="<?php esc_attr_e( 'Search results pages', 'trimurti' ); ?>">
					<?php
					echo paginate_links( array(
						'total'     => (int) $GLOBALS['wp_query']->max_num_pages,
						'prev_text' => __( '&laquo; Previous', 'trimurti' ),
						'next_text' => __( 'Next &raquo;', 'trimurti' ),
					) );
					?>
				</nav>
			<?php else : ?>
				<p><?php esc_html_e( 'No results matched your search. Try a different keyword.', 'trimurti' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
