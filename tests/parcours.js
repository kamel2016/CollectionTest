// Parcours au navigateur. S'adapte au mode du site : « ouverture prochaine » ou centre ouvert.
// Usage : SITE_URL=http://localhost:8080 node tests/parcours.js   (site d'essai : de vraies demandes sont créées)
const { chromium } = require('playwright');
const base = process.env.SITE_URL || 'http://localhost:8080';
let total = 0, failed = 0;
const ok = (test, label) => { total++; if (!test) failed++; console.log((test ? 'ok    ' : 'ECHEC ') + label); };
const day = (want, skip = 2) => { const d = new Date(); d.setDate(d.getDate() + skip); while ((d.getDay() === 1) !== (want === 'lundi')) d.setDate(d.getDate() + 1); return d.toLocaleDateString('sv'); };
const send = '.form [type=submit]:not([name])';
const person = async (p, nom) => { await p.fill('#f-nom', nom); await p.fill('#f-courriel', 'client@example.test'); if (await p.$('#f-telephone')) await p.fill('#f-telephone', '+32 470 00 00 00'); await p.check('#f-accord'); };

const common = async (browser) => {
	const p = await (await browser.newContext({ viewport: { width: 1440, height: 900 } })).newPage();
	await p.goto(base + '/'); await p.focus('.submenu-toggle'); await p.keyboard.press('Enter');
	ok(await p.isVisible('.sub-menu >> nth=0'), 'sous-menu au clavier'); await p.keyboard.press('Escape');
	ok(!(await p.isVisible('.sub-menu >> nth=0')), 'Échap ferme le sous-menu');
	await p.click('[data-consent-open]'); ok(await p.isVisible('#consent'), 'panneau cookies'); await p.keyboard.press('Escape');
	await p.click('.envies a >> nth=3'); ok(p.url().includes('envie=detente') && await p.isChecked('[value=detente]'), 'accueil : première réponse reprise dans le guide');
	await p.check('[value=moment]', { force: true }); await p.check('[name=temps][value="60"]', { force: true }); await p.click('.guide .button');
	await p.waitForSelector('#resultat'); ok(/massage/i.test(await p.textContent('.guide__name')), 'guide : un soin conseillé');
	ok(await p.evaluate(() => document.activeElement.id === 'resultat'), 'guide : le conseil reçoit le focus');
	ok(await p.$('meta[name=robots][content*=noindex]') !== null, 'guide : résultat non indexé');
	await p.goto(base + '/'); await p.click('.languages a[hreflang="nl-NL"]'); ok(p.url() === base + '/nl/', 'changement de langue');
	await p.goto(base + '/faq/'); await p.click('summary >> nth=0'); ok(await p.$eval('details', (e) => e.open), 'accordéon FAQ');
	for (const [url, selector, least] of [['/contact/', '.coordonnees address', 1], ['/contact/', '#f-message', 1], ['/tarifs/', '.prices', 6], ['/nos-prestations/', '.soin-card', 6], ['/soins-du-visage/', '.soin-card', 2], ['/epilation/', '.soin-card', 2], ['/spa-et-bien-etre/', '.soin-card', 2], ['/nl/prijzen/', '.prices', 6]]) {
		await p.goto(base + url); ok(await p.locator(selector).count() >= least, `contenu présent : ${url} ${selector}`);
	}
	ok((await p.request.get(base + '/?bon=AAAA-BBBB-CCCC')).status() === 404, 'bon cadeau inventé : introuvable');
};
const mobile = async (browser) => {
	const p = await (await browser.newContext({ viewport: { width: 375, height: 780 }, hasTouch: true, isMobile: true })).newPage();
	await p.goto(base + '/en/'); await p.tap('.menu-toggle'); await p.waitForTimeout(400);
	ok(await p.isVisible('.menu >> text=Prices'), 'menu mobile ouvert'); await p.tap('.submenu-toggle >> nth=0');
	ok(await p.isVisible('.menu >> text=Superficial peel'), 'sous-menu mobile'); await p.keyboard.press('Escape'); await p.keyboard.press('Escape');
	ok(await p.$eval('.menu-toggle', (e) => e.getAttribute('aria-expanded')) === 'false', 'Échap ferme le menu');
	ok(await p.isVisible('.mobile-bar__book'), 'bouton du bas sur mobile');
};
const noScript = async (browser, open) => {
	const p = await (await browser.newContext({ javaScriptEnabled: false, reducedMotion: 'reduce' })).newPage();
	await p.goto(base + '/contact/'); await p.fill('#f-nom', 'Sans JS'); await p.fill('#f-courriel', 'pas-un-mail'); await p.fill('#f-message', 'Bonjour, une question'); await p.check('#f-accord'); await p.click(send);
	ok(/valide/.test(await p.textContent('#e-courriel')), 'sans JavaScript : erreur signalée'); ok(await p.inputValue('#f-nom') === 'Sans JS', 'sans JavaScript : saisie conservée');
	await p.fill('#f-courriel', 'a@example.test'); await p.check('#f-accord'); await p.waitForTimeout(3200); await p.click(send);
	ok(p.url().includes('envoye=contact'), 'sans JavaScript : message envoyé');
	if (!open) return;
	await p.goto(base + '/prestations/massages/'); await p.click('.soin__aside .button'); await p.fill('#f-date', day('', 40)); await p.click('[name=voir]');
	ok(await p.locator('.slots input').count() > 0, 'sans JavaScript : heures affichées');
	await p.check('.slots input >> nth=0', { force: true }); await person(p, 'Sans script'); await p.waitForTimeout(3200); await p.click(send);
	ok(p.url().includes('envoye=rdv'), 'sans JavaScript : rendez-vous demandé');
};
const booking = async (browser) => {
	const p = await (await browser.newContext({ viewport: { width: 1440, height: 900 } })).newPage();
	await p.goto(base + '/prestations/hydrafacial/'); await p.click('.soin__aside .button');
	ok(/Signature/.test(await p.$eval('#f-soin', (e) => e.selectedOptions[0].text)), 'soin présélectionné depuis la fiche');
	await p.click(send); ok(await p.textContent('#e-nom') !== '' && await p.textContent('#e-heure') !== '', 'erreurs signalées près des champs');
	await p.fill('#f-date', day('lundi')); await p.dispatchEvent('#f-date', 'change'); ok(/fermé/.test(await p.textContent('#e-date')), 'lundi refusé');
	await p.fill('#f-date', day('', 20)); await p.dispatchEvent('#f-date', 'change'); await p.waitForSelector('.slots input');
	await p.focus('.slots input'); await p.keyboard.press('ArrowRight'); ok(await p.locator('.slots input:checked').count() === 1, 'heure choisie au clavier');
	const second = await (await browser.newContext()).newPage(); await second.goto(p.url().split('#')[0]);
	await second.fill('#f-date', day('', 20)); await second.dispatchEvent('#f-date', 'change'); await second.waitForSelector('.slots input');
	const hour = await p.$eval('.slots input:checked', (e) => e.value); await second.check(`.slots [value="${hour}"]`, { force: true });
	await person(p, "Test D'Essai"); await person(second, 'Même heure'); await p.waitForTimeout(3200);
	await Promise.all([p, second].map(async (x) => { await x.click(send); await x.waitForSelector('.form-done, .form__alert'); }));
	const done = [p, second].filter((x) => x.url().includes('envoye=rdv')); ok(done.length === 1, 'deux envois simultanés pour la même heure : un seul accepté');
	const late = done[0] === p ? second : p; ok(/plus libre/.test(await late.textContent('#e-heure')) && await late.locator(`.slots [value="${hour}"]`).count() === 0, 'l’autre reçoit une explication et des heures à jour');
	ok(await done[0].$('meta[name=robots][content*=noindex]') !== null, 'page de remerciement non indexée');
	await p.goto(base + '/bons-cadeaux/'); await p.selectOption('#f-soin', 'montant'); ok(await p.isVisible('#f-montant'), 'bon : le montant apparaît');
	await p.fill('#f-montant', '5'); await person(p, 'Anne'); await p.click(send); ok(await p.textContent('#e-montant') !== '', 'bon : montant trop bas refusé');
	await p.fill('#f-montant', '100'); await p.waitForTimeout(3200); await p.click(send); await p.waitForSelector('.form-done'); ok(/encore payé/.test(await p.textContent('.form-done')), 'bon : demande envoyée, paiement non promis');
};
const opening = async (browser) => {
	const p = await (await browser.newContext({ viewport: { width: 1440, height: 900 } })).newPage();
	await p.goto(base + '/'); ok(await p.isVisible('.opening-bar'), 'ouverture : annonce visible'); ok(await p.locator('text=Prendre rendez-vous').count() === 0, 'ouverture : aucun bouton de rendez-vous');
	await p.click('.opening-bar a'); await p.click(send); ok(await p.textContent('#e-courriel') !== '', 'ouverture : adresse demandée');
	await p.fill('#f-courriel', 'curieux@example.test'); await p.check('#f-accord'); await p.waitForTimeout(3200); await p.click(send); await p.waitForSelector('.form-done'); ok(p.url().includes('envoye=ouverture'), 'ouverture : inscription enregistrée');
	const reply = await p.request.get(base + '/wp-json/elysea/v1/creneaux?soin=1&date=2027-03-03'); ok(reply.status() === 404, 'ouverture : aucune heure proposée');
	await p.goto(base + '/bons-cadeaux/'); ok(await p.locator('#f-montant').count() === 0, 'ouverture : pas de demande de bon');
};
(async () => {
	const browser = await chromium.launch(); const p = await browser.newPage(); await p.goto(base + '/'); const open = !(await p.$('.opening-bar')); await p.close();
	console.log(open ? 'Centre ouvert' : 'Ouverture prochaine');
	await Promise.all([common(browser), mobile(browser), noScript(browser, open), open ? booking(browser) : opening(browser)]);
	console.log(`${total - failed}/${total}`); await browser.close(); process.exitCode = failed ? 1 : 0;
})().catch((error) => { console.error(error); process.exit(1); });
