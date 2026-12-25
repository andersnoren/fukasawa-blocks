<?php
/**
 * Title: Post Meta
 * Slug: fukasawa-blocks/hidden-post-meta
 * Description: The author, date, categories and number of comments below the title of a single post.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post Meta', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|70"}}},"textColor":"contrast-3","fontSize":"small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-contrast-3-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Author', 'Block name in the editor', 'fukasawa-blocks' ); ?>","blockVisibility":{"viewport":{"mobile":false}}},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group">
		<!-- wp:avatar {"size":24,"isLink":true} /-->

		<!-- wp:post-author-name {"isLink":true} /-->

		<!-- wp:icon {"icon":"fukasawa-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}}} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:post-date /-->

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Categories', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"className":"fukasawa-blocks-meta-item","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group fukasawa-blocks-meta-item">
		<!-- wp:icon {"icon":"fukasawa-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}}} /-->

		<!-- wp:post-terms {"term":"category","prefix":"<?php echo esc_attr_x( 'In', 'Before the post categories', 'fukasawa-blocks' ); ?> "} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Comments Link', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"className":"fukasawa-blocks-meta-item","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group fukasawa-blocks-meta-item">
		<!-- wp:icon {"icon":"fukasawa-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}}} /-->

		<!-- wp:post-comments-link {"className":"is-style-icon-count"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
