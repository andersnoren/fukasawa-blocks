<?php
/**
 * Title: Post Navigation
 * Slug: fukasawa-blocks/hidden-post-navigation
 * Description: Links to the previous and next post, below the content of a single post.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"tagName":"nav","ariaLabel":"<?php echo esc_attr_x( 'Posts', 'Label for the post navigation', 'fukasawa-blocks' ); ?>","metadata":{"name":"<?php echo esc_attr_x( 'Post Navigation', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"align":"full","className":"fukasawa-blocks-post-navigation","style":{"border":{"top":{"color":"var:preset|color|base-2","style":"solid","width":"4px"},"bottom":{"color":"var:preset|color|base-2","style":"solid","width":"4px"}},"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|box-spacing"}}},"layout":{"type":"default"}} -->
<nav class="wp-block-group alignfull fukasawa-blocks-post-navigation" style="border-top-color:var(--wp--preset--color--base-2);border-top-style:solid;border-top-width:4px;border-bottom-color:var(--wp--preset--color--base-2);border-bottom-style:solid;border-bottom-width:4px;margin-top:var(--wp--preset--spacing--box-spacing)" aria-label="<?php echo esc_attr_x( 'Posts', 'Label for the post navigation', 'fukasawa-blocks' ); ?>">
	<!-- wp:post-navigation-link {"label":"<?php echo esc_attr_x( 'Next post', 'Label above the title of the next post', 'fukasawa-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-image-arrow","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"fontSize":"heading-5"} /-->

	<!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_attr_x( 'Previous post', 'Label above the title of the previous post', 'fukasawa-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-image-arrow","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"fontSize":"heading-5"} /-->
</nav>
<!-- /wp:group -->
