<?php
/**
 * The main template file — fallback used when no more specific
 * template (front-page.php, page.php, single.php, archive.php, 404.php)
 * matches the current request. Every WordPress theme requires an index.php.
 *
 * @package Trimurti
 */

get_header();
?>

<main id="primary">
	<header class="page-header-simple">
		<div class="container-8xl">
			<h1><?php echo is_home() ? esc_html__( 'Latest Posts', 'trimurti' ) : wp_kses_post( get_the_archive_title() ); ?></h1>
		</div>
	</header>

	<div class="container-8xl">
		<div class="content-wrap wide">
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
								<h3 class="blog-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="blog-card__excerpt"><?php echo esc_html( trimurti_trim( get_the_excerpt(), 20 ) ); ?></p>
								<a href="<?php the_permalink(); ?>" class="blog-card__link">
									<?php esc_html_e( 'Read More', 'trimurti' ); ?>
									<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
								</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<nav class="pagination-nav" aria-label="<?php esc_attr_e( 'Posts navigation', 'trimurti' ); ?>">
					<?php
					echo paginate_links( array(
						'prev_text' => __( '&laquo; Previous', 'trimurti' ),
						'next_text' => __( 'Next &raquo;', 'trimurti' ),
					) );
					?>
				</nav>
			<?php else : ?>
				<p><?php esc_html_e( 'Nothing found here yet.', 'trimurti' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
