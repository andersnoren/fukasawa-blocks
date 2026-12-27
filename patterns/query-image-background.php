<?php
/**
 * Title: Grid with image background
 * Slug: fukasawa-blocks/query-image-background
 * Description: Posts in a grid of equal size. Each post has the title and date on top of the featured image.
 * Categories: posts
 * Block Types: core/query
 *
 * @package Fukasawa_Blocks
 */

$heading_level = 2;

?>
<!-- wp:query {"queryId":1,"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"is-style-clickable-posts","style":{"spacing":{"blockGap":"var:preset|spacing|grid-gutter"}},"layout":{"type":"grid","minimumColumnWidth":"17rem","columnCount":4}} -->
<?php require get_theme_file_path( 'inc/post-tile.php' ); ?>
<!-- /wp:post-template -->

<?php require get_theme_file_path( 'inc/query-end.php' ); ?>
</div>
<!-- /wp:query -->
