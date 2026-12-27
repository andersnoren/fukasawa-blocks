<?php
/**
 * Title: Featured post
 * Slug: fukasawa-blocks/widget-featured-post
 * Description: Your newest sticky post, with its image, title, excerpt and date. Shows nothing when no post is sticky. Takes its colors from where it's placed.
 * Categories: fukasawa-blocks, fukasawa-blocks-widgets, posts
 * Keywords: featured, sticky, post, highlight, widget, sidebar
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:query {"metadata":{"name":"<?php echo esc_attr_x( 'Featured Post', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"only","inherit":false}} -->
<div class="wp-block-query">
	<!-- wp:post-template {"layout":{"type":"default"}} -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"textColor":"contrast-2","fontSize":"heading-6"} -->
			<h2 class="wp-block-heading has-contrast-2-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'Featured post', 'Widget heading', 'fukasawa-blocks' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"medium_large","useFirstImageFromPost":true,"className":"is-style-placeholder","style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} /-->

				<!-- wp:post-title {"level":3,"isLink":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"heading-4"} /-->

				<!-- wp:post-excerpt {"excerptLength":20,"style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}},"fontSize":"x-small"} /-->

				<!-- wp:post-date {<?php echo fukasawa_blocks_short_date_format_attribute(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"isLink":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}},"typography":{"fontWeight":"400"}},"textColor":"contrast-2","fontSize":"xx-small"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
