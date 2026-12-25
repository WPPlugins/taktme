/**
 * Block editor part of "Sign-up list (taktme / freibuchen)".
 * Plain JavaScript on the WordPress globals, so the plugin needs no build step.
 * What visitors see is drawn by PHP (taktme_render_block), the editor shows the same through ServerSideRender.
 */
( function ( blocks, element, blockEditor, components, i18n, ServerSideRender ) {
	var el = element.createElement;
	var __ = i18n.__;
	var useBlockProps = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var ColorPalette = components.ColorPalette;
	var Placeholder = components.Placeholder;
	var BaseControl = components.BaseControl;

	// Quiet colours that carry white text, the same as on taktme.com and freibuchen.de.
	var COLORS = [
		{ name: __( 'Green', 'taktme' ), color: '#16794f' },
		{ name: __( 'Pine', 'taktme' ), color: '#23503d' },
		{ name: __( 'Sage', 'taktme' ), color: '#56705a' },
		{ name: __( 'Teal', 'taktme' ), color: '#2c5d68' },
		{ name: __( 'Night blue', 'taktme' ), color: '#2f405e' },
		{ name: __( 'Plum', 'taktme' ), color: '#6a4058' },
		{ name: __( 'Burgundy', 'taktme' ), color: '#7a3340' },
		{ name: __( 'Terracotta', 'taktme' ), color: '#9c5138' },
		{ name: __( 'Ochre', 'taktme' ), color: '#84672f' },
		{ name: __( 'Graphite', 'taktme' ), color: '#3d4246' },
	];

	var LINK_RE = /^(https?:\/\/)?(www\.)?(freibuchen\.de|taktme\.com)\/[^\s]+$/i;

	function isLink( url ) {
		return LINK_RE.test( ( url || '' ).trim() );
	}

	// Lists, groups and courses have a card; an organiser page has the button only.
	function hasCard( url ) {
		return /\/l\/|-(mit|with|avec|con)-/i.test( url || '' );
	}

	blocks.registerBlockType( 'taktme/signup', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			var blockProps = useBlockProps();
			var valid = isLink( a.url );
			var card = valid && hasCard( a.url ) && a.type !== 'button';

			function urlField( withHelp ) {
				return el( TextControl, {
					label: __( 'Link to your list, group or page', 'taktme' ),
					help: withHelp ? __( 'Copy it from the address bar of your list on taktme.com or freibuchen.de.', 'taktme' ) : undefined,
					type: 'url',
					value: a.url,
					placeholder: 'https://freibuchen.de/…',
					onChange: function ( value ) {
						set( { url: value } );
					},
					__nextHasNoMarginBottom: true,
					__next40pxDefaultSize: true,
				} );
			}

			var settings = [ urlField( true ) ];
			if ( valid ) {
				settings.push(
					el( SelectControl, {
						label: __( 'Type', 'taktme' ),
						value: hasCard( a.url ) ? a.type : 'button',
						disabled: ! hasCard( a.url ),
						help: hasCard( a.url ) ? undefined : __( 'An organiser page has the button only.', 'taktme' ),
						options: [
							{ label: __( 'Card with dates and free spots', 'taktme' ), value: 'card' },
							{ label: __( 'Button only', 'taktme' ), value: 'button' },
						],
						onChange: function ( value ) {
							set( { type: value } );
						},
						__nextHasNoMarginBottom: true,
						__next40pxDefaultSize: true,
					} ),
					el(
						BaseControl,
						{ label: __( 'Colour', 'taktme' ), id: 'taktme-color', __nextHasNoMarginBottom: true },
						el( ColorPalette, {
							colors: COLORS,
							value: a.color,
							clearable: false,
							onChange: function ( value ) {
								set( { color: value || '#16794f' } );
							},
						} )
					)
				);
				if ( card ) {
					settings.push(
						el( TextControl, {
							label: __( 'Image description (for screen readers)', 'taktme' ),
							value: a.alt,
							placeholder: __( 'Dates, free spots and sign-up', 'taktme' ),
							onChange: function ( value ) {
								set( { alt: value } );
							},
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
						} ),
						el( ToggleControl, {
							label: __( 'Hide the line "via taktme.com"', 'taktme' ),
							help: __( 'Works if Plus is switched on in your account. Otherwise the line stays.', 'taktme' ),
							checked: !! a.hideBrand,
							onChange: function ( value ) {
								set( { hideBrand: value } );
							},
							__nextHasNoMarginBottom: true,
						} )
					);
				} else {
					settings.push(
						el( TextControl, {
							label: __( 'Button text', 'taktme' ),
							value: a.label,
							placeholder: __( 'Sign up now', 'taktme' ),
							onChange: function ( value ) {
								set( { label: value } );
							},
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
						} )
					);
				}
			}

			var inspector = el( InspectorControls, null, el( PanelBody, { title: __( 'Settings', 'taktme' ) }, settings ) );

			var body = valid
				? // The preview is not clickable in the editor: a click selects the block instead of leaving the page.
				  el( 'div', { style: { pointerEvents: 'none' } }, el( ServerSideRender, { block: 'taktme/signup', attributes: a } ) )
				: el(
						Placeholder,
						{
							icon: 'yes-alt',
							label: __( 'Sign-up list (taktme / freibuchen)', 'taktme' ),
							instructions: __( 'Paste the link to your list, group or page. Title, dates and free spots then update by themselves.', 'taktme' ),
						},
						urlField( false ),
						el(
							'p',
							null,
							el(
								'a',
								{ href: __( 'https://taktme.com/en/neu', 'taktme' ), target: '_blank', rel: 'noopener noreferrer' },
								__( 'No list yet? Create one for free.', 'taktme' )
							)
						)
				  );

			return el( 'div', blockProps, inspector, body );
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, window.wp.serverSideRender );
