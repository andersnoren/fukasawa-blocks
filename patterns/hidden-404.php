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
<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|80"}}}} -->
<h1 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--80)"><?php echo esc_html_x( 'Page not found', '404 page title', 'fukasawa-blocks' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"18px"}}} -->
<p style="font-size:18px"><?php echo esc_html_x( 'The page you were looking for could not be found. It might have been removed, renamed, or it never existed. Try a search instead.', '404 page text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'fukasawa-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'fukasawa-blocks' ); ?>","width":100,"widthUnit":"%","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'fukasawa-blocks' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true} /-->
