<?php
/**
 * Title: Follow
 * Slug: fukasawa-blocks/widget-social
 * Description: Your social profiles as a list of icons with their names. Takes its colors from where it's placed.
 * Categories: fukasawa-blocks, fukasawa-blocks-widgets
 * Keywords: social, icons, follow, links, profiles, widget, sidebar
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Follow', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"fontSize":"x-small","layout":{"type":"default"}} -->
<div class="wp-block-group has-x-small-font-size">
	<!-- wp:heading {"textColor":"contrast-2","fontSize":"heading-6"} -->
	<h2 class="wp-block-heading has-contrast-2-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'Follow', 'Widget heading', 'fukasawa-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:social-links {"customIconColor":"currentColor","iconColorValue":"currentColor","showLabels":true,"className":"is-style-logos-only","layout":{"type":"flex","orientation":"vertical"}} -->
	<ul class="wp-block-social-links has-visible-labels has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"mailto:hello@example.com","service":"mail"} /-->

	<!-- wp:social-link {"url":"https://bsky.app/","service":"bluesky"} /-->

	<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /-->

	<!-- wp:social-link {"url":"<?php echo esc_url( get_feed_link() ); ?>","service":"feed"} /--></ul>
	<!-- /wp:social-links -->
</div>
<!-- /wp:group -->
