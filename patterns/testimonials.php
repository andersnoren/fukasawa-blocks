<?php
/**
 * Title: Testimonials
 * Slug: fukasawa-blocks/testimonials
 * Description: A heading and two quotes about you or your work, side by side in boxes, with names.
 * Categories: fukasawa-blocks, testimonials
 * Keywords: testimonials, quotes, reviews, praise, clients, readers, boxes
 * Viewport Width: 1200
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:heading {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"textColor":"contrast-2","fontSize":"heading-6"} -->
<h2 class="wp-block-heading alignwide has-contrast-2-color has-text-color has-heading-6-font-size" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html_x( 'What people say', 'Testimonials heading', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:column {"style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"base-2","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-column has-base-2-background-color has-background" style="border-radius:var(--wp--preset--border-radius--small);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:quote {"className":"is-style-plain","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"large"} -->
<blockquote class="wp-block-quote is-style-plain has-large-font-size" style="margin-top:0;margin-bottom:0"><!-- wp:paragraph -->
<p><?php echo esc_html_x( '“Replace this with something a client or a reader has said about your work. Short quotes work best.”', 'Testimonials placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"heading-6"} -->
<p class="has-contrast-2-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'Name, what they do', 'Testimonials name and role', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"base-2","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-column has-base-2-background-color has-background" style="border-radius:var(--wp--preset--border-radius--small);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:quote {"className":"is-style-plain","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"large"} -->
<blockquote class="wp-block-quote is-style-plain has-large-font-size" style="margin-top:0;margin-bottom:0"><!-- wp:paragraph -->
<p><?php echo esc_html_x( '“Ask people before you quote them, and use their own words.”', 'Testimonials placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"heading-6"} -->
<p class="has-contrast-2-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'Name, what they do', 'Testimonials name and role', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
