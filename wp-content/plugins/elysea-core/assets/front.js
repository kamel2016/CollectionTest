(() => {
	const config = window.elysea || {};
	const KEY = 'elysea-consent';
	const dialog = document.getElementById('consent');
	const read = () => { try { return JSON.parse(localStorage.getItem(KEY)); } catch { return null; } };
	// Un choix vaut six mois, puis la question est reposée.
	const saved = read();
	const choice = saved && Date.now() - saved.date < 15552e6 ? saved.value : null;

	const load = (src) => document.head.append(Object.assign(document.createElement('script'), { src, async: true }));
	const startTrackers = () => {
		if (config.ga4) {
			window.dataLayer = window.dataLayer || [];
			window.gtag = function () { window.dataLayer.push(arguments); };
			window.gtag('js', new Date());
			window.gtag('config', config.ga4);
			load(`https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(config.ga4)}`);
		}
		if (config.matomo) {
			window._paq = window._paq || [];
			window._paq.push(['trackPageView'], ['enableLinkTracking'], ['setTrackerUrl', `${config.matomo}matomo.php`], ['setSiteId', config.site]);
			load(`${config.matomo}matomo.js`);
		}
	};
	const track = (name) => {
		window.gtag?.('event', name);
		window._paq?.push(['trackEvent', 'conversion', name]);
		document.dispatchEvent(new CustomEvent('elysea:track', { detail: name }));
	};

	if (config.trackers && choice === 'yes') startTrackers();
	if (config.trackers && !choice) dialog?.show();

	document.addEventListener('click', (event) => {
		const consent = event.target.closest('[data-consent]')?.dataset.consent;
		if (consent) {
			dialog.close();
			if (consent !== 'close') {
				localStorage.setItem(KEY, JSON.stringify({ value: consent, date: Date.now() }));
				// Retirer son accord arrête la mesure dès maintenant : la page est rechargée sans traceur.
				if (consent === 'yes' && !window.gtag && !window._paq) startTrackers();
				if (consent === 'no' && (window.gtag || window._paq)) location.reload();
			}
			return;
		}
		if (event.target.closest('[data-consent-open]')) {
			if (dialog.open) dialog.close();
			dialog.showModal();
			return;
		}
		const tracked = event.target.closest('[data-track]');
		if (tracked) track(tracked.dataset.track);
		const map = event.target.closest('[data-map]');
		if (map && event.target.closest('button')) {
			map.replaceChildren(Object.assign(document.createElement('iframe'), { src: map.dataset.map, title: map.dataset.title, loading: 'lazy', referrerPolicy: 'no-referrer-when-downgrade' }));
		}
	});
	const viewed = document.querySelector('[data-track-view]');
	if (viewed) track(viewed.dataset.trackView);

	document.querySelectorAll('[data-form]').forEach((form) => {
		const service = form.elements.soin;
		const update = () => {
			const medical = service.selectedOptions[0]?.hasAttribute('data-medical') || false;
			form.querySelector('[data-free-text]').hidden = medical;
			form.querySelector('[data-medical-text]').hidden = !medical;
		};
		if (service) { service.addEventListener('change', update); update(); }

		const showError = (field, message) => {
			const target = document.getElementById(`e-${field.name}`);
			if (target) target.textContent = message;
			field.toggleAttribute('aria-invalid', Boolean(message));
			if (message) field.setAttribute('aria-invalid', 'true');
			field.closest('.field')?.classList.toggle('field--error', Boolean(message));
		};
		const check = (field) => {
			if (field.name === 'date') {
				const day = field.value ? new Date(`${field.value}T12:00`).getDay() || 7 : 0;
				field.setCustomValidity(field.dataset.closed.split(',').includes(String(day)) ? config.closed : '');
			}
			showError(field, field.validationMessage);
			return field.validity.valid;
		};
		const fields = [...form.elements].filter((field) => field.name && field.type !== 'hidden' && field.type !== 'submit' && field.name !== 'site_web');
		fields.forEach((field) => field.addEventListener('change', () => check(field)));
		form.addEventListener('submit', (event) => {
			const invalid = fields.filter((field) => !check(field));
			if (invalid.length) { event.preventDefault(); invalid[0].focus(); return; }
			form.querySelector('[type=submit]').disabled = true;
		});
		form.querySelector('.form__alert')?.focus();
	});
	window.addEventListener('pageshow', () => document.querySelectorAll('form [type=submit]:disabled').forEach((button) => { button.disabled = false; }));
})();
