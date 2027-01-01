<?php
/**
 * Title: Post Preview: Image
 * Slug: fukasawa-blocks/hidden-post-preview-image
 * Description: The card for posts with the Image format: only the image, with the title on top of it on hover.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"className":"is-style-card","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:post-featured-image {"isLink":true,"sizeSlug":"medium_large","useFirstImageFromPost":true,"className":"is-style-zoom","style":{"border":{"radius":"var:preset|border-radius|small"}}} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Shown on hover', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"className":"fukasawa-blocks-hover-overlay","style":{"border":{"radius":"var:preset|border-radius|small"},"color":{"text":"#ffffff","background":"#11111199"},"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group fukasawa-blocks-hover-overlay has-text-color has-background" style="border-radius:var(--wp--preset--border-radius--small);color:#ffffff;background-color:#11111199;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:post-title {"level":2,"isLink":true,"style":{"typography":{"textAlign":"center"}},"fontSize":"heading-4"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
