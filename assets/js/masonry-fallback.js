/**
 * Masonry fallback for browsers without Grid Lanes (display: grid-lanes).
 *
 * Keeps the Post Template's own CSS grid and columns. Each post goes into the shortest
 * column, like Grid Lanes does, on a grid of small rows. Heights are measured again
 * whenever a post changes size (images loading, a narrower window), and posts added later
 * (paging without reload, "load more", the editor re-rendering) are picked up. A grid that
 * loses the Masonry style (in the editor) is put back to a plain grid.
 *
 * For developers:
 * - Dispatch `masonry:refresh` to lay out again after a change the script can't see (for
 *   example, a CSS custom property that changes the gap). Dispatch it on a grid or anything
 *   inside one to lay out that grid, or on `document` for all of them:
 *       document.dispatchEvent( new Event( 'masonry:refresh' ) );
 *   It's safe to dispatch in every browser; where Grid Lanes is supported, nothing listens.
 * - Listen for `masonry:layout`, fired on the grid (and bubbling) after each layout, with
 *   `event.detail.columns` and `event.detail.gap` (px). Fired only by this fallback.
 */
( function () {
	if ( window.CSS && CSS.supports( 'display', 'grid-lanes' ) ) {
		return;
	}

	var ROW = 2;
	var selector = '.wp-block-post-template.is-style-masonry.is-layout-grid';
	var pending = new Set();

	/**
	 * Put each card in the shortest column, with gapRows empty rows between cards in a
	 * column and none after the last one.
	 */
	function pack( cards, count, gapRows ) {
		var columns = new Array( count ).fill( 0 );
		cards.forEach( function ( card ) {
			var column = columns.indexOf( Math.min.apply( null, columns ) );
			var start = columns[ column ] ? columns[ column ] + gapRows : 0;
			card.item.style.gridColumn = column + 1;
			card.item.style.gridRow = start + 1 + ' / span ' + card.rows;
			columns[ column ] = start + card.rows;
		} );
	}

	function layout( grid ) {
		if ( ! grid.isConnected || ! grid.matches( selector ) ) {
			return;
		}

		// Keep the grid's height while the cards are measured. Without their placement, they pile up, and
		// Firefox scrolls up at once when the page gets shorter.
		var minHeight = grid.style.minHeight;
		grid.style.minHeight = grid.offsetHeight + 'px';

		// Start from the block's own styles. The row gap is read on every layout, so a spacing
		// change in the editor shows at once.
		grid.style.rowGap = '';
		var rowGap = getComputedStyle( grid ).rowGap;
		grid.style.rowGap = '0px';
		grid.style.gridAutoRows = ROW + 'px';

		// Clear the old placement: a card left in a column that no longer fits would keep that
		// column alive and stop the grid from dropping to fewer columns.
		Array.prototype.forEach.call( grid.children, function ( item ) {
			item.style.gridColumn = '';
			item.style.gridRow = '';
		} );

		var count = getComputedStyle( grid ).gridTemplateColumns.split( ' ' ).length;
		var cards = [];
		Array.prototype.forEach.call( grid.children, function ( item ) {
			var height = item.getBoundingClientRect().height;
			// Skip hidden items, like the editor's copy of the post being edited.
			if ( height ) {
				cards.push( { item: item, rows: Math.ceil( height / ROW ) } );
			}
		} );

		// A percentage row gap counts as 0, as in Safari 26's Grid Lanes: the grid has no set
		// height for it to be a percentage of. (Percentage column gaps work as usual.)
		var gap = /%$/.test( rowGap ) ? 0 : parseFloat( rowGap ) || 0;
		grid.dataset.masonryGap = gap;
		pack( cards, count, Math.round( gap / ROW ) );
		grid.style.minHeight = minHeight;
		grid.dispatchEvent(
			new CustomEvent( 'masonry:layout', {
				bubbles: true,
				detail: { columns: count, gap: gap },
			} )
		);
	}

	function reset( grid ) {
		delete grid.dataset.masonryGap;
		grid.style.gridAutoRows = '';
		grid.style.rowGap = '';
		Array.prototype.forEach.call( grid.children, function ( item ) {
			item.style.gridColumn = '';
			item.style.gridRow = '';
		} );
	}

	function schedule( grid ) {
		if ( ! pending.size ) {
			requestAnimationFrame( function () {
				pending.forEach( layout );
				pending.clear();
			} );
		}
		pending.add( grid );
	}

	var resizeObserver = new ResizeObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			if ( entry.target.parentElement ) {
				schedule( entry.target.parentElement );
			}
		} );
	} );

	function init() {
		document.querySelectorAll( '[data-masonry-gap]' ).forEach( function ( grid ) {
			if ( ! grid.matches( selector ) ) {
				reset( grid );
			}
		} );
		document.querySelectorAll( selector ).forEach( function ( grid ) {
			Array.prototype.forEach.call( grid.children, function ( item ) {
				if ( ! item.dataset.masonryItem ) {
					item.dataset.masonryItem = '1';
					resizeObserver.observe( item );
				}
			} );
			schedule( grid );
		} );
	}

	// Watch the whole document: in the editor canvas, the script can run before <body> exists.
	init();
	// Lay out again when the window changes size, for breakpoint styles (a different gap at
	// some width) that don't resize the cards, for example when the grid has a maximum width.
	window.addEventListener( 'resize', function () {
		document.querySelectorAll( selector ).forEach( schedule );
	} );

	// Developer trigger: see the note at the top.
	document.addEventListener( 'masonry:refresh', function ( event ) {
		var grid = event.target.closest && event.target.closest( selector );
		if ( grid ) {
			schedule( grid );
		} else {
			init();
		}
	}, true ); // Capture, so the event needn't bubble.
	new MutationObserver( init ).observe( document.documentElement, {
		childList: true,
		subtree: true,
		attributes: true,
		attributeFilter: [ 'class' ],
	} );
} )();
