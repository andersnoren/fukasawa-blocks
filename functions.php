<?php
/**
 * Fukasawa Blocks functions and definitions.
 *
 * @package Fukasawa_Blocks
 */

/**
 * Load the masonry fallback only in browsers without Grid Lanes, and only on pages with a
 * masonry Post Template. A tiny inline check decides; the script itself is fetched only when needed.
 *
 * @param string $block_content The block content.
 * @param array  $block         The parsed block.
 * @return string The block content, unchanged.
 */
function fukasawa_blocks_masonry_fallback( $block_content, $block ) {

	static $done = false;

	$is_masonry = ! empty( $block['attrs']['className'] ) && false !== strpos( $block['attrs']['className'], 'is-style-masonry' );
	$is_grid    = isset( $block['attrs']['layout']['type'] ) && 'grid' === $block['attrs']['layout']['type'];

	// Masonry applies only in grid layout; in list layout the Masonry style does nothing.
	if ( $done || ! $is_masonry || ! $is_grid ) {
		return $block_content;
	}

	$done    = true;
	$version = wp_get_theme( get_template() )->get( 'Version' );
	$src     = get_template_directory_uri() . '/assets/js/masonry-fallback.js?ver=' . $version;

	wp_register_script( 'fukasawa-blocks-masonry-loader', false, array(), $version, array( 'in_footer' => true ) );
	wp_enqueue_script( 'fukasawa-blocks-masonry-loader' );
	wp_add_inline_script( 'fukasawa-blocks-masonry-loader', 'if(!(window.CSS&&CSS.supports("display","grid-lanes"))){var s=document.createElement("script");s.src=' . wp_json_encode( $src ) . ';document.body.appendChild(s);}' );

	return $block_content;
}
add_filter( 'render_block_core/post-template', 'fukasawa_blocks_masonry_fallback', 10, 2 );

/**
 * Register the block styles that have their CSS in assets/css. They're registered in PHP rather than as
 * JSON style variations in /styles, because WordPress skips JSON block styles with no theme.json styles.
 */
