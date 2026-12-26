<?php
/**
 * PERIGEE theme setup and asset hooks.
 *
 * @package openlanding-perigee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function openlanding_perigee_register_pattern_category() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'openlanding-perigee',
			array( 'label' => 'PERIGEE' )
		);
	}
}
add_action( 'init', 'openlanding_perigee_register_pattern_category' );

function openlanding_perigee_enqueue_assets() {
	wp_enqueue_style( 'openlanding-perigee-style', get_stylesheet_uri(), array(), '1.0.0' );
	wp_enqueue_style( 'openlanding-perigee-fonts', 'https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700&family=Cormorant+Garamond:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'openlanding-perigee-template', get_theme_file_uri( '/assets/template.css' ), array(), '1.0.0' );
	wp_enqueue_script( 'openlanding-perigee-runtime', get_theme_file_uri( '/assets/runtime.js' ), array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'openlanding_perigee_enqueue_assets' );

function openlanding_perigee_module_script_tag( $tag, $handle, $src ) {
	if ( 'openlanding-perigee-runtime' !== $handle ) {
		return $tag;
	}
	return '<script type="module" src="' . esc_url( $src ) . '"></script>' . "\n";
}
add_filter( 'script_loader_tag', 'openlanding_perigee_module_script_tag', 10, 3 );
