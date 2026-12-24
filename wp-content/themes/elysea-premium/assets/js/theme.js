(() => {
	const toggle = document.querySelector('.menu-toggle');
	const panel = document.getElementById('menu');
	const wide = window.matchMedia('(min-width: 1100px)');

	const setMenu = (open) => {
		toggle.setAttribute('aria-expanded', String(open));
		document.body.classList.toggle('menu-open', open);
		document.querySelectorAll('main, footer, .mobile-bar').forEach((node) => { node.inert = open; });
	};
	toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
	wide.addEventListener('change', () => setMenu(false));

	// Sous-menus : un bouton dédié, le lien parent restant une vraie page.
	const parents = [...panel.querySelectorAll('.menu > .menu-item-has-children')];
	const closeAll = (except) => parents.forEach((item) => {
		if (item !== except) item.querySelector('.submenu-toggle').setAttribute('aria-expanded', 'false');
	});
	parents.forEach((item, index) => {
		const link = item.querySelector('a');
		const submenu = item.querySelector('.sub-menu');
		submenu.id = submenu.id || `sous-menu-${index}`;
		const button = Object.assign(document.createElement('button'), { type: 'button', className: 'submenu-toggle' });
		button.setAttribute('aria-expanded', 'false');
		button.setAttribute('aria-controls', submenu.id);
		button.setAttribute('aria-label', link.textContent);
		link.after(button);
		button.addEventListener('click', () => {
			const open = button.getAttribute('aria-expanded') !== 'true';
			closeAll(item);
			button.setAttribute('aria-expanded', String(open));
		});
		item.addEventListener('focusout', (event) => {
			if (wide.matches && !item.contains(event.relatedTarget)) button.setAttribute('aria-expanded', 'false');
		});
	});
	document.addEventListener('click', (event) => { if (!event.target.closest('.menu')) closeAll(); });
	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') return;
		const open = parents.map((item) => item.querySelector('.submenu-toggle')).find((button) => button.getAttribute('aria-expanded') === 'true');
		if (open) { closeAll(); open.focus(); return; }
		if (document.body.classList.contains('menu-open')) { setMenu(false); toggle.focus(); }
	});

	// Galerie : agrandissement dans une boîte de dialogue native.
	document.querySelectorAll('[data-zoom]').forEach((link) => link.addEventListener('click', (event) => {
		event.preventDefault();
		const dialog = Object.assign(document.createElement('dialog'), { className: 'zoom' });
		const image = Object.assign(new Image(), { src: link.href, alt: link.querySelector('img').alt });
		const form = document.createElement('form');
		form.method = 'dialog';
		form.append(Object.assign(document.createElement('button'), { className: 'button', textContent: '×', ariaLabel: 'Fermer' }));
		dialog.append(image, form);
		document.body.append(dialog);
		dialog.addEventListener('close', () => { dialog.remove(); link.focus(); });
		dialog.addEventListener('click', (click) => { if (click.target === dialog) dialog.close(); });
		dialog.showModal();
	}));
})();
