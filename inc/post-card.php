<?php
/**
 * The card in lists of posts. Included by the Post Preview patterns for regular posts and for posts with the Gallery
 * format, which has an icon on the image.
 *
 * @package Fukasawa_Blocks
 *
 * @var bool $is_gallery
 */

?>
<!-- wp:group {"className":"is-style-card","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:post-featured-image {"isLink":true,"sizeSlug":"medium_large","useFirstImageFromPost":true,"className":"is-style-zoom","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|small","topRight":"var:preset|border-radius|small"}}}} /-->
<?php if ( $is_gallery ) : ?>

<!-- wp:icon {"icon":"fukasawa-blocks/gallery","className":"fukasawa-blocks-gallery-icon","style":{"color":{"text":"#ffffff","background":"#11111199"},"border":{"radius":"var:preset|border-radius|x-small"},"spacing":{"padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20"}},"dimensions":{"width":"32px"}}} /-->
<?php endif; ?>

<!-- wp:group {"style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"},"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"category","className":"is-style-terms-pill","fontSize":"x-small"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"heading-4"} /-->

<!-- wp:post-excerpt {"excerptLength":40,"className":"is-style-clamp-3","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}},"typography":{"lineHeight":"1.4"}},"textColor":"contrast-2","fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post Meta', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|40"}}},"textColor":"contrast-2","fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-contrast-2-color has-text-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:post-date {<?php echo fukasawa_blocks_short_date_format_attribute(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"isLink":true,"className":"is-style-icon"} /-->

<!-- wp:post-comments-link {"className":"is-style-icon-count"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
