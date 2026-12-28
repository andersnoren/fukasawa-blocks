<?php
/**
 * Title: Three widgets and credits
 * Slug: fukasawa-blocks/footer-widgets
 * Description: Three columns with widgets (About, Tags and Recent Comments) between two lines, above the copyright and the theme credit.
 * Categories: footer
 * Block Types: core/template-part/footer
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:columns {"metadata":{"name":"<?php echo esc_attr_x( 'Widgets', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"},"bottom":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|grid-gutter"}},"@tablet":{"border":{"top":{"width":"0px"}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|70"}}},"@mobile":{"border":{"top":{"width":"0px"}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|70"}}}}} -->
<div class="wp-block-columns" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--contrast-3);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:var(--wp--preset--spacing--50);padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:column -->
	<div class="wp-block-column"><!-- wp:pattern {"slug":"fukasawa-blocks/widget-about"} /--></div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column"><!-- wp:pattern {"slug":"fukasawa-blocks/widget-tags"} /--></div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column"><!-- wp:pattern {"slug":"fukasawa-blocks/widget-recent-comments"} /--></div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:pattern {"slug":"fukasawa-blocks/hidden-credits"} /-->
