/**
 * Load more: adds the next page's posts below the ones on screen.
 *
 * Runs on Query blocks whose Pagination has the Load more style. The Next Page link becomes a
 * button that fetches the next page and appends its posts. Without JavaScript, it stays a link.
 *
 * Browsers usually keep the page in memory, so the posts are still there when you go back to it.
 * When they don't, the script loads the same posts again and scrolls to where you were. It keeps
 * the number of loaded pages and the position in the page's history entry (history.state).
 *
 * For developers: `load-more:loaded` fires on the Post Template (and bubbles) after posts are
 * added, with the new list items in `event.detail.items`.
 */
( function () {
	const text = window.fukasawaBlocksLoadMore;
	const pages = {}; // The number of loaded pages, by query.
	let batch = 0;

	/**
	 * Get what was saved, when going back, going forward or reloading. A regular visit starts over:
	 * a link to the page you're already on can keep the history entry.
	 */
	function getSaved() {
		const saved = history.state && history.state.fukasawaBlocksLoadMore;
		if ( ! saved ) {
			return null;
		}
		const navigation = performance.getEntriesByType( 'navigation' )[ 0 ];
		if ( navigation && navigation.type !== 'navigate' ) {
			return saved;
		}
		const state = Object.assign( {}, history.state );
		delete state.fukasawaBlocksLoadMore;
		history.replaceState( state, '' );
		return null;
	}

	/**
	 * Save the number of loaded pages, and the first post on screen. A post is a better reference
	 * than the scroll position, as the page can have another height when you come back.
	 */
	function save() {
		if ( ! Object.keys( pages ).length ) {
			return;
		}
		const post = Array.from( document.querySelectorAll( '[data-load-more] .wp-block-post-template > *' ) ).find( function ( item ) {
			return item.getBoundingClientRect().bottom > 0;
		} );
		const state = {
			pages: pages,
			post: post && getPostClass( post ),
			top: post && post.getBoundingClientRect().top,
		};
		history.replaceState( Object.assign( {}, history.state, { fukasawaBlocksLoadMore: state } ), '' );
	}

	function getPostClass( item ) {
		return Array.from( item.classList ).find( function ( name ) {
			return /^post-\d+$/.test( name );
		} );
	}

	// The masonry fallback needs two frames to place new posts.
	function afterLayout( callback ) {
		requestAnimationFrame( function () {
			requestAnimationFrame( callback );
		} );
	}

	/**
	 * Bring over stylesheets that this page doesn't have. WordPress and the theme only load the CSS for the
	 * blocks on the page, and the new posts can have others. They keep their place among the other stylesheets.
	 */
	function addStylesheets( page ) {
		const loading = [];
		let previous = null;

		page.querySelectorAll( 'style[id], link[rel="stylesheet"][id]' ).forEach( function ( source ) {
			// The same stylesheet can be a link on one page and inline on another.
			const name = source.id.replace( /(-inline)?-css$/, '' );
			const existing = document.getElementById( name + '-inline-css' ) || document.getElementById( name + '-css' );
			if ( existing ) {
				previous = existing;
				return;
			}
			const style = document.importNode( source, true );
			if ( style.href ) {
				loading.push( new Promise( function ( resolve ) {
					style.addEventListener( 'load', resolve );
					style.addEventListener( 'error', resolve );
				} ) );
			}
			if ( previous ) {
				previous.after( style );
			} else {
				document.head.prepend( style );
			}
			previous = style;
		} );

		return Promise.all( loading );
	}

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
				// The plus stays, and spins (see query-pagination.css).
				const plus = button.querySelector( '.wp-block-query-pagination-next-arrow' );
				button.textContent = text.loading;
				if ( plus ) {
					button.append( plus );
				}
			} else {
				button.innerHTML = label;
			}
		}

		async function load( viaKeyboard, isRestoring ) {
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
				const id = getPostClass( item );
				return ! id || ! grid.querySelector( ':scope > .' + id );
			} );
			await addStylesheets( page );
			addStyles( page, items );

			// For the animation, in query-pagination.css.
			if ( ! isRestoring ) {
				items.forEach( function ( item, index ) {
					item.classList.add( 'fukasawa-blocks-new-post' );
					item.style.setProperty( '--fukasawa-blocks-new-post-index', index );
				} );
			}
			grid.append( ...items );
			pages[ query.dataset.loadMore ] = ( pages[ query.dataset.loadMore ] || 0 ) + 1;

			const nextLink = nextQuery.querySelector( 'a.wp-block-query-pagination-next' );
			nextUrl = nextLink ? new URL( nextLink.getAttribute( 'href' ), response.url ).href : '';

			if ( ! isRestoring ) {
				status.textContent = text.loaded.replace( '%d', items.length ) + ( nextUrl ? '' : ' ' + text.end );
			}

			afterLayout( function () {
				// Keyboard users continue from the first new post. After a click or a tap, the focus stays put.
				const target = viaKeyboard && items.length && items[ 0 ].querySelector( 'a[href], button' );
				if ( target ) {
					target.focus();
				}
				if ( ! nextUrl ) {
					button.remove();
					if ( ! nav.querySelector( 'a.wp-block-query-pagination-previous' ) ) {
						nav.remove();
					}
				}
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
			// Clicks from the keyboard, and from most screen readers, have no click count.
			load( event.detail === 0 )
				.catch( function () {
					// Show the error to everyone, and leave the button for another try.
					status.className = 'fukasawa-blocks-load-more-error';
					status.textContent = text.error;
				} )
				.finally( function () {
					setLoading( false );
				} );
		} );

		return async function restore( count ) {
			setLoading( true );
			try {
				while ( count-- > 0 && nextUrl ) {
					await load( false, true );
				}
			} catch ( error ) {
				// The button is still there, for the posts that are missing.
			}
			setLoading( false );
		};
	}

	const saved = getSaved();
	const restored = [];

	document.querySelectorAll( '[data-load-more]' ).forEach( function ( query ) {
		const restore = setup( query );
		const count = saved && saved.pages[ query.dataset.loadMore ];
		if ( restore && count ) {
			restored.push( restore( count ) );
		}
	} );

	if ( restored.length ) {
		// Otherwise, the browser can scroll to a position of its own afterwards.
		history.scrollRestoration = 'manual';

		// Leave the page where it is if the visitor has already moved on.
		const events = [ 'wheel', 'touchstart', 'pointerdown', 'keydown' ];
		let hasMoved = false;
		const onMove = function () {
			hasMoved = true;
		};
		events.forEach( function ( name ) {
			window.addEventListener( name, onMove, { passive: true } );
		} );

		Promise.all( restored ).then( function () {
			afterLayout( function () {
				events.forEach( function ( name ) {
					window.removeEventListener( name, onMove );
				} );
				const post = saved.post && document.querySelector( '[data-load-more] .wp-block-post-template > .' + CSS.escape( saved.post ) );
				if ( post && ! hasMoved ) {
					window.scrollBy( { top: post.getBoundingClientRect().top - saved.top, behavior: 'instant' } );
				}
				afterLayout( function () {
					history.scrollRestoration = 'auto';
				} );
			} );
		} );
	}

	// When leaving the page, and when switching tabs or apps, as phones can drop the page meanwhile.
	window.addEventListener( 'pagehide', save );
	document.addEventListener( 'visibilitychange', function () {
		if ( document.visibilityState === 'hidden' ) {
			save();
		}
	} );
} )();
