document.addEventListener('click', (event) => {
	const add = event.target.closest('[data-add]');
	if (add) {
		const rows = document.getElementById(add.dataset.add);
		const template = rows.querySelector('template');
		rows.insertBefore(template.content.cloneNode(true), template);
		template.previousElementSibling.querySelector('input').focus();
		return;
	}
	const remove = event.target.closest('[data-remove]');
	if (remove) {
		remove.closest('.elysea-row').remove();
		return;
	}
	const button = event.target.closest('[data-gallery]');
	if (button) {
		const input = document.getElementById(button.dataset.gallery);
		const frame = window.wp.media({ title: 'Galerie', multiple: 'add', library: { type: 'image' } });
		frame.on('open', () => {
			input.value.split(',').filter(Boolean).forEach((id) => frame.state().get('selection').add(window.wp.media.attachment(id)));
		});
		frame.on('select', () => {
			const images = frame.state().get('selection').toJSON();
			input.value = images.map((image) => image.id).join(',');
			input.nextElementSibling.replaceChildren(...images.map((image) => Object.assign(new Image(), { src: (image.sizes?.thumbnail || image).url, alt: image.alt })));
		});
		frame.open();
	}
});
