<?php
/**
 * Title: Large intro text
 * Slug: fukasawa-blocks/large-intro-text
 * Description: A short statement in large text, with two buttons below it.
 * Categories: fukasawa-blocks, text, about
 * Keywords: intro, introduction, statement, lead, large text, buttons
 * Viewport Width: 800
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:paragraph {"fontSize":"xx-large"} -->
<p class="has-xx-large-font-size"><?php echo esc_html_x( 'I take photos of quiet places, and write about how I found them.', 'Large intro text placeholder', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html_x( 'See the latest posts', 'Large intro text button', 'fukasawa-blocks' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'About me', 'Large intro text button', 'fukasawa-blocks' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
