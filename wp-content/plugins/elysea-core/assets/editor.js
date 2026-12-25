(({ blocks, element, components, blockEditor, serverSideRender }) => {
	const el = element.createElement;
	const labels = { category: 'Catégories (identifiants séparés par des virgules)', featured: 'Soins signature uniquement', limit: 'Nombre maximum (0 : tous)', compact: 'Première question seulement, sous forme de liens', heading: 'Titre', text: 'Texte' };
	window.elyseaBlocks.forEach(({ name, title, attributes }) => {
		blocks.registerBlockType(name, {
			apiVersion: 3, title, attributes, category: 'widgets', icon: 'heart',
			supports: { html: false, align: ['wide', 'full'] },
			edit: (props) => {
				const controls = Object.entries(attributes).filter(([key]) => labels[key]).map(([key, { type }]) => {
					const common = { key, label: labels[key], __nextHasNoMarginBottom: true };
					if (type === 'boolean') {
						return el(components.ToggleControl, { ...common, checked: props.attributes[key], onChange: (value) => props.setAttributes({ [key]: value }) });
					}
					return el(components.TextControl, { ...common, type: type === 'number' ? 'number' : 'text', value: props.attributes[key], onChange: (value) => props.setAttributes({ [key]: type === 'number' ? Number(value) : value }) });
				});
				return el('div', blockEditor.useBlockProps(),
					controls.length ? el(blockEditor.InspectorControls, null, el(components.PanelBody, { title: 'Réglages' }, controls)) : null,
					el(components.Disabled, null, el(serverSideRender, { block: name, attributes: props.attributes, EmptyResponsePlaceholder: () => el(components.Placeholder, { label: title }, 'Rien à afficher pour le moment : ce bloc apparaîtra dès que le contenu correspondant sera publié.') })));
			},
			save: () => null,
		});
	});
})(window.wp);
