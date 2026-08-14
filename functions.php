<?php
/**
 * lumiere-salon functions and definitions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * テーマの基本セットアップ
 */
function lumiere_salon_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
}
add_action( 'after_setup_theme', 'lumiere_salon_setup' );

/**
 * CSS読み込み
 */
function lumiere_salon_enqueue_assets() {
	// Google Fonts（デザインのlinkタグを移植）
	wp_enqueue_style(
		'lumiere-salon-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;500;600&family=Noto+Sans+JP:wght@300;400;500;700&display=swap',
		array(),
		null
	);

	// メインスタイルシート
	wp_enqueue_style(
		'lumiere-salon-style',
		get_template_directory_uri() . '/assets/css/style.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);

	// ハンバーガーメニュー制御
	wp_enqueue_script(
		'lumiere-salon-navigation',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'lumiere_salon_enqueue_assets' );
