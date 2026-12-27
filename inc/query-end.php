<?php
/**
 * The end of all lists of posts: the message when there are no posts, and the Load more button. Included by the query
 * patterns, so changes here apply to all of them. This isn't a pattern of its own, because the pagination doesn't know
 * which query it belongs to when it's in a nested pattern.
 *
 * @package Fukasawa_Blocks
 */

?>
<!-- wp:query-no-results -->
<!-- wp:pattern {"slug":"fukasawa-blocks/hidden-no-results"} /-->
<!-- /wp:query-no-results -->

<!-- wp:query-pagination {"className":"is-style-load-more","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"style":{"typography":{"fontWeight":"600"},"@mobile":{"typography":{"fontSize":"var:preset|font-size|small"}}},"fontSize":"large"} /-->
<!-- /wp:query-pagination -->
