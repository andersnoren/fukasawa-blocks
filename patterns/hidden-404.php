<?php
/**
 * Title: Page Not Found
 * Slug: fukasawa-blocks/hidden-404
 * Template Types: 404
 * Description: A not found message and a search form, with the sidebar beside it.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"0"},"@tablet":{"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}},"@mobile":{"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
<div class="wp-block-group alignfull"><!-- wp:group {"style":{"dimensions":{"minHeight":"100vh"},"layout":{"selfStretch":"fixed","flexSize":"280px"},"@tablet":{"dimensions":{"minHeight":"0px"},"layout":{"selfStretch":"fit","flexSize":null}},"@mobile":{"dimensions":{"minHeight":"0px"},"layout":{"selfStretch":"fit","flexSize":null}}},"backgroundColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group has-base-background-color has-background" style="min-height:100vh"><!-- wp:template-part {"slug":"header","tagName":"header","area":"header"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"main","style":{"dimensions":{"minWidth":"0px"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"constrained","contentSize":"800px"}} -->
<main class="wp-block-group" style="min-width:0px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:group {"backgroundColor":"base","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-base-background-color has-background"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","right":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--70)"><!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-xx-large-font-size"><?php echo esc_html_x( 'Page not found', '404 page title', 'fukasawa-blocks' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'The page you were looking for could not be found. It might have been removed, renamed, or it never existed. Try a search instead.', '404 page text', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'fukasawa-blocks' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'fukasawa-blocks' ); ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></main>
<!-- /wp:group --></div>
<!-- /wp:group -->
