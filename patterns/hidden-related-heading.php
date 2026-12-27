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
<!-- wp:heading {"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|60"}}},"fontSize":"heading-3"} -->
<h2 class="wp-block-heading has-heading-3-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--60)"><?php echo esc_html_x( 'Related posts', 'Heading below single posts', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->
