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
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.075em"}},"fontSize":"xx-small","fontFamily":"accent"} -->
			<h2 class="wp-block-heading has-accent-font-family has-xx-small-font-size" style="letter-spacing:0.075em;text-transform:uppercase"><?php echo esc_html_x( 'Featured Post', 'Widget heading', 'fukasawa-blocks' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"medium_large","useFirstImageFromPost":true,"className":"is-style-placeholder","style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} /-->

				<!-- wp:post-title {"level":3,"isLink":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"medium"} /-->

				<!-- wp:post-excerpt {"excerptLength":20,"style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}},"fontSize":"x-small"} /-->

				<!-- wp:separator {"className":"is-style-short","style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|30"}}},"backgroundColor":"contrast-5"} -->
				<hr class="wp-block-separator has-text-color has-contrast-5-color has-alpha-channel-opacity has-contrast-5-background-color has-background is-style-short" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--30)"/>
				<!-- /wp:separator -->

				<!-- wp:post-date {"isLink":true,"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.05em"}},"textColor":"contrast-3","fontSize":"xx-small"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
