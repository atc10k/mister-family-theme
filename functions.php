<?php
/**
 * The Mister Family theme.
 *
 * Block themes need very little PHP. This file only:
 *  1. loads our fonts (Playball and Jost, from Google Fonts) and extra styles (assets/css/site.css) on the site and in the editor
 *  2. adds a "Mister Family" category so our patterns are easy to find in the editor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 1. Stylesheet for things theme.json can't do (timeline line, photo stacks, the card-style hero).
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'mister-family-fonts',
		'https://fonts.googleapis.com/css2?family=Playball&family=Jost:wght@400;500;600&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'mister-family-site',
		get_theme_file_uri( 'assets/css/site.css' ),
		array(),
		wp_get_theme()->get( 'Version' )
	);
} );

// Same stylesheet inside the block editor, so what you edit looks like the live site.
add_action( 'after_setup_theme', function () {
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'https://fonts.googleapis.com/css2?family=Playball&family=Jost:wght@400;500;600&display=swap', 'assets/css/site.css' ) );
} );

// 2. Pattern category: files in /patterns that say "Categories: mister-family" show up here.
add_action( 'init', function () {
	register_block_pattern_category(
		'mister-family',
		array( 'label' => __( 'Mister Family', 'mister-family' ) )
	);
} );
