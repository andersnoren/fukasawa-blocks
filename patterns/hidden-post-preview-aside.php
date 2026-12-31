<?php
/**
 * Title: Post Preview: Aside
 * Slug: fukasawa-blocks/hidden-post-preview-aside
 * Description: The card for posts with the Aside format: the whole post, with the date and comments below it. The title is only for screen readers.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"className":"is-style-card","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group is-style-card"><!-- wp:post-title {"metadata":{"name":"<?php echo esc_attr_x( 'Title for screen readers', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"className":"screen-reader-text"} /-->

<!-- wp:post-content {"fontSize":"small","layout":{"type":"default"}} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post Meta', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|40"}}},"textColor":"contrast-2","fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-contrast-2-color has-text-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:post-date {<?php echo fukasawa_blocks_short_date_format_attribute(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"isLink":true,"className":"is-style-icon"} /-->

<!-- wp:post-comments-link {"className":"is-style-icon-count"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
