<?php
/**
 * Title: Recent posts
 * Slug: fukasawa-blocks/widget-recent-posts
 * Description: The five latest posts with thumbnails and dates, as in the sidebar. Takes its colors from where it's placed.
 * Categories: fukasawa-blocks, fukasawa-blocks-widgets, posts
 * Keywords: posts, recent, latest, widget, sidebar
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Recent Posts', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"fontSize":"x-small","layout":{"type":"default"}} -->
<div class="wp-block-group has-x-small-font-size">
	<!-- wp:heading {"textColor":"contrast-2","fontSize":"heading-6"} -->
	<h2 class="wp-block-heading has-contrast-2-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'Recent Posts', 'Widget heading', 'fukasawa-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"className":"is-style-clickable-posts","style":{"spacing":{"blockGap":"var:preset|spacing|40"},"typography":{"lineHeight":"1.3"}},"layout":{"type":"default"}} -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"0.75em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top","justifyContent":"space-between"}} -->
			<div class="wp-block-group">
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"},"dimensions":{"minHeight":"3.125em"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"center"}} -->
				<div class="wp-block-group" style="min-height:3.125em">
					<!-- wp:post-title {"level":0,"isLink":true,"style":{"typography":{"fontWeight":"600"}}} /-->

					<!-- wp:post-date {<?php echo fukasawa_blocks_short_date_format_attribute(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"textColor":"contrast-2","fontSize":"xx-small"} /-->
				</div>
				<!-- /wp:group -->

				<!-- wp:post-featured-image {"aspectRatio":"1","width":"3.125em","height":"3.125em","sizeSlug":"thumbnail","useFirstImageFromPost":true,"className":"is-style-placeholder","style":{"border":{"radius":"var:preset|border-radius|small"},"layout":{"selfStretch":"fixedNoShrink","flexSize":"3.125em"}}} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
