<?php
/**
 * Customizer: site-wide contact info, social links and header CTA buttons.
 * These map to the original project's `siteConfig.ts`.
 *
 * @package Trimurti
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function trimurti_customize_register( $wp_customize ) {

	/* ---------------- Panel ---------------- */
	$wp_customize->add_panel( 'trimurti_site_panel', array(
		'title'    => __( 'Trimurti Site Settings', 'trimurti' ),
		'priority' => 30,
	) );

	/* ---------------- Section: Contact Info ---------------- */
	$wp_customize->add_section( 'trimurti_contact', array(
		'title' => __( 'Contact Information', 'trimurti' ),
		'panel' => 'trimurti_site_panel',
	) );

	$wp_customize->add_setting( 'trimurti_phone', array(
		'default'           => '+91 00000 00000',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'trimurti_phone', array(
		'label'   => __( 'Phone Number', 'trimurti' ),
		'section' => 'trimurti_contact',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'trimurti_email', array(
		'default'           => 'info@trimurtieducation.com',
		'sanitize_callback' => 'sanitize_email',
	) );
	$wp_customize->add_control( 'trimurti_email', array(
		'label'   => __( 'Email Address', 'trimurti' ),
		'section' => 'trimurti_contact',
		'type'    => 'email',
	) );

	$wp_customize->add_setting( 'trimurti_address', array(
		'default'           => 'Trimurti Pawan Pratishthan, Maharashtra, India',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'trimurti_address', array(
		'label'   => __( 'Address', 'trimurti' ),
		'section' => 'trimurti_contact',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'trimurti_map_url', array(
		'default'           => 'https://maps.google.com',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'trimurti_map_url', array(
		'label'   => __( 'Google Maps URL', 'trimurti' ),
		'section' => 'trimurti_contact',
		'type'    => 'url',
	) );

	/* ---------------- Section: Social Links ---------------- */
	$wp_customize->add_section( 'trimurti_social', array(
		'title' => __( 'Social Links', 'trimurti' ),
		'panel' => 'trimurti_site_panel',
	) );

	foreach ( array(
		'facebook'  => 'Facebook URL',
		'instagram' => 'Instagram URL',
		'youtube'   => 'YouTube URL',
	) as $key => $label ) {
		$wp_customize->add_setting( 'trimurti_social_' . $key, array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'trimurti_social_' . $key, array(
			'label'   => __( $label, 'trimurti' ),
			'section' => 'trimurti_social',
			'type'    => 'url',
		) );
	}

	/* ---------------- Section: Header / Global CTAs ---------------- */
	$wp_customize->add_section( 'trimurti_ctas', array(
		'title' => __( 'Header Call-to-Action Buttons', 'trimurti' ),
		'panel' => 'trimurti_site_panel',
	) );

	$wp_customize->add_setting( 'trimurti_primary_cta_label', array(
		'default'           => 'Admissions',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'trimurti_primary_cta_label', array(
		'label'   => __( 'Primary Button Label', 'trimurti' ),
		'section' => 'trimurti_ctas',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'trimurti_primary_cta_url', array(
		'default'           => '#admissions',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'trimurti_primary_cta_url', array(
		'label'       => __( 'Primary Button Link', 'trimurti' ),
		'description' => __( 'Use an in-page anchor like #admissions or a full URL.', 'trimurti' ),
		'section'     => 'trimurti_ctas',
		'type'        => 'text',
	) );

	$wp_customize->add_setting( 'trimurti_secondary_cta_label', array(
		'default'           => 'Book a Campus Visit',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'trimurti_secondary_cta_label', array(
		'label'   => __( 'Secondary Button Label', 'trimurti' ),
		'section' => 'trimurti_ctas',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'trimurti_secondary_cta_url', array(
		'default'           => '#contact',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'trimurti_secondary_cta_url', array(
		'label'       => __( 'Secondary Button Link', 'trimurti' ),
		'description' => __( 'Use an in-page anchor like #contact or a full URL.', 'trimurti' ),
		'section'     => 'trimurti_ctas',
		'type'        => 'text',
	) );

	/* ---------------- Section: Footer ---------------- */
	$wp_customize->add_section( 'trimurti_footer', array(
		'title' => __( 'Footer', 'trimurti' ),
		'panel' => 'trimurti_site_panel',
	) );

	$wp_customize->add_setting( 'trimurti_footer_tagline', array(
		'default'           => 'Where Education Builds Character, Discipline & Leadership',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'trimurti_footer_tagline', array(
		'label'   => __( 'Footer Tagline', 'trimurti' ),
		'section' => 'trimurti_footer',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'trimurti_footer_strapline', array(
		'default'           => 'Trimurti Pawan Pratishthan &middot; Education &middot; Discipline &middot; Leadership',
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'trimurti_footer_strapline', array(
		'label'   => __( 'Footer Bottom Strapline', 'trimurti' ),
		'section' => 'trimurti_footer',
		'type'    => 'text',
	) );
}
add_action( 'customize_register', 'trimurti_customize_register' );
