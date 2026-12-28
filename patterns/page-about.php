<?php
/**
 * Title: About page
 * Slug: fukasawa-blocks/page-about
 * Description: An about page with your avatar, an introduction, social icons, what the site is about, and links to the blog and your email.
 * Categories: fukasawa-blocks, about
 * Keywords: about, author, bio, introduction
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 800
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:avatar {"size":96} /-->

<!-- wp:paragraph {"fontSize":"x-large"} -->
<p class="has-x-large-font-size"><?php echo esc_html_x( 'Hi, I’m the person behind this site. I take photos of the places I go and the things I find there, and write a few words about them.', 'About page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Use this page to tell people who you are. Write about where you live, how you got started, and what you’re working on right now.', 'About page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Keep it short and personal. A few honest sentences say more than a long list of accomplishments, and you can always come back and add to it later.', 'About page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"customIconColor":"currentColor","iconColorValue":"currentColor","className":"is-style-logos-only"} -->
<ul class="wp-block-social-links has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"mailto:hello@example.com","service":"mail"} /-->

<!-- wp:social-link {"url":"https://bsky.app/","service":"bluesky"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /--></ul>
<!-- /wp:social-links -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html_x( 'What you’ll find here', 'About page placeholder heading', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Describe what you post and how often, so new visitors know what to expect. Link to a few posts you’re proud of, or to the categories they belong to.', 'About page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html_x( 'See the latest posts', 'About page button', 'fukasawa-blocks' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="mailto:hello@example.com"><?php echo esc_html_x( 'Get in touch', 'About page button', 'fukasawa-blocks' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
