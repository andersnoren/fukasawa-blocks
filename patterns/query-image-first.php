<?php
/**
 * Title: Masonry with image first
 * Slug: fukasawa-blocks/query-image-first
 * Description: Posts in a masonry grid. Each card has the image, title, excerpt and date.
 * Categories: posts
 * Block Types: core/query
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:query {"queryId":1,"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"is-style-masonry","style":{"spacing":{"blockGap":"var:preset|spacing|grid-gutter"}},"layout":{"type":"grid","minimumColumnWidth":"18rem","columnCount":4}} -->
<!-- wp:group {"className":"is-style-card","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:post-featured-image {"isLink":true,"useFirstImageFromPost":true,"style":{"border":{"radius":{"topLeft":"var:preset|border-radius|small","topRight":"var:preset|border-radius|small"}}}} /-->

<!-- wp:group {"style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"},"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"category","className":"is-style-terms-pill","fontSize":"x-small"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"heading-4"} /-->

<!-- wp:post-excerpt {"excerptLength":40,"className":"is-style-clamp-3","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}},"typography":{"lineHeight":"1.4"}},"textColor":"contrast-2","fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|40"}},"typography":{"fontWeight":"600"}},"textColor":"contrast-2","fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-contrast-2-color has-text-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--40);font-weight:600"><!-- wp:post-date {<?php echo fukasawa_blocks_short_date_format_attribute(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"isLink":true,"className":"is-style-icon"} /-->

<!-- wp:post-comments-link {"className":"is-style-icon-count"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:pattern {"slug":"fukasawa-blocks/hidden-no-results"} /-->
<!-- /wp:query-no-results -->

<!-- wp:query-pagination {"className":"is-style-load-more","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"style":{"typography":{"fontWeight":"600"},"@mobile":{"typography":{"fontSize":"var:preset|font-size|small"}}},"fontSize":"large"} /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query -->
