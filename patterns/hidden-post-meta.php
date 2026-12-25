<?php
/**
 * Title: Post Meta
 * Slug: fukasawa-blocks/hidden-post-meta
 * Description: The date and categories below the title of a single post.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post Meta', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|70"}}},"textColor":"contrast-3","fontSize":"small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-contrast-3-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:post-date /-->

	<!-- wp:post-terms {"term":"category","prefix":"<?php echo esc_attr_x( 'In', 'Before the post categories', 'fukasawa-blocks' ); ?> "} /-->
</div>
<!-- /wp:group -->
