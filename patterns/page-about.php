<?php
/**
 * Title: About page
 * Slug: fukasawa-blocks/page-about
 * Description: An about page with your avatar, an introduction, social icons, images from your latest posts, and a box about what the site is about.
 * Categories: fukasawa-blocks, about
 * Keywords: about, author, bio, introduction
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1200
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

<!-- wp:social-links {"customIconColor":"currentColor","iconColorValue":"currentColor","className":"is-style-logos-only"} -->
<ul class="wp-block-social-links has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"mailto:hello@example.com","service":"mail"} /-->

<!-- wp:social-link {"url":"https://bsky.app/","service":"bluesky"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /--></ul>
<!-- /wp:social-links -->

<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"metadata":{"name":"<?php echo esc_attr_x( 'Images from the latest posts', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->
<div class="wp-block-query alignwide" style="margin-top:var(--wp--preset--spacing--70)"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","minimumColumnWidth":"5rem","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"useFirstImageFromPost":true,"aspectRatio":"1","className":"is-style-zoom is-style-placeholder","style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"margin":{"bottom":"0"}}}} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:group {"align":"wide","style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"margin":{"top":"var:preset|spacing|40"},"padding":{"top":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin"}}},"backgroundColor":"base-2","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide has-base-2-background-color has-background" style="border-radius:var(--wp--preset--border-radius--small);margin-top:var(--wp--preset--spacing--40);padding-top:var(--wp--preset--spacing--body-margin);padding-right:var(--wp--preset--spacing--body-margin);padding-bottom:var(--wp--preset--spacing--body-margin);padding-left:var(--wp--preset--spacing--body-margin)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html_x( 'What you’ll find here', 'About page placeholder heading', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Describe what you post and how often, so new visitors know what to expect. Link to a few posts you’re proud of, or to the categories they belong to.', 'About page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html_x( 'See the latest posts', 'About page button', 'fukasawa-blocks' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="mailto:hello@example.com"><?php echo esc_html_x( 'Get in touch', 'About page button', 'fukasawa-blocks' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
