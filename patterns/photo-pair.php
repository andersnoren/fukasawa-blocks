<?php
/**
 * Title: Photo pair
 * Slug: fukasawa-blocks/photo-pair
 * Description: Two photos side by side, cropped to the same height. They stay next to each other on phones.
 * Categories: fukasawa-blocks, gallery
 * Keywords: photos, images, portraits, two, columns, side by side, diptych
 * Viewport Width: 1200
 *
 * @package Fukasawa_Blocks
 */

?>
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
