<?php
/**
 * Title: Post Navigation
 * Slug: fukasawa-blocks/hidden-post-navigation
 * Description: Links to the previous and next post, below a single post.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"tagName":"nav","ariaLabel":"<?php echo esc_attr_x( 'Posts', 'Label for the post navigation', 'fukasawa-blocks' ); ?>","metadata":{"name":"<?php echo esc_attr_x( 'Post Navigation', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|60"}},"@mobile":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"},"padding":{"right":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin"}}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<nav class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)" aria-label="<?php echo esc_attr_x( 'Posts', 'Label for the post navigation', 'fukasawa-blocks' ); ?>">
	<!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_attr_x( 'Previous post', 'Label above the title of the previous post', 'fukasawa-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-label-above","fontSize":"heading-5"} /-->

	<!-- wp:post-navigation-link {"textAlign":"right","label":"<?php echo esc_attr_x( 'Next post', 'Label above the title of the next post', 'fukasawa-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-label-above","fontSize":"heading-5"} /-->
</nav>
<!-- /wp:group -->
