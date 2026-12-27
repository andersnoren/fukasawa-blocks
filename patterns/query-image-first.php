<?php
/**
 * Title: Masonry with image first
 * Slug: fukasawa-blocks/query-image-first
 * Description: Posts in a masonry grid. Each card has the image, title, excerpt and date. This is the default list.
 * Categories: posts
 * Block Types: core/query
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:query {"queryId":1,"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"is-style-masonry","style":{"spacing":{"blockGap":"var:preset|spacing|grid-gutter"}},"layout":{"type":"grid","minimumColumnWidth":"17rem","columnCount":4}} -->
<!-- wp:template-part {"slug":"post-preview"} /-->
<!-- /wp:post-template -->

<?php require get_theme_file_path( 'inc/query-end.php' ); ?>
</div>
<!-- /wp:query -->
