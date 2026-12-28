<?php
/**
 * Title: Contact page
 * Slug: fukasawa-blocks/page-contact
 * Description: A contact page with an introduction, answers to common questions, and two boxes with your email address and social profiles.
 * Categories: fukasawa-blocks, contact
 * Keywords: contact, email, social, get in touch, message, form, questions, faq
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1200
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:paragraph {"fontSize":"x-large"} -->
<p class="has-x-large-font-size"><?php echo esc_html_x( 'I’d love to hear from you, whether you have a question or just want to say hello.', 'Contact page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Use this page to tell people how to reach you, and what you’d like to hear about. If you take on work or sell prints, this is a good place to say so.', 'Contact page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"textColor":"contrast-2","fontSize":"heading-6"} -->
<h2 class="wp-block-heading has-contrast-2-color has-text-color has-heading-6-font-size" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html_x( 'Before you write', 'Contact page placeholder heading', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:accordion {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div role="group" class="wp-block-accordion" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html_x( 'Can I use one of your photos?', 'Contact page question', 'fukasawa-blocks' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Ask first, and tell me where it will be shown. I usually say yes if you credit me and link back to the post.', 'Contact page answer', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html_x( 'Do you sell prints?', 'Contact page question', 'fukasawa-blocks' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Write the answer here, with what you offer, what it costs and how to order.', 'Contact page answer', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html_x( 'Which camera do you use?', 'Contact page question', 'fukasawa-blocks' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'People will ask. Answer it once here, and link to this page the next time.', 'Contact page answer', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item --></div>
<!-- /wp:accordion -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--70)"><!-- wp:column {"style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"}}},"backgroundColor":"base-2"} -->
<div class="wp-block-column has-base-2-background-color has-background" style="border-radius:var(--wp--preset--border-radius--small);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"textColor":"contrast-2","fontSize":"heading-6"} -->
<h2 class="wp-block-heading has-contrast-2-color has-text-color has-heading-6-font-size" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html_x( 'Say hello', 'Contact page placeholder heading', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Email is the best way to reach me. I read everything, and I usually reply within a few days.', 'Contact page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@example.com"><?php echo esc_html_x( 'hello@example.com', 'Contact page placeholder email address', 'fukasawa-blocks' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"}}},"backgroundColor":"base-2"} -->
<div class="wp-block-column has-base-2-background-color has-background" style="border-radius:var(--wp--preset--border-radius--small);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"textColor":"contrast-2","fontSize":"heading-6"} -->
<h2 class="wp-block-heading has-contrast-2-color has-text-color has-heading-6-font-size" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html_x( 'Follow along', 'Contact page placeholder heading', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:social-links {"customIconColor":"currentColor","iconColorValue":"currentColor","showLabels":true,"className":"is-style-logos-only","layout":{"type":"flex","orientation":"vertical"}} -->
<ul class="wp-block-social-links has-visible-labels has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"https://bsky.app/","service":"bluesky"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /-->

<!-- wp:social-link {"url":"<?php echo esc_url( get_feed_link() ); ?>","service":"feed"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
