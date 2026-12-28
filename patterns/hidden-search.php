<?php
/**
 * Title: Search Form
 * Slug: fukasawa-blocks/hidden-search
 * Description: The large search form on the search results page.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40","padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}},"@mobile":{"spacing":{"padding":{"bottom":"var:preset|spacing|60"}}}},"layout":{"type":"constrained","contentSize":"600px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"contrast-2","fontSize":"heading-6"} -->
<p class="has-text-align-center has-contrast-2-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'Search', 'Search page label', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'fukasawa-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'fukasawa-blocks' ); ?>","width":100,"widthUnit":"%","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'fukasawa-blocks' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"className":"fukasawa-blocks-search-form","fontSize":"x-large"} /--></div>
<!-- /wp:group -->
