<?php
/**
 * Custom meta boxes for the theme's Custom Post Types.
 *
 *   - Facility     : Description (textarea) + Icon (select) meta box.
 *                    Title = facility name, Featured Image = the photo
 *                    (both already native WordPress fields).
 *   - Gallery Item : Gallery Images meta box — a proper Media Library
 *                    multi-image field (upload/select, preview, remove).
 *   - Testimonial  : Relationship + Rating meta box. Title = person's
 *                    name, Editor = quote, Featured Image = photo
 *                    (all native WordPress fields).
 *   - FAQ          : Clearer "Question" / "Answer" labeling on top of
 *                    the native Title + Editor fields.
 *
 * @package Trimurti
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =============================================================
   Shared: curated icon list used by the Facility "Icon" field.
   Keys match the inline SVG set in inc/template-tags.php so the
   chosen icon renders correctly on the front end.
   ============================================================= */
function trimurti_facility_icon_choices() {
	return array(
		''                => __( '— No icon —', 'trimurti' ),
		'shield'          => __( 'Shield (Discipline / Security)', 'trimurti' ),
		'book-open'       => __( 'Open Book (Academic / Library)', 'trimurti' ),
		'graduation-cap'  => __( 'Graduation Cap (Academic Block)', 'trimurti' ),
		'dumbbell'        => __( 'Dumbbell (Gym / Fitness)', 'trimurti' ),
		'trophy'          => __( 'Trophy (Sports Facility)', 'trimurti' ),
		'compass'         => __( 'Compass (Activity / Leadership)', 'trimurti' ),
		'star'            => __( 'Star (Featured Facility)', 'trimurti' ),
		'map-pin'         => __( 'Map Pin (Campus / Location)', 'trimurti' ),
	);
}

/* =============================================================
   1. FACILITY — Description + Icon meta box
   ============================================================= */
