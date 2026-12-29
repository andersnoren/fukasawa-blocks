/**
 * Scrollable sidebar: moves the sidebar along at the end of the page, so its last part is always shown.
 *
 * The sidebar sticks to the top of the window. When it's taller than the window, it scrolls on its own (see style.css).
 * Close to the end of the page, the sidebar follows the page, and they reach their ends at the same time. On the way back
 * up, it returns to where the visitor left it.
 *
 * The page is always at least as tall as the whole sidebar. Otherwise, the sidebar would rush by on short pages.
 */
( function () {
	const sidebar = document.querySelector( '.fukasawa-blocks-scrollable-sidebar' );
	if ( ! sidebar ) {
		return;
	}

	const page = document.scrollingElement;
	let position = sidebar.scrollTop; // Where the sidebar is. Not rounded, unlike scrollTop in some browsers.
	let chosen = position; // Where the visitor left it.
	let previousY = 0;

	/**
	 * Get how far an element can scroll.
	 */
	function getEnd( element ) {
		return Math.max( 0, element.scrollHeight - element.clientHeight );
	}

	/**
	 * Make the page at least as tall as the sidebar, through the column that the sidebar is in.
	 */
	function setHeight() {
		sidebar.parentElement.style.minHeight = `max(100vh, ${ sidebar.scrollHeight }px)`;
	}

	/**
	 * Move the sidebar when the page scrolls.
	 */
	function follow() {
		const pageEnd = getEnd( page );
		const y = Math.min( Math.max( window.scrollY, 0 ), pageEnd ); // Safari scrolls past the ends.
		const moved = y - previousY;
		const left = pageEnd - y;
		const sidebarEnd = getEnd( sidebar );
		const sidebarLeft = sidebarEnd - position;
		let target = position;

		previousY = y;

		if ( moved > 0 && sidebarLeft > left ) {
			// Side by side with the page. If the visitor has scrolled the sidebar back up, it moves faster to catch up.
			target = sidebarLeft > left + moved ? position + sidebarLeft * moved / ( left + moved ) : sidebarEnd - left;
		} else if ( moved < 0 ) {
			target = Math.min( position, Math.max( chosen, sidebarEnd - left, position + moved ) );
		}

		if ( target !== position ) {
			sidebar.scrollTop = target;
			position = target;
		}
	}

	// Scrolling that doesn't come from follow().
	sidebar.addEventListener( 'scroll', () => {
		if ( Math.abs( sidebar.scrollTop - position ) > 1 ) {
			position = sidebar.scrollTop;
			chosen = position;
		}
	}, { passive: true } );

	window.addEventListener( 'scroll', follow, { passive: true } );

	// The height changes with the width of the window, and when submenus open.
	new ResizeObserver( setHeight ).observe( sidebar.firstElementChild );

	setHeight();
	follow();
}() );
