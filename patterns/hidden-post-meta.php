<?php
/**
 * Title: Post Meta
 * Slug: fukasawa-blocks/hidden-post-meta
 * Description: The author, date and number of comments below the title of a single post.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post Meta', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|70"}},"typography":{"fontWeight":"600"}},"textColor":"contrast-3","fontSize":"small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-contrast-3-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--70);font-weight:600">
	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Author', 'Block name in the editor', 'fukasawa-blocks' ); ?>","blockVisibility":{"viewport":{"mobile":false}}},"style":{"spacing":{"blockGap":"0.5em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group">
		<!-- wp:avatar {"size":24,"isLink":true} /-->

		<!-- wp:post-author-name {"isLink":true} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:post-date {"className":"is-style-icon"} /-->

	<!-- wp:post-comments-link {"className":"is-style-icon-count"} /-->
</div>
<!-- /wp:group -->