function trimurti_add_facility_meta_box() {
	add_meta_box(
		'trimurti_facility_details',
		__( 'Facility Details', 'trimurti' ),
		'trimurti_render_facility_meta_box',
		'trimurti_facility',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'trimurti_add_facility_meta_box' );

function trimurti_render_facility_meta_box( $post ) {
	wp_nonce_field( 'trimurti_save_facility_meta', 'trimurti_facility_nonce' );

	$description = get_post_meta( $post->ID, '_trimurti_facility_description', true );
	$icon        = get_post_meta( $post->ID, '_trimurti_facility_icon', true );
	$icons       = trimurti_facility_icon_choices();
	?>
	<p>
		<label for="trimurti_facility_description" style="display:block;font-weight:600;margin-bottom:6px;">
			<?php esc_html_e( 'Description', 'trimurti' ); ?>
		</label>
		<textarea
			id="trimurti_facility_description"
			name="trimurti_facility_description"
			rows="4"
			class="widefat"
		><?php echo esc_textarea( $description ); ?></textarea>
		<span class="description">
			<?php esc_html_e( 'Shown when a visitor opens this facility\'s image in the preview lightbox.', 'trimurti' ); ?>
		</span>
	</p>

	<p style="margin-top:16px;">
		<label for="trimurti_facility_icon" style="display:block;font-weight:600;margin-bottom:6px;">
			<?php esc_html_e( 'Icon', 'trimurti' ); ?>
		</label>
		<select id="trimurti_facility_icon" name="trimurti_facility_icon" class="widefat">
			<?php foreach ( $icons as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $icon, $value ); ?>>
					<?php echo esc_html( $label ); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<span class="description">
			<?php esc_html_e( 'Optional small icon badge shown on the facility tile.', 'trimurti' ); ?>
		</span>
	</p>

	<p class="description" style="margin-top:16px;border-top:1px solid #dcdcde;padding-top:12px;">
		<?php esc_html_e( 'Use the Title field above for the facility name, the Featured Image box for its photo, and Facility Categories (right sidebar) for its category tag.', 'trimurti' ); ?>
	</p>
	<?php
}

function trimurti_save_facility_meta( $post_id ) {
	if ( ! isset( $_POST['trimurti_facility_nonce'] ) ||
		! wp_verify_nonce( $_POST['trimurti_facility_nonce'], 'trimurti_save_facility_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['trimurti_facility_description'] ) ) {
		update_post_meta(
			$post_id,
			'_trimurti_facility_description',
			sanitize_textarea_field( wp_unslash( $_POST['trimurti_facility_description'] ) )
		);
	}

	if ( isset( $_POST['trimurti_facility_icon'] ) ) {
		$icons     = trimurti_facility_icon_choices();
		$icon_key  = sanitize_key( wp_unslash( $_POST['trimurti_facility_icon'] ) );
		$icon_safe = array_key_exists( $icon_key, $icons ) ? $icon_key : '';
		update_post_meta( $post_id, '_trimurti_facility_icon', $icon_safe );
	}
}
add_action( 'save_post_trimurti_facility', 'trimurti_save_facility_meta' );

/* =============================================================
   2. GALLERY ITEM — multi-image Media Library field
   ============================================================= */
function trimurti_add_gallery_meta_box() {
	add_meta_box(
		'trimurti_gallery_images',
		__( 'Gallery Images', 'trimurti' ),
		'trimurti_render_gallery_meta_box',
		'trimurti_gallery',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'trimurti_add_gallery_meta_box' );

/**
 * Get the list of image attachment IDs for a Gallery Item post.
 * Falls back to the Featured Image for any post saved before this
 * multi-image field existed, so nothing already published breaks.
 *
 * @param int $post_id Gallery Item post ID.
 * @return int[] Attachment IDs.
 */
function trimurti_get_gallery_image_ids( $post_id ) {
	$ids = get_post_meta( $post_id, '_trimurti_gallery_images', true );

	if ( is_array( $ids ) && ! empty( $ids ) ) {
		$ids = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
		return array_values( array_filter( $ids, 'wp_attachment_is_image' ) );
	}

	$thumb_id = get_post_thumbnail_id( $post_id );
	return ( $thumb_id && wp_attachment_is_image( $thumb_id ) ) ? array( (int) $thumb_id ) : array();
}

function trimurti_render_gallery_meta_box( $post ) {
	wp_nonce_field( 'trimurti_save_gallery_meta', 'trimurti_gallery_nonce' );

	$image_ids = trimurti_get_gallery_image_ids( $post->ID );
	?>
	<div class="trimurti-gallery-images-field" data-field="trimurti_gallery_images_ids">
		<input
			type="hidden"
			name="trimurti_gallery_images_ids"
			class="trimurti-gallery-images-input"
			value="<?php echo esc_attr( implode( ',', $image_ids ) ); ?>"
		/>

		<ul class="trimurti-gallery-images-list">
			<?php foreach ( $image_ids as $id ) :
				$thumb = wp_get_attachment_image_src( $id, 'medium' );
				if ( ! $thumb ) {
					continue;
				}
				?>
				<li data-id="<?php echo esc_attr( $id ); ?>">
					<img src="<?php echo esc_url( $thumb[0] ); ?>" alt="" />
					<button type="button" class="trimurti-gallery-image-remove" aria-label="<?php esc_attr_e( 'Remove image', 'trimurti' ); ?>">&times;</button>
				</li>
			<?php endforeach; ?>
		</ul>

		<p>
			<button type="button" class="button button-secondary trimurti-gallery-images-add">
				<?php esc_html_e( '+ Add Images', 'trimurti' ); ?>
			</button>
		</p>
		<p class="description">
			<?php esc_html_e( 'Add one or more photos for this gallery entry. Each photo becomes its own tile (and lightbox slide) on the front-end Gallery section, using this post\'s Title as the caption and its Gallery Category as the label.', 'trimurti' ); ?>
		</p>
	</div>
	<?php
}

function trimurti_save_gallery_meta( $post_id ) {
	if ( ! isset( $_POST['trimurti_gallery_nonce'] ) ||
		! wp_verify_nonce( $_POST['trimurti_gallery_nonce'], 'trimurti_save_gallery_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['trimurti_gallery_images_ids'] ) ) {
		$raw = sanitize_text_field( wp_unslash( $_POST['trimurti_gallery_images_ids'] ) );
		$ids = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
		$ids = array_values( array_unique( $ids ) );
		$ids = array_values( array_filter( $ids, 'wp_attachment_is_image' ) );
		update_post_meta( $post_id, '_trimurti_gallery_images', $ids );
	}
}
add_action( 'save_post_trimurti_gallery', 'trimurti_save_gallery_meta' );

/* =============================================================
   3. TESTIMONIAL — Relationship + Rating meta box
   ============================================================= */
function trimurti_add_testimonial_meta_box() {
	add_meta_box(
		'trimurti_testimonial_details',
		__( 'Testimonial Details', 'trimurti' ),
		'trimurti_render_testimonial_meta_box',
		'trimurti_testimonial',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'trimurti_add_testimonial_meta_box' );

function trimurti_render_testimonial_meta_box( $post ) {
	wp_nonce_field( 'trimurti_save_testimonial_meta', 'trimurti_testimonial_nonce' );

	$relationship = get_post_meta( $post->ID, '_trimurti_relationship', true );
	$rating       = get_post_meta( $post->ID, '_trimurti_rating', true );
	if ( '' === $rating ) {
		$rating = 5;
	}
	?>
	<p>
		<label for="trimurti_relationship" style="display:block;font-weight:600;margin-bottom:4px;">
			<?php esc_html_e( 'Designation / Course', 'trimurti' ); ?>
		</label>
		<input
			type="text"
			id="trimurti_relationship"
			name="trimurti_relationship"
			value="<?php echo esc_attr( $relationship ); ?>"
			class="widefat"
			placeholder="<?php esc_attr_e( 'e.g. Parent of a Secondary student', 'trimurti' ); ?>"
		/>
	</p>

	<p>
		<label for="trimurti_rating" style="display:block;font-weight:600;margin-bottom:4px;">
			<?php esc_html_e( 'Rating', 'trimurti' ); ?>
		</label>
		<select id="trimurti_rating" name="trimurti_rating" class="widefat">
			<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
				<option value="<?php echo esc_attr( $i ); ?>" <?php selected( (int) $rating, $i ); ?>>
					<?php echo esc_html( sprintf( _n( '%d Star', '%d Stars', $i, 'trimurti' ), $i ) ); ?>
				</option>
			<?php endfor; ?>
		</select>
	</p>

	<p class="description">
		<?php esc_html_e( 'Use the Title field above for the person\'s name, the main Editor box for their quote, and the Featured Image for their photo.', 'trimurti' ); ?>
	</p>
	<?php
}

function trimurti_save_testimonial_meta( $post_id ) {
	if ( ! isset( $_POST['trimurti_testimonial_nonce'] ) ||
		! wp_verify_nonce( $_POST['trimurti_testimonial_nonce'], 'trimurti_save_testimonial_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['trimurti_relationship'] ) ) {
		update_post_meta( $post_id, '_trimurti_relationship', sanitize_text_field( wp_unslash( $_POST['trimurti_relationship'] ) ) );
	}

	if ( isset( $_POST['trimurti_rating'] ) ) {
		$rating = absint( $_POST['trimurti_rating'] );
		$rating = max( 1, min( 5, $rating ) );
		update_post_meta( $post_id, '_trimurti_rating', $rating );
	}
}
add_action( 'save_post_trimurti_testimonial', 'trimurti_save_testimonial_meta' );

/* =============================================================
   4. FAQ — clearer Question / Answer labeling
   (Title = Question, native Editor = Answer — both already save
   and display dynamically; this just makes the admin UI obvious.)
   ============================================================= */
function trimurti_faq_title_placeholder( $title, $post ) {
	if ( isset( $post->post_type ) && 'trimurti_faq' === $post->post_type ) {
		return __( 'Enter the question…', 'trimurti' );
	}
	return $title;
}
add_filter( 'enter_title_here', 'trimurti_faq_title_placeholder', 10, 2 );

function trimurti_faq_editor_note( $post ) {
	if ( 'trimurti_faq' === get_post_type( $post ) ) {
		echo '<div class="notice notice-info inline" style="margin:16px 0;padding:10px 14px;">';
		echo '<p style="margin:0;">' . esc_html__( 'Title above = the Question. Write the Answer in the content editor below.', 'trimurti' ) . '</p>';
		echo '</div>';
	}
}
add_action( 'edit_form_after_title', 'trimurti_faq_editor_note' );

/**
 * Helpful admin-list column: show the FAQ answer excerpt.
 */
function trimurti_faq_columns( $columns ) {
	$columns['faq_answer_preview'] = __( 'Answer Preview', 'trimurti' );
	return $columns;
}
add_filter( 'manage_trimurti_faq_posts_columns', 'trimurti_faq_columns' );

function trimurti_faq_column_content( $column, $post_id ) {
	if ( 'faq_answer_preview' === $column ) {
		echo esc_html( wp_trim_words( get_post_field( 'post_content', $post_id ), 12 ) );
	}
}
add_action( 'manage_trimurti_faq_posts_custom_column', 'trimurti_faq_column_content', 10, 2 );

/**
 * Helpful admin-list column for Gallery: show image count.
 */
function trimurti_gallery_columns( $columns ) {
	$columns['gallery_image_count'] = __( 'Images', 'trimurti' );
	return $columns;
}
add_filter( 'manage_trimurti_gallery_posts_columns', 'trimurti_gallery_columns' );

function trimurti_gallery_column_content( $column, $post_id ) {
	if ( 'gallery_image_count' === $column ) {
		echo (int) count( trimurti_get_gallery_image_ids( $post_id ) );
	}
}
add_action( 'manage_trimurti_gallery_posts_custom_column', 'trimurti_gallery_column_content', 10, 2 );

/* =============================================================
   Admin assets: WP Media Library + our JS/CSS, only on the four
   CPT edit screens that need them (kept off every other admin
   page for performance).
   ============================================================= */
function trimurti_cpt_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, array( 'trimurti_facility', 'trimurti_gallery', 'trimurti_testimonial', 'trimurti_faq' ), true ) ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script(
		'trimurti-admin-media',
		TRIMURTI_URI . '/assets/js/admin-media.js',
		array( 'jquery' ),
		TRIMURTI_VERSION,
		true
	);

	wp_add_inline_style( 'wp-admin', '
		.trimurti-gallery-images-list{display:flex;flex-wrap:wrap;gap:12px;margin:0 0 12px;padding:0;list-style:none;}
		.trimurti-gallery-images-list li{position:relative;width:120px;height:120px;border:1px solid #dcdcde;border-radius:4px;overflow:hidden;background:#f0f0f1;}
		.trimurti-gallery-images-list li img{width:100%;height:100%;object-fit:cover;display:block;}
		.trimurti-gallery-image-remove{position:absolute;top:4px;right:4px;width:22px;height:22px;line-height:20px;text-align:center;border:none;border-radius:50%;background:rgba(10,31,51,0.85);color:#fff;cursor:pointer;font-size:14px;padding:0;}
		.trimurti-gallery-image-remove:hover{background:#b32d2e;}
	' );
}
add_action( 'admin_enqueue_scripts', 'trimurti_cpt_admin_assets' );
