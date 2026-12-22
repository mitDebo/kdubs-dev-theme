<?php

function kdubsdev_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'kdubsdev' ),
		)
	);
}
add_action( 'after_setup_theme', 'kdubsdev_setup' );

function kdubsdev_posts_per_page( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_home() || $query->is_front_page() ) ) {
		$query->set( 'posts_per_page', 10 );
	}
}
add_action( 'pre_get_posts', 'kdubsdev_posts_per_page' );

function kdubsdev_scripts() {
	wp_enqueue_style(
		'kdubsdev-google-fonts',
		'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'kdubsdev-style',
		get_stylesheet_uri(),
		array( 'kdubsdev-google-fonts' ),
		filemtime( get_stylesheet_directory() . '/style.css' )
	);
	wp_enqueue_script(
		'kdubsdev-site-menu',
		get_stylesheet_directory_uri() . '/js/site-menu.js',
		array(),
		filemtime( get_stylesheet_directory() . '/js/site-menu.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'kdubsdev_scripts' );

function kdubsdev_document_title_parts( $title ) {
	if ( is_front_page() ) {
		return array( 'title' => get_bloginfo( 'name', 'display' ) );
	}

	return array(
		'title' => isset( $title['title'] ) ? $title['title'] : '',
		'site'  => get_bloginfo( 'name', 'display' ),
	);
}
add_filter( 'document_title_parts', 'kdubsdev_document_title_parts' );

function kdubsdev_document_title_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'kdubsdev_document_title_separator' );

function kdubsdev_social_meta_tags() {
	if ( is_singular() ) {
		$title       = wp_strip_all_tags( get_the_title() );
		$description = get_the_excerpt() ? wp_strip_all_tags( get_the_excerpt() ) : wp_strip_all_tags( get_bloginfo( 'description' ) );
		$url         = get_permalink();
		$type        = 'article';
		$image       = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : '';
	} else {
		$title       = get_bloginfo( 'name' );
		$description = wp_strip_all_tags( get_bloginfo( 'description' ) );
		$url         = home_url( '/' );
		$type        = 'website';
		$image       = '';
	}

	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";

	if ( $description ) {
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";
	} else {
		echo '<meta name="twitter:card" content="summary">' . "\n";
	}

	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";

	if ( $description ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'kdubsdev_social_meta_tags', 1 );
