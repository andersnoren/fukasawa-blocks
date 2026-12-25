<?php
/**
 * Title: Post Navigation
 * Slug: fukasawa-blocks/hidden-post-navigation
 * Description: Links to the previous and next post, at the bottom of a single post.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"tagName":"nav","ariaLabel":"<?php echo esc_attr_x( 'Posts', 'Label for the post navigation', 'fukasawa-blocks' ); ?>","metadata":{"name":"<?php echo esc_attr_x( 'Post Navigation', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"className":"fukasawa-blocks-post-navigation","style":{"border":{"top":{"color":"var:preset|color|contrast-5","style":"solid","width":"1px"}},"spacing":{"blockGap":"0"},"@mobile":{"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
<nav class="wp-block-group fukasawa-blocks-post-navigation" style="border-top-color:var(--wp--preset--color--contrast-5);border-top-style:solid;border-top-width:1px" aria-label="<?php echo esc_attr_x( 'Posts', 'Label for the post navigation', 'fukasawa-blocks' ); ?>">
	<!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_attr_x( 'Previous post', 'Label above the title of the previous post', 'fukasawa-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-label-above","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|60","left":"var:preset|spacing|body-margin"}}},"fontSize":"heading-5"} /-->

	<!-- wp:post-navigation-link {"label":"<?php echo esc_attr_x( 'Next post', 'Label above the title of the next post', 'fukasawa-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-label-above","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|60","left":"var:preset|spacing|body-margin"}},"typography":{"textAlign":"right"},"@mobile":{"typography":{"textAlign":"left"}}},"fontSize":"heading-5"} /-->
</nav>
<!-- /wp:group -->
