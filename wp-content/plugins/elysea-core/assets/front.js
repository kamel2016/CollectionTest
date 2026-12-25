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
		const { soin: service, date } = form.elements;
		const slots = form.querySelector('[data-slots]');
		const moment = form.querySelector('[data-moment]');
		const amount = form.querySelector('[data-amount]');
		const toggle = (box, on) => { if (box) { box.hidden = !on; if ('disabled' in box) box.disabled = !on; } };

		// Heures libres : rechargées à chaque changement de soin ou de jour. La dernière demande l'emporte.
		let last = 0;
		const loadSlots = async () => {
			if (!slots || slots.disabled) return;
			const list = slots.querySelector('[data-slots-list]');
			const [id, option = 0] = service.value.split(':');
			const chosen = form.querySelector('[name=heure]:checked')?.value;
			const request = ++last;
			if (!id || !date.value) return;
			slots.setAttribute('aria-busy', 'true');
			try {
				const url = new URL(slots.dataset.slots);
				Object.entries({ soin: id, formule: option, date: date.value }).forEach(([key, value]) => url.searchParams.set(key, value));
				const response = await fetch(url);
				if (!response.ok) throw new Error(response.status);
				const { html } = await response.json();
				if (request !== last) return;
				list.innerHTML = html;
				const same = list.querySelector(`[value="${chosen}"]`);
				if (same) same.checked = true;
				document.getElementById('e-heure').textContent = '';
			} catch {
				if (request === last) list.textContent = config.full;
			}
			if (request === last) slots.removeAttribute('aria-busy');
		};
		const update = () => {
			const medical = service.selectedOptions[0]?.hasAttribute('data-medical') || false;
			if (form.dataset.form === 'rdv') {
				form.querySelector('[data-free-text]').hidden = medical;
				form.querySelector('[data-medical-text]').hidden = !medical;
				toggle(slots, !medical);
				toggle(moment, medical || !slots);
			}
			if (amount) amount.hidden = service.value !== 'montant';
		};
		if (service) {
			update();
			service.addEventListener('change', () => { update(); loadSlots(); });
			date?.addEventListener('change', loadSlots);
			if (!form.querySelector('.form__alert')) loadSlots();
		}
		slots?.addEventListener('click', (event) => {
			const day = event.target.closest('[data-day]')?.dataset.day;
			if (day) { date.value = day; date.dispatchEvent(new Event('change', { bubbles: true })); date.focus(); }
		});

		const showError = (field, message) => {
			const target = document.getElementById(`e-${field.name}`);
			if (target) target.textContent = message;
			if (message) field.setAttribute('aria-invalid', 'true');
			else field.removeAttribute('aria-invalid');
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
		// Champs relus à chaque fois : les heures proposées changent. Un champ masqué n'est pas contrôlé.
		const active = (field) => field.name && !['hidden', 'submit'].includes(field.type) && field.tagName !== 'FIELDSET' && field.name !== 'site_web' && !field.matches(':disabled') && !field.closest('[hidden]');
		form.addEventListener('change', ({ target }) => { if (active(target)) check(target); });
		form.addEventListener('submit', (event) => {
			const invalid = [...form.elements].filter((field) => active(field) && !check(field));
			const empty = slots && !slots.disabled && !form.querySelector('[name=heure]');
			if (empty) document.getElementById('e-heure').textContent = config.hour;
			if (invalid.length || empty) { event.preventDefault(); (invalid[0] || date).focus(); return; }
			form.querySelector('[type=submit]:not([name])').disabled = true;
		});
		form.querySelector('.form__alert')?.focus();
	});
	document.getElementById('resultat')?.focus();
	window.addEventListener('pageshow', () => document.querySelectorAll('form [type=submit]:disabled').forEach((button) => { button.disabled = false; }));
})();
