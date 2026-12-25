<?php
/**
 * Title: Calendar
 * Slug: fukasawa-blocks/widget-calendar
 * Description: A calendar of the current month, with links to the days you published posts. Takes its colors from where it's placed.
 * Categories: fukasawa-blocks, fukasawa-blocks-widgets
 * Keywords: calendar, dates, month, widget, sidebar
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Calendar', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"fontSize":"x-small","layout":{"type":"default"}} -->
<div class="wp-block-group has-x-small-font-size">
	<!-- wp:heading {"textColor":"contrast-2","fontSize":"heading-6"} -->
	<h2 class="wp-block-heading has-contrast-2-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'Calendar', 'Widget heading', 'fukasawa-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:calendar /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
