<?php
/**
 * Title: 404 Content
 * Slug: fukasawa-blocks/hidden-404
 * Description: The heading, text and search form on the 404 page.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"className":"fukasawa-blocks-404","style":{"dimensions":{"minHeight":"100vh"},"spacing":{"padding":{"top":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|body-margin"}},"@tablet":{"dimensions":{"minHeight":"0px"},"layout":{"selfStretch":"fill","flexSize":null}},"@mobile":{"dimensions":{"minHeight":"0px"},"layout":{"selfStretch":"fill","flexSize":null}}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch","verticalAlignment":"center"}} -->
<div class="wp-block-group fukasawa-blocks-404" style="min-height:100vh;padding-top:var(--wp--preset--spacing--body-margin);padding-bottom:var(--wp--preset--spacing--body-margin)"><!-- wp:group {"layout":{"type":"constrained","contentSize":"480px"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Page not found', '404 page title', 'fukasawa-blocks' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"medium"} -->
<p class="has-text-align-center has-medium-font-size"><?php echo esc_html_x( 'The page you were looking for could not be found. It might have been removed, renamed, or it never existed. Try a search instead.', '404 page text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'fukasawa-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'fukasawa-blocks' ); ?>","width":310,"widthUnit":"px","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'fukasawa-blocks' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
