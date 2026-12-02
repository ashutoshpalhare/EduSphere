<?php
/**
 * Template tags & small inline icon set.
 *
 * The original design used the lucide-react icon library. Since this
 * theme runs on plain PHP/CSS/JS (no build step, no npm dependency),
 * icons are reproduced here as simple hand-drawn inline SVGs in the
 * same minimal line-icon style, sized and coloured via CSS
 * (stroke: currentColor) so they behave exactly like the original
 * icon components inside buttons, badges and cards.
 *
 * @package Trimurti
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print an inline SVG icon.
 *
 * @param string $name  Icon key.
 * @param string $class Extra CSS classes.
 */
function trimurti_icon( $name, $class = '' ) {
	$common = 'width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $class ) . '" aria-hidden="true" focusable="false"';

	$icons = array(
		'menu'          => '<line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/>',
		'x'             => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
		'shield'        => '<path d="M12 2l8 3v6c0 5-3.5 8.5-8 11-4.5-2.5-8-6-8-11V5l8-3z"/>',
		'phone'         => '<path d="M4 4h4l2 5-2.5 1.5a12 12 0 0 0 6 6L15 14l5 2v4a2 2 0 0 1-2 2C9.5 22 2 14.5 2 6a2 2 0 0 1 2-2z"/>',
		'mail'          => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
		'map-pin'       => '<path d="M12 22s7-7.5 7-12a7 7 0 1 0-14 0c0 4.5 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
		'facebook'      => '<path d="M14 9h3V6h-3c-2 0-3.5 1.5-3.5 3.5V11H8v3h2.5v7h3v-7H16l.5-3h-3V9.5c0-.3.2-.5.5-.5z"/>',
		'instagram'     => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/>',
		'youtube'       => '<rect x="2" y="6" width="20" height="12" rx="3"/><path d="M10.5 9.5v5l4.5-2.5z" fill="currentColor" stroke="none"/>',
		'arrow-right'   => '<line x1="4" y1="12" x2="20" y2="12"/><polyline points="13 5 20 12 13 19"/>',
		'chevron-down'  => '<polyline points="6 9 12 15 18 9"/>',
		'chevron-left'  => '<polyline points="15 18 9 12 15 6"/>',
		'chevron-right' => '<polyline points="9 18 15 12 9 6"/>',
		'book-open'     => '<path d="M12 6c-2-1.5-5-2-8-1.5v13c3-.5 6 0 8 1.5 2-1.5 5-2 8-1.5v-13c-3-.5-6 0-8 1.5z"/><line x1="12" y1="6" x2="12" y2="19"/>',
		'compass'       => '<circle cx="12" cy="12" r="9"/><polygon points="15 9 13 13 9 15 11 11"/>',
		'trophy'        => '<path d="M8 4h8v4a4 4 0 0 1-8 0V4z"/><path d="M6 5H4a2 2 0 0 0 2 4"/><path d="M18 5h2a2 2 0 0 1-2 4"/><path d="M10 13v2a2 2 0 0 0 4 0v-2"/><line x1="9" y1="20" x2="15" y2="20"/><line x1="12" y1="17" x2="12" y2="20"/>',
		'graduation-cap'=> '<path d="M2 9l10-4 10 4-10 4-10-4z"/><path d="M6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/>',
		'dumbbell'      => '<path d="M6 7v10M18 7v10"/><path d="M3 9v6M21 9v6"/><line x1="6" y1="12" x2="18" y2="12"/>',
		'quote'         => '<path d="M9 7c-2.5 0-4 2-4 4.5S6 16 8 16c-.5 2-2 3.5-4 4"/><path d="M18 7c-2.5 0-4 2-4 4.5S16 16 18 16c-.5 2-2 3.5-4 4"/>',
		'star'          => '<polygon points="12 2 15 9 22 9.5 16.5 14 18 21 12 17.5 6 21 7.5 14 2 9.5 9 9"/>',
		'zoom-in'       => '<circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.5" y2="16.5"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>',
		'calendar'      => '<rect x="3" y="5" width="18" height="16" rx="2"/><line x1="16" y1="3" x2="16" y2="7"/><line x1="8" y1="3" x2="8" y2="7"/><line x1="3" y1="10" x2="21" y2="10"/>',
		'plus'          => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
		'minus'         => '<line x1="5" y1="12" x2="19" y2="12"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return;
	}

	echo '<svg ' . $common . '>' . $icons[ $name ] . '</svg>'; // phpcs:ignore -- static, escaped icon set defined above.
}

/**
 * Render the primary nav menu, falling back to siteConfig-equivalent
 * default links (matching the original project) if no menu has been
 * assigned yet in Appearance > Menus.
 */
function trimurti_primary_nav( $menu_class ) {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'items_wrap'     => '%3$s',
			'depth'          => 1,
			'fallback_cb'    => false,
			'link_before'    => '',
			'link_after'     => '',
		) );
		return;
	}

	$defaults = array(
		array( 'Home', home_url( '/' ) ),
		array( 'About Us', home_url( '/#about' ) ),
		array( 'Academics', home_url( '/#academics' ) ),
		array( 'Military Training', home_url( '/#military-training' ) ),
		array( 'Facilities', home_url( '/#facilities' ) ),
		array( 'Sports', home_url( '/#sports' ) ),
		array( 'Gallery', home_url( '/#gallery' ) ),
		array( 'Blogs', trimurti_posts_page_url() ),
		array( 'Contact', home_url( '/#contact' ) ),
	);
	foreach ( $defaults as $link ) {
		printf( '<a href="%s">%s</a>', esc_url( $link[1] ), esc_html( $link[0] ) );
	}
}

/**
 * Make fragment-only primary menu links work from inner pages.
 *
 * @param array    $atts Menu link attributes.
 * @param WP_Post  $item Menu item.
 * @param stdClass $args Menu arguments.
 * @return array
 */
function trimurti_primary_menu_anchor_links( $atts, $item, $args ) {
	if (
		! is_front_page()
		&& isset( $args->theme_location )
		&& 'primary' === $args->theme_location
		&& ! empty( $atts['href'] )
		&& 0 === strpos( $atts['href'], '#' )
	) {
		$atts['href'] = home_url( '/' ) . $atts['href'];
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'trimurti_primary_menu_anchor_links', 10, 3 );

/**
 * Resolve the configured WordPress posts page, preserving the site's
 * existing /blogs/ route when no Posts page has been assigned.
 *
 * @return string Posts index URL.
 */
function trimurti_posts_page_url() {
	$posts_page_id = (int) get_option( 'page_for_posts' );

	if ( $posts_page_id ) {
		$posts_page_url = get_permalink( $posts_page_id );
		if ( $posts_page_url ) {
			return $posts_page_url;
		}
	}

	return home_url( '/blogs/' );
}

/**
 * Truncate helper for excerpts pulled from post_content (FAQ answers, etc).
 */
function trimurti_trim( $text, $words = 20 ) {
	return wp_trim_words( wp_strip_all_tags( $text ), $words );
}
