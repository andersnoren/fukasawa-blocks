<?php
/**
 * Title: Credits
 * Slug: fukasawa-blocks/hidden-credits
 * Description: The copyright year, site title and theme credit in the footer.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Credits', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"spacing":{"blockGap":"0"},"elements":{"link":{"color":{"text":"currentColor"},":hover":{"color":{"text":"var:preset|color|accent"}}}},"@tablet":{"layout":{"type":"flex","orientation":"horizontal","justifyContent":"space-between","flexWrap":"wrap"}},"@mobile":{"layout":{"type":"flex","orientation":"horizontal","justifyContent":"space-between","flexWrap":"wrap"}}},"textColor":"contrast-2","fontSize":"xx-small","fontFamily":"accent","layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
<div class="wp-block-group has-contrast-2-color has-text-color has-link-color has-accent-font-family has-xx-small-font-size">
	<!-- wp:group {"style":{"spacing":{"blockGap":"0.3em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"fukasawa-blocks/copyright"}},"name":"<?php echo esc_attr_x( 'Copyright', 'Block name in the editor', 'fukasawa-blocks' ); ?>"},"style":{"layout":{"selfStretch":"fixedNoShrink"}}} -->
		<p><?php echo esc_html( fukasawa_blocks_get_copyright() ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:site-title {"level":0,"isLink":false,"style":{"border":{"width":"0"},"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}},"typography":{"fontFamily":"inherit","fontSize":"inherit","fontWeight":"inherit","letterSpacing":"inherit","lineHeight":"inherit","textTransform":"none"}},"textColor":"contrast-2"} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph -->
	<p><?php /* translators: %s: Link to the theme author's website. */ printf( esc_html__( 'Theme by %s', 'fukasawa-blocks' ), '<a href="https://andersnoren.se">Anders Norén</a>' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
