<?php
/**
 * Contenu de départ en néerlandais.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

return array(
	'menu'        => array( 'centre' => 'Het centrum', 'contact' => 'Contact', 'soins-visage' => 'Gezicht', 'epilation' => 'Ontharing', 'spa-bien-etre' => 'Spa en wellness', 'services' => 'Alle behandelingen', 'medecine' => 'Esthetische geneeskunde', 'guide' => 'Welke behandeling past bij mij?', 'bons' => 'Cadeaubonnen' ),
	'home'        => array(
		'hero'      => array( 'Een plek van rust in het hart van de Ardennen', 'Gelaatsverzorging, laserontharing, massages en spa in Bastenaken. Eén adres, en alle tijd die u nodig hebt.', 'Bekijk de behandelingen', 'Afspraak maken' ),
		'intro'     => array( 'We beginnen met luisteren', array( 'Elke afspraak begint met een gesprek: uw huid, uw gewoonten, wat u verwacht. Daarna raden we de passende behandeling aan, en we zeggen het ook wanneer u beter even wacht.' ), 'Ontdek het centrum' ),
		'signature' => array( 'Onze belangrijkste behandelingen' ),
		'guide'     => array( 'Waar hebt u zin in?' ),
		'spa'       => array( 'De warmte van hout, daarna warm water', 'De sauna, een frisse douche, even rusten en de jacuzzi. Alleen, met twee of voor een massage.', 'Ontdek de spa' ),
		'expertise' => array(
			'Wat u van ons mag verwachten',
			array(
				array( 'Duidelijke rollen', 'Schoonheidsbehandelingen gebeuren door een schoonheidsspecialiste. Medische handelingen zijn voorbehouden aan een arts.' ),
				array( 'Eerlijk over de grenzen', 'Voor een sessie met een toestel leggen we uit hoe het werkt, wat het niet kan en hoeveel sessies u mag verwachten.' ),
				array( 'Strikte hygiëne', 'Schoon linnen voor iedereen, ontsmette oppervlakken tussen twee afspraken en wegwerpmateriaal wanneer de behandeling dat vraagt.' ),
			),
		),
		'medical'   => array( 'Raadpleging bij een arts', 'Sommige esthetische ingrepen zijn medische handelingen. Ze beginnen met een raadpleging, waarin de arts uw vraag beoordeelt, u informeert en uw vragen beantwoordt.' ),
		'cta'       => array( 'Uw plaats wacht op u', 'Van dinsdag tot zondag, van 9 tot 19 uur. Kies een behandeling, een dag en een uur: wij bevestigen de afspraak.' ),
	),
	'pages'       => array(
		'accueil'         => array( 'title' => 'Startpagina', 'slug' => 'startpagina', 'seo_title' => 'Schoonheidscentrum en spa in Bastenaken | L’Écrin des Ardennes', 'seo_desc' => 'Gelaatsverzorging, laserontharing, massage, sauna en jacuzzi in Bastenaken (Bastogne). Open van dinsdag tot zondag, van 9 tot 19 uur.' ),
		'centre'          => array(
			'title' => 'Een rustige plek, onze volle aandacht', 'slug' => 'ons-centrum',
			'excerpt' => 'L’Écrin des Ardennes is een schoonheidscentrum met spa in Bastenaken. Gelaatsverzorging, ontharing, massage, sauna en jacuzzi, alles op één plek.',
			'seo_title' => 'Ons schoonheidscentrum in Bastenaken | L’Écrin des Ardennes', 'seo_desc' => 'Maak kennis met L’Écrin des Ardennes, schoonheidscentrum en spa in Bastenaken: het team, onze werkwijze en onze hygiëneregels.',
			'body' => <<<'T'
## Waarom “écrin”?

Een écrin is een juwelenkistje: het beschermt wat waardevol is. We kozen dat woord omdat het onze kijk op verzorging samenvat: een rustige plek, volle aandacht en niets overbodigs.

## Hoe verloopt een eerste bezoek?

1. U kiest een behandeling, een dag en een vrij uur.
2. We bevestigen de afspraak per e-mail of telefoon.
3. Bij aankomst praten we over uw huid, uw gewoonten en uw verwachtingen.
4. We stellen een behandeling voor, met duur en prijs, voordat we beginnen.

## Wie voert de behandelingen uit?

Schoonheidsbehandelingen, ontharing en massages gebeuren door het esthetische team van het centrum. Medische handelingen zijn voorbehouden aan een arts, die u altijd eerst op raadpleging ontvangt.

{equipe}

## Onze hygiëneregels

- Schoon linnen voor iedereen.
- Oppervlakken en toestellen ontsmet tussen twee afspraken.
- Wegwerpmateriaal wanneer de behandeling dat vraagt.
- Regelmatige controle van het water van de jacuzzi.

## Wat we niet doen

We beloven geen gegarandeerd resultaat en stellen geen behandeling voor die niet bij u past. Hoort uw vraag bij een arts, dan zeggen we dat.
T,
		),
		'services'        => array(
			'title' => 'Onze behandelingen', 'slug' => 'behandelingen', 'excerpt' => 'Gelaatsverzorging, ontharing, massage, sauna en jacuzzi: kies uw behandeling of vraag ons advies.',
			'seo_title' => 'Schoonheidsbehandelingen en spa in Bastenaken', 'seo_desc' => 'Hydrafacial, peeling, laser- en harsontharing, massage, sauna en jacuzzi: alle behandelingen van L’Écrin des Ardennes in Bastenaken.',
			'body' => <<<'T'
{prestations {"align":"wide"}}

## Twijfelt u tussen verschillende behandelingen?

Vertel ons wat u wilt verbeteren in plaats van de naam van een behandeling. Beantwoord [drie vragen](guide) voor een voorstel, [schrijf ons](contact) of lees de [veelgestelde vragen](faq).
T,
		),
		'soins-visage'    => array(
			'title' => 'Gelaatsverzorging', 'slug' => 'gelaatsverzorging', 'excerpt' => 'Diep reinigen, hydrateren, de huidtextuur verfijnen: elke gelaatsverzorging beantwoordt aan een specifieke behoefte. Zo vindt u de uwe.',
			'seo_title' => 'Gelaatsverzorging in Bastenaken: Hydrafacial en peeling', 'seo_desc' => 'Hydrafacial of oppervlakkige peeling: vergelijk de gelaatsverzorgingen in Bastenaken en kies volgens uw huid, tijd en verwachtingen.',
			'body' => <<<'T'
{prestations {"category":"visage","align":"wide"}}

## Welke gelaatsverzorging kiest u?

Vertrek van uw belangrijkste behoefte. Hydrafacial past bij een huid die glans of vocht mist, wanneer u meteen weer verder wilt. Een oppervlakkige peeling is geschikter bij een doffe teint of onregelmatige huidtextuur, soms met lichte schilfering in de dagen erna.

| Uw behoefte | Mogelijke behandeling | Na de sessie
| Glans en hydratatie | Hydrafacial | Meteen weer verder, lichte roodheid mogelijk
| Zichtbare poriën, mee-eters | Hydrafacial | Meteen weer verder, lichte roodheid mogelijk
| Doffe teint, onregelmatige huid | Oppervlakkige peeling | Trekkerig gevoel of lichte schilfering mogelijk

## Welke voorzorgen neemt u voor een gelaatsverzorging?

Vertel ons mondeling over een huidbehandeling, zwangerschap, allergie of recente blootstelling aan de zon. Sommige behandelingen moeten dan wachten. Voor elke huidaandoening blijft uw arts het aanspreekpunt.

## Lees meer

- [Hoe kiest u een gelaatsverzorging?](choisir-soin-visage)
- [Hoe bereidt u uw huid voor op een behandeling?](preparer-peau)
T,
		),
		'epilation'       => array(
			'title' => 'Ontharing', 'slug' => 'ontharing', 'excerpt' => 'Laser voor een langdurige vermindering van de haargroei, hars voor een onmiddellijk resultaat: beide methoden hebben hun plaats.',
			'seo_title' => 'Ontharing in Bastenaken: laser en hars', 'seo_desc' => 'Laser- of harsontharing in Bastenaken: verschillen, aantal sessies, prijzen en advies om de methode te kiezen die bij u past.',
			'body' => <<<'T'
{prestations {"category":"epilation","align":"wide"}}

## Laser of hars: wat is het verschil?

Hars verwijdert het haar met wortel: de huid is meteen glad en het haar groeit binnen enkele weken terug. Laser richt zich op het pigment in het haar om de groei te remmen: er zijn meerdere sessies nodig en de haargroei vermindert langdurig, zonder garantie dat alle haar verdwijnt.

| Criterium | Laserontharing | Harsontharing
| Resultaat | Geleidelijk, over enkele maanden | Onmiddellijk
| Frequentie | Sessies om de 4 tot 8 weken, daarna onderhoud | Om de 3 tot 5 weken
| Haartype | Donker haar, minder doeltreffend op licht, rood of wit haar | Alle types, vanaf 4 tot 5 mm
| Zon | Vermijden voor en na | 24 tot 48 uur vermijden
| Tussen de sessies | Alleen scheren | Laten groeien

## Lees meer

- [Laser of hars: hoe kiest u?](laser-ou-cire)
- [Hoe bereidt u een ontharing voor?](preparer-epilation)
- [Welke voorzorgen neemt u na een ontharing?](apres-epilation)
T,
		),
		'spa-bien-etre'   => array(
			'title' => 'Spa en wellness', 'slug' => 'spa-en-wellness', 'excerpt' => 'Sauna, jacuzzi en massage in Bastenaken, voor een gestolen uurtje of een halve dag met twee.',
			'seo_title' => 'Spa in Bastenaken: sauna, jacuzzi en massage', 'seo_desc' => 'Ontspannen in Bastenaken: sauna, jacuzzi en ontspannende massage, alleen of met twee. Formules, duur en tips voor uw bezoek.',
			'body' => <<<'T'
{prestations {"category":"spa,massage","align":"wide"}}

## Waarmee beginnen: sauna, jacuzzi of massage?

Een eenvoudige volgorde werkt goed: een douche, korte saunabeurten, een frisse douche, rust en dan de jacuzzi. Bewaar de massage voor het einde: uw spieren zijn al warm en u hoeft alleen nog te rusten.

## Wat brengt u mee?

- Een zwempak en slippers.
- Een fles water, om voor en na te drinken.
- Een kwartiertje extra, zodat u zich rustig kunt omkleden.

## Wanneer komt u beter niet?

Vraag eerst advies aan uw arts als u zwanger bent, een hartaandoening hebt of als uw bloeddruk moeilijk onder controle is. Kom niet na het drinken van alcohol of met koorts.

## Lees meer

- [Hoe kiest u een massage?](choisir-massage)
- [Sauna of jacuzzi: wat is het verschil?](sauna-ou-jacuzzi)
- [Hoe plant u een dag ontspanning?](journee-detente)
T,
		),
		'tarifs'          => array(
			'title' => 'Prijzen', 'slug' => 'prijzen', 'excerpt' => 'Al onze formules, met duur en prijs.',
			'seo_title' => 'Prijzen schoonheid, ontharing en spa in Bastenaken', 'seo_desc' => 'Prijzen voor gelaatsverzorging, laser- en harsontharing, massage en spa bij L’Écrin des Ardennes, Bastenaken.',
			'body' => <<<'T'
{tarifs {"align":"wide"}}

## Goed om te weten

De prijs die we voor de behandeling meedelen, is de prijs die u betaalt. Voor laserontharing geeft een voorafgaande evaluatie een schatting van het aantal sessies. Medische handelingen staan hier niet: de arts deelt de honoraria mee tijdens de raadpleging.
T,
		),
		'reservation'     => array(
			'title' => 'Afspraak maken', 'slug' => 'afspraak-maken', 'excerpt' => 'Kies een behandeling, een dag en een vrij uur. We bevestigen de afspraak per e-mail of telefoon.',
			'seo_title' => 'Afspraak maken in Bastenaken | L’Écrin des Ardennes', 'seo_desc' => 'Vraag een afspraak aan voor een behandeling, massage of de spa in Bastenaken. Open van dinsdag tot zondag, 9 tot 19 uur. Geen voorschot.',
			'body' => <<<'T'
{rdv}

## Een afspraak wijzigen of annuleren

Laat het ons zo snel mogelijk weten, liefst 24 uur vooraf, zodat iemand anders het moment kan gebruiken. We vragen geen voorschot.
T,
		),
		'guide'           => array(
			'title' => 'Welke behandeling past bij mij?', 'slug' => 'welke-behandeling', 'excerpt' => 'Drie vragen om u op weg te helpen. Uw antwoorden worden niet bewaard.',
			'seo_title' => 'Welke behandeling kiest u? Drie vragen op weg', 'seo_desc' => 'Hydrafacial, peeling, laser, hars, massage of spa: beantwoord drie vragen en krijg een voorstel, zonder persoonlijke gegevens te geven.',
			'body' => <<<'T'
{guide}
T,
		),
		'bons'            => array(
			'title' => 'Cadeaubonnen', 'slug' => 'cadeaubonnen', 'excerpt' => 'Geef een bedrag of een bepaalde behandeling. De bon komt per e-mail, klaar om af te drukken of door te sturen.',
			'seo_title' => 'Cadeaubon voor massage, gelaat of spa in Bastenaken', 'seo_desc' => 'Geef een massage, een gelaatsverzorging of een moment in de spa in Bastenaken. Online aanvragen, bon per e-mail na betaling.',
			'body' => <<<'T'
## Hoe werkt het?

1. U kiest een bedrag of een behandeling.
2. We schrijven u om de betaling af te spreken. Er wordt online niets aangerekend.
3. Na ontvangst van de betaling krijgt u de bon per e-mail, met een code en een vervaldatum.

{bon}
T,
		),
		'contact'         => array(
			'title' => 'Contact opnemen', 'slug' => 'contact-opnemen', 'excerpt' => 'Een vraag over een behandeling, een cadeaubon of een bezoek met een groep? Schrijf ons.',
			'seo_title' => 'Contact en route in Bastenaken | L’Écrin des Ardennes', 'seo_desc' => 'Contacteer L’Écrin des Ardennes in Bastenaken: formulier, contactgegevens en openingsuren, van dinsdag tot zondag.',
			'body' => <<<'T'
{coordonnees {"align":"wide"}}

## Schrijf ons

{contact}
T,
		),
		'faq'             => array(
			'title' => 'Veelgestelde vragen', 'slug' => 'veelgestelde-vragen', 'excerpt' => 'Antwoorden op de vragen die we krijgen voor een eerste bezoek.',
			'seo_title' => 'Veelgestelde vragen | L’Écrin des Ardennes', 'seo_desc' => 'Afspraken, openingsuren, voorbereiding, spa, medische raadpleging: antwoorden voor uw bezoek aan L’Écrin des Ardennes.',
			'body' => <<<'T'
## Afspraken

? Moet ik een afspraak maken?
Ja. Elke behandeling wordt voor u voorbereid en de spa ontvangt een beperkt aantal personen. U kunt op elk moment online een aanvraag sturen; ze is definitief zodra we het uur bevestigen.

? Wanneer is het centrum open?
Van dinsdag tot zondag, van 9 tot 19 uur. Maandag is onze sluitingsdag.

? Moet ik een voorschot betalen?
Nee, voorlopig vragen we geen voorschot. U betaalt ter plaatse.

? Hoe annuleer of verplaats ik een afspraak?
Neem zo snel mogelijk contact op, liefst 24 uur vooraf. U krijgt de dag ervoor ook een herinnering per e-mail.

? Kan ik een cadeaubon geven?
Ja, voor een bedrag of voor een bepaalde behandeling. Doe uw aanvraag op de pagina [Cadeaubonnen](bons): we spreken de betaling met u af, daarna krijgt u de bon per e-mail.

## Schoonheidsbehandelingen

? Wat is het verschil tussen een Hydrafacial en een peeling?
Hydrafacial gebruikt een toestel dat in één sessie reinigt, licht exfolieert en hydrateert. Bij een oppervlakkige peeling wordt een zuur aangebracht dat de vernieuwing van de bovenste huidcellen versnelt. De eerste draait vooral om glans en hydratatie, de tweede om textuur en een egale teint.

? Hoeveel sessies laserontharing heb ik nodig?
Vaak zes tot acht sessies per zone, met vier tot acht weken ertussen, en daarna af en toe onderhoud. Het precieze aantal hangt af van de zone, de kleur van haar en huid, en hormonen.

? Welke voorzorgen neem ik voor een gelaatsverzorging?
Vermijd zon en scrubs in de dagen ervoor en meld ons elke huidbehandeling, allergie of zwangerschap. Sommige behandelingen moeten worden aangepast of uitgesteld.

? Zijn de behandelingen ook voor mannen?
Ja. Gelaatsverzorging, ontharing, massage en de spa zijn er voor iedereen.

## Spa

? Wat is het verschil tussen een sauna en een jacuzzi?
Een sauna is een houten cabine met droge warmte, meestal tussen 70 en 90 °C, waarin u zweet. Een jacuzzi is een warm bad van ongeveer 35 tot 38 °C met jets die het lichaam masseren. De eerste gebruikt u in korte beurten, de tweede biedt een zachtere ontspanning.

? Wat breng ik mee naar de spa?
Een zwempak, slippers en water.

## Medische handelingen

? Wie voert esthetische geneeskunde uit?
Alleen een arts, na een raadpleging. Schoonheidsspecialistes geven nooit injecties.

? Mag ik mijn gezondheidsproblemen in het formulier beschrijven?
Nee, stuur geen medische informatie online. Die vragen bespreken we mondeling, of u stelt ze rechtstreeks aan de arts.
T,
		),
		'journal'         => array( 'title' => 'Magazine', 'slug' => 'magazine', 'excerpt' => 'Eenvoudig advies om een behandeling te kiezen, u voor te bereiden en het effect te verlengen.', 'seo_title' => 'Magazine over schoonheid en wellness | L’Écrin des Ardennes', 'seo_desc' => 'Advies om een gelaatsverzorging te kiezen, een ontharing voor te bereiden of een dag ontspanning in de Ardennen te plannen.' ),
		'editorial'       => array(
			'title' => 'Redactioneel beleid', 'slug' => 'redactioneel-beleid', 'excerpt' => 'Hoe we de informatie op deze site schrijven, controleren en bijwerken.',
			'seo_desc' => 'Hoe L’Écrin des Ardennes de informatie op zijn website schrijft, controleert en bijwerkt.',
			'body' => <<<'T'
## Onze principes

- We beschrijven behandelingen zoals we ze uitvoeren, met hun grenzen.
- We kondigen nooit een gegarandeerd resultaat aan.
- We publiceren alleen echte beoordelingen, met toestemming van de auteur.
- Illustratiefoto’s tonen niet noodzakelijk het centrum.

## Medische inhoud

Inhoud over een medische handeling verschijnt pas na goedkeuring door een bevoegde professional. Wanneer een tekst is nagelezen, staat de naam van de lezer onderaan de pagina.

## Updates

De datum van de laatste update staat op elke behandelingspagina en elk artikel. Ziet u een fout, [schrijf ons](contact).

## Informatie, geen medisch advies

De teksten op deze site zijn algemeen. Ze vervangen het advies van een arts of apotheker niet.
T,
		),
		'mentions'        => array(
			'title' => 'Wettelijke vermeldingen', 'slug' => 'wettelijke-vermeldingen', 'seo_desc' => 'Identiteit van de uitgever en de host van de website van L’Écrin des Ardennes.',
			'body' => <<<'T'
## Uitgever van de site

{legal}

## Medische handelingen

Medische handelingen gebeuren onder de verantwoordelijkheid van de arts die ze uitvoert. De identiteit en beroepstitel van de arts worden voor elke raadpleging meegedeeld.

## Intellectuele eigendom

De teksten, het logo en de vormgeving van deze site zijn beschermd. Voor reproductie is onze schriftelijke toestemming nodig. De foto’s komen uit beeldbanken met licentie of van het centrum.

## Geschillen

Het Belgische recht is van toepassing. Neem bij onenigheid eerst contact met ons op: we zoeken een oplossing. U kunt ook terecht bij de [Consumentenombudsdienst](https://consumentenombudsdienst.be).
T,
		),
		'confidentialite' => array(
			'title' => 'Privacybeleid', 'slug' => 'privacybeleid', 'excerpt' => 'Welke gegevens we ontvangen, waarom, en hoe u er de controle over houdt.',
			'seo_desc' => 'Gegevens verzameld door L’Écrin des Ardennes, doeleinden, bewaartermijnen en uitoefening van uw rechten.',
			'body' => <<<'T'
## Wie is verantwoordelijk voor uw gegevens?

De verwerkingsverantwoordelijke is de uitgever van de site, vermeld in de [wettelijke vermeldingen](mentions).

## Welke gegevens ontvangen we?

- **Aanvraag voor een afspraak:** naam, e-mail, telefoon, behandeling, gewenste dag en uur, eventuele opmerkingen.
- **Cadeaubon:** naam, e-mail, telefoon als u die opgeeft, voornaam van de persoon die hem krijgt, uw boodschap.
- **Aankondiging van de opening:** alleen e-mail.
- **Contactformulier:** naam, e-mail, telefoon als u die opgeeft, bericht.

Stuur ons via deze formulieren geen gezondheidsinformatie.

## Waarom gebruiken we ze?

Alleen om uw vraag te beantwoorden en uw afspraak te regelen. Dat steunt op de stappen die u ons vraagt te zetten voor een overeenkomst (artikel 6.1.b AVG). De aankondiging van de opening steunt op uw toestemming, die u altijd kunt intrekken door ons te schrijven. De vragenlijst “Welke behandeling past bij mij?” bewaart geen antwoorden. We sturen geen reclame en verkopen geen gegevens.

## Hoelang bewaren we ze?

Aanvragen worden twaalf maanden na ontvangst automatisch verwijderd. Een cadeaubon bewaren we tot de vervaldatum, en de aankondigingslijst tot het centrum opent; daarna geldt dezelfde regel.

## Wie heeft toegang?

De personen in het centrum die de afspraken beheren, en onze hostingprovider om technische redenen.

## Uw rechten

U kunt vragen om uw gegevens in te zien, te verbeteren, te wissen of te ontvangen, het gebruik te beperken of er bezwaar tegen te maken. [Schrijf ons](contact): we antwoorden binnen een maand. U kunt ook klacht indienen bij de [Gegevensbeschermingsautoriteit](https://www.gegevensbeschermingsautoriteit.be).
T,
		),
		'cookies'         => array(
			'title' => 'Cookiebeleid', 'slug' => 'cookiebeleid', 'seo_desc' => 'Cookies op de website van L’Écrin des Ardennes en hoe u uw voorkeuren instelt.',
			'body' => <<<'T'
## Noodzakelijke cookies

Ze laten de site werken en vereisen uw toestemming niet.

| Naam | Doel | Duur
| pll_language | Uw taalkeuze onthouden | 1 jaar
| elysea-consent (lokale opslag) | Uw cookiekeuze onthouden | 6 maanden

## Bezoekersmeting

Als een meetinstrument actief is, start het pas nadat u akkoord gaat. U kunt altijd van gedachten veranderen via de link “Cookie-instellingen” onderaan de pagina.

## Kaart

Het routeplan komt van een externe dienst. Het laadt alleen als u op “Kaart tonen” klikt.
T,
		),
	),
	'prestations' => array(
		'hydrafacial'   => array(
			'sensation' => 'Fris, met een lichte zuiging', 'suites' => 'Meteen weer aan de slag, lichte roodheid mogelijk', 'seances' => 'Eén, daarna om de 4 tot 6 weken als u dat wilt',
			'title' => 'Hydrafacial gelaatsverzorging', 'slug' => 'hydrafacial-gelaatsverzorging', 'excerpt' => 'Een gelaatsverzorging in drie stappen die reinigt, zacht exfolieert en hydrateert, zonder uw dag te onderbreken.',
			'seo_title' => 'Hydrafacial in Bastenaken: verloop, duur en prijs', 'seo_desc' => 'Hydrafacial in Bastenaken: reiniging, zachte exfoliatie en hydratatie in 45 tot 60 minuten. Verloop, voorzorgen, prijzen en afspraak.',
			'practitioner' => 'Door een schoonheidsspecialiste', 'tarifs' => array( 'Signature-behandeling', 'Deluxe-behandeling, met gericht serum en masker', 'Kuur van 3 Signature-behandelingen' ),
			'body' => <<<'T'
## Wat is Hydrafacial?

Hydrafacial is een gelaatsverzorging met een toestel dat een stroom van serums combineert met lichte zuigkracht. In één sessie maakt het dode cellen los, reinigt het verstopte poriën en brengt het hydraterende stoffen aan. Er komen geen naalden of injecties aan te pas.

## Wat mag u verwachten?

- Een frissere teint en een soepelere huid.
- Minder verstopte poriën, vooral op neus en kin.
- Een gehydrateerd gevoel meteen na de behandeling.

Het effect verschilt per persoon en neemt met de tijd af. Daarom herhalen veel mensen de behandeling om de vier tot zes weken.

## Hoe verloopt de sessie?

1. We bekijken uw huid en kiezen de serums.
2. Een eerste stap reinigt en exfolieert het oppervlak.
3. Zachte zuigkracht verwijdert onzuiverheden.
4. Hydraterende en antioxiderende serums worden aangebracht.
5. Zonnebescherming sluit de behandeling af als u meteen naar buiten gaat.
T,
			'infos' => "Duur: 45 minuten voor de Signature, 60 minuten voor de Deluxe.\nKom zo mogelijk zonder make-up; anders verwijderen we die ter plaatse.\nU kunt daarna meteen weer verder.",
			'precautions' => "Vermijd scrubs, retinol en zuren in de 3 tot 5 dagen ervoor.\nBescherm uw huid minstens een week tegen de zon.\nWacht met make-up liefst tot de volgende dag.",
			'contre' => "Infectie, wonde, koortsblaas of ontsteking op de zone.\nHuidige of recente behandeling met isotretinoïne.\nRecente zonnebrand.\nBekende allergie voor een bestanddeel, ook voor schaaldieren afhankelijk van het serum.\nZwangerschap: vraag advies aan uw arts.",
			'faq' => array(
				array( 'Wat is het verschil tussen Hydrafacial en een peeling?', 'Hydrafacial reinigt en hydrateert met een toestel, zonder bijzondere nawerking. Bij een peeling versnelt een zuur de vernieuwing van het huidoppervlak, soms met lichte schilfering.' ),
				array( 'Doet Hydrafacial pijn?', 'De meeste mensen beschrijven een fris gevoel en lichte zuiging. Laat het weten als het onaangenaam is: de intensiteit is regelbaar.' ),
				array( 'Hoelang blijft het effect?', 'De frisse teint is vooral zichtbaar in de dagen erna. Een sessie om de vier tot zes weken helpt om dat te behouden.' ),
				array( 'Is het geschikt voor een gevoelige huid?', 'Vaak wel, want instellingen en serums zijn aanpasbaar. Vraag bij rosacea, eczeem of een lopende behandeling eerst advies aan uw dermatoloog.' ),
			),
		),
		'laser'         => array(
			'sensation' => 'Als een tikje van een elastiekje, met koeling', 'suites' => 'Tijdelijke roodheid, geen zon gedurende 4 weken', 'seances' => 'Vaak 6 tot 8, met 4 tot 8 weken ertussen',
			'title' => 'Laserontharing', 'slug' => 'laserontharing', 'excerpt' => 'Een langdurige vermindering van de haargroei, zone per zone, na een evaluatie en een test op uw huid.',
			'seo_title' => 'Laserontharing in Bastenaken: sessies en prijzen', 'seo_desc' => 'Laserontharing in Bastenaken: werking, aantal sessies, voorzorgen en prijzen per zone. Gratis evaluatie en test vooraf.',
			'practitioner' => 'Door een opgeleide schoonheidsspecialiste', 'tarifs' => array( 'Evaluatie en test vooraf', 'Bovenlip', 'Oksels', 'Klassieke bikinilijn', 'Volledige bikinilijn', 'Onderbenen', 'Volledige benen', 'Rug of borst' ),
			'body' => <<<'T'
## Hoe werkt laserontharing?

De laser zendt licht uit dat het pigment in het haar, melanine, opneemt. Het wordt warmte en beschadigt het haarzakje, waardoor de groei vertraagt. Alleen haren in de groeifase reageren: er zijn dus meerdere sessies nodig om ze allemaal te bereiken.

## Langdurige vermindering, geen gegarandeerde verdwijning

We spreken van een langdurige vermindering van de haargroei. Sommige haren kunnen terugkomen, fijner of lichter, vooral op hormoongevoelige zones. Wit, rood of zeer licht haar bevat weinig melanine en reageert weinig op laser.

## Hoe verloopt een sessie?

1. Een evaluatie gaat na of laser bij u past, daarna testen we een kleine zone.
2. Op de dag zelf wordt de zone gereinigd en draagt u een beschermbril.
3. De impulsen volgen elkaar op terwijl de huid wordt gekoeld.
4. We brengen een kalmerend product aan en geven u de richtlijnen mee.

## Hoeveel sessies zijn er nodig?

Vaak zes tot acht sessies, met vier tot acht weken ertussen naargelang de zone, en daarna af en toe onderhoud. Uw evaluatie geeft een nauwkeurigere schatting.
T,
			'infos' => "Duur: 10 tot 60 minuten naargelang de zone.\nScheer de zone 24 uur voor de sessie.\nDe prijzen gelden per sessie.",
			'precautions' => "Geen hars, pincet of epilator in de 4 weken ervoor: het haar moet onder de huid aanwezig zijn.\nGeen zon, zonnebank of zelfbruiner in de 4 weken ervoor.\nHoge zonnebescherming gedurende 4 weken erna.\nGeen sauna of intensieve sport gedurende 48 uur.",
			'contre' => "Zwangerschap, uit voorzorg.\nGeneesmiddelen die gevoelig maken voor licht: vraag het uw arts of apotheker.\nHuidige of recente behandeling met isotretinoïne.\nGebruinde huid, letsel of infectie op de zone.\nVoorgeschiedenis van huidkanker, lichtgevoelige epilepsie: eerst medisch advies.\nTatoeage of moedervlek op de zone: die wordt niet behandeld.",
			'faq' => array(
				array( 'Is laserontharing definitief?', 'Niet in strikte zin. De haargroei vermindert langdurig, maar sommige haren kunnen terugkomen en onderhoud vragen.' ),
				array( 'Doet het pijn?', 'Veel mensen vergelijken het met een tikje van een elastiekje. Koeling en goede instellingen beperken het ongemak.' ),
				array( 'Kan ik in de zomer een sessie doen?', 'Dat kan op een huid die niet aan de zon komt, maar in het najaar beginnen is eenvoudiger.' ),
				array( 'Waarom scheren en niet harsen vooraf?', 'De laser heeft het haar in het haarzakje nodig. Hars trekt het uit, scheren laat het zitten.' ),
			),
		),
		'massages'      => array(
			'sensation' => 'Trage bewegingen, druk naar wens', 'suites' => 'Geen nawerking, hou wat rust', 'seances' => 'Eén, wanneer u er zin in hebt',
			'title' => 'Ontspannende massage', 'slug' => 'ontspannende-massage', 'excerpt' => 'Handen, warme olie en stilte. Alleen of met twee, van 30 tot 90 minuten.',
			'seo_title' => 'Ontspannende massage in Bastenaken: duur en prijzen', 'seo_desc' => 'Ontspannende massage in Bastenaken, alleen of met twee, van 30 tot 90 minuten. Verloop, tips, tegenindicaties en prijzen.',
			'practitioner' => 'Door het team van het centrum', 'tarifs' => array( 'Rug, nek en schouders', 'Ontspannende lichaamsmassage', 'Verlengde ontspannende massage', 'Duomassage, prijs voor twee' ),
			'body' => <<<'T'
## Wat is een ontspannende massage?

Een ontspannende massage is een wellnessmassage met olie, met trage en omhullende bewegingen. Ze is gericht op ontspanning en het loslaten van alledaagse spanning. Ze heeft geen medisch doel en vervangt geen kinesitherapie.

## Hoe verloopt een ontspannende massage?

1. We bespreken waar u spanning voelt en welke druk u prettig vindt.
2. U installeert zich in de cabine onder een handdoek die de andere zones bedekt.
3. De massage begint meestal met de rug en volgt daarna de afgesproken volgorde.
4. U staat op uw eigen tempo op, met een glas water of kruidenthee.

## Welke duur kiest u?

- **30 minuten:** voor het bovenlichaam, na een week aan het bureau.
- **60 minuten:** voor het hele lichaam, de juiste keuze voor een eerste keer.
- **90 minuten:** om de tijd te nemen, ook voor voeten, handen en gezicht.
T,
			'infos' => "Vermijd een zware maaltijd in het uur ervoor.\nMeld een allergie voor oliën of parfums.\nCombineer de massage met sauna of jacuzzi om langer te ontspannen.",
			'precautions' => "Drink water na de sessie.\nHoud daarna zo mogelijk een rustig moment vrij.\nZeg het meteen als de druk niet goed zit.",
			'contre' => "Koorts of infectie.\nFlebitis of problemen met de bloedsomloop: eerst medisch advies.\nBlessure, recente operatie of acute ontsteking.\nEerste drie maanden van de zwangerschap; daarna eerst medisch advies.\nUitgebreide of besmettelijke huidaandoening.",
			'faq' => array(
				array( 'Moet ik me uitkleden?', 'U houdt uw ondergoed aan of krijgt een wegwerpslip. Een handdoek bedekt altijd de zones die niet worden gemasseerd.' ),
				array( 'Kunnen we samen gemasseerd worden?', 'Ja, met de duoformule wordt u tegelijk gemasseerd.' ),
				array( 'Kan een massage rugpijn genezen?', 'Onze massages zijn bedoeld om te ontspannen. Raadpleeg bij aanhoudende pijn een arts of kinesitherapeut.' ),
				array( 'Sauna voor of na de massage?', 'Ervoor: de warmte ontspant de spieren en u eindigt met rust.' ),
			),
		),
		'spa'           => array(
			'sensation' => 'Droge warmte, daarna water van 35 – 38 °C', 'suites' => 'Rusten en water drinken', 'seances' => 'Eén bezoek volstaat',
			'title' => 'Spa, sauna en jacuzzi', 'slug' => 'spa-sauna-en-jacuzzi', 'excerpt' => 'De droge warmte van de sauna, de bubbels van de jacuzzi en tijd om niets te doen.',
			'seo_title' => 'Sauna en jacuzzi in Bastenaken: toegang en prijzen', 'seo_desc' => 'Sauna en jacuzzi in Bastenaken, alleen, met twee of met massage. Verloop, veiligheidsregels, duur en prijzen.',
			'practitioner' => 'Op afspraak', 'tarifs' => array( 'Toegang sauna en jacuzzi, per persoon', 'Verlengde toegang, per persoon', 'Duotoegang, prijs voor twee', 'Toegang en ontspannende massage van 60 min' ),
			'body' => <<<'T'
## Wat is het verschil tussen sauna en jacuzzi?

Een sauna is een houten cabine met warme, droge lucht, meestal tussen 70 en 90 °C. Het lichaam zweet en koelt daarna af. Een jacuzzi is een warm bad van ongeveer 35 tot 38 °C, waarin jets het lichaam masseren. De sauna gebruikt u in korte beurten, in de jacuzzi ontspant u langer en zachter.

## Hoe haalt u het meeste uit de spa?

1. Neem een douche en droog u af.
2. Blijf 8 tot 12 minuten in de sauna, zittend of liggend op een handdoek.
3. Koel af onder de douche, te beginnen bij de voeten.
4. Rust minstens tien minuten en drink water.
5. Eindig met 15 tot 20 minuten jacuzzi.

Twee saunabeurten volstaan voor een eerste bezoek.
T,
			'infos' => "Breng een zwempak en slippers mee.\nDouchen is verplicht voor de sauna en voor de jacuzzi.\nReserveren is nodig, zodat het rustig blijft.",
			'precautions' => "Drink water voor en na.\nStap eruit zodra u zich onwel, duizelig of ongemakkelijk voelt.\nKom niet na het drinken van alcohol.\nDoe uw juwelen af: metaal wordt heet.",
			'contre' => "Hartaandoening of moeilijk regelbare bloeddruk: eerst medisch advies.\nZwangerschap: eerst medisch advies.\nKoorts, infectie of open wonde.\nEpilepsie: eerst medisch advies.\nRecente laserontharing of peeling: respecteer de wachttijd.",
			'faq' => array(
				array( 'Hoelang blijft u in een sauna?', 'Acht tot twaalf minuten per beurt volstaat, terwijl u naar uw lichaam luistert. Ga eerder weg als u zich niet goed voelt.' ),
				array( 'Begin ik met de sauna of de jacuzzi?', 'Bij voorkeur met de sauna. Bewaar de jacuzzi voor het einde, na een douche en wat rust.' ),
				array( 'Kunnen we met twee komen?', 'Ja, de duoformule omvat twee uur sauna en jacuzzi voor twee personen.' ),
				array( 'Zijn kinderen toegelaten?', 'De spa is bedoeld voor volwassenen. Neem contact op voordat u met een tiener komt.' ),
			),
		),
		'peeling'       => array(
			'sensation' => 'Tintelingen gedurende enkele minuten', 'suites' => 'Trekkerig gevoel of schilfers gedurende 2 tot 4 dagen', 'seances' => 'Vaak 4, met 2 tot 4 weken ertussen',
			'title' => 'Oppervlakkige peeling', 'slug' => 'oppervlakkige-peeling', 'excerpt' => 'Milde zuren om de huidtextuur te verfijnen en een doffe teint op te frissen, zonder verder te gaan dan het oppervlak.',
			'seo_title' => 'Gezichtspeeling in Bastenaken: verloop en prijzen', 'seo_desc' => 'Oppervlakkige gezichtspeeling in Bastenaken: principe, verloop, mogelijke nawerking, voorzorgen en prijzen. Zonder naalden.',
			'practitioner' => 'Door een schoonheidsspecialiste', 'tarifs' => array( 'Oppervlakkige peeling', 'Oppervlakkige peeling en kalmerend masker', 'Kuur van 4 oppervlakkige peelings' ),
			'body' => <<<'T'
## Wat is een oppervlakkige peeling?

Bij een oppervlakkige peeling brengen we enkele minuten een mild zuur, meestal een fruitzuur, op het gezicht aan. Het maakt dode cellen los en stimuleert de vernieuwing van de buitenste huidlaag. Middeldiepe en diepe peelings zijn medische handelingen: ze horen niet bij deze behandeling.

## Wat mag u verwachten?

- Een huid die gladder aanvoelt.
- Een egalere, stralendere teint.
- Een huid die dagelijkse verzorging beter opneemt.

Een oppervlakkige peeling wist geen diepe rimpels of littekens uit.

## Hoe verloopt de sessie?

1. We bekijken uw huid en de producten die u gebruikt.
2. De huid wordt gereinigd, gevoelige zones worden beschermd.
3. Het zuur werkt enkele minuten in; tintelen is normaal.
4. We neutraliseren het en brengen een kalmerend product en zonnebescherming aan.
T,
			'infos' => "Duur: 45 tot 60 minuten.\nEen kuur telt vaak 4 sessies, met 2 tot 4 weken ertussen.\nDe minst zonnige maanden, van oktober tot maart, zijn het meest geschikt.",
			'precautions' => "Stop 5 tot 7 dagen ervoor met retinol, scrubs en zuren.\nGebruik daarna minstens 4 weken SPF 50.\nTrek geen velletjes los.\nGeen sauna, zwembad of intensieve sport gedurende 48 uur.",
			'contre' => "Huidige of recente behandeling met isotretinoïne.\nKoortsblaas, wonde, eczeem of infectie op de zone.\nGebruinde huid of zonnebrand.\nAllergie voor een van de zuren, ook voor aspirine bij salicylzuur.\nZwangerschap en borstvoeding: eerst medisch advies.\nNeiging tot keloïdlittekens of vlekken na ontsteking: eerst medisch advies.",
			'faq' => array(
				array( 'Vervelt de huid na de sessie?', 'Soms lichtjes, twee tot vier dagen lang. Een eenvoudige vochtinbrengende crème volstaat, zonder scrub.' ),
				array( 'Kan een peeling in de zomer?', 'Liever niet: een pas geëxfolieerde huid is gevoeliger voor de zon en kan vlekken krijgen.' ),
				array( 'Hydrafacial of peeling?', 'Kies Hydrafacial voor hydratatie en onmiddellijk weer verder kunnen, een peeling voor textuur en een egale teint.' ),
				array( 'Hoeveel sessies zijn er nodig?', 'Eén sessie geeft al meer glans. Voor de huidtextuur is een kuur van vier zinvoller.' ),
			),
		),
		'cire'          => array(
			'sensation' => 'Kort prikje bij het verwijderen', 'suites' => 'Gevoelige huid gedurende 24 tot 48 uur', 'seances' => 'Om de 3 tot 5 weken',
			'title' => 'Harsontharing', 'slug' => 'harsontharing', 'excerpt' => 'Meteen een gladde huid, voor drie tot vijf weken, van wenkbrauwen tot volledige benen.',
			'seo_title' => 'Harsontharing in Bastenaken: zones en prijzen', 'seo_desc' => 'Harsontharing in Bastenaken: wenkbrauwen, oksels, bikinilijn, benen, rug. Verloop, tips tegen ingegroeide haren en prijzen.',
			'practitioner' => 'Door een schoonheidsspecialiste', 'tarifs' => array( 'Wenkbrauwen', 'Bovenlip', 'Oksels', 'Klassieke bikinilijn', 'Volledige bikinilijn', 'Onderbenen', 'Volledige benen', 'Rug of borst' ),
			'body' => <<<'T'
## Hoe werkt harsontharing?

Warme hars omhult het haar en verwijdert het met de haarwortel. Het haar groeit meestal na drie tot vijf weken terug, na verloop van tijd soms fijner. Hars is geschikt voor elke haarkleur, ook voor licht haar waarop laser weinig effect heeft.

## Hoe verloopt de sessie?

1. De huid wordt gereinigd en gedroogd.
2. We controleren de temperatuur en brengen de hars aan in de groeirichting.
3. De hars wordt in één snelle beweging verwijderd terwijl we de huid opspannen.
4. Een kalmerende lotion sluit de behandeling af.

## Hoe lang moet het haar zijn?

Vier tot vijf millimeter volstaat, ongeveer twee tot drie weken na het scheren. Te kort haar hecht niet, te lang haar maakt het verwijderen minder comfortabel.
T,
			'infos' => "Duur: 10 tot 45 minuten naargelang de zone.\nDraag losse kleding na een ontharing van bikinilijn of benen.\nHars wordt nooit voor een andere persoon hergebruikt.",
			'precautions' => "Exfolieer zacht 48 uur ervoor, niet op de dag zelf.\nVermijd zon, zwembad, sauna en deodorant met alcohol gedurende 24 tot 48 uur.\nHydrateer dagelijks en exfolieer daarna wekelijks tegen ingegroeide haren.",
			'contre' => "Uitgesproken spataders op de zone.\nBeschadigde, geïrriteerde of verbrande huid.\nRetinol of isotretinoïne: de huid kan scheuren.\nDiabetes of bloedverdunners: eerst medisch advies.\nAllergie voor hars.",
			'faq' => array(
				array( 'Hoelang blijft de huid glad?', 'Gemiddeld drie tot vijf weken, naargelang de zone en de snelheid van de haargroei.' ),
				array( 'Hoe vermijd ik ingegroeide haren?', 'Exfolieer zacht één keer per week, hydrateer dagelijks en vermijd strakke kleding vlak na de sessie.' ),
				array( 'Doet harsen pijn?', 'Het prikt even. Het ongemak neemt vaak af bij regelmatige sessies.' ),
				array( 'Kan ik overstappen van hars naar laser?', 'Ja, op voorwaarde dat u vier weken vooraf stopt met harsen en ondertussen scheert.' ),
			),
		),
		'microneedling' => array(
			'title' => 'Microneedling uitgelegd', 'slug' => 'microneedling-uitgelegd', 'excerpt' => 'Een techniek die microperforaties in de huid maakt. Een voorafgaande evaluatie is nodig.',
			'seo_title' => 'Microneedling: principe, verloop en voorzorgen', 'seo_desc' => 'Microneedling eenvoudig uitgelegd: principe, verloop, nawerking en tegenindicaties. Informatie zonder belofte van resultaat.',
			'practitioner' => '', 'tarifs' => array( 'Gezicht', 'Gezicht, hals en decolleté' ),
			'body' => <<<'T'
## Wat is microneedling?

Bij microneedling gaat een pen met zeer fijne steriele naaldjes over de huid. De microperforaties zetten de natuurlijke herstelmechanismen van de huid in gang. De diepte bepaalt de aard van de handeling en welke professional ze mag uitvoeren.

## Wanneer wordt het overwogen?

De techniek wordt overwogen voor de huidtextuur, bepaalde littekens en fijne lijntjes. Of het zinvol is, hangt af van uw situatie: dat wordt in een gesprek beoordeeld, zonder gegarandeerd resultaat.

## Hoe verloopt de sessie?

1. Een voorafgaand gesprek gaat na of het geschikt is en of er tegenindicaties zijn.
2. De huid wordt ontsmet; de arts kan een verdovende crème voorstellen.
3. De pen, met een steriele wegwerpcartridge, gaat over de zone.
4. Een kalmerend product wordt aangebracht en u krijgt de richtlijnen op papier.
T,
			'infos' => "Duur: 60 tot 75 minuten, voorbereiding inbegrepen.\nRoodheid duurt meestal één tot drie dagen.\nVaak worden meerdere sessies met vier tot zes weken ertussen overwogen.",
			'precautions' => "Geen zon, sauna of intensieve sport in de dagen erna.\nGeen make-up gedurende minstens 24 uur.\nHoge zonnebescherming gedurende vier weken.",
			'contre' => "Ontstoken acne, infectie, herpes of wonde op de zone.\nHuidige of recente behandeling met isotretinoïne.\nNeiging tot keloïdlittekens.\nStollingsstoornis of bloedverdunners.\nZwangerschap.",
			'faq' => array(
				array( 'Is microneedling een medische handeling?', 'Dat hangt af van de diepte en de regelgeving. De Belgische wet regelt esthetische handelingen die door de huid gaan.' ),
				array( 'Wat is de gebruikelijke nawerking?', 'Roodheid en een warm gevoel gedurende één tot drie dagen, soms een lichte zwelling.' ),
			),
		),
		'plasma'        => array(
			'title' => 'Plasma Pen uitgelegd', 'slug' => 'plasma-pen-uitgelegd', 'excerpt' => 'Een pen die kleine warmtepuntjes op het huidoppervlak maakt. Een voorafgaande evaluatie is onmisbaar.',
			'seo_title' => 'Plasma Pen: principe, nawerking en voorzorgen', 'seo_desc' => 'Plasma Pen uitgelegd: principe, verloop, nawerking, risico’s en tegenindicaties. Informatie zonder belofte van resultaat.',
			'practitioner' => '',
			'body' => <<<'T'
## Wat is een Plasma Pen?

Een Plasma Pen is een toestel dat een kleine elektrische boog maakt tussen de punt en de huid. De warmte veroorzaakt minuscule samentrekkingspuntjes aan het oppervlak. Er is geen snede en geen injectie, maar de huid raakt wel beschadigd en moet genezen.

## Wat u moet weten voor u beslist

Er ontstaan kleine korstjes die meestal vijf tot tien dagen blijven. Zwelling komt vaak voor, vooral rond de ogen. Mogelijke risico’s zijn pigmentvlekken, infectie of littekens, vooral bij een getinte tot donkere huid.

## Hoe verloopt de sessie?

1. Een voorafgaand gesprek gaat de geschiktheid en de risico’s na.
2. De arts kan een verdovende crème voorstellen.
3. De puntjes worden één voor één op de afgesproken zone gezet.
4. U krijgt de richtlijnen voor de genezing op papier.
T,
			'infos' => "Reken op een week tot tien dagen zichtbare nawerking.\nNa de genezing volgt een controle.",
			'precautions' => "Krab de korstjes niet weg.\nGeen zon, sauna of zwembad tot alles genezen is.\nHoge zonnebescherming gedurende enkele maanden.",
			'contre' => "Pacemaker of elektronisch implantaat.\nDonkere huid of neiging tot pigmentvlekken.\nNeiging tot keloïdlittekens.\nInfectie of wonde op de zone.\nHuidige of recente behandeling met isotretinoïne.\nZwangerschap en borstvoeding.",
			'faq' => array(
				array( 'Hoelang duurt de nawerking?', 'De korstjes vallen meestal binnen vijf tot tien dagen af. Roodheid kan langer duren.' ),
				array( 'Vervangt Plasma Pen een ooglidcorrectie?', 'Nee. Het zijn verschillende benaderingen, te bespreken met een arts.' ),
			),
		),
		'medecine'      => array(
			'title' => 'Esthetische geneeskunde', 'slug' => 'esthetische-geneeskunde', 'excerpt' => 'Een raadpleging bij een arts om uw vragen te stellen, de opties te begrijpen en zonder haast te beslissen.',
			'seo_title' => 'Raadpleging esthetische geneeskunde in Bastenaken', 'seo_desc' => 'Hoe verloopt een raadpleging esthetische geneeskunde: evaluatie, informatie, bedenktijd en opvolging door een arts.',
			'practitioner' => 'Raadpleging bij een arts',
			'body' => <<<'T'
## Wat is niet-heelkundige esthetische geneeskunde?

Ze omvat medische handelingen, zoals injecties, met als hoofddoel het uiterlijk te veranderen. In België behoudt een wet van 23 mei 2013 ze voor aan bevoegde artsen. Geen enkele van deze handelingen gebeurt door een schoonheidsspecialiste.

## Hoe verloopt de raadpleging?

1. De arts luistert naar uw vraag en verwachtingen.
2. De arts vraagt naar uw voorgeschiedenis en behandelingen, onder het medisch beroepsgeheim.
3. De arts legt de opties uit, ook die om niets te doen, samen met de risico’s en kosten.
4. U neemt de tijd om na te denken voor u beslist.

## Een medische beslissing, geval per geval

De arts kan een handeling weigeren of uitstellen als ze niet bij u past. Geen enkel resultaat kan worden gegarandeerd.
T,
			'infos' => "De raadpleging verplicht u tot geen enkele handeling.\nBreng de lijst van uw geneesmiddelen mee.\nGezondheidsinformatie deelt u alleen met de arts, nooit via het formulier op de site.",
			'faq' => array(
				array( 'Wie voert de handelingen uit?', 'Een arts. De naam en beroepstitel krijgt u voor de raadpleging.' ),
				array( 'Kan ik dezelfde dag beslissen?', 'Neem de tijd die u nodig hebt. U kunt uw vragen stellen en later terugkomen.' ),
				array( 'Worden minderjarigen ontvangen?', 'De Belgische wet legt strikte voorwaarden op voor minderjarigen. De arts licht ze toe.' ),
			),
		),
	),
	'articles'    => array(
		'choisir-soin-visage'       => array(
			'title' => 'Hoe kiest u een gelaatsverzorging?', 'slug' => 'gelaatsverzorging-kiezen', 'excerpt' => 'Vertrek van uw behoefte, niet van de naam van de behandeling. Drie vragen volstaan.',
			'body' => <<<'T'
Om een gelaatsverzorging te kiezen, bepaalt u eerst uw belangrijkste behoefte, dan de hersteltijd die u aanvaardt en ten slotte uw budget over drie maanden. De naam van de behandeling komt als laatste.

## Wat wilt u eerst verbeteren?

- **De huid trekt of mist glans:** een hydraterende behandeling zoals [Hydrafacial](hydrafacial).
- **Doffe teint, onregelmatige huid:** een [oppervlakkige peeling](peeling).
- **U wilt vooral ontspannen:** een manuele verzorging of een [massage](massages).

## Hoeveel tijd hebt u erna?

Na een Hydrafacial kunt u meteen naar buiten. Na een peeling kan de huid twee tot vier dagen schilferen. Reken voor een huwelijk of fotoshoot minstens twee weken marge en probeer dan geen behandeling voor het eerst.

## Wanneer gaat u naar een arts?

Pijnlijke acne, aanhoudende roodheid, een vlek die verandert of een wonde die niet geneest, zijn voor een dermatoloog, niet voor een schoonheidscentrum.

## Ons advies

Begin met één sessie, observeer uw huid twee weken en beslis dan. Een kuur heeft alleen zin als de eerste sessie beviel.
T,
		),
		'hydrafacial-microneedling' => array(
			'title' => 'Hydrafacial of microneedling: wat is het verschil?', 'slug' => 'hydrafacial-of-microneedling', 'excerpt' => 'De ene reinigt en hydrateert het oppervlak, de andere perforeert de huid. Ze beantwoorden aan andere verwachtingen.',
			'body' => <<<'T'
Hydrafacial werkt aan het huidoppervlak, zonder naalden. Microneedling maakt microperforaties en geeft enkele dagen nawerking. Het zijn twee verschillende benaderingen, niet altijd door dezelfde professional uitgevoerd.

## In één oogopslag

| Criterium | Hydrafacial | Microneedling
| Principe | Stroom van serums en zuigkracht | Fijne steriele naalden
| Nawerking | Lichte, korte roodheid | Roodheid gedurende één tot drie dagen
| Frequentie | Om de 4 tot 6 weken als onderhoud | Sessies met 4 tot 6 weken ertussen
| Kader | Schoonheidsbehandeling | Naargelang de diepte, medische handeling

## Hoe beslist u?

Een voorafgaand gesprek bekijkt uw voorgeschiedenis en helpt u kiezen. Geen van beide garandeert een resultaat, en microneedling heeft meer tegenindicaties.
T,
		),
		'preparer-peau'             => array(
			'title' => 'Hoe bereidt u uw huid voor op een behandeling?', 'slug' => 'huid-voorbereiden', 'excerpt' => 'Een week met eenvoudige gewoonten, zodat u met een rustige huid aankomt.',
			'body' => <<<'T'
Uw huid voorbereiden betekent vooral: haar met rust laten. Stop vijf tot zeven dagen vooraf met irriterende producten, vermijd de zon en hydrateer ’s ochtends en ’s avonds.

## De week ervoor

- Stop tijdelijk met retinol, scrubs en exfoliërende zuren.
- Vermijd directe zon en zonnebanken.
- Probeer geen nieuwe producten.
- Wijzig geen voorgeschreven behandeling zonder uw arts te raadplegen.

## Op de dag zelf

Kom zo mogelijk zonder make-up. Noteer de producten die u gebruikt: die lijst helpt ons meer dan een omschrijving van uw huidtype.

## Na de behandeling

Gebruik een milde reiniger, een eenvoudige crème en zonnebescherming. Wacht enkele dagen met uw gebruikelijke actieve producten, of een week na een [peeling](peeling).

## Wat u ons moet melden

Een zwangerschap, allergie, koortsblaas, acnebehandeling of recente zonnebrand kan betekenen dat we de afspraak uitstellen. Laat het ons weten voor u vertrekt.
T,
		),
		'laser-ou-cire'             => array(
			'title' => 'Laser of hars: hoe kiest u?', 'slug' => 'laser-of-hars', 'excerpt' => 'Haarkleur, budget, kalender: de criteria die echt het verschil maken.',
			'body' => <<<'T'
Kies laser als uw haar donker is en u over een jaar meerdere sessies kunt volgen. Kies hars als u meteen resultaat wilt, als uw haar licht is of als u vaak in de zon komt.

## De haarkleur gaat voor

[Laser](laser) richt zich op melanine. Op wit, lichtblond of rood haar werkt hij weinig. [Hars](cire) verwijdert alle haren die lang genoeg zijn.

## Vergelijk budgetten eerlijk

Een lasersessie kost meer dan een harssessie. Vergelijk dus over een langere periode: zes tot acht lasersessies en af en toe onderhoud, tegenover een tiental harsafspraken per jaar. Het verschil hangt af van de zone.

## Uw kalender telt ook

- **Een evenement over twee weken:** hars.
- **Een plan dat in het najaar begint:** laser, met minder zon.
- **Deze maand een zonvakantie:** stel laser uit.

## Kunt u beide combineren?

Niet tegelijk op dezelfde zone: hars verwijdert het haar dat de laser nodig heeft. U kunt wel de oksels met laser behandelen en hars gebruiken voor de wenkbrauwen.
T,
		),
		'preparer-epilation'        => array(
			'title' => 'Hoe bereidt u een ontharing voor?', 'slug' => 'ontharing-voorbereiden', 'excerpt' => 'De juiste voorbereiding hangt af van de methode: wat hars helpt, hindert de laser.',
			'body' => <<<'T'
Laat het haar voor harsen 4 tot 5 millimeter groeien. Doe voor laser het omgekeerde: scheer de zone 24 uur vooraf en trek vier weken lang geen haren uit.

## Voor harsen

- Exfolieer zacht 48 uur vooraf.
- Gebruik op de dag zelf geen crème of olie.
- Vermijd de zon de dag ervoor.

## Voor laser

- Scheer, zonder hars, pincet of epilator gedurende vier weken.
- Vermijd zon en zelfbruiner gedurende vier weken.
- Vraag uw apotheker of een geneesmiddel u gevoelig maakt voor licht.

## In beide gevallen

Draag losse kleding en plan een dag zonder sport of sauna. Verplaats de afspraak als de huid geïrriteerd of beschadigd is.

Vergelijk de methoden op [onze pagina over ontharing](epilation).
T,
		),
		'apres-epilation'           => array(
			'title' => 'Welke voorzorgen neemt u na een ontharing?', 'slug' => 'na-ontharing', 'excerpt' => 'De eerste 48 uur maken het verschil tussen een rustige en een geïrriteerde huid.',
			'body' => <<<'T'
Vermijd gedurende 48 uur na een ontharing warmte, wrijving, parfum en zon. De huid is doorlaatbaarder en raakt snel geïrriteerd.

## De eerste 48 uur

- Was u met lauw water en een mild product.
- Vermijd sauna, jacuzzi, zwembad en intensieve sport.
- Gebruik geen parfum of deodorant met alcohol.
- Kies katoen in plaats van strakke kleding.

## In de weken erna

Exfolieer na het harsen zacht één keer per week en hydrateer dagelijks om ingegroeide haren te beperken. Bescherm de zone na laser vier weken tegen de zon. De haren lijken nog een à twee weken te groeien: ze zijn aan het uitvallen.

## Wanneer vraagt u advies?

Lichte roodheid is een dag of twee normaal. Blaren, toenemende pijn, etter of koorts vragen snel advies van een arts.
T,
		),
		'choisir-massage'           => array(
			'title' => 'Hoe kiest u een massage?', 'slug' => 'massage-kiezen', 'excerpt' => 'Duur, druk, zones: wat u vraagt om echt ontspannen te vertrekken.',
			'body' => <<<'T'
Kies eerst de duur, dan de druk. Een uur met zachte of gemiddelde druk past bij de meeste mensen die voor het eerst komen.

## De duur

Dertig minuten volstaat voor rug, nek en schouders. In zestig minuten wordt het hele lichaam zonder haast gemasseerd. Negentig minuten laat tijd voor voeten, handen en gezicht.

## De druk

Lichte druk helpt u ’s avonds inslapen. Stevigere druk past bij vastzittende schouders, maar mag u nooit de adem benemen. Uw reactie tijdens de sessie is altijd welkom.

## Alleen of met twee

Met een [duomassage](massages) deelt u het moment, elk met eigen druk en voorkeuren.

## Wellness of therapie?

Een ontspannende massage behandelt geen blessure. Aanhoudende pijn, tintelingen of krachtverlies vragen medisch advies.
T,
		),
		'sauna-ou-jacuzzi'          => array(
			'title' => 'Sauna of jacuzzi: wat is het verschil?', 'slug' => 'sauna-of-jacuzzi', 'excerpt' => 'Droge warmte of bubbelbad: wat elk te bieden heeft, en in welke volgorde u ervan geniet.',
			'body' => <<<'T'
De sauna verwarmt de lucht, de jacuzzi verwarmt het water. In de eerste zweet u in korte beurten, in de tweede ontspant u langer dankzij matige warmte en jets.

## Vergelijking

| Criterium | Sauna | Jacuzzi
| Warmte | Droge lucht, 70 tot 90 °C | Water, 35 tot 38 °C
| Aanbevolen duur | 8 tot 12 minuten per beurt | 15 tot 20 minuten
| Gevoel | Intense warmte, dan frisheid | Zweven en massage
| Ideaal voor | Er echt even uit | Zachte ontspanning, met twee

## In welke volgorde?

Douche, sauna, frisse douche, rust en dan jacuzzi. Drink water tussen elke stap.

## Wie moet opletten?

Zwangerschap, een hartaandoening, een moeilijk regelbare bloeddruk of epilepsie vragen medisch advies. Alcohol en warmte gaan niet samen: bewaar het glas voor later.

Formules en prijzen vindt u op de pagina [Spa, sauna en jacuzzi](spa).
T,
		),
		'journee-detente'           => array(
			'title' => 'Hoe plant u een dag ontspanning in Bastenaken?', 'slug' => 'dag-ontspanning-bastenaken', 'excerpt' => 'Een wandeling, een lichte maaltijd en dan de spa: een eenvoudig programma om er in de Ardennen even uit te zijn.',
			'body' => <<<'T'
Voor een geslaagde dag ontspanning in Bastenaken plant u best weinig: ’s ochtends buitenlucht, een lichte maaltijd en ’s middags twee tot drie uur spa en massage.

## ’s Ochtends: wandelen

De omgeving van Bastenaken heeft veld- en boswegen. Eén tot twee uur volstaat. Neem droge kleren mee voor erna.

## ’s Middags: licht eten

Saunawarmte en liggen gaan niet goed samen met een zware maaltijd. Eet minstens een uur vooraf en bewaar alcohol voor de avond.

## In de namiddag: vertragen

1. Kom een kwartier vroeger.
2. Begin met [sauna en jacuzzi](spa), één tot twee uur.
3. Eindig met een [ontspannende massage](massages).

## ’s Avonds: niets plannen

Dat is het moeilijkste en het nuttigste. Een eenvoudig avondmaal, water en een langere nacht verlengen het effect van de dag.

Vergeet niet te [reserveren](reservation), zeker voor een zaterdag of zondag.
T,
		),
	),
);
