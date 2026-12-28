<?php
/**
 * Title: Contact page
 * Slug: fukasawa-blocks/page-contact
 * Description: A contact page with an introduction, a box with your email address and social profiles, and answers to common questions.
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
<p class="has-x-large-font-size"><?php echo esc_html_x( 'I’d love to hear from you, whether it’s a question about a photo, a tip about a place I should visit, or just to say hello.', 'Contact page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Use this page to tell people how to reach you, and what you’d like to hear about. If you take on work or sell prints, this is a good place to say so.', 'Contact page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"margin":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"padding":{"top":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin"}}},"backgroundColor":"base-2","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide has-base-2-background-color has-background" style="border-radius:var(--wp--preset--border-radius--small);margin-top:var(--wp--preset--spacing--70);margin-bottom:var(--wp--preset--spacing--70);padding-top:var(--wp--preset--spacing--body-margin);padding-right:var(--wp--preset--spacing--body-margin);padding-bottom:var(--wp--preset--spacing--body-margin);padding-left:var(--wp--preset--spacing--body-margin)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html_x( 'Say hello', 'Contact page placeholder heading', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Email is the best way to reach me. I read everything, and I usually reply within a few days.', 'Contact page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><a href="mailto:hello@example.com"><?php echo esc_html_x( 'hello@example.com', 'Contact page placeholder email address', 'fukasawa-blocks' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html_x( 'Follow along', 'Contact page placeholder heading', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:social-links {"customIconColor":"currentColor","iconColorValue":"currentColor","showLabels":true,"className":"is-style-logos-only","layout":{"type":"flex","orientation":"vertical"}} -->
<ul class="wp-block-social-links has-visible-labels has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"https://bsky.app/","service":"bluesky"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /-->

<!-- wp:social-link {"url":"<?php echo esc_url( get_feed_link() ); ?>","service":"feed"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html_x( 'Before you write', 'Contact page placeholder heading', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:accordion -->
<div role="group" class="wp-block-accordion"><!-- wp:accordion-item -->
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
