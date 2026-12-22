( function ( blocks, element, blockEditor, components, i18n ) {
	const el = element.createElement;
	const __ = i18n.__;
	const { InspectorControls, RichText, useBlockProps } = blockEditor;
	const { PanelBody, TextControl, ToggleControl } = components;

	const DAYS = [
		__( 'Monday', 'opening-hours-block' ),
		__( 'Tuesday', 'opening-hours-block' ),
		__( 'Wednesday', 'opening-hours-block' ),
		__( 'Thursday', 'opening-hours-block' ),
		__( 'Friday', 'opening-hours-block' ),
		__( 'Saturday', 'opening-hours-block' ),
		__( 'Sunday', 'opening-hours-block' ),
	];

	function Edit( { attributes, setAttributes } ) {
		const { heading, hours, showStatus } = attributes;

		// Make a new array each time. Changing the old one would not trigger an update.
		function updateDay( index, changes ) {
			setAttributes( {
				hours: hours.map( ( day, i ) =>
					i === index ? { ...day, ...changes } : day
				),
			} );
		}

		const settings = el(
			InspectorControls,
			null,
			el(
				PanelBody,
				{ title: __( 'Display', 'opening-hours-block' ) },
				el( ToggleControl, {
					__nextHasNoMarginBottom: true,
					label: __( 'Show open or closed now', 'opening-hours-block' ),
					checked: showStatus,
					onChange: ( value ) => setAttributes( { showStatus: value } ),
				} )
			),
			DAYS.map( ( name, i ) =>
				el(
					PanelBody,
					{ key: name, title: name, initialOpen: false },
					el( ToggleControl, {
						__nextHasNoMarginBottom: true,
						label: __( 'Closed all day', 'opening-hours-block' ),
						checked: hours[ i ].closed,
						onChange: ( value ) => updateDay( i, { closed: value } ),
					} ),
					! hours[ i ].closed &&
						[ 'opens', 'closes' ].map( ( field ) =>
							el( TextControl, {
								key: field,
								__nextHasNoMarginBottom: true,
								__next40pxDefaultSize: true,
								type: 'time',
								label:
									field === 'opens'
										? __( 'Opens', 'opening-hours-block' )
										: __( 'Closes', 'opening-hours-block' ),
								value: hours[ i ][ field ],
								onChange: ( value ) =>
									updateDay( i, { [ field ]: value } ),
							} )
						)
				)
			)
		);

		return el(
			element.Fragment,
			null,
			settings,
			el(
				'div',
				useBlockProps(),
				el( RichText, {
					tagName: 'h3',
					className: 'ohb-heading',
					value: heading,
					allowedFormats: [],
					onChange: ( value ) => setAttributes( { heading: value } ),
					placeholder: __( 'Add a heading', 'opening-hours-block' ),
				} ),
				showStatus &&
					el(
						'p',
						{ className: 'ohb-status' },
						__( 'Visitors will see "Open now" or "Closed now" here.', 'opening-hours-block' )
					),
				el(
					'dl',
					{ className: 'ohb-list' },
					DAYS.map( ( name, i ) =>
						el(
							'div',
							{ className: 'ohb-row', key: name },
							el( 'dt', null, name ),
							el(
								'dd',
								null,
								hours[ i ].closed || ! hours[ i ].opens || ! hours[ i ].closes || hours[ i ].opens === hours[ i ].closes
									? __( 'Closed', 'opening-hours-block' )
									: hours[ i ].opens + ' – ' + hours[ i ].closes
							)
						)
					)
				)
			)
		);
	}

	// PHP renders the front end (render.php), so there is no HTML to save.
	blocks.registerBlockType( 'opening-hours-block/opening-hours', {
		edit: Edit,
		save: () => null,
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
