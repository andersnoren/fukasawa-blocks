<?php
/**
 * Title: About the author
 * Slug: fukasawa-blocks/about-the-author
 * Description: A box with the author’s picture, name and biography, from their user profile. Place it at the end of a post, or in the Single Posts template to show it on all of them.
 * Categories: fukasawa-blocks, about
 * Keywords: author, bio, biography, writer, profile, avatar, box
 * Viewport Width: 800
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'About the author', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|small"},"spacing":{"margin":{"top":"var:preset|spacing|70"},"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|40"},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}}},"backgroundColor":"base-2","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group has-base-2-background-color has-background" style="border-radius:var(--wp--preset--border-radius--small);margin-top:var(--wp--preset--spacing--70);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:avatar {"size":80,"isLink":true} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-author-name {"isLink":true,"fontSize":"heading-5"} /-->

<!-- wp:post-author-biography {"fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
