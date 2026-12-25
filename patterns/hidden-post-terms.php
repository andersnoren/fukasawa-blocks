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
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post Terms', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"className":"fukasawa-blocks-post-terms","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|70"}},"typography":{"fontWeight":"600"}},"textColor":"contrast-2","fontSize":"small","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"top"}} -->
<div class="wp-block-group fukasawa-blocks-post-terms has-contrast-2-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--70);font-weight:600">
	<!-- wp:post-terms {"term":"category","className":"is-style-icon"} /-->

	<!-- wp:post-terms {"term":"post_tag","className":"is-style-icon"} /-->
</div>
<!-- /wp:group -->
