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
<!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-xx-large-font-size"><?php echo esc_html_x( 'Page not found', '404 page title', 'fukasawa-blocks' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'The page you were looking for could not be found. It might have been removed, renamed, or it never existed. Try a search instead.', '404 page text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'fukasawa-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'fukasawa-blocks' ); ?>","width":480,"widthUnit":"px","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'fukasawa-blocks' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true} /-->
