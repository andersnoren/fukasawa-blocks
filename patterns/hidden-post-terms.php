<?php
/**
 * Title: Post Terms
 * Slug: fukasawa-blocks/hidden-post-terms
 * Description: The categories and tags below the content of a single post.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post Terms', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"className":"fukasawa-blocks-meta-item","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|70"}}},"textColor":"contrast-3","fontSize":"small","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"top"}} -->
<div class="wp-block-group fukasawa-blocks-meta-item has-contrast-3-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:post-terms {"term":"category","className":"is-style-icon","prefix":"<?php echo esc_attr_x( 'In', 'Before the post categories', 'fukasawa-blocks' ); ?> "} /-->

	<!-- wp:post-terms {"term":"post_tag","className":"is-style-icon","prefix":"<?php echo esc_attr_x( 'Tagged', 'Before the post tags', 'fukasawa-blocks' ); ?> "} /-->
</div>
<!-- /wp:group -->
