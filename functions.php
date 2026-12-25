<?php
/**
 * Fukasawa Blocks functions and definitions.
 *
 * @package Fukasawa_Blocks
 */

/**
 * Load the masonry fallback only in browsers without Grid Lanes, and only on pages with a
 * masonry Post Template. A tiny inline check decides; the script itself is fetched only when needed.
 */
function fukasawa_blocks_masonry_fallback( $block_content, $block ) {

	static $done = false;

	$is_masonry = ! empty( $block['attrs']['className'] ) && false !== strpos( $block['attrs']['className'], 'is-style-masonry' );
	$is_grid    = isset( $block['attrs']['layout']['type'] ) && 'grid' === $block['attrs']['layout']['type'];

	// Masonry applies only in grid layout; in list layout the Masonry style does nothing.
	if ( $done || ! $is_masonry || ! $is_grid ) {
		return $block_content;
	}

	$done = true;
	$src  = get_template_directory_uri() . '/assets/js/masonry-fallback.js?ver=' . wp_get_theme( get_template() )->get( 'Version' );

	wp_register_script( 'fukasawa-blocks-masonry-loader', false, array(), false, array( 'in_footer' => true ) );
	wp_enqueue_script( 'fukasawa-blocks-masonry-loader' );
	wp_add_inline_script( 'fukasawa-blocks-masonry-loader', 'if(!(window.CSS&&CSS.supports("display","grid-lanes"))){var s=document.createElement("script");s.src=' . wp_json_encode( $src ) . ';document.body.appendChild(s);}' );

	return $block_content;
}
add_filter( 'render_block_core/post-template', 'fukasawa_blocks_masonry_fallback', 10, 2 );

/**
 * Register the Masonry block style for the Post Template block. It's registered in PHP
 * rather than as a JSON style variation in /styles, because WordPress skips JSON block
 * styles with no theme.json styles, and Masonry's styles are all in style.css.
 */
function fukasawa_blocks_block_styles() {
	register_block_style(
		'core/post-template',
		array(
			'name'  => 'masonry',
			'label' => __( 'Masonry', 'fukasawa-blocks' ),
		)
	);
}
add_action( 'init', 'fukasawa_blocks_block_styles' );

/**
 * Load the stylesheet on the front end and in the editor.
 */
function fukasawa_blocks_styles() {
	wp_enqueue_style( 'fukasawa-blocks-style', get_stylesheet_uri(), array(), wp_get_theme( get_template() )->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'fukasawa_blocks_styles' );

/**
 * Run the same fallback in the editor canvas, so the editor matches the front end in browsers
 * without Grid Lanes. Scripts added on enqueue_block_assets load inside the editor iframe. The
 * script exits at once where Grid Lanes is supported.
 */
function fukasawa_blocks_editor_masonry_fallback() {
	if ( ! is_admin() ) {
		return;
	}
	wp_enqueue_script( 'fukasawa-blocks-masonry-fallback', get_template_directory_uri() . '/assets/js/masonry-fallback.js', array(), wp_get_theme( get_template() )->get( 'Version' ), array( 'in_footer' => true ) );
}
add_action( 'enqueue_block_assets', 'fukasawa_blocks_editor_masonry_fallback' );

function fukasawa_blocks_setup() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'fukasawa_blocks_setup' );
