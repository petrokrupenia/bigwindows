<?php

if ( ! function_exists( 'bigwindows_setup' ) ) {
	function bigwindows_setup(): void {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'html5', array( 'style', 'script' ) );

		// register editor styles
		add_editor_style( array( 'style.css', 'assets/css/editor-style.css' ) );
	}
}

add_action( 'after_setup_theme', 'bigwindows_setup' );

add_filter( 'should_load_remote_block_patterns', '__return_false' );

add_action( 'after_setup_theme', function () {
	remove_theme_support( 'core-block-patterns' );
} );

if ( ! function_exists( 'bigwindows_enqueue_styles' ) ) {
	function bigwindows_enqueue_styles(): void {
		$suffix   = defined( 'WP_ENVIRONMENT_TYPE' ) && WP_ENVIRONMENT_TYPE === 'local' ? '' : '.min';
		$src      = 'style' . $suffix . '.css';
		$filetime = filemtime( get_theme_file_path( $src ) );

		wp_register_style(
			'bigwindows-style',
			get_parent_theme_file_uri( $src ),
			array(),
			$filetime
		);

		// Let WordPress inline the stylesheet, so it is not a render-blocking request.
		wp_style_add_data( 'bigwindows-style', 'path', get_parent_theme_file_path( $src ) );

		// Enqueue theme stylesheet
		wp_enqueue_style( 'bigwindows-style' );
	}
}

add_action( 'wp_enqueue_scripts', 'bigwindows_enqueue_styles' );

if ( ! function_exists( 'bigwindows_enqueue_core_block_styles' ) ) {
	function bigwindows_enqueue_core_block_styles(): void {
		$blocks_dir = get_theme_file_path( 'assets/css/blocks' );

		if ( ! is_dir( $blocks_dir ) ) {
			return;
		}

		foreach ( glob( $blocks_dir . '/*.css' ) as $file ) {
			$filename = basename( $file, '.css' );

			// Підтримувані формати:
			// 1. button.css -> core/button (за замовчуванням namespace 'core')
			// 2. core--button.css -> core/button
			// 3. acf--hero.css -> acf/hero (або для блоків із дефісом: core--media-text.css -> core/media-text)
			// 4. woocommerce--product-grid.scss -> woocommerce/product-grid
			if ( str_contains( $filename, '--' ) ) {
				[ $namespace, $slug ] = explode( '--', $filename, 2 );
				$block_name = $namespace . '/' . $slug;
			} else {
				$block_name = 'core/' . $filename;
			}

			wp_enqueue_block_style(
				$block_name,
				[
					'handle' => 'theme-block-' . $filename,
					'src'    => get_theme_file_uri( "assets/css/blocks/{$filename}.css" ),
					'path'   => $file, // Критично для вбудованих стилів у WordPress
					'ver'    => filemtime( $file ),
				]
			);
		}
	}
}
add_action( 'init', 'bigwindows_enqueue_core_block_styles' );

if ( ! function_exists( 'bigwindows_register_block_types_from_metadata_collection' ) ) {
	function bigwindows_register_block_types_from_metadata_collection(): void {
		wp_register_block_types_from_metadata_collection(
			get_theme_file_path( 'build/blocks' ),
			get_theme_file_path( 'build/blocks/blocks-manifest.php' )
		);
	}
}

add_action( 'init', 'bigwindows_register_block_types_from_metadata_collection' );

if ( ! function_exists( 'add_block_categories' ) ) {
	function add_block_categories( $categories, $context ) {
		if ( empty( $context->post ) ) {
			return $categories;
		}

		$new_categories = [
			[
				'slug'  => 'bigwindows-blocks',
				'title' => __( 'Big Windows Blocks', 'bigwindows' ),
				'icon'  => 'layout', // або null / SVG-рядок
			]
		];

		array_unshift( $categories, $new_categories );

		return $categories;
	}
}

add_filter( 'block_categories_all', 'add_block_categories', 10, 2 );
