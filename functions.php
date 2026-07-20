<?php
/**
 * Bero theme setup.
 */

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'bero-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
} );

// Load the WPDS tokens + theme styles in the editor too.
add_action( 'after_setup_theme', function () {
	add_editor_style( 'style.css' );
} );
