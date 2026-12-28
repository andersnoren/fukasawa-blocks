/**
 * Load more: adds the next page's posts below the ones on screen.
 *
 * Runs on Query blocks whose Pagination has the Load more style. The Next Page link becomes a
 * button that fetches the next page and appends its posts. Without JavaScript, it stays a link.
 *
 * For developers: `load-more:loaded` fires on the Post Template (and bubbles) after posts are
 * added, with the new list items in `event.detail.items`.
 */
( function () {
	const text = window.fukasawaBlocksLoadMore;
	let batch = 0;

	/**
	 * Bring over the CSS that WordPress prints for single blocks on the fetched page, like block styles
	 * and link colors. It numbers those classes from 1 on every page, so the same class can belong to
	 * different blocks on the two pages. The ones in the new posts get a name of their own.
	 */
	function addStyles( page, items ) {
		if ( ! CSSStyleSheet.prototype.replaceSync ) {
			return;
		}

		batch++;
		const names = new Map();

		items.forEach( function ( item ) {
			[ item, ...item.querySelectorAll( '[class]' ) ].forEach( function ( element ) {
				Array.from( element.classList ).forEach( function ( name ) {
					if ( /^(is-style-.+--|wp-elements-|wp-container-.+-)[\da-f]+$/.test( name ) ) {
						names.set( name, name + '-more-' + batch );
						element.classList.replace( name, names.get( name ) );
					}
				} );
			} );
		} );

		if ( ! names.size ) {
			return;
		}

		const selector = /\.((?:is-style-|wp-elements-|wp-container-)[\w-]+)/g;

		page.querySelectorAll( 'style' ).forEach( function ( source ) {
			if ( ! /is-style-.+--|wp-elements-|wp-container-/.test( source.textContent ) ) {
				return;
			}

			const sheet = new CSSStyleSheet();
			sheet.replaceSync( source.textContent );

			const css = Array.from( sheet.cssRules, function ( rule ) {
				let isUsed = false;
				const renamed = rule.cssText.replace( selector, function ( match, name ) {
					isUsed = isUsed || names.has( name );
					return names.has( name ) ? '.' + names.get( name ) : match;
				} );
				return isUsed ? renamed : '';
			} ).join( '' );

			if ( css ) {
				// Next to the same styles on this page, so the order of the CSS stays the same.
				const style = document.createElement( 'style' );
				const existing = source.id && document.getElementById( source.id );
				style.textContent = css;
				if ( existing ) {
					existing.after( style );
				} else {
					document.head.append( style );
				}
			}
		} );
	}

	function setup( query ) {
		const grid = query.querySelector( '.wp-block-post-template' );
		const nav = query.querySelector( '.wp-block-query-pagination.is-style-load-more' );
		const link = nav && nav.querySelector( 'a.wp-block-query-pagination-next' );
		if ( ! grid || ! link ) {
			return;
		}

		let nextUrl = link.href;
		let loading = false;

		// The button keeps the link's classes, inline styles and label, so block settings apply.
		const button = document.createElement( 'button' );
		Array.from( link.attributes ).forEach( function ( attribute ) {
			if ( attribute.name !== 'href' ) {
				button.setAttribute( attribute.name, attribute.value );
			}
		} );
		button.type = 'button';
		button.classList.add( 'wp-element-button' );
		button.innerHTML = link.innerHTML;
		const label = button.innerHTML;
		link.replaceWith( button );

		// In place before it's needed: screen readers can miss a live region added with its text.
		const status = document.createElement( 'p' );
		status.className = 'screen-reader-text';
		status.setAttribute( 'role', 'status' );
		nav.after( status );

		function setLoading( isLoading ) {
			loading = isLoading;
			// Not the disabled attribute, which would drop keyboard focus.
			button.setAttribute( 'aria-disabled', isLoading );
			if ( isLoading ) {
				button.textContent = text.loading;
			} else {
				button.innerHTML = label;
			}
		}

		async function load( viaPointer ) {
			const response = await fetch( nextUrl );
			if ( ! response.ok ) {
				throw new Error( response.status );
			}
			const page = new DOMParser().parseFromString( await response.text(), 'text/html' );
			const nextQuery = page.querySelector( '[data-load-more="' + CSS.escape( query.dataset.loadMore ) + '"]' );
			const nextGrid = nextQuery && nextQuery.querySelector( '.wp-block-post-template' );
			if ( ! nextGrid ) {
				throw new Error( 'No posts found in the response.' );
			}

			// Skip posts already on screen: a post published since the page loaded moves the
			// others along, so the last ones show up again on the next page.
			const items = Array.from( nextGrid.children ).filter( function ( item ) {
				const id = Array.from( item.classList ).find( function ( name ) {
					return /^post-\d+$/.test( name );
				} );
				return ! id || ! grid.querySelector( ':scope > .' + id );
			} );
			addStyles( page, items );

			// For the animation, in style.css.
			items.forEach( function ( item, index ) {
				item.classList.add( 'fukasawa-blocks-new-post' );
				item.style.setProperty( '--fukasawa-blocks-new-post-index', index );
			} );
			grid.append( ...items );

			const nextLink = nextQuery.querySelector( 'a.wp-block-query-pagination-next' );
			nextUrl = nextLink ? new URL( nextLink.getAttribute( 'href' ), response.url ).href : '';

			status.textContent = text.loaded.replace( '%d', items.length ) + ( nextUrl ? '' : ' ' + text.end );

			// Wait for the masonry fallback to place the posts, then move on to the first new one.
			requestAnimationFrame( function () {
				requestAnimationFrame( function () {
					const target = items.length && items[ 0 ].querySelector( 'a[href], button' );
					if ( target ) {
						// A keyboard user follows the focus. For a mouse click, the page stays put.
						target.focus( { preventScroll: viaPointer } );
					}
					if ( ! nextUrl ) {
						button.remove();
						if ( ! nav.querySelector( 'a.wp-block-query-pagination-previous' ) ) {
							nav.remove();
						}
					}
				} );
			} );

			grid.dispatchEvent( new CustomEvent( 'load-more:loaded', { bubbles: true, detail: { items: items } } ) );
		}

		button.addEventListener( 'click', function ( event ) {
			if ( loading || ! nextUrl ) {
				return;
			}
			status.textContent = '';
			status.className = 'screen-reader-text';
			setLoading( true );
			load( event.detail > 0 )
				.catch( function () {
					// Show the error to everyone, and leave the button for another try.
					status.className = 'fukasawa-blocks-load-more-error';
					status.textContent = text.error;
				} )
				.finally( function () {
					setLoading( false );
				} );
		} );
	}

	document.querySelectorAll( '[data-load-more]' ).forEach( setup );
} )();
