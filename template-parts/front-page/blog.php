<?php
/**
 * Front page — Blog grid section (#blog). Uses native WordPress Posts.
 *
 * @package Trimurti
 */

$blog_query = new WP_Query( array(
	'post_type'      => 'post',
	'posts_per_page' => 3,
	'no_found_rows'  => true,
	'ignore_sticky_posts' => true,
) );
$posts = $blog_query->posts;
?>
<section id="blog" class="blog-section">
	<div class="container-8xl">

		<div class="blog-head">
			<div class="reveal section-heading">
				<p class="eyebrow"><?php echo esc_html( trimurti_home( 'sections.blog.eyebrow' ) ); ?></p>
				<h2 class="section-heading__title"><?php echo esc_html( trimurti_home( 'sections.blog.title' ) ); ?></h2>
				<?php if ( trimurti_home( 'sections.blog.description' ) ) : ?>
					<p class="section-heading__desc"><?php echo esc_html( trimurti_home( 'sections.blog.description' ) ); ?></p>
				<?php endif; ?>
			</div>
			<div class="reveal" style="transition-delay:100ms;">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ? get_post_type_archive_link( 'post' ) : home_url( '/blog/' ) ); ?>" class="section-link">
					<?php esc_html_e( 'View All Articles', 'trimurti' ); ?>
					<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
				</a>
			</div>
		</div>

		<?php if ( $posts ) : ?>
			<div class="blog-grid">
				<?php foreach ( $posts as $i => $post ) :
					setup_postdata( $post );
					$thumb_id = get_post_thumbnail_id( $post->ID );
					$img      = $thumb_id ? wp_get_attachment_image_src( $thumb_id, 'trimurti-blog-card' ) : false;
					$alt      = $thumb_id ? get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) : '';
					$cats     = get_the_category( $post->ID );
					$cat_name = ! empty( $cats ) ? $cats[0]->name : __( 'Blog', 'trimurti' );
					?>
					<div class="reveal" style="transition-delay: <?php echo esc_attr( $i * 100 ); ?>ms;">
						<article class="blog-card">
							<a href="<?php echo esc_url( get_permalink( $post ) ); ?>" class="blog-card__image-wrap img-zoom">
								<?php if ( $img ) : ?>
									<img src="<?php echo esc_url( $img[0] ); ?>" alt="<?php echo esc_attr( $alt ? $alt : get_the_title( $post ) ); ?>" loading="lazy" />
								<?php endif; ?>
								<span class="blog-card__category"><?php echo esc_html( $cat_name ); ?></span>
							</a>
							<div class="blog-card__body">
								<div class="blog-card__meta">
									<span><?php trimurti_icon( 'calendar' ); ?> <?php echo esc_html( get_the_date( '', $post ) ); ?></span>
								</div>
								<h3 class="blog-card__title">
									<a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a>
								</h3>
								<p class="blog-card__excerpt"><?php echo esc_html( trimurti_trim( get_the_excerpt( $post ), 22 ) ); ?></p>
								<a href="<?php echo esc_url( get_permalink( $post ) ); ?>" class="blog-card__link">
									<?php esc_html_e( 'Read Article', 'trimurti' ); ?>
									<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
								</a>
							</div>
						</article>
					</div>
				<?php endforeach; wp_reset_postdata(); ?>
			</div>
		<?php else : ?>
			<p class="description" style="margin-top:2rem;">
				<?php esc_html_e( 'No blog posts published yet — add some under the "Posts" menu in the admin sidebar.', 'trimurti' ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>
