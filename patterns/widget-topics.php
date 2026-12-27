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
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Topics', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"fontSize":"x-small","fontFamily":"accent","layout":{"type":"default"}} -->
<div class="wp-block-group has-accent-font-family has-x-small-font-size">
	<!-- wp:heading {"textColor":"contrast-2","fontSize":"heading-6"} -->
	<h2 class="wp-block-heading has-contrast-2-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'Topics', 'Widget heading', 'fukasawa-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:terms-query {"termQuery":{"perPage":8,"taxonomy":"category","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false}} -->
	<div class="wp-block-terms-query">
		<!-- wp:term-template {"className":"is-style-separated-clickable"} -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"0.5em"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group">
				<!-- wp:term-name {"isLink":true,"style":{"typography":{"fontWeight":"600"}}} /-->
				<!-- wp:term-count {"bracketType":"none","style":{"typography":{"fontWeight":"400"}},"textColor":"contrast-2","fontSize":"xx-small"} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:term-template -->
	</div>
	<!-- /wp:terms-query -->
</div>
<!-- /wp:group -->
