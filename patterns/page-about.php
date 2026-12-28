<?php
/**
 * Title: About page
 * Slug: fukasawa-blocks/page-about
 * Description: An about page with your avatar, an introduction, social icons, images from your latest posts, and two boxes with what the site is about and how to get in touch.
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

<!-- wp:social-links {"iconColor":"base","iconColorValue":"var(--wp--preset--color--base)","iconBackgroundColor":"accent","iconBackgroundColorValue":"var(--wp--preset--color--accent)","style":{"spacing":{"blockGap":{"left":"0.375em"}}}} -->
<ul class="wp-block-social-links has-icon-color has-icon-background-color"><!-- wp:social-link {"url":"mailto:hello@example.com","service":"mail"} /-->

<!-- wp:social-link {"url":"https://bsky.app/","service":"bluesky"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /--></ul>
<!-- /wp:social-links -->

<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"metadata":{"name":"<?php echo esc_attr_x( 'Images from the latest posts', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->
<div class="wp-block-query alignwide" style="margin-top:var(--wp--preset--spacing--70)"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","minimumColumnWidth":"5rem","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"useFirstImageFromPost":true,"aspectRatio":"1","className":"is-style-zoom is-style-placeholder","style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"margin":{"bottom":"0"}}}} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:column {"style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"},"css":"aspect-ratio: 3/2; box-sizing: border-box;"},"backgroundColor":"base-2","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-column has-custom-css has-base-2-background-color has-background" style="border-radius:var(--wp--preset--border-radius--small);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"0"}}},"fontSize":"heading-6"} -->
<h2 class="wp-block-heading has-heading-6-font-size" style="margin-bottom:0"><?php echo esc_html_x( 'What you’ll find here', 'About page placeholder heading', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Describe what you post and how often, so new visitors know what to expect. Link to a few posts you’re proud of.', 'About page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"fontSize":"small"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-small-font-size has-custom-font-size wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html_x( 'See the latest posts', 'About page button', 'fukasawa-blocks' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"},"css":"aspect-ratio: 3/2; box-sizing: border-box;"},"backgroundColor":"base-2","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-column has-custom-css has-base-2-background-color has-background" style="border-radius:var(--wp--preset--border-radius--small);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"0"}}},"fontSize":"heading-6"} -->
<h2 class="wp-block-heading has-heading-6-font-size" style="margin-bottom:0"><?php echo esc_html_x( 'Get in touch', 'About page placeholder heading', 'fukasawa-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Tell people what you’d like to hear about, whether it’s questions about your photos, work, or tips on places to visit.', 'About page placeholder text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","fontSize":"small"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-small-font-size has-custom-font-size wp-element-button" href="mailto:hello@example.com"><?php echo esc_html_x( 'Send me an email', 'About page button', 'fukasawa-blocks' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
