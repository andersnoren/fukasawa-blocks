<?php
/**
 * Title: Mosaic gallery
 * Slug: fukasawa-blocks/gallery-mosaic
 * Description: Six photos in three columns, landscape and portrait, with even edges at the top and bottom.
 * Categories: fukasawa-blocks, gallery, featured
 * Keywords: photos, images, gallery, masonry, mosaic, columns, portrait, landscape
 * Viewport Width: 1200
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:columns {"isStackedOnMobile":false,"metadata":{"name":"<?php echo esc_attr_x( 'Mosaic gallery', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide is-not-stacked-on-mobile"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<figure class="wp-block-image" style="margin-top:0;margin-bottom:0"><img alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:image {"aspectRatio":"3/4","scale":"cover","style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"0"}}}} -->
<figure class="wp-block-image" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:0"><img alt="" style="aspect-ratio:3/4;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"3/4","scale":"cover","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<figure class="wp-block-image" style="margin-top:0;margin-bottom:0"><img alt="" style="aspect-ratio:3/4;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:image {"aspectRatio":"4/3","scale":"cover","style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"0"}}}} -->
<figure class="wp-block-image" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:0"><img alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<figure class="wp-block-image" style="margin-top:0;margin-bottom:0"><img alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:image {"aspectRatio":"3/4","scale":"cover","style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"0"}}}} -->
<figure class="wp-block-image" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:0"><img alt="" style="aspect-ratio:3/4;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
