/**
 * Show the values of the theme's block bindings sources in the editor.
 */
( function () {
	if ( ! window.wp || ! wp.blocks || ! wp.blocks.registerBlockBindingsSource ) {
		return;
	}

	var sources = window.fukasawaBlocksBindings || {};

	Object.keys( sources ).forEach( function ( name ) {
		wp.blocks.registerBlockBindingsSource( {
			name: name,
			getValues: function ( args ) {
				var values = {};
				Object.keys( args.bindings ).forEach( function ( attribute ) {
					values[ attribute ] = sources[ name ];
				} );
				return values;
			},
		} );
	} );
} )();
