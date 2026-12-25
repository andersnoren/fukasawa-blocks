<?php
/**
 * Title: Topics
 * Slug: fukasawa-blocks/widget-topics
 * Description: The eight most used categories with their post counts. Takes its colors from where it's placed.
 * Categories: fukasawa-blocks, fukasawa-blocks-widgets
 * Keywords: categories, topics, terms, widget, sidebar
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Topics', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"fontSize":"x-small","layout":{"type":"default"}} -->
<div class="wp-block-group has-x-small-font-size">
	<!-- wp:heading {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.075em"}},"fontSize":"xx-small","fontFamily":"accent"} -->
	<h2 class="wp-block-heading has-accent-font-family has-xx-small-font-size" style="letter-spacing:0.075em;text-transform:uppercase"><?php echo esc_html_x( 'Topics', 'Widget heading', 'fukasawa-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:terms-query {"termQuery":{"perPage":8,"taxonomy":"category","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false}} -->
	<div class="wp-block-terms-query">
		<!-- wp:term-template {"className":"is-style-separated-clickable"} -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"0.5em"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group">
				<!-- wp:term-name {"isLink":true} /-->
				<!-- wp:term-count {"bracketType":"none","textColor":"contrast-3","fontSize":"xx-small"} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:term-template -->
	</div>
	<!-- /wp:terms-query -->
</div>
<!-- /wp:group -->
