<?php
/**
 * Title: FAQ
 * Slug: fukasawa-blocks/faq
 * Description: A heading and four questions that open to show their answers.
 * Categories: fukasawa-blocks, text, about
 * Keywords: faq, frequently asked questions, questions, answers, accordion
 * Viewport Width: 800
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"textColor":"contrast-2","fontSize":"heading-6"} -->
<h2 class="wp-block-heading has-contrast-2-color has-text-color has-heading-6-font-size" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html_x( 'Frequently asked questions', 'FAQ heading', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:accordion {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div role="group" class="wp-block-accordion" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html_x( 'How often do you post?', 'FAQ question', 'fukasawa-blocks' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Give people an idea of what to expect, and tell them how to follow along.', 'FAQ answer', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html_x( 'Can I use your photos?', 'FAQ question', 'fukasawa-blocks' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Say what’s fine, what isn’t, and how you’d like to be credited.', 'FAQ answer', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html_x( 'Do you take on work?', 'FAQ question', 'fukasawa-blocks' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'If you do, tell people what kind of work, and how to get in touch.', 'FAQ answer', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html_x( 'What do you use to edit your photos?', 'FAQ question', 'fukasawa-blocks' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Questions about tools come up a lot. Answer them here, and link to this page the next time.', 'FAQ answer', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item --></div>
<!-- /wp:accordion -->
