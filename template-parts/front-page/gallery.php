<?php
/**
 * Front page — Gallery section (#gallery).
 * Pulls from the `trimurti_gallery` Custom Post Type. Each Gallery Item
 * post can now hold one or more images (see the "Gallery Images" meta
 * box in inc/meta-boxes.php) — every image becomes its own tile here,
 * using the parent post's Title as the caption and its Gallery Category
 * as the label.
 *
 * @package Trimurti
 */

$gallery_query = new WP_Query( array(
	'post_type'      => 'trimurti_gallery',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'no_found_rows'  => true,
) );

$gallery_tiles = array();

foreach ( $gallery_query->posts as $item ) {
	$image_ids = trimurti_get_gallery_image_ids( $item->ID );
	if ( empty( $image_ids ) ) {
		continue;
	}

	$terms    = get_the_terms( $item->ID, 'gallery_category' );
	$category = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	$title    = get_the_title( $item );

	foreach ( $image_ids as $image_id ) {
		$gallery_tiles[] = array(
			'image_id' => $image_id,
			'category' => $category,
			'caption'  => $title,
		);

		if ( count( $gallery_tiles ) >= 8 ) {
			break 2;
		}
	}
}
?>
<section id="gallery" class="gallery-section">
	<div class="container-8xl">

		<div class="facilities-head">
			<div class="reveal section-heading">
				<p class="eyebrow"><?php echo esc_html( trimurti_home( 'sections.gallery.eyebrow' ) ); ?></p>
				<h2 class="section-heading__title"><?php echo esc_html( trimurti_home( 'sections.gallery.title' ) ); ?></h2>
				<?php if ( trimurti_home( 'sections.gallery.description' ) ) : ?>
					<p class="section-heading__desc"><?php echo esc_html( trimurti_home( 'sections.gallery.description' ) ); ?></p>
				<?php endif; ?>
			</div>
			<div class="reveal" style="transition-delay:100ms;">
				<a href="#gallery" class="section-link">
					<?php esc_html_e( 'View Full Gallery', 'trimurti' ); ?>
					<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
				</a>
			</div>
		</div>

		<?php if ( $gallery_tiles ) : ?>
			<div class="gallery-grid">
				<?php foreach ( $gallery_tiles as $i => $tile ) :
					$is_feature = ( 0 === $i );
					$size       = $is_feature ? 'trimurti-facility-feature' : 'trimurti-gallery';
					$image_id   = $tile['image_id'];
					$img        = wp_get_attachment_image_src( $image_id, $size );
					$full       = wp_get_attachment_image_src( $image_id, 'trimurti-gallery-full' );
					$alt        = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
					if ( ! $img ) {
						continue;
					}
					?>
					<div class="reveal" style="transition-delay: <?php echo esc_attr( $i * 80 ); ?>ms;">
						<button
							type="button"
							class="gallery-tile img-zoom <?php echo $is_feature ? 'gallery-tile--feature' : ''; ?>"
							data-full="<?php echo esc_url( $full ? $full[0] : $img[0] ); ?>"
							data-alt="<?php echo esc_attr( $alt ? $alt : $tile['caption'] ); ?>"
							data-category="<?php echo esc_attr( $tile['category'] ); ?>"
							data-caption="<?php echo esc_attr( $tile['caption'] ); ?>"
							aria-label="<?php echo esc_attr( sprintf( __( 'Open %s in lightbox', 'trimurti' ), $tile['caption'] ) ); ?>"
						>
							<?php echo wp_get_attachment_image( $image_id, $size, false, array( 'alt' => $alt ? $alt : $tile['caption'], 'loading' => 'lazy' ) ); ?>
							<div class="gallery-tile__overlay"></div>
							<div class="gallery-tile__zoom"><?php trimurti_icon( 'zoom-in' ); ?></div>
							<div class="gallery-tile__content">
								<?php if ( $tile['category'] ) : ?><span class="gallery-category"><?php echo esc_html( $tile['category'] ); ?></span><?php endif; ?>
								<p class="gallery-caption"><?php echo esc_html( $tile['caption'] ); ?></p>
							</div>
						</button>
					</div>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="description" style="margin-top:2rem;">
				<?php esc_html_e( 'No gallery photos added yet — add some under the "Gallery" menu in the admin sidebar.', 'trimurti' ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>

<div class="lightbox" id="gallery-lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Gallery image lightbox', 'trimurti' ); ?>">
	<div class="lightbox__backdrop"></div>
	<button type="button" class="lightbox__close" aria-label="<?php esc_attr_e( 'Close lightbox', 'trimurti' ); ?>"><?php trimurti_icon( 'x' ); ?></button>
	<button type="button" class="lightbox__prev" aria-label="<?php esc_attr_e( 'Previous image', 'trimurti' ); ?>"><?php trimurti_icon( 'chevron-left' ); ?></button>
	<button type="button" class="lightbox__next" aria-label="<?php esc_attr_e( 'Next image', 'trimurti' ); ?>"><?php trimurti_icon( 'chevron-right' ); ?></button>
	<div class="lightbox__body">
		<img class="lightbox__image" src="" alt="" />
		<div class="lightbox__caption" aria-live="polite" aria-atomic="true">
			<p class="cat"></p>
			<p class="title"></p>
		</div>
	</div>
</div>
