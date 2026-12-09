(function (wp) {
	const { registerBlockType } = wp.blocks;
	const { useBlockProps, InspectorControls } = wp.blockEditor;
	const { PanelBody, TextControl, TextareaControl } = wp.components;
	const { createElement: el, Fragment } = wp.element;

	registerBlockType('solarpro/cta-banner', {
		edit: function Edit({ attributes, setAttributes }) {
			const blockProps = useBlockProps({ className: 'solarpro-cta-banner' });

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'CTA content', initialOpen: true },
						el(TextControl, {
							label: 'Heading',
							value: attributes.heading,
							onChange: (value) => setAttributes({ heading: value }),
						}),
						el(TextareaControl, {
							label: 'Text',
							value: attributes.text,
							onChange: (value) => setAttributes({ text: value }),
						}),
						el(TextControl, {
							label: 'Button label',
							value: attributes.buttonLabel,
							onChange: (value) => setAttributes({ buttonLabel: value }),
						}),
						el(TextControl, {
							label: 'Button URL',
							value: attributes.buttonUrl,
							onChange: (value) => setAttributes({ buttonUrl: value }),
						})
					)
				),
				el(
					'section',
					blockProps,
					el('div', { className: 'solarpro-cta-banner__inner' },
						el('h2', { className: 'solarpro-cta-banner__heading' }, attributes.heading),
						el('p', { className: 'solarpro-cta-banner__text' }, attributes.text),
						el('p', { className: 'solarpro-cta-banner__actions' },
							el('span', { className: 'solarpro-cta-banner__button wp-element-button' }, attributes.buttonLabel)
						)
					)
				)
			);
		},
		save: () => null,
	});
})(window.wp);
