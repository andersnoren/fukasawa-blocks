<?php
/**
 * Title: About
 * Slug: fukasawa-blocks/widget-about
 * Description: A short introduction with an image, a few lines about you and social links. Takes its colors from where it's placed.
 * Categories: fukasawa-blocks, fukasawa-blocks-widgets
 * Keywords: about, bio, author, introduction, text, widget, sidebar
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'About', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"fontSize":"x-small","layout":{"type":"default"}} -->
<div class="wp-block-group has-x-small-font-size">
	<!-- wp:heading {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.075em"}},"fontSize":"xx-small","fontFamily":"accent"} -->
	<h2 class="wp-block-heading has-accent-font-family has-xx-small-font-size" style="letter-spacing:0.075em;text-transform:uppercase"><?php echo esc_html_x( 'About', 'Widget heading', 'fukasawa-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:image {"width":"96px","height":"96px","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
		<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/avatar.png" alt="" style="object-fit:cover;width:96px;height:96px"/></figure>
		<!-- /wp:image -->

		<!-- wp:paragraph -->
		<p><?php echo esc_html_x( 'I’m a writer living in a small town by the sea. This is where I write about books, travel and the craft of writing.', 'About widget text', 'fukasawa-blocks' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:social-links {"customIconColor":"currentColor","iconColorValue":"currentColor","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"0.75em"}}}} -->
		<ul class="wp-block-social-links has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"mailto:hello@example.com","service":"mail"} /-->

		<!-- wp:social-link {"url":"https://bsky.app/","service":"bluesky"} /-->

		<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /--></ul>
		<!-- /wp:social-links -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
