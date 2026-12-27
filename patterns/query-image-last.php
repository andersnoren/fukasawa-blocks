<?php
/**
 * Title: Masonry with image last
 * Slug: fukasawa-blocks/query-image-last
 * Description: Posts in a masonry grid. Each card has the title, excerpt, date and image. This is the default list.
 * Categories: posts
 * Block Types: core/query
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:query {"queryId":1,"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"is-style-masonry","style":{"spacing":{"blockGap":"var:preset|spacing|grid-gutter"}},"layout":{"type":"grid","minimumColumnWidth":"18rem","columnCount":4}} -->
<!-- wp:template-part {"slug":"post-preview"} /-->
<!-- /wp:post-template -->

<?php require get_theme_file_path( 'inc/query-end.php' ); ?>
</div>
<!-- /wp:query -->
