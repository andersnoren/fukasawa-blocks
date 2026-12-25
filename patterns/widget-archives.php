<?php
/**
 * Title: Archives
 * Slug: fukasawa-blocks/widget-archives
 * Description: The monthly archives as a dropdown, so the widget stays short however long you've been writing. Takes its colors from where it's placed.
 * Categories: fukasawa-blocks, fukasawa-blocks-widgets
 * Keywords: archives, months, dropdown, widget, sidebar
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Archives', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"fontSize":"x-small","layout":{"type":"default"}} -->
<div class="wp-block-group has-x-small-font-size">
	<!-- wp:heading {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.075em"}},"fontSize":"xx-small","fontFamily":"accent"} -->
	<h2 class="wp-block-heading has-accent-font-family has-xx-small-font-size" style="letter-spacing:0.075em;text-transform:uppercase"><?php echo esc_html_x( 'Archives', 'Widget heading', 'fukasawa-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:archives {"displayAsDropdown":true,"showLabel":false,"showPostCounts":true} /-->
</div>
<!-- /wp:group -->
