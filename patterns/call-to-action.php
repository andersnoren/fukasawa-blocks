<?php
/**
 * Title: Call to action
 * Slug: fukasawa-blocks/call-to-action
 * Description: A box with a heading, a short text and two buttons.
 * Categories: fukasawa-blocks, call-to-action
 * Keywords: call to action, cta, subscribe, newsletter, prints, shop, banner, box
 * Viewport Width: 800
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Call to action', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"margin":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"padding":{"top":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin"}}},"backgroundColor":"base-2","layout":{"type":"default"}} -->
<div class="wp-block-group has-base-2-background-color has-background" style="border-radius:var(--wp--preset--border-radius--small);margin-top:var(--wp--preset--spacing--70);margin-bottom:var(--wp--preset--spacing--70);padding-top:var(--wp--preset--spacing--body-margin);padding-right:var(--wp--preset--spacing--body-margin);padding-bottom:var(--wp--preset--spacing--body-margin);padding-left:var(--wp--preset--spacing--body-margin)"><!-- wp:heading {"fontSize":"heading-3"} -->
<h2 class="wp-block-heading has-heading-3-font-size"><?php echo esc_html_x( 'Never miss a post', 'Call to action placeholder text', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Say what people get if they click the button, and how often. One or two sentences are enough.', 'Call to action placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Subscribe', 'Call to action button', 'fukasawa-blocks' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( get_feed_link() ); ?>"><?php echo esc_html_x( 'RSS feed', 'Call to action button', 'fukasawa-blocks' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
