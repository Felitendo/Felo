<?php
/**
 * Setup for the Felo theme.
 */

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
} );

add_filter( 'pre_get_document_title', fn() => 'felo.gg' );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'felo', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );

	// The page has no blocks, so it does not need their styles.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'classic-theme-styles' );
}, 20 );

remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

/*
 * The reverse proxy checks the site through its IP address. WordPress would
 * redirect that request, and the proxy would then treat the site as down.
 */
add_filter( 'redirect_canonical', function ( $redirect_url ) {
	$host = wp_parse_url( 'http://' . ( $_SERVER['HTTP_HOST'] ?? '' ), PHP_URL_HOST );

	return filter_var( $host, FILTER_VALIDATE_IP ) ? false : $redirect_url;
} );
