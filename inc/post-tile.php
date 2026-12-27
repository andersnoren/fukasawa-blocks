<?php
/**
 * A post with the featured image as the background and the title on top. Included by the related posts and by the
 * query pattern with image backgrounds, so changes here apply to both. They set the heading level.
 *
 * @package Fukasawa_Blocks
 *
 * @var int $heading_level
 */

?>
<!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|base"}}}},"border":{"radius":"var:preset|border-radius|small"}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group has-base-color has-contrast-background-color has-text-color has-background has-link-color" style="border-radius:var(--wp--preset--border-radius--small)"><!-- wp:cover {"useFeaturedImage":true,"isUserOverlayColor":true,"gradient":"contrast-fade","sizeSlug":"large","style":{"layout":{"selfStretch":"fill","flexSize":null},"dimensions":{"aspectRatio":"4/3"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-cover has-base-color has-text-color" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-contrast-fade-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:post-terms {"term":"category","className":"is-style-terms-pill","fontSize":"x-small"} /-->

<!-- wp:post-title {"level":<?php echo (int) $heading_level; ?>,"isLink":true,"fontSize":"heading-4"} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post Meta', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|40"}},"typography":{"fontWeight":"600"}},"fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-x-small-font-size" style="font-weight:600">
	<!-- wp:post-date {<?php echo fukasawa_blocks_short_date_format_attribute(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"isLink":true,"className":"is-style-icon"} /-->

	<!-- wp:post-comments-link {"className":"is-style-icon-count"} /-->
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->
