<?php
/**
 * Title: Post Preview Meta
 * Slug: fukasawa-blocks/hidden-post-preview-meta
 * Description: The date and number of comments at the bottom of the cards.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post Meta', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|40"}},"typography":{"fontWeight":"600"}},"textColor":"contrast-2","fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-contrast-2-color has-text-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--40);font-weight:600">
	<!-- wp:post-date {<?php echo fukasawa_blocks_short_date_format_attribute(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"isLink":true,"className":"is-style-icon"} /-->

	<!-- wp:post-comments-link {"className":"is-style-icon-count"} /-->
</div>
<!-- /wp:group -->
