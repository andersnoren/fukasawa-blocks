<?php
/**
 * Title: Recent comments
 * Slug: fukasawa-blocks/widget-recent-comments
 * Description: The latest comments with avatars. Takes its colors from where it's placed.
 * Categories: fukasawa-blocks, fukasawa-blocks-widgets
 * Keywords: comments, recent, latest, widget, sidebar
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Recent Comments', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"fontSize":"x-small","fontFamily":"accent","layout":{"type":"default"}} -->
<div class="wp-block-group has-accent-font-family has-x-small-font-size">
	<!-- wp:heading {"textColor":"contrast-2","fontSize":"heading-6"} -->
	<h2 class="wp-block-heading has-contrast-2-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'Recent comments', 'Widget heading', 'fukasawa-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:latest-comments {"displayAvatar":true,"displayDate":false,"displayExcerpt":false,"className":"is-style-separated"} /-->
</div>
<!-- /wp:group -->
