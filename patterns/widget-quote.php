<?php
/**
 * Title: Quote
 * Slug: fukasawa-blocks/widget-quote
 * Description: A short quote with a citation, sized for a sidebar or a footer column. Takes its colors from where it's placed.
 * Categories: fukasawa-blocks, fukasawa-blocks-widgets, text
 * Keywords: quote, pullquote, citation, words, widget, sidebar
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Quote', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:pullquote {"textAlign":"left","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"medium"} -->
	<figure class="wp-block-pullquote has-text-align-left has-medium-font-size" style="margin-top:0;margin-bottom:0"><blockquote><p><?php echo esc_html_x( 'Our life is frittered away by detail. Simplify, simplify.', 'Quote widget text, from Walden by Henry David Thoreau', 'fukasawa-blocks' ); ?></p><cite><?php echo esc_html_x( 'Henry David Thoreau', 'Quote widget citation', 'fukasawa-blocks' ); ?></cite></blockquote></figure>
	<!-- /wp:pullquote -->
</div>
<!-- /wp:group -->
