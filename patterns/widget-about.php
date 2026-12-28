<?php
/**
 * Title: About
 * Slug: fukasawa-blocks/widget-about
 * Description: A short introduction with an image, a few lines about you and round social icons in the accent color.
 * Categories: fukasawa-blocks, fukasawa-blocks-widgets
 * Keywords: about, bio, author, introduction, text, widget, sidebar
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'About', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"textColor":"contrast-2","fontSize":"heading-6"} -->
	<h2 class="wp-block-heading has-contrast-2-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'About', 'Widget heading', 'fukasawa-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:image {"width":"96px","height":"96px","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-rounded","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
		<figure class="wp-block-image size-full is-resized is-style-rounded" style="margin-top:0;margin-bottom:0"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/avatar.png" alt="" style="object-fit:cover;width:96px;height:96px"/></figure>
		<!-- /wp:image -->

		<!-- wp:paragraph -->
		<p><?php echo esc_html_x( 'I’m a writer living in a small town by the sea. This is where I write about books, travel and the craft of writing.', 'About widget text', 'fukasawa-blocks' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:social-links {"iconColor":"base","iconColorValue":"var(--wp--preset--color--base)","iconBackgroundColor":"accent","iconBackgroundColorValue":"var(--wp--preset--color--accent)","style":{"spacing":{"blockGap":{"left":"0.375em"}}}} -->
		<ul class="wp-block-social-links has-icon-color has-icon-background-color"><!-- wp:social-link {"url":"mailto:hello@example.com","service":"mail"} /-->

		<!-- wp:social-link {"url":"https://bsky.app/","service":"bluesky"} /-->

		<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /--></ul>
		<!-- /wp:social-links -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
