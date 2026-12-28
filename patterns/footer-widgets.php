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
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Widgets', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"border":{"top":{"color":"var:preset|color|base","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|70","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|70","left":"var:preset|spacing|body-margin"},"margin":{"top":"0","bottom":"0"}},"@tablet":{"border":{"top":{"color":"var:preset|color|base-2","style":"solid","width":"1px"}},"color":{"background":"var:preset|color|base"}},"@mobile":{"border":{"top":{"color":"var:preset|color|base-2","style":"solid","width":"1px"}},"color":{"background":"var:preset|color|base"}}},"layout":{"type":"constrained","contentSize":"var(--wp--custom--content--width)"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--base);border-top-style:solid;border-top-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--body-margin);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--body-margin)">
	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|grid-gutter"}}}} -->
	<div class="wp-block-columns" style="margin-top:0;margin-bottom:0">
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
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Credits', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"border":{"top":{"color":"var:preset|color|base","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin"},"margin":{"top":"0","bottom":"0"}},"@tablet":{"border":{"top":{"color":"var:preset|color|base-2","style":"solid","width":"1px"}},"color":{"background":"var:preset|color|base"}},"@mobile":{"border":{"top":{"color":"var:preset|color|base-2","style":"solid","width":"1px"}},"color":{"background":"var:preset|color|base"}}},"layout":{"type":"constrained","contentSize":"var(--wp--custom--content--width)"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--base);border-top-style:solid;border-top-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--body-margin);padding-right:var(--wp--preset--spacing--body-margin);padding-bottom:var(--wp--preset--spacing--body-margin);padding-left:var(--wp--preset--spacing--body-margin)">
	<!-- wp:pattern {"slug":"fukasawa-blocks/hidden-credits"} /-->
</div>
<!-- /wp:group -->
