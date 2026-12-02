<?php
/**
 * Front page — Testimonials section.
 * Pulls from the `trimurti_testimonial` Custom Post Type.
 *
 * @package Trimurti
 */

$testimonials_query = new WP_Query( array(
	'post_type'      => 'trimurti_testimonial',
	'posts_per_page' => 10,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'no_found_rows'  => true,
) );
$testimonials = $testimonials_query->posts;
?>
<section class="testimonials-section">
	<div class="testimonials-section__glow"></div>
	<div class="container-8xl">

		<div class="reveal testimonials-head">
			<p class="eyebrow-light"><?php echo esc_html( trimurti_home( 'sections.testimonials.eyebrow' ) ); ?></p>
			<h2><?php echo esc_html( trimurti_home( 'sections.testimonials.title' ) ); ?></h2>
			<div class="testimonials-head__divider"></div>
		</div>

		<?php if ( $testimonials ) : ?>
			<div class="reveal testimonials-wrap" style="transition-delay:100ms;" role="region" aria-roledescription="<?php esc_attr_e( 'carousel', 'trimurti' ); ?>" aria-label="<?php esc_attr_e( 'Testimonials', 'trimurti' ); ?>">

				<div class="testimonial-card">
					<div class="testimonial-card__quote-icon"><?php trimurti_icon( 'quote' ); ?></div>

					<?php foreach ( $testimonials as $i => $testimonial ) :
						$photo_id = get_post_thumbnail_id( $testimonial->ID );
						$photo    = $photo_id ? wp_get_attachment_image_src( $photo_id, 'trimurti-avatar' ) : false;
						$alt      = $photo_id ? get_post_meta( $photo_id, '_wp_attachment_image_alt', true ) : '';
						$relationship = get_post_meta( $testimonial->ID, '_trimurti_relationship', true );
						$rating       = (int) get_post_meta( $testimonial->ID, '_trimurti_rating', true );
						if ( $rating < 1 || $rating > 5 ) {
							$rating = 5;
						}
						?>
						<div
							class="testimonial-slide"
							role="group"
							aria-roledescription="<?php esc_attr_e( 'slide', 'trimurti' ); ?>"
							aria-label="<?php echo esc_attr( sprintf( __( 'Testimonial %1$d of %2$d', 'trimurti' ), $i + 1, count( $testimonials ) ) ); ?>"
							aria-hidden="<?php echo 0 === $i ? 'false' : 'true'; ?>"
							<?php echo 0 === $i ? '' : 'style="display:none;"'; ?>
						>
							<div class="testimonial-stars">
								<?php for ( $s = 0; $s < 5; $s++ ) : ?>
									<span class="<?php echo $s < $rating ? 'is-filled' : 'is-empty'; ?>"><?php trimurti_icon( 'star' ); ?></span>
								<?php endfor; ?>
							</div>
							<blockquote>
								<p class="testimonial-text">&ldquo;<?php echo esc_html( trimurti_trim( $testimonial->post_content, 60 ) ); ?>&rdquo;</p>
							</blockquote>
							<div class="testimonial-person">
								<?php if ( $photo ) : ?>
									<?php echo wp_get_attachment_image( $photo_id, 'trimurti-avatar', false, array( 'class' => 'testimonial-avatar', 'alt' => $alt ? $alt : get_the_title( $testimonial ), 'loading' => 'lazy' ) ); ?>
								<?php endif; ?>
								<div>
									<p class="testimonial-name"><?php echo esc_html( get_the_title( $testimonial ) ); ?></p>
									<p class="testimonial-relationship"><?php echo esc_html( $relationship ); ?></p>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="testimonial-controls">
					<button type="button" class="testimonial-arrow testimonial-arrow--prev" aria-label="<?php esc_attr_e( 'Previous testimonial', 'trimurti' ); ?>"><?php trimurti_icon( 'chevron-left' ); ?></button>
					<div class="testimonial-dots">
						<?php foreach ( $testimonials as $i => $testimonial ) : ?>
							<button type="button" class="testimonial-dot <?php echo 0 === $i ? 'is-active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Go to testimonial %d', 'trimurti' ), $i + 1 ) ); ?>"></button>
						<?php endforeach; ?>
					</div>
					<button type="button" class="testimonial-arrow testimonial-arrow--next" aria-label="<?php esc_attr_e( 'Next testimonial', 'trimurti' ); ?>"><?php trimurti_icon( 'chevron-right' ); ?></button>
					<button type="button" class="testimonial-autoplay-toggle" aria-pressed="false"><?php esc_html_e( 'Pause autoplay', 'trimurti' ); ?></button>
					<span class="screen-reader-text testimonial-announcement" aria-live="polite" aria-atomic="true"></span>
				</div>
			</div>
		<?php else : ?>
			<p class="description" style="text-align:center;color:rgba(250,245,236,0.7);margin-top:2rem;">
				<?php esc_html_e( 'No testimonials added yet — add some under the "Testimonials" menu in the admin sidebar.', 'trimurti' ); ?>
			</p>
		<?php endif; ?>

	</div>
</section>
