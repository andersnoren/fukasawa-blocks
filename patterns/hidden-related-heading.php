<?php
/**
 * Title: Related Posts Heading
 * Slug: fukasawa-blocks/hidden-related-heading
 * Description: The heading above the related posts below single posts.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:heading {"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|50"}}},"textColor":"contrast-3","fontSize":"heading-6"} -->
<h2 class="wp-block-heading has-contrast-3-color has-text-color has-heading-6-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--50)"><?php echo esc_html_x( 'Related posts', 'Heading below single posts', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->
