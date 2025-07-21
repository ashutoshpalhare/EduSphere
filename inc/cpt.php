<?php
/**
 * Custom Post Types & taxonomies:
 *   - Facility     (maps to `facilitiesData` in the original project)
 *   - Testimonial  (maps to `testimonialsData`)
 *   - Gallery Item (maps to `galleryData`)
 *   - FAQ          (maps to `faqData`)
 *
 * Blog uses native WordPress Posts — no CPT needed there.
 *
 * @package Trimurti
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function trimurti_register_post_types() {

	/* ---------------- Facility ---------------- */
	register_post_type( 'trimurti_facility', array(
		'labels' => array(
			'name'               => __( 'Facilities', 'trimurti' ),
			'singular_name'      => __( 'Facility', 'trimurti' ),
			'add_new_item'       => __( 'Add New Facility', 'trimurti' ),
			'edit_item'          => __( 'Edit Facility', 'trimurti' ),
			'all_items'          => __( 'Facilities', 'trimurti' ),
			'menu_name'          => __( 'Facilities', 'trimurti' ),
			'featured_image'     => __( 'Facility Image', 'trimurti' ),
		),
		'public'       => true,
		'show_in_menu' => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-building',
		'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'facilities' ),
	) );

	register_taxonomy( 'facility_category', 'trimurti_facility', array(
		'labels' => array(
			'name'          => __( 'Facility Categories', 'trimurti' ),
			'singular_name' => __( 'Facility Category', 'trimurti' ),
		),
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'facility-category' ),
	) );

	/* ---------------- Testimonial ---------------- */
	register_post_type( 'trimurti_testimonial', array(
		'labels' => array(
			'name'           => __( 'Testimonials', 'trimurti' ),
			'singular_name'  => __( 'Testimonial', 'trimurti' ),
			'add_new_item'   => __( 'Add New Testimonial', 'trimurti' ),
			'edit_item'      => __( 'Edit Testimonial', 'trimurti' ),
			'all_items'      => __( 'Testimonials', 'trimurti' ),
			'menu_name'      => __( 'Testimonials', 'trimurti' ),
			'featured_image' => __( 'Photo', 'trimurti' ),
		),
		'public'       => true,
		'show_in_menu' => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-format-quote',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'testimonials' ),
	) );

	/* ---------------- Gallery Item ---------------- */
	register_post_type( 'trimurti_gallery', array(
		'labels' => array(
			'name'           => __( 'Gallery', 'trimurti' ),
			'singular_name'  => __( 'Gallery Item', 'trimurti' ),
			'add_new_item'   => __( 'Add New Gallery Item', 'trimurti' ),
			'edit_item'      => __( 'Edit Gallery Item', 'trimurti' ),
			'all_items'      => __( 'Gallery', 'trimurti' ),
			'menu_name'      => __( 'Gallery', 'trimurti' ),
			'featured_image' => __( 'Photo', 'trimurti' ),
		),
		'public'       => true,
		'show_in_menu' => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-format-gallery',
		'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'gallery' ),
	) );

	register_taxonomy( 'gallery_category', 'trimurti_gallery', array(
		'labels' => array(
			'name'          => __( 'Gallery Categories', 'trimurti' ),
			'singular_name' => __( 'Gallery Category', 'trimurti' ),
		),
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'gallery-category' ),
	) );

	/* ---------------- FAQ ---------------- */
	register_post_type( 'trimurti_faq', array(
		'labels' => array(
			'name'          => __( 'FAQs', 'trimurti' ),
			'singular_name' => __( 'FAQ', 'trimurti' ),
			'add_new_item'  => __( 'Add New FAQ', 'trimurti' ),
			'edit_item'     => __( 'Edit FAQ', 'trimurti' ),
			'all_items'     => __( 'FAQs', 'trimurti' ),
			'menu_name'     => __( 'FAQs', 'trimurti' ),
		),
		'public'       => true,
		'show_in_menu' => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-editor-help',
		'supports'     => array( 'title', 'editor', 'page-attributes' ),
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'faq' ),
	) );
}
add_action( 'init', 'trimurti_register_post_types' );

/**
 * Default sort order for these CPTs: menu_order ascending, so the
 * "Order" field (page-attributes) controls display order everywhere,
 * matching the fixed editorial ordering used in the original design.
 */
function trimurti_cpt_default_order( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( is_post_type_archive( array( 'trimurti_facility', 'trimurti_testimonial', 'trimurti_gallery', 'trimurti_faq' ) ) ) {
		$query->set( 'orderby', 'menu_order' );
		$query->set( 'order', 'ASC' );
	}
}
add_action( 'pre_get_posts', 'trimurti_cpt_default_order' );
