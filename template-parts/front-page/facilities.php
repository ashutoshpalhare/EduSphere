<?php
/**
 * Front page — Facilities section (#facilities).
 * Pulls from the `trimurti_facility` Custom Post Type, ordered by menu_order
 * (the "Order" field on each Facility's edit screen). Each facility can
 * also have a Description (shown in the preview lightbox) and an Icon
 * badge — see the "Facility Details" meta box in inc/meta-boxes.php.
 *
 * @package Trimurti
 */

$facilities_query = new WP_Query( array(
	'post_type'      => 'trimurti_facility',
	'posts_per_page' => 8,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'no_found_rows'  => true,
) );
$facilities = $facilities_query->posts;
?>
<section id="facilities" class="facilities-section">
	<div class="container-8xl">

		<div class="facilities-head">
			<div class="reveal section-heading">
				<p class="eyebrow"><?php echo esc_html( trimurti_home( 'sections.facilities.eyebrow' ) ); ?></p>
				<h2 class="section-heading__title"><?php echo esc_html( trimurti_home( 'sections.facilities.title' ) ); ?></h2>
				<?php if ( trimurti_home( 'sections.facilities.description' ) ) : ?>
					<p class="section-heading__desc"><?php echo esc_html( trimurti_home( 'sections.facilities.description' ) ); ?></p>
				<?php endif; ?>
			</div>
			<div class="reveal" style="transition-delay:100ms;">
				<a href="#facilities" class="section-link">
					<?php esc_html_e( 'Explore Our Facilities', 'trimurti' ); ?>
					<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
				</a>
			</div>
		</div>

		<?php if ( $facilities ) : ?>
			<div class="facilities-grid">
				<?php foreach ( $facilities as $i => $facility ) :
					$is_feature  = ( 0 === $i );
					$size        = $is_feature ? 'trimurti-facility-feature' : 'trimurti-facility';
					$thumb_id    = get_post_thumbnail_id( $facility->ID );
					$img         = $thumb_id ? wp_get_attachment_image_src( $thumb_id, $size ) : false;
					$full        = $thumb_id ? wp_get_attachment_image_src( $thumb_id, 'full' ) : false;
					$alt         = $thumb_id ? get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) : '';
					$terms       = get_the_terms( $facility->ID, 'facility_category' );
					$category    = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
					$description = get_post_meta( $facility->ID, '_trimurti_facility_description', true );
					$icon        = get_post_meta( $facility->ID, '_trimurti_facility_icon', true );
					?>
					<div class="reveal" style="transition-delay: <?php echo esc_attr( $i * 80 ); ?>ms;">
						<button
							type="button"
							class="facility-tile img-zoom <?php echo $is_feature ? 'facility-tile--feature' : ''; ?>"
							data-full="<?php echo esc_url( $full ? $full[0] : ( $img ? $img[0] : '' ) ); ?>"
							data-alt="<?php echo esc_attr( $alt ? $alt : get_the_title( $facility ) ); ?>"
							data-category="<?php echo esc_attr( $category ); ?>"
							data-caption="<?php echo esc_attr( get_the_title( $facility ) ); ?>"
							data-description="<?php echo esc_attr( $description ); ?>"
							aria-label="<?php echo esc_attr( sprintf( __( 'Preview %s', 'trimurti' ), get_the_title( $facility ) ) ); ?>"
						>
							<?php if ( $img ) : ?>
								<?php echo wp_get_attachment_image( $thumb_id, $size, false, array( 'alt' => $alt ? $alt : get_the_title( $facility ), 'loading' => 'lazy' ) ); ?>
							<?php endif; ?>
							<div class="facility-tile__overlay"></div>
							<?php if ( $icon ) : ?>
								<div class="facility-tile__icon-badge"><?php trimurti_icon( $icon ); ?></div>
							<?php endif; ?>
							<div class="facility-tile__content">
								<?php if ( $category ) : ?><span class="facility-category"><?php echo esc_html( $category ); ?></span><?php endif; ?>
								<h3 class="facility-title"><?php echo esc_html( get_the_title( $facility ) ); ?></h3>
							</div>
						</button>
					</div>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="description" style="margin-top:2rem;">
				<?php esc_html_e( 'No facilities added yet — add some under the "Facilities" menu in the admin sidebar.', 'trimurti' ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>

<div class="lightbox" id="facilities-lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Facility image preview', 'trimurti' ); ?>">
	<div class="lightbox__backdrop"></div>
	<button type="button" class="lightbox__close" aria-label="<?php esc_attr_e( 'Close preview', 'trimurti' ); ?>"><?php trimurti_icon( 'x' ); ?></button>
	<button type="button" class="lightbox__prev" aria-label="<?php esc_attr_e( 'Previous image', 'trimurti' ); ?>"><?php trimurti_icon( 'chevron-left' ); ?></button>
	<button type="button" class="lightbox__next" aria-label="<?php esc_attr_e( 'Next image', 'trimurti' ); ?>"><?php trimurti_icon( 'chevron-right' ); ?></button>
	<div class="lightbox__body">
		<img class="lightbox__image" src="" alt="" />
		<div class="lightbox__caption" aria-live="polite" aria-atomic="true">
			<p class="cat"></p>
			<h3 class="title"></h3>
			<p class="desc"></p>
		</div>
	</div>
</div>