function fukasawa_blocks_block_styles() {
	register_block_style(
		'core/post-template',
		array(
			'name'  => 'masonry',
			'label' => __( 'Masonry', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		'core/query-pagination',
		array(
			'name'  => 'load-more',
			'label' => __( 'Load more', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		'core/comment-template',
		array(
			'name'  => 'comments-separated',
			'label' => __( 'Separated', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		array( 'core/post-date', 'core/post-terms' ),
		array(
			'name'  => 'icon',
			'label' => __( 'Icon', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		'core/post-navigation-link',
		array(
			'name'  => 'image-arrow',
			'label' => __( 'Image and arrow', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		'core/post-comments-link',
		array(
			'name'  => 'icon-count',
			'label' => __( 'Icon and count', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		'core/navigation',
		array(
			'name'  => 'accordion',
			'label' => __( 'Accordion', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		'core/post-template',
		array(
			'name'  => 'clickable-posts',
			'label' => __( 'Make each post clickable', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		'core/post-featured-image',
		array(
			'name'  => 'placeholder',
			'label' => __( 'Placeholder', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		'core/post-featured-image',
		array(
			'name'  => 'zoom',
			'label' => __( 'Zoom on hover', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		array( 'core/post-template', 'core/term-template' ),
		array(
			'name'  => 'separated-clickable',
			'label' => __( 'Separated, clickable items', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		'core/post-excerpt',
		array(
			'name'  => 'clamp-2',
			'label' => __( 'Two lines', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		'core/post-excerpt',
		array(
			'name'  => 'clamp-3',
			'label' => __( 'Three lines', 'fukasawa-blocks' ),
		)
	);
	register_block_style(
		array( 'core/archives', 'core/categories', 'core/latest-comments', 'core/page-list' ),
		array(
			'name'  => 'separated',
			'label' => __( 'Separated items', 'fukasawa-blocks' ),
		)
	);
}
add_action( 'init', 'fukasawa_blocks_block_styles' );

/**
 * Check whether a parsed block is a Pagination block with the Load more style.
 *
 * @param array $block The parsed block.
 * @return bool Whether the block is a Pagination block with the Load more style.
 */
function fukasawa_blocks_is_load_more( $block ) {
	return 'core/query-pagination' === ( $block['blockName'] ?? '' )
		&& in_array( 'is-style-load-more', explode( ' ', $block['attrs']['className'] ?? '' ), true );
}

/**
 * Check whether a list of parsed blocks has a Load more pagination, leaving out nested queries.
 *
 * @param array $blocks The parsed blocks.
 * @return bool Whether there is a Load more pagination.
 */
function fukasawa_blocks_has_load_more( $blocks ) {
	foreach ( $blocks as $block ) {
		if ( fukasawa_blocks_is_load_more( $block ) ) {
			return true;
		}
		if ( 'core/query' !== $block['blockName'] && fukasawa_blocks_has_load_more( $block['innerBlocks'] ?? array() ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Prepare a block and everything inside it for Load more:
 * - The next link says "Load more", unless the user has given it a label of their own.
 * - Paging without a page reload is turned off for the query, since it handles the same link.
 *
 * @param array $block The parsed block.
 * @return array The prepared block.
 */
function fukasawa_blocks_prepare_load_more( $block ) {
	if ( 'core/query' === $block['blockName'] && ! empty( $block['attrs']['enhancedPagination'] ) && fukasawa_blocks_has_load_more( $block['innerBlocks'] ?? array() ) ) {
		$block['attrs']['enhancedPagination'] = false;
	}

	$is_load_more = fukasawa_blocks_is_load_more( $block );
	foreach ( $block['innerBlocks'] ?? array() as $index => $inner_block ) {
		if ( $is_load_more && 'core/query-pagination-next' === $inner_block['blockName'] && empty( $inner_block['attrs']['label'] ) ) {
			$inner_block['attrs']['label'] = __( 'Load more', 'fukasawa-blocks' );
		}
		$block['innerBlocks'][ $index ] = fukasawa_blocks_prepare_load_more( $inner_block );
	}

	return $block;
}

/**
 * Run the above on outermost blocks only. By the time this filter runs for a nested block,
 * WordPress has already read the block's attributes, and changes to them have no effect.
 *
 * @param array         $parsed_block The parsed block.
 * @param array         $source_block The parsed block, before any changes by filters.
 * @param WP_Block|null $parent_block The parent block, if there is one.
 * @return array The filtered parsed block.
 */
function fukasawa_blocks_load_more_block_data( $parsed_block, $source_block, $parent_block ) {
	return $parent_block ? $parsed_block : fukasawa_blocks_prepare_load_more( $parsed_block );
}
add_filter( 'render_block_data', 'fukasawa_blocks_load_more_block_data', 10, 3 );

/**
 * Mark queries that use Load more, so the script finds the same query on the next page, and
 * load the script on pages that have one.
 *
 * @param string $block_content The block content.
 * @param array  $block         The parsed block.
 * @return string The filtered block content.
 */
function fukasawa_blocks_load_more_query( $block_content, $block ) {
	if ( ! fukasawa_blocks_has_load_more( $block['innerBlocks'] ?? array() ) ) {
		return $block_content;
	}

	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( ! $tags->next_tag( array( 'class_name' => 'wp-block-query' ) ) ) {
		return $block_content;
	}
	$tags->set_attribute( 'data-load-more', (string) ( $block['attrs']['queryId'] ?? 0 ) );

	if ( ! wp_script_is( 'fukasawa-blocks-load-more' ) ) {
		wp_enqueue_script(
			'fukasawa-blocks-load-more',
			get_template_directory_uri() . '/assets/js/load-more.js',
			array(),
			wp_get_theme( get_template() )->get( 'Version' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		$text = array(
			'loading' => __( 'Loading…', 'fukasawa-blocks' ),
			/* translators: %d: Number of posts. */
			'loaded'  => __( 'Posts loaded: %d.', 'fukasawa-blocks' ),
			'end'     => __( 'There are no more posts.', 'fukasawa-blocks' ),
			'error'   => __( 'The posts couldn’t be loaded. Please try again.', 'fukasawa-blocks' ),
		);
		wp_add_inline_script( 'fukasawa-blocks-load-more', 'window.fukasawaBlocksLoadMore = ' . wp_json_encode( $text ) . ';', 'before' );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/query', 'fukasawa_blocks_load_more_query', 10, 2 );

/**
 * Load the script for the scrollable sidebar on pages that have it.
 *
 * @param string $block_content The block's HTML.
 * @param array  $block         The parsed block.
 * @return string The block's HTML, unchanged.
 */
function fukasawa_blocks_scrollable_sidebar( $block_content, $block ) {

	if ( in_array( 'fukasawa-blocks-scrollable-sidebar', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		wp_enqueue_script(
			'fukasawa-blocks-scrollable-sidebar',
			get_template_directory_uri() . '/assets/js/scrollable-sidebar.js',
			array(),
			wp_get_theme( get_template() )->get( 'Version' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	return $block_content;
}
add_filter( 'render_block_core/group', 'fukasawa_blocks_scrollable_sidebar', 10, 2 );

/**
 * Accordion menus: submenus open and close only with their button. WordPress also opens them on
 * hover, and closes them when the focus leaves, which would make the content below jump. The
 * submenu with the current page starts open.
 *
 * Deeper levels are always open, without a button of their own (it's hidden in navigation.css). In
 * menus where the whole title is the button, the titles in deeper levels become plain text.
 *
 * @param string $block_content The block content.
 * @param array  $block         The parsed block.
 * @return string The filtered block content.
 */
function fukasawa_blocks_accordion_menu( $block_content, $block ) {
	$classes = explode( ' ', $block['attrs']['className'] ?? '' );
	if ( ! in_array( 'is-style-accordion', $classes, true ) ) {
		return $block_content;
	}

	$lists = array(); // The lists around the current tag. True for submenus.
	$tags  = new WP_HTML_Tag_Processor( $block_content );
	while ( $tags->next_tag( array( 'tag_closers' => 'visit' ) ) ) {
		if ( 'UL' === $tags->get_tag() ) {
			if ( $tags->is_tag_closer() ) {
				array_pop( $lists );
			} else {
				$lists[] = $tags->has_class( 'wp-block-navigation__submenu-container' );
			}
			continue;
		}

		$in_submenu = in_array( true, $lists, true );

		if ( $tags->has_class( 'has-child' ) ) {
			foreach ( array( 'focusout', 'pointerenter', 'pointerleave' ) as $event ) {
				$tags->remove_attribute( 'data-wp-on--' . $event );
			}

			if ( ! $in_submenu && ( $tags->has_class( 'current-menu-ancestor' ) || $tags->has_class( 'current-menu-item' ) ) ) {
				$context = json_decode( (string) $tags->get_attribute( 'data-wp-context' ), true );
				if ( isset( $context['submenuOpenedBy'] ) ) {
					$context['submenuOpenedBy']['click'] = true;
					$tags->set_attribute( 'data-wp-context', wp_json_encode( $context ) );
					if ( $tags->next_tag( array( 'class_name' => 'wp-block-navigation-submenu__toggle' ) ) ) {
						$tags->set_attribute( 'aria-expanded', 'true' );
					}
				}
			}
		} elseif ( $in_submenu && 'BUTTON' === $tags->get_tag() && $tags->has_class( 'wp-block-navigation-item__content' ) ) {
			foreach ( array( 'aria-expanded', 'aria-label', 'data-wp-bind--aria-expanded', 'data-wp-on--click' ) as $attribute ) {
				$tags->remove_attribute( $attribute );
			}
			$tags->set_attribute( 'disabled', true );
			$tags->set_attribute( 'role', 'presentation' );
		}
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation', 'fukasawa_blocks_accordion_menu', 10, 2 );

/**
 * Get the stylesheets for blocks, and the blocks they belong to.
 *
 * Rules for a single block are in assets/css/blocks, and block styles shared by several blocks in assets/css/block-styles.
 * Rules that apply everywhere are in style.css.
 *
 * @return array Lists of block names, by the path of the stylesheet in assets/css, without the file extension.
 */
function fukasawa_blocks_get_block_stylesheets() {
	return array(
		'blocks/accordion'                 => array( 'core/accordion' ),
		'blocks/avatar'                    => array( 'core/avatar' ),
		'blocks/button'                    => array( 'core/button' ),
		'blocks/calendar'                  => array( 'core/calendar' ),
		'blocks/comments'                  => array( 'core/comments' ),
		'blocks/cover'                     => array( 'core/cover' ),
		'blocks/file'                      => array( 'core/file' ),
		'blocks/latest-comments'           => array( 'core/latest-comments' ),
		'blocks/navigation'                => array( 'core/navigation' ),
		'blocks/post-comments-form'        => array( 'core/post-comments-form' ),
		'blocks/post-content'              => array( 'core/post-content' ),
		'blocks/post-excerpt'              => array( 'core/post-excerpt' ),
		'blocks/post-navigation-link'      => array( 'core/post-navigation-link' ),
		'blocks/post-template'             => array( 'core/post-template' ),
		'blocks/post-terms'                => array( 'core/post-terms' ),
		'blocks/pullquote'                 => array( 'core/pullquote' ),
		'blocks/query-pagination'          => array( 'core/query-pagination' ),
		'blocks/query-title'               => array( 'core/query-title' ),
		'blocks/quote'                     => array( 'core/quote' ),
		'blocks/search'                    => array( 'core/search' ),
		'blocks/site-title'                => array( 'core/site-title' ),
		'blocks/social-links'              => array( 'core/social-links' ),
		'blocks/table'                     => array( 'core/table' ),
		'blocks/tag-cloud'                 => array( 'core/tag-cloud' ),
		'blocks/term-count'                => array( 'core/term-count' ),
		'block-styles/icon'                => array( 'core/post-comments-link', 'core/post-date', 'core/post-terms' ),
		'block-styles/placeholder'         => array( 'core/post-featured-image', 'core/post-navigation-link' ),
		'block-styles/separated'           => array( 'core/archives', 'core/categories', 'core/latest-comments', 'core/page-list' ),
		'block-styles/separated-clickable' => array( 'core/post-template', 'core/term-template' ),
		'block-styles/zoom'                => array( 'core/post-featured-image', 'core/post-navigation-link' ),
		'dropdown'                         => array( 'core/archives', 'core/categories' ),
		'post-formats'                     => array( 'core/post-template' ),
	);
}

/**
 * Load the stylesheets for blocks on the front end, on pages where the blocks are used. The editor gets all of them as
 * editor styles instead (see fukasawa_blocks_setup()), like style.css.
 */
function fukasawa_blocks_block_stylesheets() {

	if ( is_admin() ) {
		return;
	}

	$version = wp_get_theme( get_template() )->get( 'Version' );

	foreach ( fukasawa_blocks_get_block_stylesheets() as $file => $block_names ) {
		foreach ( $block_names as $block_name ) {
			wp_enqueue_block_style(
				$block_name,
				array(
					'handle' => 'fukasawa-blocks-' . basename( $file ),
					'src'    => get_template_directory_uri() . '/assets/css/' . $file . '.css',
					'path'   => get_template_directory() . '/assets/css/' . $file . '.css',
					'ver'    => $version,
				)
			);
		}
	}
}
add_action( 'init', 'fukasawa_blocks_block_stylesheets' );

/**
 * Load style.css on the front end.
 */
function fukasawa_blocks_styles() {
	wp_enqueue_style( 'fukasawa-blocks-style', get_stylesheet_uri(), array(), wp_get_theme( get_template() )->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'fukasawa_blocks_styles' );

/**
 * Register the theme's icons in their own collection, for the Icon block. The stylesheet uses the same files as masks.
 */
function fukasawa_blocks_icons() {

	wp_register_icon_collection( 'fukasawa-blocks', array( 'label' => __( 'Fukasawa Blocks', 'fukasawa-blocks' ) ) );

	$icons = array(
		'arrow-left'   => __( 'Arrow left', 'fukasawa-blocks' ),
		'arrow-right'  => __( 'Arrow right', 'fukasawa-blocks' ),
		'calendar'     => __( 'Calendar', 'fukasawa-blocks' ),
		'camera'       => __( 'Camera', 'fukasawa-blocks' ),
		'chevron-down' => __( 'Chevron down', 'fukasawa-blocks' ),
		'chevron-up'   => __( 'Chevron up', 'fukasawa-blocks' ),
		'comment'      => __( 'Comment', 'fukasawa-blocks' ),
		'folder'       => __( 'Folder', 'fukasawa-blocks' ),
		'gallery'      => __( 'Gallery', 'fukasawa-blocks' ),
		'image'        => __( 'Image', 'fukasawa-blocks' ),
		'location'     => __( 'Location', 'fukasawa-blocks' ),
		'plus'         => __( 'Plus', 'fukasawa-blocks' ),
		'quote'        => __( 'Quotation mark', 'fukasawa-blocks' ),
		'tag'          => __( 'Tag', 'fukasawa-blocks' ),
	);

	foreach ( $icons as $name => $label ) {
		wp_register_icon(
			'fukasawa-blocks/' . $name,
			array(
				'label'     => $label,
				'file_path' => get_template_directory() . '/assets/icons/' . $name . '.svg',
			)
		);
	}
}
add_action( 'init', 'fukasawa_blocks_icons' );

/**
 * Related posts: in queries with "relatedPosts" set, pick posts that share a category with the current post. If there
 * aren't enough, the rest are filled with other posts. The query's own settings, like the order, still apply.
 *
 * @param array    $query The query arguments.
 * @param WP_Block $block The block instance.
 * @return array The filtered query arguments.
 */
function fukasawa_blocks_related_posts_query( $query, $block ) {

	$count   = (int) ( $query['posts_per_page'] ?? 0 );
	$post_id = get_the_ID();

	if ( empty( $block->context['query']['relatedPosts'] ) || $count < 1 || ! $post_id ) {
		return $query;
	}

	$ids_query = array_merge(
		$query,
		array(
			'fields'        => 'ids',
			'no_found_rows' => true,
		)
	);

	$terms = wp_get_post_categories( $post_id );
	$ids   = $terms ? ( new WP_Query( array_merge( $ids_query, array( 'category__in' => $terms ) ) ) )->posts : array();

	if ( count( $ids ) < $count ) {
		$ids_query['posts_per_page'] = $count - count( $ids );
		$ids_query['post__not_in']   = array_merge( $ids_query['post__not_in'] ?? array(), $ids );
		$ids                         = array_merge( $ids, ( new WP_Query( $ids_query ) )->posts );
	}

	return array(
		'post_type'           => $query['post_type'] ?? 'post',
		'post__in'            => $ids ? $ids : array( 0 ), // An empty list would show all posts.
		'orderby'             => 'post__in',
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
}
add_filter( 'query_loop_block_query_vars', 'fukasawa_blocks_related_posts_query', 10, 2 );

/**
 * Leave out the whole section, with its heading, when there are no other posts.
 *
 * @param string $block_content The block content.
 * @param array  $block         The parsed block.
 * @return string The filtered block content.
 */
function fukasawa_blocks_related_posts_empty( $block_content, $block ) {
	return empty( $block['attrs']['query']['relatedPosts'] ) || str_contains( $block_content, 'wp-block-post-template' ) ? $block_content : '';
}
add_filter( 'render_block_core/query', 'fukasawa_blocks_related_posts_empty', 10, 2 );

/**
 * Get the format attribute for Date blocks in widgets and cards: the site's own date format, with a short month name,
 * like "Nov 26, 2026". Empty when the site's format has no full month name, so the block follows the site's setting.
 *
 * @return string The attribute as JSON, with a comma after it, or an empty string.
 */
function fukasawa_blocks_short_date_format_attribute() {

	$format       = (string) get_option( 'date_format' );
	$short_format = preg_replace( '/(?<!\\\\)F/', 'M', $format ); // Leaves escaped letters alone.

	return $short_format === $format ? '' : '"format":' . wp_json_encode( $short_format, JSON_HEX_TAG | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ',';
}

/**
 * Show only the number in the Comments Link block with the "Icon and count" style. The block's own text, like
 * "2 comments on Post title", moves into screen reader text. The icon is drawn in
 * assets/css/block-styles/icon.css.
 *
 * @param string   $block_content The block content.
 * @param array    $block         The parsed block.
 * @param WP_Block $instance      The block instance.
 * @return string The filtered block content.
 */
function fukasawa_blocks_comments_link_count( $block_content, $block, $instance ) {

	if ( '' === $block_content || ! str_contains( $block['attrs']['className'] ?? '', 'is-style-icon-count' ) || empty( $instance->context['postId'] ) ) {
		return $block_content;
	}

	$count = number_format_i18n( get_comments_number( $instance->context['postId'] ) );

	return preg_replace_callback(
		'/(<a\b[^>]*>)(.*?)(<\/a>)/s',
		function ( $matches ) use ( $count ) {
			return $matches[1] . '<span aria-hidden="true">' . esc_html( $count ) . '</span><span class="screen-reader-text">' . esc_html( wp_strip_all_tags( $matches[2] ) ) . '</span>' . $matches[3];
		},
		$block_content,
		1
	);
}
add_filter( 'render_block_core/post-comments-link', 'fukasawa_blocks_comments_link_count', 10, 3 );

/**
 * Get the first image in a post's content, for posts without a featured image. The Featured Image block has the same
 * option, which the widget patterns use.
 *
 * @param WP_Post $post The post.
 * @param string  $size The image size, for images from the media library.
 * @param array   $attr The attributes for images from the media library.
 * @return string The image element, or an empty string.
 */
function fukasawa_blocks_first_content_image( $post, $size, $attr ) {

	$tags = new WP_HTML_Tag_Processor( $post->post_content );

	if ( post_password_required( $post ) || ! $tags->next_tag( 'img' ) ) {
		return '';
	}

	// Images from the media library have their ID in a class name, so they can be loaded in the right size.
	if ( preg_match( '/\bwp-image-(\d+)\b/', (string) $tags->get_attribute( 'class' ), $matches ) ) {
		$image = wp_get_attachment_image( (int) $matches[1], $size, false, $attr );
		if ( $image ) {
			return $image;
		}
	}

	$src = $tags->get_attribute( 'src' );

	return is_string( $src ) && '' !== $src ? sprintf( '<img src="%s" alt="" loading="lazy" decoding="async">', esc_url( $src ) ) : '';
}

/**
 * Add an image to Post Navigation Link blocks with the "Image and arrow" style: the featured image, or the first image
 * in the content. Posts without images get an empty box, which has an icon in placeholder.css, so the links stay aligned.
 *
 * @param string $block_content The block content.
 * @param array  $block         The parsed block.
 * @return string The filtered block content.
 */
function fukasawa_blocks_post_navigation_image( $block_content, $block ) {

	if ( ! str_contains( $block['attrs']['className'] ?? '', 'is-style-image-arrow' ) || ! str_contains( $block_content, '<a ' ) ) {
		return $block_content;
	}

	// The same post as the block links to.
	$previous = 'previous' === ( $block['attrs']['type'] ?? 'next' );
	$taxonomy = $block['attrs']['taxonomy'] ?? '';
	$post     = get_adjacent_post( (bool) $taxonomy, '', $previous, $taxonomy ? $taxonomy : 'category' );
	$attr     = array(
		'alt'   => '',
		'sizes' => '132px',
	);
	$image    = $post ? get_the_post_thumbnail( $post, 'medium', $attr ) : '';

	if ( ! $image && $post ) {
		$image = fukasawa_blocks_first_content_image( $post, 'medium', $attr );
	}

	// The box crops the image when it zooms on hover.
	$image = '<span class="post-navigation-link__image">' . $image . '</span>';

	return preg_replace_callback(
		'/<a\b[^>]*>/',
		function ( $matches ) use ( $image ) {
			return $matches[0] . $image;
		},
		$block_content,
		1
	);
}
add_filter( 'render_block_core/post-navigation-link', 'fukasawa_blocks_post_navigation_image', 10, 2 );

/**
 * Make the comment form title an H2 in the Heading 3 size, like the comments title. WordPress renders it as an H3,
 * which skips a level on posts without comments and without an H2 in the content.
 *
 * The title and the button also get sentence case. Only the English originals are replaced, so sites in other
 * languages keep the translations from WordPress.
 *
 * @param array $defaults The default comment form arguments.
 * @return array The filtered arguments.
 */
function fukasawa_blocks_comment_form_defaults( $defaults ) {
	$defaults['title_reply_before'] = '<h2 id="reply-title" class="comment-reply-title has-heading-3-font-size">';
	$defaults['title_reply_after']  = '</h2>';

	$sentence_case = array(
		'title_reply'    => array( 'Leave a Reply', 'Leave a reply' ),
		'title_reply_to' => array( 'Leave a Reply to %s', 'Leave a reply to %s' ),
		'label_submit'   => array( 'Post Comment', 'Post comment' ),
	);

	foreach ( $sentence_case as $key => list( $original, $replacement ) ) {
		if ( $original === $defaults[ $key ] ) {
			$defaults[ $key ] = $replacement;
		}
	}

	return $defaults;
}
add_filter( 'comment_form_defaults', 'fukasawa_blocks_comment_form_defaults' );

/**
 * Preload the upright files of the fonts in use, so the text doesn't change width when they load. The fonts are read
 * from the global settings, so a style variation with other fonts preloads those instead.
 *
 * @param array $resources The resources to preload.
 * @return array The filtered resources.
 */
function fukasawa_blocks_preload_fonts( $resources ) {

	$families = wp_get_global_settings( array( 'typography', 'fontFamilies' ) );
	$sources  = array();

	foreach ( $families['theme'] ?? array() as $family ) {
		foreach ( $family['fontFace'] ?? array() as $face ) {
			$src = ( (array) ( $face['src'] ?? '' ) )[0] ?? '';

			// Fonts can be split into files for different languages. Only the one with the basic letters is always needed.
			$is_basic = empty( $face['unicodeRange'] ) || str_contains( $face['unicodeRange'], 'U+0020' );

			if ( $is_basic && 'normal' === ( $face['fontStyle'] ?? 'normal' ) && 0 === strpos( $src, 'file:./' ) ) {
				$sources[] = get_theme_file_uri( substr( $src, 7 ) );
			}
		}
	}

	foreach ( array_unique( $sources ) as $source ) {
		$resources[] = array(
			'href'        => $source,
			'as'          => 'font',
			'type'        => 'font/woff2',
			'crossorigin' => 'anonymous',
		);
	}

	return $resources;
}
add_filter( 'wp_preload_resources', 'fukasawa_blocks_preload_fonts' );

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

/**
 * Give the heading font size classes the typography of the matching heading level.
 *
 * Elements with a .has-heading-{level}-font-size class get the typography of that heading level from the global
 * styles (theme.json merged with changes made in the Site Editor), except the font size, which the class sets. The
 * Details summary and the label in the post navigation get the Heading 6 typography, font size included. The header
 * cells of tables and calendars and the calendar caption get it except the font size. The styles are generated, so
 * they stay in sync when the heading styles change.
 */
function fukasawa_blocks_heading_font_size_styles() {

	$css     = '';
	$heading = (array) wp_get_global_styles( array( 'elements', 'heading', 'typography' ) );

	foreach ( range( 1, 6 ) as $level ) {

		// The shared heading styles, overridden by the styles for this level.
		$typography = array_merge( $heading, (array) wp_get_global_styles( array( 'elements', 'h' . $level, 'typography' ) ) );
		$no_size    = array_diff_key( $typography, array( 'fontSize' => true ) );
		$rules      = array( ':root :where(.has-heading-' . $level . '-font-size)' => $no_size );

		if ( 6 === $level ) {
			$rules[':root :where(.wp-block-details summary, .is-style-image-arrow .post-navigation-link__label, .is-style-image-arrow > a.block-editor-rich-text__editable)'] = $typography;

			// The calendar header cells need a stronger selector than :where(), to override the font weight from Core.
			$rules[':root :where(.wp-block-calendar caption, .wp-block-table th), .wp-block-calendar table th'] = $no_size;
		}

		foreach ( $rules as $selector => $rule ) {
			$styles = wp_style_engine_get_styles( array( 'typography' => $rule ), array( 'selector' => $selector ) );
			$css   .= $styles['css'] ?? '';
		}
	}

	if ( ! $css ) {
		return;
	}

	wp_register_style( 'fukasawa-blocks-heading-font-sizes', false, array(), wp_get_theme( get_template() )->get( 'Version' ) );
	wp_add_inline_style( 'fukasawa-blocks-heading-font-sizes', $css );
	wp_enqueue_style( 'fukasawa-blocks-heading-font-sizes' );
}
add_action( 'enqueue_block_assets', 'fukasawa_blocks_heading_font_size_styles' );

/**
 * Set up the theme supports and the editor styles.
 */
function fukasawa_blocks_setup() {

	$stylesheets = array( 'style.css' );
	foreach ( array_keys( fukasawa_blocks_get_block_stylesheets() ) as $file ) {
		$stylesheets[] = 'assets/css/' . $file . '.css';
	}
	add_editor_style( $stylesheets );

	add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
}
add_action( 'after_setup_theme', 'fukasawa_blocks_setup' );

/**
 * Use a separate template part for posts with a post format, if there is one, so it can be edited in the Site Editor.
 *
 * The template part's slug is post-preview-{format}. The theme comes with one each for Aside, Gallery and Image, and
 * users and child themes can add their own for the other formats. They replace the Post Preview template part in lists
 * of posts. Asides and image posts look the same whatever the other cards look like, so they also replace the cards in
 * the other card patterns.
 *
 * @param string|null $pre_render   The pre-rendered content, or null to render the block as usual.
 * @param array       $parsed_block The parsed block.
 * @return string|null The rendered template part for the format, or the unchanged value.
 */
function fukasawa_blocks_post_format_preview( $pre_render, $parsed_block ) {

	$attrs   = $parsed_block['attrs'] ?? array();
	$is_part = 'core/template-part' === $parsed_block['blockName'] && 'post-preview' === ( $attrs['slug'] ?? '' );
	$is_card = 'core/group' === $parsed_block['blockName'] && in_array( 'fukasawa-blocks-post-card', explode( ' ', $attrs['className'] ?? '' ), true );

	if ( null !== $pre_render || ( ! $is_part && ! $is_card ) ) {
		return $pre_render;
	}

	$post   = get_post();
	$format = get_post_format( $post );

	if ( ! $format || ( $is_card && ! in_array( $format, array( 'aside', 'image' ), true ) ) ) {
		return $pre_render;
	}

	// Gallery and image posts without an image keep the regular card. These are the images the Featured Image block shows.
	if ( in_array( $format, array( 'gallery', 'image' ), true ) && ! has_post_thumbnail( $post ) && ! ( new WP_HTML_Tag_Processor( $post->post_content ) )->next_tag( 'img' ) ) {
		return $pre_render;
	}

	// Formats without a template part of their own keep the regular card as well.
	static $has_part = array();

	$slug = 'post-preview-' . $format;

	if ( ! isset( $has_part[ $slug ] ) ) {
		$has_part[ $slug ] = (bool) get_block_template( get_stylesheet() . '//' . $slug, 'wp_template_part' );
	}

	if ( ! $has_part[ $slug ] ) {
		return $pre_render;
	}

	return render_block(
		array(
			'blockName'    => 'core/template-part',
			'attrs'        => array( 'slug' => $slug ),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		)
	);
}
add_filter( 'pre_render_block', 'fukasawa_blocks_post_format_preview', 10, 2 );

/**
 * Zoom on hover: gives the link the same rounded corners as the image, so the image keeps its shape when it zooms.
 *
 * @param string $block_content The block content.
 * @param array  $block         The parsed block.
 * @return string The filtered block content.
 */
function fukasawa_blocks_zoom_corners( $block_content, $block ) {
	if ( ! in_array( 'is-style-zoom', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		return $block_content;
	}

	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( ! $tags->next_tag( 'a' ) ) {
		return $block_content;
	}
	$tags->set_bookmark( 'link' );

	if ( $tags->next_tag( 'img' ) && preg_match_all( '/border-(?:[a-z]+-[a-z]+-)?radius:[^;]+/', (string) $tags->get_attribute( 'style' ), $corners ) ) {
		$tags->seek( 'link' );
		$style = rtrim( (string) $tags->get_attribute( 'style' ), '; ' );
		$tags->set_attribute( 'style', ltrim( $style . ';' . implode( ';', $corners[0] ), ';' ) );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/post-featured-image', 'fukasawa_blocks_zoom_corners', 10, 2 );

/**
 * Wraps the text of a linked site title in two spans.
 *
 * The first one draws the inside of the box around each line, and the second one keeps the text in front of it.
 *
 * @param string $block_content The block content.
 * @return string The filtered block content.
 */
function fukasawa_blocks_site_title_span( $block_content ) {
	return preg_replace( '#(<a\b[^>]*>)(.*)(</a>)#s', '$1<span><span>$2</span></span>$3', $block_content );
}
add_filter( 'render_block_core/site-title', 'fukasawa_blocks_site_title_span' );

/**
 * Wrap the render callback of the Post Featured Image block, so a block with the Placeholder block style outputs an
 * empty figure when the post has no featured image, instead of nothing. The figure keeps the block's aspect ratio,
 * width, height, border and link, and the block style's stylesheet gives it a background, so lists of posts stay
 * aligned.
 *
 * @param array  $args       The block type arguments.
 * @param string $block_type The block type name, including namespace.
 * @return array The filtered block type arguments.
 */
function fukasawa_blocks_featured_image_placeholder( $args, $block_type ) {

	if ( 'core/post-featured-image' !== $block_type || empty( $args['render_callback'] ) ) {
		return $args;
	}

	$render_callback = $args['render_callback'];

	$args['render_callback'] = static function ( $attributes, $content, $block ) use ( $render_callback ) {

		$output = call_user_func( $render_callback, $attributes, $content, $block );

		if ( $output || ! isset( $block->context['postId'] ) || ! str_contains( $attributes['className'] ?? '', 'is-style-placeholder' ) ) {
			return $output;
		}

		$border = function_exists( 'get_block_core_post_featured_image_border_attributes' ) ? get_block_core_post_featured_image_border_attributes( $attributes ) : array();
		$styles = array( $border['style'] ?? '' );

		if ( ! empty( $attributes['aspectRatio'] ) && 'auto' !== $attributes['aspectRatio'] ) {
			$styles[] = 'aspect-ratio:' . $attributes['aspectRatio'];
		}

		foreach ( array( 'width', 'height' ) as $dimension ) {
			if ( ! empty( $attributes[ $dimension ] ) ) {
				$styles[] = $dimension . ':' . $attributes[ $dimension ];
			}
		}

		$wrapper_attributes = get_block_wrapper_attributes(
			array(
				'aria-hidden' => 'true',
				'class'       => trim( 'is-placeholder ' . ( $border['class'] ?? '' ) ),
				'style'       => safecss_filter_attr( implode( ';', array_filter( $styles ) ) ),
			)
		);

		// Link the placeholder like the image, but leave it out of the tab order and to screen readers, since the
		// post title next to it has the same link.
		$link = '';

		if ( ! empty( $attributes['isLink'] ) ) {
			$link = sprintf(
				'<a href="%1$s" target="%2$s"%3$s tabindex="-1"></a>',
				esc_url( get_the_permalink( $block->context['postId'] ) ),
				esc_attr( $attributes['linkTarget'] ?? '_self' ),
				! empty( $attributes['rel'] ) ? ' rel="' . esc_attr( $attributes['rel'] ) . '"' : ''
			);
		}

		return "<figure {$wrapper_attributes}>{$link}</figure>";
	};

	return $args;
}
add_filter( 'register_block_type_args', 'fukasawa_blocks_featured_image_placeholder', 10, 2 );

/**
 * Register the pattern categories.
 */
function fukasawa_blocks_pattern_categories() {
	register_block_pattern_category( 'fukasawa-blocks', array( 'label' => _x( 'Fukasawa Blocks', 'Block pattern category', 'fukasawa-blocks' ) ) );
	register_block_pattern_category( 'fukasawa-blocks-widgets', array( 'label' => _x( 'Widgets', 'Block pattern category', 'fukasawa-blocks' ) ) );
}
add_action( 'init', 'fukasawa_blocks_pattern_categories' );

/**
 * Get the copyright text for the credits, with the current year.
 *
 * @return string The copyright text.
 */
function fukasawa_blocks_get_copyright() {
	/* translators: %s: Current year. */
	return sprintf( _x( '© %s', 'Copyright notice in the credits', 'fukasawa-blocks' ), wp_date( 'Y' ) );
}

/**
 * Get the type of the current archive, like "Category" or "Month". This is the prefix that WordPress puts before
 * archive titles, without the colon. Empty on archives without a prefix.
 *
 * @return string The archive type, or an empty string.
 */
function fukasawa_blocks_get_archive_type() {

	$prefix     = '';
	$get_prefix = function ( $value ) use ( &$prefix ) {
		$prefix = $value;
		return $value;
	};

	add_filter( 'get_the_archive_title_prefix', $get_prefix, PHP_INT_MAX );
	get_the_archive_title();
	remove_filter( 'get_the_archive_title_prefix', $get_prefix, PHP_INT_MAX );

	return (string) preg_replace( '/[\s:：]+$/u', '', wp_strip_all_tags( $prefix ) );
}

/**
 * Register the block bindings sources: the copyright text, so the year stays current after the credits are edited, and
 * the type of archive, for the label above the archive title.
 */
function fukasawa_blocks_register_block_bindings() {
	register_block_bindings_source(
		'fukasawa-blocks/copyright',
		array(
			'label'              => __( 'Copyright', 'fukasawa-blocks' ),
			'get_value_callback' => 'fukasawa_blocks_get_copyright',
		)
	);
	register_block_bindings_source(
		'fukasawa-blocks/archive-type',
		array(
			'label'              => __( 'Archive type', 'fukasawa-blocks' ),
			'get_value_callback' => 'fukasawa_blocks_get_archive_type',
		)
	);
}
add_action( 'init', 'fukasawa_blocks_register_block_bindings' );

/**
 * Remove the archive type paragraph on archives without one, so it doesn't leave an empty line.
 *
 * @param string $block_content The block content.
 * @param array  $block         The parsed block.
 * @return string The filtered block content.
 */
function fukasawa_blocks_hide_empty_archive_type( $block_content, $block ) {
	$source = $block['attrs']['metadata']['bindings']['content']['source'] ?? '';
	return 'fukasawa-blocks/archive-type' === $source && '' === fukasawa_blocks_get_archive_type() ? '' : $block_content;
}
add_filter( 'render_block_core/paragraph', 'fukasawa_blocks_hide_empty_archive_type', 10, 2 );

/**
 * Enqueue the script that shows the values of the block bindings sources in the editor. A template can be for any
 * type of archive, so the archive type is a general text there.
 */
function fukasawa_blocks_enqueue_block_bindings_script() {
	$values = array(
		'fukasawa-blocks/copyright'    => fukasawa_blocks_get_copyright(),
		'fukasawa-blocks/archive-type' => __( 'Archive type', 'fukasawa-blocks' ),
	);

	wp_enqueue_script( 'fukasawa-blocks-block-bindings', get_template_directory_uri() . '/assets/js/block-bindings.js', array( 'wp-blocks' ), wp_get_theme( get_template() )->get( 'Version' ), true );
	wp_add_inline_script( 'fukasawa-blocks-block-bindings', 'window.fukasawaBlocksBindings = ' . wp_json_encode( $values ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'fukasawa_blocks_enqueue_block_bindings_script' );

/**
 * Bring the right menu along from a classic theme, like Fukasawa.
 *
 * Without menu locations, WordPress shows the newest menu in the Navigation block, and not the one the old theme used.
 * The location is only registered right after the switch, before WordPress maps the old theme's menus to it at the
 * default priority, so it doesn't add a Menus page to the admin.
 */
function fukasawa_blocks_map_classic_menu() {
	register_nav_menus( array( 'primary' => __( 'Primary Menu', 'fukasawa-blocks' ) ) );
}
add_action( 'after_switch_theme', 'fukasawa_blocks_map_classic_menu', 1 );
