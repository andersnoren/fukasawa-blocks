<?php
/**
 * Title: Masonry with title first
 * Slug: fukasawa-blocks/query-title-first
 * Description: Posts in a masonry grid. Each card has the title, image, excerpt and date.
 * Categories: posts
 * Block Types: core/query
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:query {"queryId":1,"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"is-style-masonry","style":{"spacing":{"blockGap":"var:preset|spacing|grid-gutter"}},"layout":{"type":"grid","minimumColumnWidth":"18rem","columnCount":4}} -->
<!-- wp:group {"className":"is-style-card","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"0","left":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:0;padding-left:var(--wp--preset--spacing--50)"><!-- wp:post-title {"level":2,"isLink":true,"fontSize":"medium"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"isLink":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:post-excerpt {"excerptLength":20,"textColor":"contrast-2","fontSize":"x-small"} /-->

<!-- wp:separator {"className":"is-style-short","backgroundColor":"contrast-5"} -->
<hr class="wp-block-separator has-text-color has-contrast-5-color has-alpha-channel-opacity has-contrast-5-background-color has-background is-style-short"/>
<!-- /wp:separator -->

<!-- wp:post-date {"isLink":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}},"typography":{"letterSpacing":"0.05em","textTransform":"uppercase"}},"textColor":"contrast-3","fontSize":"xx-small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:pattern {"slug":"fukasawa-blocks/hidden-no-results"} /-->
<!-- /wp:query-no-results -->

<!-- wp:query-pagination {"className":"is-style-load-more","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query -->
