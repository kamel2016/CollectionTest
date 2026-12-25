<?php
/**
 * Contenu de départ en anglais.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

return array(
	'menu'        => array( 'centre' => 'The centre', 'contact' => 'Contact', 'soins-visage' => 'Face', 'epilation' => 'Hair removal', 'spa-bien-etre' => 'Spa and wellness', 'services' => 'All treatments', 'medecine' => 'Aesthetic medicine', 'guide' => 'Which treatment suits me?', 'bons' => 'Gift vouchers' ),
	'home'        => array(
		'hero'      => array( 'A haven of calm in the heart of the Ardennes', 'Facials, laser hair removal, massage and spa in Bastogne. One address, and all the time you need.', 'See the treatments', 'Book an appointment' ),
		'intro'     => array( 'We start by listening', array( 'Every appointment begins with a conversation: your skin, your routine, what you hope for. We then recommend the right treatment, and we also tell you when it is better to wait.' ), 'Discover the centre' ),
		'signature' => array( 'Our main treatments' ),
		'guide'     => array( 'What would you like?' ),
		'spa'       => array( 'The warmth of wood, then hot water', 'The sauna, a cool shower, a rest and the hot tub. On your own, as a couple, or before a massage.', 'Discover the spa' ),
		'expertise' => array(
			'What you can expect from us',
			array(
				array( 'Clear roles', 'Beauty treatments are carried out by a beautician. Procedures that count as medicine are reserved for a doctor.' ),
				array( 'Honest limits', 'Before any session with a device, we explain how it works, what it cannot do and how many sessions to plan for.' ),
				array( 'Strict hygiene', 'Fresh linen for each person, surfaces disinfected between appointments and single-use equipment whenever the treatment calls for it.' ),
			),
		),
		'medical'   => array( 'Seeing a doctor', 'Some aesthetic procedures are medical acts. They begin with a consultation, during which the doctor assesses your request, informs you and answers your questions.' ),
		'cta'       => array( 'Your place is waiting', 'Tuesday to Sunday, 9 am to 7 pm. Choose a treatment, a day and a time: we confirm the appointment.' ),
	),
	'pages'       => array(
		'accueil'         => array( 'title' => 'Home', 'slug' => 'home', 'seo_title' => 'Beauty centre and spa in Bastogne | L’Écrin des Ardennes', 'seo_desc' => 'Facials, laser hair removal, massage, sauna and hot tub in Bastogne, Belgium. Open Tuesday to Sunday, 9 am to 7 pm.' ),
		'centre'          => array(
			'title' => 'A calm place, our full attention', 'slug' => 'our-centre',
			'excerpt' => 'L’Écrin des Ardennes is a beauty centre and spa in Bastogne. Facials, hair removal, massage, sauna and hot tub, all in one place.',
			'seo_title' => 'Our beauty centre in Bastogne | L’Écrin des Ardennes', 'seo_desc' => 'Meet L’Écrin des Ardennes, a beauty centre and spa in Bastogne: the team, the way we work and our hygiene commitments.',
			'body' => <<<'T'
## Why “écrin”?

An écrin is a jewel box: it protects what matters. We chose the word because it sums up our idea of care: a calm place, full attention and nothing superfluous.

## What happens on a first visit

1. You choose a treatment, a day and a free time.
2. We confirm the appointment by email or phone.
3. When you arrive, we talk about your skin, your routine and your expectations.
4. We suggest a treatment, with its length and price, before we start.

## Who carries out the treatments

Beauty treatments, hair removal and massage are carried out by the centre’s beauty team. Procedures that count as medicine are reserved for a doctor, who always sees you for a consultation first.

{equipe}

## Our hygiene commitments

- Fresh linen for each person.
- Surfaces and devices disinfected between appointments.
- Single-use equipment whenever the treatment calls for it.
- Regular checks of the hot tub water.

## What we do not do

We do not promise guaranteed results, and we do not offer a treatment that is wrong for you. If your request belongs with a doctor, we tell you.
T,
		),
		'services'        => array(
			'title' => 'Our treatments', 'slug' => 'treatments', 'excerpt' => 'Facials, hair removal, massage, sauna and hot tub: choose your treatment, or ask us for advice.',
			'seo_title' => 'Beauty treatments and spa in Bastogne', 'seo_desc' => 'Hydrafacial, peel, laser and wax hair removal, massage, sauna and hot tub: all treatments at L’Écrin des Ardennes in Bastogne.',
			'body' => <<<'T'
{prestations {"align":"wide"}}

## Not sure which treatment to choose?

Tell us what you would like to improve rather than the name of a treatment. Answer [three questions](guide) to get a suggestion, [write to us](contact) or read the [frequently asked questions](faq).
T,
		),
		'soins-visage'    => array(
			'title' => 'Facial treatments', 'slug' => 'facials', 'excerpt' => 'Deep cleansing, hydration, smoother texture: each facial answers a specific need. Here is how to find yours.',
			'seo_title' => 'Facials in Bastogne: Hydrafacial and peel', 'seo_desc' => 'Hydrafacial or superficial peel: compare the facials available in Bastogne and choose according to your skin, time and expectations.',
			'body' => <<<'T'
{prestations {"category":"visage","align":"wide"}}

## Which facial should you choose?

Start with your main need. Hydrafacial suits skin that lacks glow or moisture when you want to get straight back to your day. A superficial peel is better for a dull complexion or uneven texture, sometimes with light flaking over the following days.

| Your need | Treatment to consider | After the session
| Glow and hydration | Hydrafacial | Back to normal at once, slight redness possible
| Visible pores, blackheads | Hydrafacial | Back to normal at once, slight redness possible
| Dull tone, uneven texture | Superficial peel | Tightness or light flaking possible

## What precautions should you take before a facial?

Tell us in person about any skin treatment, pregnancy, allergy or recent sun exposure. Some treatments will need to wait. For any skin condition, your doctor remains the right person to ask.

## Read more

- [How do you choose a facial?](choisir-soin-visage)
- [How do you prepare your skin before a treatment?](preparer-peau)
T,
		),
		'epilation'       => array(
			'title' => 'Hair removal', 'slug' => 'hair-removal', 'excerpt' => 'Laser for lasting reduction, wax for an immediate result: both methods have their place, depending on your skin and your calendar.',
			'seo_title' => 'Hair removal in Bastogne: laser and wax', 'seo_desc' => 'Laser or wax hair removal in Bastogne: differences, number of sessions, prices and advice on choosing the method that suits you.',
			'body' => <<<'T'
{prestations {"category":"epilation","align":"wide"}}

## Laser or wax: what is the difference?

Wax removes the hair with its root: skin is smooth straight away and hair grows back within a few weeks. Laser targets the pigment in the hair to slow regrowth: it takes several sessions and gives lasting reduction, without guaranteeing that hair disappears completely.

| Criterion | Laser | Wax
| Result | Gradual, over several months | Immediate
| Frequency | Sessions 4 to 8 weeks apart, then maintenance | Every 3 to 5 weeks
| Hair type | Dark hair, less effective on fair, red or white hair | All types, from 4 to 5 mm
| Sun | Avoid before and after | Avoid for 24 to 48 hours
| Between sessions | Shaving only | Let it grow

## Read more

- [Laser or wax: how do you choose?](laser-ou-cire)
- [How do you prepare for hair removal?](preparer-epilation)
- [What precautions should you take after hair removal?](apres-epilation)
T,
		),
		'spa-bien-etre'   => array(
			'title' => 'Spa and wellness', 'slug' => 'spa-and-wellness', 'excerpt' => 'Sauna, hot tub and massage in Bastogne, for an hour stolen from the week or half a day for two.',
			'seo_title' => 'Spa in Bastogne: sauna, hot tub and massage', 'seo_desc' => 'Relax in Bastogne: sauna, hot tub and relaxing massage, alone or for two. Options, lengths and tips for your visit.',
			'body' => <<<'T'
{prestations {"category":"spa,massage","align":"wide"}}

## Where to start: sauna, hot tub or massage?

A simple order works well: a shower, short rounds in the sauna, a cool shower, a rest, then the hot tub. Keep the massage for last: your muscles are already warm and there is nothing left to do but rest.

## What to bring

- A swimsuit and sandals.
- A bottle of water, to drink before and after.
- An extra quarter of an hour, so you can change without rushing.

## When is it better not to come?

Ask your doctor before using the sauna or hot tub if you are pregnant, have a heart condition or have poorly controlled blood pressure. Do not come after drinking alcohol or with a fever.

## Read more

- [How do you choose a massage?](choisir-massage)
- [Sauna or hot tub: what is the difference?](sauna-ou-jacuzzi)
- [How do you plan a relaxing day?](journee-detente)
T,
		),
		'tarifs'          => array(
			'title' => 'Prices', 'slug' => 'prices', 'excerpt' => 'All our options, with their length and price.',
			'seo_title' => 'Beauty, hair removal and spa prices in Bastogne', 'seo_desc' => 'Prices for facials, laser and wax hair removal, massage and spa at L’Écrin des Ardennes, Bastogne.',
			'body' => <<<'T'
{tarifs {"align":"wide"}}

## Good to know

The price we give you before the treatment is the price you pay. For laser hair removal, a preliminary assessment gives an estimate of the number of sessions. Medical procedures are not listed here: the doctor tells you the fees during the consultation.
T,
		),
		'reservation'     => array(
			'title' => 'Book an appointment', 'slug' => 'book', 'excerpt' => 'Choose a treatment, a day and a free time. We confirm the appointment by email or phone.',
			'seo_title' => 'Book an appointment in Bastogne | L’Écrin des Ardennes', 'seo_desc' => 'Request an appointment for a treatment, massage or the spa in Bastogne. Open Tuesday to Sunday, 9 am to 7 pm. No deposit.',
			'body' => <<<'T'
{rdv}

## Changing or cancelling an appointment

Let us know as soon as you can, ideally 24 hours ahead, so that someone else can use the slot. No deposit is required.
T,
		),
		'guide'           => array(
			'title' => 'Which treatment suits me?', 'slug' => 'which-treatment', 'excerpt' => 'Three questions to point you in the right direction. Your answers are not stored.',
			'seo_title' => 'Which treatment to choose? Three questions to guide you', 'seo_desc' => 'Hydrafacial, peel, laser, waxing, massage or spa: answer three questions and get a treatment suggestion, without giving any personal data.',
			'body' => <<<'T'
{guide}
T,
		),
		'bons'            => array(
			'title' => 'Gift vouchers', 'slug' => 'gift-vouchers', 'excerpt' => 'Give an amount or a specific treatment. The voucher arrives by email, ready to print or forward.',
			'seo_title' => 'Gift voucher for massage, facial or spa in Bastogne', 'seo_desc' => 'Give a massage, a facial or time at the spa in Bastogne. Request it online; the voucher is emailed to you once it is paid.',
			'body' => <<<'T'
## How it works

1. You choose an amount or a treatment.
2. We write to you to agree on payment. Nothing is charged online.
3. Once payment is received, you get the voucher by email, with a code and an expiry date.

{bon}
T,
		),
		'contact'         => array(
			'title' => 'Contact us', 'slug' => 'contact-us', 'excerpt' => 'A question about a treatment, a gift voucher or a group visit? Write to us.',
			'seo_title' => 'Contact and directions in Bastogne | L’Écrin des Ardennes', 'seo_desc' => 'Contact L’Écrin des Ardennes in Bastogne: form, contact details and opening hours, Tuesday to Sunday.',
			'body' => <<<'T'
{coordonnees {"align":"wide"}}

## Write to us

{contact}
T,
		),
		'faq'             => array(
			'title' => 'Frequently asked questions', 'slug' => 'frequently-asked-questions', 'excerpt' => 'Answers to the questions people ask before a first visit.',
			'seo_title' => 'Frequently asked questions | L’Écrin des Ardennes', 'seo_desc' => 'Appointments, opening hours, preparing for a treatment, spa, medical consultation: answers before your visit to L’Écrin des Ardennes.',
			'body' => <<<'T'
## Appointments

? Do I need an appointment?
Yes. Each treatment is prepared for you, and the spa welcomes a limited number of people. You can send a request online at any time; it becomes firm when we confirm the time.

? When are you open?
Tuesday to Sunday, from 9 am to 7 pm. Monday is our closing day.

? Do I have to pay a deposit?
No, we do not ask for a deposit at the moment. You pay at the centre.

? How do I cancel or move an appointment?
Contact us as soon as you can, ideally 24 hours ahead. You also receive an email reminder the day before.

? Can I give a gift voucher?
Yes, for an amount or for a specific treatment. Send your request from the [Gift vouchers](bons) page: we agree on payment with you, then you receive the voucher by email.

## Beauty treatments

? What is the difference between a Hydrafacial and a peel?
Hydrafacial uses a device that cleanses, lightly exfoliates and hydrates in one session. A superficial peel applies an acid that speeds up the renewal of surface cells. The first is mainly about glow and hydration, the second about texture and even tone.

? How many laser hair removal sessions will I need?
Six to eight sessions per area are common, four to eight weeks apart, followed by occasional maintenance. The exact number depends on the area, the colour of your hair and skin, and hormones.

? What precautions should I take before a facial?
Avoid sun and scrubs in the days before, and tell us about any skin treatment, allergy or pregnancy. Some treatments will need to be adapted or postponed.

? Are treatments suitable for men?
Yes. Facials, hair removal, massage and the spa are for everyone.

## Spa

? What is the difference between a sauna and a hot tub?
A sauna is a wooden cabin with dry heat, usually between 70 and 90 °C, that makes you sweat. A hot tub is a warm bath, around 35 to 38 °C, with jets that massage the body. The first is used in short rounds, the second offers gentler relaxation.

? What should I bring to the spa?
A swimsuit, sandals and water.

## Medical procedures

? Who carries out aesthetic medicine procedures?
Only a doctor, after a consultation. Beauticians never give injections.

? Can I describe my health problems in the form?
No, please do not send any medical information online. We deal with these questions in person, or you can raise them directly with the doctor.
T,
		),
		'journal'         => array( 'title' => 'Journal (English)', 'slug' => 'beauty-journal', 'excerpt' => 'Simple advice on choosing a treatment, preparing for it and making it last.', 'seo_title' => 'Beauty and wellness journal | L’Écrin des Ardennes', 'seo_desc' => 'Advice on choosing a facial, preparing for hair removal or planning a relaxing day in the Ardennes.' ),
		'editorial'       => array(
			'title' => 'Editorial policy', 'slug' => 'editorial-policy', 'excerpt' => 'How we write, check and update the information on this site.',
			'seo_desc' => 'How L’Écrin des Ardennes writes, checks and updates the information published on its website.',
			'body' => <<<'T'
## Our principles

- We describe treatments as we carry them out, including their limits.
- We never announce guaranteed results.
- We only publish genuine reviews, with their author’s consent.
- Illustrative photographs do not necessarily show the centre.

## Medical content

Content about a medical procedure is published only after a qualified professional has approved it. When content has been reviewed, the reviewer’s name appears at the bottom of the page.

## Updates

The date of the last update appears on every treatment page and article. If you spot a mistake, [write to us](contact).

## Information, not medical advice

The texts on this site are general. They do not replace the advice of a doctor or pharmacist.
T,
		),
		'mentions'        => array(
			'title' => 'Legal notice', 'slug' => 'legal-notice', 'seo_desc' => 'Identity of the publisher and host of the L’Écrin des Ardennes website.',
			'body' => <<<'T'
## Publisher

{legal}

## Medical procedures

Medical procedures are carried out under the responsibility of the doctor who performs them. The doctor’s identity and professional title are provided before any consultation.

## Intellectual property

The texts, logo and layout of this site are protected. Reproducing them requires our written consent. Photographs come from licensed image libraries or from the centre.

## Disputes

Belgian law applies. If you disagree with us, contact us first: we will look for a solution. You can also turn to the [Consumer Mediation Service](https://mediationconsommateur.be).
T,
		),
		'confidentialite' => array(
			'title' => 'Privacy policy', 'slug' => 'privacy', 'excerpt' => 'What data we receive, why, and how you stay in control of it.',
			'seo_desc' => 'Data collected by L’Écrin des Ardennes, purposes, retention periods and how to exercise your rights.',
			'body' => <<<'T'
## Who is responsible for your data

The data controller is the publisher of this site, identified in the [legal notice](mentions).

## The data we receive

- **Appointment request:** name, email, phone, treatment, preferred day and time, optional details.
- **Gift voucher:** name, email, phone if you provide it, first name of the person receiving it, your message.
- **Opening announcement:** email only.
- **Contact form:** name, email, phone if you provide it, message.

Please do not send any health information through these forms.

## Why we use it

We use it only to answer your request and arrange your appointment. This rests on the steps you ask us to take before a contract (Article 6(1)(b) GDPR). The opening announcement relies on your consent, which you can withdraw at any time by writing to us. The “Which treatment suits me?” questionnaire keeps no answers. We send no advertising and sell no data.

## How long we keep it

Requests are deleted automatically twelve months after we receive them. A gift voucher is kept until it expires, and the announcement list until the centre opens; after that the same rule applies.

## Who can see it

The people at the centre who handle appointments, and our hosting provider for technical purposes.

## Your rights

You can ask to see, correct, erase or receive your data, restrict its use or object to it. [Write to us](contact): we reply within one month. You can also complain to the [Belgian Data Protection Authority](https://www.dataprotectionauthority.be).
T,
		),
		'cookies'         => array(
			'title' => 'Cookie policy', 'slug' => 'cookie-policy', 'seo_desc' => 'Cookies used by the L’Écrin des Ardennes website and how to set your preferences.',
			'body' => <<<'T'
## Necessary cookies

They make the site work and do not require your consent.

| Name | Purpose | Duration
| pll_language | Remember your language | 1 year
| elysea-consent (local storage) | Remember your cookie choice | 6 months

## Audience measurement

If a measurement tool is enabled, it only starts once you agree. You can change your mind at any time through the “Cookie settings” link at the bottom of the page.

## Map

The map comes from an external service. It only loads if you click “Show the map”.
T,
		),
	),
	'prestations' => array(
		'hydrafacial'   => array(
			'sensation' => 'Cool, with light suction', 'suites' => 'Back to normal at once, slight redness possible', 'seances' => 'One, then every 4 to 6 weeks if you wish',
			'title' => 'Hydrafacial treatment', 'slug' => 'hydrafacial-treatment', 'excerpt' => 'A three-step facial that cleanses, gently exfoliates and hydrates, without interrupting your day.',
			'seo_title' => 'Hydrafacial in Bastogne: steps, length and price', 'seo_desc' => 'Hydrafacial in Bastogne: cleansing, gentle exfoliation and hydration in 45 to 60 minutes. Steps, precautions, prices and booking.',
			'practitioner' => 'Carried out by a beautician', 'tarifs' => array( 'Signature treatment', 'Deluxe treatment, with targeted serum and mask', 'Course of 3 Signature treatments' ),
			'body' => <<<'T'
## What is a Hydrafacial?

Hydrafacial is a facial carried out with a device that combines a flow of serums with light suction. In one session it lifts dead cells, clears congested pores and delivers hydrating ingredients. It involves no needles and no injections.

## What to expect from it

- A fresher complexion and suppler skin.
- Clearer pores, especially on the nose and chin.
- A feeling of hydration as soon as the treatment ends.

The effect varies from person to person and fades over time, which is why many people repeat the treatment every four to six weeks.

## What happens during the session?

1. We look at your skin and choose the serums.
2. A first step cleanses and exfoliates the surface.
3. Gentle suction draws out impurities.
4. Hydrating and antioxidant serums are applied.
5. Sun protection completes the treatment if you are going straight out.
T,
			'infos' => "Length: 45 minutes for the Signature treatment, 60 minutes for the Deluxe.\nCome without make-up if you can; otherwise we remove it here.\nYou can go back to your day straight afterwards.",
			'precautions' => "Avoid scrubs, retinol and acids for 3 to 5 days before.\nProtect your skin from the sun for at least a week after.\nWait until the next day before wearing make-up, if you can.",
			'contre' => "Infection, wound, cold sore or inflammatory flare-up on the area.\nCurrent or recent isotretinoin treatment.\nRecent sunburn.\nKnown allergy to an ingredient, including shellfish depending on the serum.\nPregnancy: ask your doctor first.",
			'faq' => array(
				array( 'What is the difference between Hydrafacial and a peel?', 'Hydrafacial cleanses and hydrates with a device, with no particular after-effects. A peel applies an acid that speeds up surface renewal and may cause light flaking.' ),
				array( 'Does Hydrafacial hurt?', 'Most people describe a cool feeling and light suction. Tell us if it is uncomfortable: the intensity can be adjusted.' ),
				array( 'How long does the effect last?', 'The fresh look is most noticeable in the days that follow. A session every four to six weeks helps to maintain it.' ),
				array( 'Is it suitable for sensitive skin?', 'Often, because the settings and serums can be adapted. If you have rosacea, eczema or are under treatment, ask your dermatologist first.' ),
			),
		),
		'laser'         => array(
			'sensation' => 'Like the snap of an elastic band, with cooling', 'suites' => 'Passing redness, no sun for 4 weeks', 'seances' => 'Often 6 to 8, spaced 4 to 8 weeks apart',
			'title' => 'Laser hair removal', 'slug' => 'laser-hair-removal', 'excerpt' => 'Lasting hair reduction, area by area, after an assessment and a test on your skin.',
			'seo_title' => 'Laser hair removal in Bastogne: sessions and prices', 'seo_desc' => 'Laser hair removal in Bastogne: how it works, number of sessions, precautions and prices by area. Free assessment and patch test.',
			'practitioner' => 'Carried out by a trained beautician', 'tarifs' => array( 'Preliminary assessment and test', 'Upper lip', 'Underarms', 'Classic bikini', 'Full bikini', 'Half legs', 'Full legs', 'Back or chest' ),
			'body' => <<<'T'
## How does laser hair removal work?

The laser sends light that the hair’s pigment, melanin, absorbs. It turns into heat and damages the follicle, which slows regrowth. Only hairs in their growth phase respond, so several sessions are needed to reach them in turn.

## Lasting reduction, not guaranteed disappearance

We speak of lasting hair reduction. Some hairs may grow back, finer or lighter, especially in areas sensitive to hormones. White, red or very fair hairs contain little melanin and respond poorly to laser.

## What happens during a session?

1. An assessment checks that laser suits you, then we test a small area.
2. On the day, the area is cleaned and you wear protective glasses.
3. The pulses follow one another while the skin is cooled.
4. We apply a soothing product and give you the aftercare advice.

## How many sessions should you plan for?

Six to eight sessions are common, four to eight weeks apart depending on the area, then occasional maintenance. Your assessment gives a more precise estimate.
T,
			'infos' => "Length: 10 to 60 minutes depending on the area.\nShave the area 24 hours before the session.\nPrices are per session.",
			'precautions' => "No waxing, tweezing or epilating in the 4 weeks before: the hair must be present under the skin.\nNo sun, sunbeds or self-tanner in the 4 weeks before.\nHigh sun protection for 4 weeks after.\nNo sauna or intense sport for 48 hours.",
			'contre' => "Pregnancy, as a precaution.\nMedicines that increase sensitivity to light: check with your doctor or pharmacist.\nCurrent or recent isotretinoin treatment.\nTanned skin, lesion or infection on the area.\nHistory of skin cancer, photosensitive epilepsy: medical advice first.\nTattoo or mole on the area: it will not be treated.",
			'faq' => array(
				array( 'Is laser hair removal permanent?', 'Not strictly speaking. It gives lasting hair reduction, but some hairs may return and need maintenance.' ),
				array( 'Does it hurt?', 'Many people compare it to the snap of a small elastic band. Cooling and careful settings limit the discomfort.' ),
				array( 'Can I have a session in summer?', 'It is possible on skin that is not exposed, but starting in autumn makes it easier to avoid the sun before and after.' ),
				array( 'Why shave rather than wax beforehand?', 'The laser needs the hair in its follicle. Wax pulls it out, shaving leaves it in place.' ),
			),
		),
		'massages'      => array(
			'sensation' => 'Slow strokes, pressure to your liking', 'suites' => 'No after-effects, keep some quiet time', 'seances' => 'One, whenever you feel like it',
			'title' => 'Relaxing massage', 'slug' => 'relaxing-massage', 'excerpt' => 'Hands, warm oil and silence. Alone or for two, from 30 to 90 minutes.',
			'seo_title' => 'Relaxing massage in Bastogne: lengths and prices', 'seo_desc' => 'Relaxing massage in Bastogne, alone or for two, from 30 to 90 minutes. What to expect, tips, contraindications and prices.',
			'practitioner' => 'Carried out by the centre’s team', 'tarifs' => array( 'Back, neck and shoulders', 'Relaxing body massage', 'Extended relaxing massage', 'Massage for two, price for both' ),
			'body' => <<<'T'
## What is a relaxing massage?

A relaxing massage is a wellness massage with oil, made of slow, enveloping movements. It aims for relaxation and the release of everyday tension. It has no medical purpose and does not replace physiotherapy.

## What happens during a relaxing massage?

1. We talk about where you feel tense and the pressure you like.
2. You settle in the treatment room under a towel that covers the areas not being massaged.
3. The massage usually starts with the back, then follows the agreed order.
4. You get up in your own time, with a glass of water or herbal tea.

## Which length should you choose?

- **30 minutes:** for the upper body, after a week at a desk.
- **60 minutes:** for the whole body, the right choice for a first time.
- **90 minutes:** to take your time, including feet, hands and face.
T,
			'infos' => "Avoid a heavy meal in the hour before.\nTell us about any allergy to oils or fragrances.\nTo relax for longer, combine the massage with the sauna or hot tub.",
			'precautions' => "Drink water after the session.\nKeep some quiet time afterwards if you can.\nTell us straight away if the pressure is not right.",
			'contre' => "Fever or infection.\nPhlebitis or circulation problems: medical advice first.\nInjury, recent surgery or acute inflammation.\nFirst three months of pregnancy; later on, medical advice first.\nWidespread or contagious skin condition.",
			'faq' => array(
				array( 'Do I have to undress?', 'You keep your underwear on or we give you a disposable pair. A towel always covers the areas not being massaged.' ),
				array( 'Can two people be massaged together?', 'Yes, with the massage for two you are both massaged at the same time.' ),
				array( 'Can a massage cure back pain?', 'Our massages are for relaxation. For lasting pain, see a doctor or a physiotherapist.' ),
				array( 'Is the sauna better before or after?', 'Before: the heat relaxes your muscles, and you finish with rest.' ),
			),
		),
		'spa'           => array(
			'sensation' => 'Dry heat, then water at 35 – 38 °C', 'suites' => 'Rest and drink water', 'seances' => 'One visit is enough',
			'title' => 'Spa, sauna and hot tub', 'slug' => 'spa-sauna-hot-tub', 'excerpt' => 'The dry heat of the sauna, the bubbles of the hot tub and time to do nothing.',
			'seo_title' => 'Sauna and hot tub in Bastogne: access and prices', 'seo_desc' => 'Sauna and hot tub in Bastogne, alone, for two or with a massage. How to use them, safety advice, lengths and prices.',
			'practitioner' => 'By appointment', 'tarifs' => array( 'Sauna and hot tub access, per person', 'Extended access, per person', 'Access for two, price for both', 'Access and 60 min relaxing massage' ),
			'body' => <<<'T'
## What is the difference between a sauna and a hot tub?

A sauna is a wooden cabin where the air is hot and dry, usually between 70 and 90 °C. The body sweats, then cools down. A hot tub is a warm bath, around 35 to 38 °C, where jets massage the body. A sauna is used in short rounds, while a hot tub allows longer, gentler relaxation.

## How do you make the most of the spa?

1. Take a shower and dry yourself.
2. Spend 8 to 12 minutes in the sauna, sitting or lying on a towel.
3. Cool down in the shower, starting with your feet.
4. Rest for at least ten minutes and drink some water.
5. Finish with 15 to 20 minutes in the hot tub.

Two rounds in the sauna are enough for a first visit.
T,
			'infos' => "Bring a swimsuit and sandals.\nA shower is compulsory before the sauna and before the hot tub.\nThe spa must be booked, to keep the place quiet.",
			'precautions' => "Drink water before and after.\nLeave as soon as you feel unwell, dizzy or uncomfortable.\nDo not come after drinking alcohol.\nTake off your jewellery: metal heats up.",
			'contre' => "Heart condition or poorly controlled blood pressure: medical advice first.\nPregnancy: medical advice first.\nFever, infection or open wound.\nEpilepsy: medical advice first.\nRecent laser hair removal or peel: wait as advised.",
			'faq' => array(
				array( 'How long should you stay in a sauna?', 'Eight to twelve minutes per round is enough, while listening to your body. Leave earlier if you do not feel well.' ),
				array( 'Should you start with the sauna or the hot tub?', 'Preferably the sauna. Keep the hot tub for the end, after a shower and a rest.' ),
				array( 'Can we come as a couple?', 'Yes, access for two covers two hours of sauna and hot tub for two people.' ),
				array( 'Are children allowed?', 'The spa is designed for adults. Contact us before coming with a teenager.' ),
			),
		),
		'peeling'       => array(
			'sensation' => 'Tingling for a few minutes', 'suites' => 'Tightness or light flaking for 2 to 4 days', 'seances' => 'Often 4, spaced 2 to 4 weeks apart',
			'title' => 'Superficial peel', 'slug' => 'superficial-peel', 'excerpt' => 'Mild acids to smooth skin texture and revive a dull complexion, without going beyond the surface.',
			'seo_title' => 'Facial peel in Bastogne: superficial peel and prices', 'seo_desc' => 'Superficial facial peel in Bastogne: principle, steps, possible after-effects, precautions and prices. A surface treatment, no needles.',
			'practitioner' => 'Carried out by a beautician', 'tarifs' => array( 'Superficial peel', 'Superficial peel and soothing mask', 'Course of 4 superficial peels' ),
			'body' => <<<'T'
## What is a superficial peel?

A superficial peel means applying a mild acid to the face, usually a fruit acid, for a few minutes. It loosens dead cells and stimulates the renewal of the outermost layer of the skin. Medium and deep peels are medical procedures: they are not part of this treatment.

## What to expect from it

- Skin that feels smoother.
- A more even, brighter complexion.
- Skin that absorbs daily products better.

A superficial peel does not erase established wrinkles or scars.

## What happens during the session?

1. We examine your skin and check the products you use.
2. The skin is cleansed and sensitive areas are protected.
3. The acid is left on for a few minutes; tingling is normal.
4. We neutralise it, then apply a soothing product and sun protection.
T,
			'infos' => "Length: 45 to 60 minutes.\nA course often includes 4 sessions, 2 to 4 weeks apart.\nThe least sunny months, October to March, are the best time.",
			'precautions' => "Stop retinol, scrubs and acids 5 to 7 days before.\nAfterwards, use SPF 50 sun protection for at least 4 weeks.\nDo not pull off flaking skin.\nNo sauna, swimming pool or intense sport for 48 hours.",
			'contre' => "Current or recent isotretinoin treatment.\nCold sore, wound, eczema or infection on the area.\nTanned skin or sunburn.\nAllergy to one of the acids used, including aspirin for salicylic acid.\nPregnancy and breastfeeding: medical advice first.\nTendency to keloid scars or dark marks after inflammation: medical advice first.",
			'faq' => array(
				array( 'Will my skin peel after the session?', 'Sometimes a little, for two to four days. A simple moisturiser is enough, with no scrubbing.' ),
				array( 'Can I have a peel in summer?', 'It is better to avoid it: freshly exfoliated skin is more sensitive to the sun and may develop dark marks.' ),
				array( 'Hydrafacial or peel?', 'Choose Hydrafacial for hydration and no downtime, a peel for texture and an even tone.' ),
				array( 'How many sessions do I need?', 'One session already brings some glow. For skin texture, a course of four makes more sense.' ),
			),
		),
		'cire'          => array(
			'sensation' => 'A brief sting on removal', 'suites' => 'Sensitive skin for 24 to 48 hours', 'seances' => 'Every 3 to 5 weeks',
			'title' => 'Waxing', 'slug' => 'waxing', 'excerpt' => 'Smooth skin straight away, for three to five weeks, from eyebrows to full legs.',
			'seo_title' => 'Waxing in Bastogne: areas and prices', 'seo_desc' => 'Waxing in Bastogne: eyebrows, underarms, bikini, legs, back. What to expect, tips against ingrown hairs and prices.',
			'practitioner' => 'Carried out by a beautician', 'tarifs' => array( 'Eyebrows', 'Upper lip', 'Underarms', 'Classic bikini', 'Full bikini', 'Half legs', 'Full legs', 'Back or chest' ),
			'body' => <<<'T'
## How does waxing work?

Warm wax coats the hair and removes it with its bulb. Regrowth usually takes three to five weeks, sometimes with finer hair over time. Waxing suits every hair colour, including fair hair that laser barely affects.

## What happens during the session?

1. The skin is cleaned and dried.
2. We check the temperature, then apply the wax in the direction of the hair.
3. The wax is removed in one quick movement while the skin is held taut.
4. A soothing lotion completes the treatment.

## How long should the hair be?

Four to five millimetres is enough, about two to three weeks after shaving. Hair that is too short does not grip; hair that is too long makes removal less comfortable.
T,
			'infos' => "Length: 10 to 45 minutes depending on the area.\nWear loose clothes after a bikini or leg wax.\nWax is never reused from one person to another.",
			'precautions' => "Gently exfoliate 48 hours before, not on the day.\nAvoid sun, swimming pools, sauna and alcohol-based deodorant for 24 to 48 hours.\nMoisturise daily, then exfoliate once a week against ingrown hairs.",
			'contre' => "Significant varicose veins on the area.\nDamaged, irritated or sunburnt skin.\nRetinol or isotretinoin: the skin may tear.\nDiabetes or blood-thinning treatment: medical advice first.\nAllergy to wax or resin.",
			'faq' => array(
				array( 'How long does skin stay smooth?', 'Three to five weeks on average, depending on the area and how fast your hair grows.' ),
				array( 'How do I avoid ingrown hairs?', 'Exfoliate gently once a week, moisturise daily and avoid tight clothes just after the session.' ),
				array( 'Does waxing hurt?', 'It stings briefly. Discomfort often decreases with regular sessions.' ),
				array( 'Can I switch from wax to laser?', 'Yes, provided you stop waxing four weeks before and shave in the meantime.' ),
			),
		),
		'microneedling' => array(
			'title' => 'Microneedling explained', 'slug' => 'microneedling-explained', 'excerpt' => 'A technique that creates micro-perforations in the skin. It requires a prior assessment.',
			'seo_title' => 'Microneedling: principle, steps and precautions', 'seo_desc' => 'Microneedling explained simply: principle, steps, after-effects and contraindications. Information, with no promise of results.',
			'practitioner' => '', 'tarifs' => array( 'Face', 'Face, neck and décolleté' ),
			'body' => <<<'T'
## What is microneedling?

Microneedling means passing a pen fitted with very fine sterile needles over the skin. The micro-perforations trigger the skin’s natural repair mechanisms. The depth used determines the nature of the procedure and which professional may perform it.

## When is it considered?

The technique is considered for skin texture, certain scars and fine lines. Whether it is worthwhile depends on your situation: this is assessed during an interview, with no guaranteed result.

## What happens during the session?

1. A prior interview checks whether it is suitable and any contraindications.
2. The skin is disinfected; the doctor may suggest a numbing cream.
3. The pen, fitted with a sterile single-use cartridge, is passed over the area.
4. A soothing product is applied and aftercare advice is given in writing.
T,
			'infos' => "Length: 60 to 75 minutes, preparation included.\nRedness usually lasts one to three days.\nSeveral sessions four to six weeks apart are often considered.",
			'precautions' => "No sun, sauna or intense sport in the days that follow.\nNo make-up for at least 24 hours.\nHigh sun protection for four weeks.",
			'contre' => "Inflammatory acne, infection, herpes or wound on the area.\nCurrent or recent isotretinoin treatment.\nTendency to keloid scars.\nClotting disorder or blood-thinning treatment.\nPregnancy.",
			'faq' => array(
				array( 'Is microneedling a medical procedure?', 'It depends on the depth and on regulations. Belgian law governs aesthetic procedures that go through the skin.' ),
				array( 'What are the usual after-effects?', 'Redness and a warm feeling for one to three days, sometimes slight swelling.' ),
			),
		),
		'plasma'        => array(
			'title' => 'Plasma Pen explained', 'slug' => 'plasma-pen-explained', 'excerpt' => 'A pen that produces small points of heat on the skin’s surface. A prior assessment is essential.',
			'seo_title' => 'Plasma Pen: principle, after-effects and precautions', 'seo_desc' => 'Plasma Pen explained: principle, steps, after-effects, risks and contraindications. Information, with no promise of results.',
			'practitioner' => '',
			'body' => <<<'T'
## What is a Plasma Pen?

A Plasma Pen is a device that creates a small electric arc between its tip and the skin. The heat produces tiny points of contraction on the surface. There is no incision and no injection, but the skin is injured and has to heal.

## What to know before deciding

Small scabs appear and usually last five to ten days. Swelling is common, especially around the eyes. Risks include dark marks, infection or scarring, particularly on olive to dark skin.

## What happens during the session?

1. A prior interview checks suitability and risks.
2. The doctor may suggest a numbing cream.
3. The points are made one by one on the agreed area.
4. Healing instructions are given in writing.
T,
			'infos' => "Allow a week to ten days of visible after-effects.\nA check-up is planned after healing.",
			'precautions' => "Do not pick the scabs.\nNo sun, sauna or swimming pool until fully healed.\nHigh sun protection for several months.",
			'contre' => "Pacemaker or electronic implant.\nDark skin or tendency to dark marks.\nTendency to keloid scars.\nInfection or wound on the area.\nCurrent or recent isotretinoin treatment.\nPregnancy and breastfeeding.",
			'faq' => array(
				array( 'How long do the after-effects last?', 'Scabs usually fall off within five to ten days. Redness may last longer.' ),
				array( 'Does Plasma Pen replace eyelid surgery?', 'No. They are different approaches, to be discussed with a doctor.' ),
			),
		),
		'medecine'      => array(
			'title' => 'Aesthetic medicine', 'slug' => 'aesthetic-medicine', 'excerpt' => 'A consultation with a doctor to ask your questions, understand the options and decide without rushing.',
			'seo_title' => 'Aesthetic medicine consultation in Bastogne', 'seo_desc' => 'What happens in an aesthetic medicine consultation: assessment, information, time to think and follow-up by a doctor.',
			'practitioner' => 'Consultation with a doctor',
			'body' => <<<'T'
## What is non-surgical aesthetic medicine?

It covers medical procedures, such as injections, whose main purpose is to change appearance. In Belgium, a law of 23 May 2013 reserves them for qualified doctors. None of these procedures is carried out by a beautician.

## What happens during the consultation?

1. The doctor listens to your request and expectations.
2. The doctor asks about your medical history and treatments, under medical confidentiality.
3. The doctor explains the options, including doing nothing, and the risks and costs.
4. You take time to think before any decision.

## A medical decision, case by case

The doctor may refuse or postpone a procedure that is not right for you. No result can be guaranteed.
T,
			'infos' => "The consultation does not commit you to any procedure.\nBring a list of your medicines.\nHealth information is shared with the doctor only, never through the website form.",
			'faq' => array(
				array( 'Who carries out the procedures?', 'A doctor. Their name and professional title are given to you before the consultation.' ),
				array( 'Can I decide on the same day?', 'Take the time you need. You can ask your questions and come back later.' ),
				array( 'Are minors seen?', 'Belgian law sets strict conditions for minors. The doctor will explain them to you.' ),
			),
		),
	),
	'articles'    => array(
		'choisir-soin-visage'       => array(
			'title' => 'How do you choose a facial?', 'slug' => 'how-to-choose-a-facial', 'excerpt' => 'Start with your need, not the name of the treatment. Three questions are enough.',
			'body' => <<<'T'
To choose a facial, first identify your main need, then the recovery time you can accept, and finally your budget over three months. The name of the treatment comes last.

## What do you want to improve first?

- **Skin feels tight or lacks glow:** a hydrating treatment such as [Hydrafacial](hydrafacial).
- **Dull tone, uneven texture:** a [superficial peel](peeling).
- **You mainly want to relax:** a manual facial or a [massage](massages).

## How much time do you have afterwards?

After a Hydrafacial you can go straight out. A peel may leave skin flaking for two to four days. Before a wedding or a photo shoot, allow at least two weeks and avoid trying a treatment for the first time.

## When should you see a doctor?

Painful acne, persistent redness, a changing mole or a wound that does not heal are matters for a dermatologist, not a beauty centre.

## Our advice

Start with a single session, watch your skin for two weeks, then decide. A course only makes sense if the first session suited you.
T,
		),
		'hydrafacial-microneedling' => array(
			'title' => 'Hydrafacial or microneedling: what is the difference?', 'slug' => 'hydrafacial-or-microneedling', 'excerpt' => 'One cleanses and hydrates the surface, the other perforates the skin. They answer different needs.',
			'body' => <<<'T'
Hydrafacial works on the surface of the skin, without needles. Microneedling creates micro-perforations and has after-effects lasting a few days. They are two different approaches, not always carried out by the same professional.

## At a glance

| Criterion | Hydrafacial | Microneedling
| Principle | Flow of serums and suction | Fine sterile needles
| After-effects | Slight, brief redness | Redness for one to three days
| Frequency | Every 4 to 6 weeks for maintenance | Sessions 4 to 6 weeks apart
| Setting | Beauty treatment | Depending on depth, medical procedure

## How do you decide?

A prior interview checks your history and helps you choose. Neither guarantees a result, and microneedling has more contraindications.
T,
		),
		'preparer-peau'             => array(
			'title' => 'How do you prepare your skin before a treatment?', 'slug' => 'prepare-skin-before-treatment', 'excerpt' => 'A week of simple habits so you arrive with calm skin.',
			'body' => <<<'T'
Preparing your skin mostly means leaving it alone: stop irritating products five to seven days before the treatment, avoid the sun and moisturise morning and evening.

## The week before

- Pause retinol, scrubs and exfoliating acids.
- Avoid direct sun and sunbeds.
- Do not try any new products.
- Do not change a prescribed treatment without asking your doctor.

## On the day

Come without make-up if you can. Write down the products you use: this list helps us more than a description of your skin type.

## After the treatment

Use a gentle cleanser, a simple cream and sun protection. Wait a few days before going back to your usual active ingredients, or a week after a [peel](peeling).

## What to tell us

Pregnancy, an allergy, a cold sore, acne treatment or recent sunburn may mean postponing the appointment. Let us know before you travel.
T,
		),
		'laser-ou-cire'             => array(
			'title' => 'Laser or wax: how do you choose?', 'slug' => 'laser-or-wax', 'excerpt' => 'Hair colour, budget, calendar: the criteria that really separate the two methods.',
			'body' => <<<'T'
Choose laser if your hair is dark and you can follow several sessions over a year. Choose wax if you want an immediate result, if your hair is fair or if you are often in the sun.

## Hair colour comes first

[Laser](laser) targets melanin. It has little effect on white, light blond or red hair. [Wax](cire) removes any hair that is long enough.

## Compare budgets fairly

One laser session costs more than one wax. So compare over time: six to eight laser sessions and occasional maintenance, against around ten wax appointments a year. The gap depends on the area.

## Your calendar matters too

- **An event in two weeks:** wax.
- **A project starting in autumn:** laser, with less sun.
- **A sunny holiday this month:** postpone laser.

## Can you combine the two?

Not on the same area at the same time: wax removes the hair the laser needs. You can, however, treat underarms with laser and keep wax for eyebrows.
T,
		),
		'preparer-epilation'        => array(
			'title' => 'How do you prepare for hair removal?', 'slug' => 'prepare-for-hair-removal', 'excerpt' => 'The right preparation depends on the method: what helps wax gets in the way of laser.',
			'body' => <<<'T'
Before waxing, let the hair grow to 4 or 5 millimetres. Before laser, do the opposite: shave the area 24 hours earlier and do not pull out any hair for four weeks.

## Before waxing

- Exfoliate gently 48 hours before.
- Do not apply cream or oil on the day.
- Avoid the sun the day before.

## Before laser

- Shave, with no wax, tweezers or epilator for four weeks.
- Avoid sun and self-tanner for four weeks.
- Ask your pharmacist whether any medicine makes you sensitive to light.

## In both cases

Wear loose clothes and plan a day without sport or sauna. If the skin is irritated or damaged, move the appointment.

To compare methods, read [our hair removal page](epilation).
T,
		),
		'apres-epilation'           => array(
			'title' => 'What precautions should you take after hair removal?', 'slug' => 'after-hair-removal', 'excerpt' => 'The first 48 hours make the difference between calm skin and irritated skin.',
			'body' => <<<'T'
For 48 hours after hair removal, avoid heat, friction, perfume and sun. The skin is more permeable and irritates easily.

## The first 48 hours

- Wash with lukewarm water and a gentle product.
- Avoid sauna, hot tub, swimming pool and intense sport.
- Do not apply perfume or alcohol-based deodorant.
- Choose cotton over tight clothes.

## In the following weeks

After waxing, exfoliate gently once a week and moisturise daily to limit ingrown hairs. After laser, protect the area from the sun for four weeks. Hairs seem to grow for a week or two: they are actually falling out.

## When should you seek advice?

Slight redness is normal for a day or two. Blisters, increasing pain, pus or fever need prompt advice from a doctor.
T,
		),
		'choisir-massage'           => array(
			'title' => 'How do you choose a massage?', 'slug' => 'how-to-choose-a-massage', 'excerpt' => 'Length, pressure, areas: what to ask for so that you leave truly relaxed.',
			'body' => <<<'T'
To choose a massage, decide on the length first, then the pressure. One hour with light or medium pressure suits most first-timers.

## Length

Thirty minutes is enough for the back, neck and shoulders. In sixty minutes, the whole body is massaged without rushing. Ninety minutes leaves time for feet, hands and face.

## Pressure

Light pressure helps you sleep in the evening. Firmer pressure suits knotted shoulders, but it should never take your breath away. Your feedback during the session is always welcome.

## Alone or for two

A [massage for two](massages) lets you share the moment, each with your own pressure and preferences.

## Wellness or therapy?

A relaxing massage does not treat an injury. Lasting pain, tingling or loss of strength call for medical advice.
T,
		),
		'sauna-ou-jacuzzi'          => array(
			'title' => 'Sauna or hot tub: what is the difference?', 'slug' => 'sauna-or-hot-tub', 'excerpt' => 'Dry heat or bubbling bath: what each one offers, and the order to enjoy them in.',
			'body' => <<<'T'
A sauna heats the air, a hot tub heats the water. The first makes you sweat in short rounds, the second relaxes you for longer thanks to moderate heat and jets.

## Comparison

| Criterion | Sauna | Hot tub
| Heat | Dry air, 70 to 90 °C | Water, 35 to 38 °C
| Recommended time | 8 to 12 minutes per round | 15 to 20 minutes
| Sensation | Intense heat, then freshness | Floating and massage
| Ideal for | A real break | Gentle relaxation, for two

## In what order?

Shower, sauna, cool shower, rest, then hot tub. Drink water between each step.

## Who should be careful?

Pregnancy, a heart condition, poorly controlled blood pressure or epilepsy call for medical advice. Alcohol and heat do not mix: save the drink for later.

You will find options and prices on the [Spa, sauna and hot tub](spa) page.
T,
		),
		'journee-detente'           => array(
			'title' => 'How do you plan a relaxing day in Bastogne?', 'slug' => 'relaxing-day-in-bastogne', 'excerpt' => 'A walk, a light meal, then the spa: a simple plan for a real break in the Ardennes.',
			'body' => <<<'T'
For a successful relaxing day in Bastogne, plan very little: some fresh air in the morning, a light meal, then two to three hours of spa and massage in the afternoon.

## Morning: walk

The area around Bastogne has country and forest paths. One to two hours is enough. Bring dry clothes for later.

## Lunchtime: eat light

Sauna heat and lying down do not go well with a heavy meal. Finish eating at least an hour before, and keep alcohol for the evening.

## Afternoon: slow down

1. Arrive a quarter of an hour early.
2. Start with the [sauna and hot tub](spa), for one to two hours.
3. Finish with a [relaxing massage](massages).

## Evening: plan nothing

It is the hardest and most useful part. A simple dinner, water and a longer night prolong the effect of the day.

Remember to [book](reservation), especially for a Saturday or Sunday.
T,
		),
	),
);
