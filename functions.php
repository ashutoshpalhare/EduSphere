<?php
/**
 * Trimurti Pawan Pratishthan theme functions & definitions.
 *
 * @package Trimurti
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'TRIMURTI_VERSION', '1.0.0' );
define( 'TRIMURTI_DIR', get_template_directory() );
define( 'TRIMURTI_URI', get_template_directory_uri() );

/**
 * Theme setup: supports, menus, image sizes.
 */
function trimurti_setup() {
	load_theme_textdomain( 'trimurti', TRIMURTI_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu (Header)', 'trimurti' ),
		'footer'  => __( 'Footer Menu (optional, defaults to Primary Menu)', 'trimurti' ),
	) );

	// Image sizes matching the original design's image usage.
	add_image_size( 'trimurti-hero', 1920, 1280, true );
	add_image_size( 'trimurti-wide', 1200, 900, true );
	add_image_size( 'trimurti-facility', 800, 800, true );
	add_image_size( 'trimurti-facility-feature', 1000, 1200, true );
	add_image_size( 'trimurti-gallery', 800, 800, true );
	add_image_size( 'trimurti-gallery-full', 1600, 1600, false );
	add_image_size( 'trimurti-portrait', 800, 1000, true );
	add_image_size( 'trimurti-avatar', 200, 200, true );
	add_image_size( 'trimurti-blog-card', 800, 520, true );
}
add_action( 'after_setup_theme', 'trimurti_setup' );

/**
 * Enqueue styles and scripts.
 */
function trimurti_scripts() {
	wp_enqueue_style(
		'trimurti-google-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&family=Space+Grotesk:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	$style_path  = TRIMURTI_DIR . '/assets/css/style.css';
	$script_path = TRIMURTI_DIR . '/assets/js/main.js';
	$style_ver   = file_exists( $style_path ) ? (string) filemtime( $style_path ) : TRIMURTI_VERSION;
	$script_ver  = file_exists( $script_path ) ? (string) filemtime( $script_path ) : TRIMURTI_VERSION;

	wp_enqueue_style(
		'trimurti-style',
		TRIMURTI_URI . '/assets/css/style.css',
		array(),
		$style_ver
	);

	wp_enqueue_script(
		'trimurti-main',
		TRIMURTI_URI . '/assets/js/main.js',
		array(),
		$script_ver,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'trimurti_scripts' );

/**
 * Content width.
 */
function trimurti_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'trimurti_content_width', 1200 );
}
add_action( 'after_setup_theme', 'trimurti_content_width', 0 );

/**
 * Excerpt length & "read more" tuned for blog cards.
 */
function trimurti_excerpt_length( $length ) {
	return is_admin() ? $length : 22;
}
add_filter( 'excerpt_length', 'trimurti_excerpt_length' );

function trimurti_excerpt_more( $more ) {
	return is_admin() ? $more : '&hellip;';
}
add_filter( 'excerpt_more', 'trimurti_excerpt_more' );

/**
 * Register widget area (used only if a theme user adds a sidebar template later).
 */
function trimurti_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Blog Sidebar', 'trimurti' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'Optional sidebar; not used by the default templates but available for customisation.', 'trimurti' ),
		'before_widget' => '<div class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'trimurti_widgets_init' );

/**
 * Includes.
 */
require TRIMURTI_DIR . '/inc/customizer.php';
require TRIMURTI_DIR . '/inc/cpt.php';
require TRIMURTI_DIR . '/inc/meta-boxes.php';
require TRIMURTI_DIR . '/inc/theme-options.php';
require TRIMURTI_DIR . '/inc/template-tags.php';
