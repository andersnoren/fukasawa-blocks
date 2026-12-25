<?php
/**
 * Title: Post Meta
 * Slug: fukasawa-blocks/hidden-post-meta
 * Description: The author, date and number of comments below the title of a single post, and a separator.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post Meta', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|60","margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|50"}},"typography":{"fontWeight":"600"}},"textColor":"contrast-3","fontSize":"small","layout":{"type":"flex","flexWrap":"wrap"}} -->
	<div class="wp-block-group has-contrast-3-color has-text-color has-small-font-size" style="font-weight:600">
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

	<!-- wp:separator {"className":"is-style-short","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"0"}}},"backgroundColor":"contrast-5"} -->
	<hr class="wp-block-separator has-text-color has-contrast-5-color has-alpha-channel-opacity has-contrast-5-background-color has-background is-style-short" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:0"/>
	<!-- /wp:separator -->
</div>
<!-- /wp:group -->
