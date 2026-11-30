/* Live preview bindings for the Customizer (postMessage settings). */
( function ( $ ) {
	wp.customize( 'blogname', function ( value ) {
		value.bind( function ( to ) { $( '.site-title a' ).text( to ); } );
	} );
	wp.customize( 'blogdescription', function ( value ) {
		value.bind( function ( to ) { $( '.site-tagline' ).text( to ); } );
	} );
	wp.customize( 'kp_footer_copy', function ( value ) {
		value.bind( function ( to ) {
			if ( to ) { $( '.footer-base .kp-copy' ).html( to ); }
		} );
	} );
}( jQuery ) );
