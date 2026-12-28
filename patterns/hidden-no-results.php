<?php
/**
 * Title: No Results
 * Slug: fukasawa-blocks/hidden-no-results
 * Description: The message shown when no posts are found.
 * Inserter: no
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"600px"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Sorry, nothing matched.', 'Message when no posts are found', 'fukasawa-blocks' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
