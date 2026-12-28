<?php
/**
 * Title: Photo essay
 * Slug: fukasawa-blocks/post-photo-essay
 * Description: A post that tells a story with photos: an introduction, wide and full width photos, two portraits side by side, a gallery, short texts in between, and the place, date and camera at the end.
 * Categories: fukasawa-blocks, gallery
 * Keywords: photos, photography, images, story, travel, gallery
 * Block Types: core/post-content
 * Post Types: post
 * Viewport Width: 1200
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:paragraph {"fontSize":"x-large"} -->
<p class="has-x-large-font-size"><?php echo esc_html_x( 'Start with where you were and why. Two or three sentences are enough, the photos will tell the rest.', 'Photo essay placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"align":"wide"} -->
<figure class="wp-block-image alignwide"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Say something the photo doesn’t show: what it sounded like, who you met, or what happened right before you took it.', 'Photo essay placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"isStackedOnMobile":false,"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide is-not-stacked-on-mobile"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<figure class="wp-block-image" style="margin-top:0;margin-bottom:0"><img alt="" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<figure class="wp-block-image" style="margin-top:0;margin-bottom:0"><img alt="" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Two portraits next to each other work best when they have something in common, like a color, a shape or a person.', 'Photo essay placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"align":"full"} -->
<figure class="wp-block-image alignfull"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Save the full width for your best photo. It gets the most space, so let it stand on its own for a moment before you go on.', 'Photo essay placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:gallery {"columns":3,"linkTo":"none","align":"wide"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-3 is-cropped"></figure>
<!-- /wp:gallery -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'End with the last thing you saw, or with what made you want to go back.', 'Photo essay placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Place, date and camera', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|50"}},"@mobile":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|40"}}}},"backgroundColor":"base-2","textColor":"contrast-2","fontSize":"small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-contrast-2-color has-base-2-background-color has-text-color has-background has-small-font-size" style="border-radius:var(--wp--preset--border-radius--small);margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"style":{"spacing":{"blockGap":"0.5em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"fukasawa-blocks/location","style":{"dimensions":{"width":"1.125em"}}} /-->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Lisbon, Portugal', 'Photo essay details', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"fukasawa-blocks/calendar","style":{"dimensions":{"width":"1.125em"}}} /-->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'October 2026', 'Photo essay details', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"fukasawa-blocks/camera","style":{"dimensions":{"width":"1.125em"}}} /-->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Fujifilm X100V', 'Photo essay details', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
