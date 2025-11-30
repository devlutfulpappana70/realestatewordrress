<?php
/**
 * Finderland Theme Customizer
 *
 * @package Finderland
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function finderland_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'finderland_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'finderland_customize_partial_blogdescription',
			)
		);
	}
}
add_action( 'customize_register', 'finderland_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function finderland_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function finderland_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function finderland_customize_preview_js() {
	wp_enqueue_script( 'finderland-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), _FINDERLAND_VERSION, true );
}
add_action( 'customize_preview_init', 'finderland_customize_preview_js' );
