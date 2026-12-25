<?php
/**
 * Title: Page No Title
 * Slug: fukasawa-blocks/hidden-page-no-title
 * Template Types: page
 * Description: A page without the title, with the sidebar beside it.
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
<div class="wp-block-group has-base-background-color has-background"><!-- wp:post-featured-image {"align":"full"} /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","right":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--70)"><!-- wp:post-content {"layout":{"type":"constrained"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></main>
<!-- /wp:group --></div>
<!-- /wp:group -->
