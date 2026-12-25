<?php
/**
 * Contenu de départ en français.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

return array(
	'menu'        => array( 'centre' => 'Le centre', 'soins-visage' => 'Visage', 'epilation' => 'Épilation', 'spa-bien-etre' => 'Spa et bien-être', 'services' => 'Toutes les prestations', 'medecine' => 'Médecine esthétique', 'guide' => 'Quel soin pour moi ?', 'bons' => 'Bons cadeaux' ),
	'home'        => array(
		'hero'      => array( 'Un écrin de calme au cœur de l’Ardenne', 'Soins du visage, épilation laser, massages et spa à Bastogne. Une seule adresse, et tout le temps qu’il vous faut.', 'Voir les soins', 'Prendre rendez-vous' ),
		'intro'     => array( 'On commence par vous écouter', array( 'Chaque rendez-vous débute par une conversation : votre peau, vos habitudes, ce que vous attendez. Nous vous conseillons ensuite le soin adapté, et nous vous le disons aussi quand il vaut mieux attendre.' ), 'Découvrir le centre' ),
		'signature' => array( 'Nos soins phares' ),
		'guide'     => array( 'De quoi avez-vous envie ?' ),
		'spa'       => array( 'La chaleur du bois, puis l’eau chaude', 'Le sauna, une douche fraîche, un temps de repos et le jacuzzi. Seul, à deux, ou avant un massage.', 'Découvrir le spa' ),
		'expertise' => array(
			'Ce que vous pouvez attendre de nous',
			array(
				array( 'Des rôles clairs', 'Les soins esthétiques sont réalisés par une esthéticienne. Les actes qui relèvent de la médecine sont réservés à un médecin.' ),
				array( 'Des limites annoncées', 'Avant une séance avec appareil, nous expliquons son principe, ce qu’il ne fait pas et le nombre de séances à prévoir.' ),
				array( 'Une hygiène rigoureuse', 'Linge propre pour chaque personne, surfaces désinfectées entre deux rendez-vous et matériel à usage unique dès que le soin le demande.' ),
			),
		),
		'medical'   => array( 'Consultation avec un médecin', 'Certains actes esthétiques sont des actes médicaux. Ils commencent par une consultation, au cours de laquelle le médecin évalue votre demande, vous informe et répond à vos questions.' ),
		'cta'       => array( 'Votre place vous attend', 'Du mardi au dimanche, de 9h à 19h. Choisissez un soin, un jour et une heure : nous vous confirmons le rendez-vous.' ),
	),
	'pages'       => array(
		'accueil'         => array( 'title' => 'Accueil', 'slug' => 'accueil', 'seo_title' => 'Centre esthétique et spa à Bastogne | L’Écrin des Ardennes', 'seo_desc' => 'Soins du visage, épilation laser, massages, sauna et jacuzzi à Bastogne. L’Écrin des Ardennes vous accueille du mardi au dimanche, de 9h à 19h.' ),
		'centre'          => array(
			'title' => 'Un lieu calme, une attention entière', 'slug' => 'notre-centre',
			'excerpt' => 'L’Écrin des Ardennes est un centre esthétique et un spa situé à Bastogne. Vous y trouvez au même endroit les soins du visage, l’épilation, les massages et un espace sauna et jacuzzi.',
			'seo_title' => 'Notre centre esthétique à Bastogne | L’Écrin des Ardennes', 'seo_desc' => 'Découvrez L’Écrin des Ardennes : un centre esthétique et spa à Bastogne, son équipe, sa façon de travailler et ses engagements d’hygiène.',
			'body' => <<<'T'
## Pourquoi un écrin

Un écrin protège ce qui a de la valeur. Nous avons choisi ce mot parce qu’il résume notre idée du soin : un lieu calme, une attention entière et rien de superflu.

## Comment se passe une première visite

1. Vous choisissez un soin, un jour et une heure libre.
2. Nous vous confirmons le rendez-vous par e-mail ou par téléphone.
3. À votre arrivée, nous prenons le temps de parler de votre peau, de vos habitudes et de vos attentes.
4. Nous vous proposons un soin, avec sa durée et son prix, avant de commencer.

## Qui réalise les soins

Les soins esthétiques, l’épilation et les massages sont assurés par l’équipe esthétique du centre. Les actes qui relèvent de la médecine sont réservés à un médecin, qui reçoit d’abord en consultation.

{equipe}

## Nos engagements d’hygiène

- Du linge propre pour chaque personne.
- Des surfaces et appareils désinfectés entre deux rendez-vous.
- Du matériel à usage unique dès que le soin le demande.
- Un contrôle régulier de l’eau du jacuzzi.

## Ce que nous ne faisons pas

Nous ne promettons pas de résultat garanti, et nous ne proposons pas un soin qui ne vous convient pas. Si votre demande relève d’un médecin, nous vous le disons.
T,
		),
		'services'        => array(
			'title' => 'Nos prestations', 'slug' => 'nos-prestations', 'excerpt' => 'Soins du visage, épilation, massages, sauna et jacuzzi : choisissez votre soin, ou demandez-nous conseil.',
			'seo_title' => 'Soins esthétiques et spa à Bastogne : nos prestations', 'seo_desc' => 'Hydrafacial, peeling, épilation laser et cire, massages, sauna et jacuzzi : toutes les prestations de L’Écrin des Ardennes à Bastogne.',
			'body' => <<<'T'
{prestations {"align":"wide"}}

## Vous hésitez entre plusieurs soins ?

Dites-nous ce que vous aimeriez améliorer plutôt que le nom d’un soin. Répondez à [trois questions](guide) pour recevoir un conseil, [écrivez-nous](contact) ou consultez les [questions fréquentes](faq).
T,
		),
		'soins-visage'    => array(
			'title' => 'Soins du visage', 'slug' => 'soins-du-visage', 'excerpt' => 'Nettoyer en profondeur, hydrater, lisser le grain de peau : chaque soin du visage répond à un besoin précis. Voici comment vous y retrouver.',
			'seo_title' => 'Soins du visage à Bastogne : Hydrafacial et peeling', 'seo_desc' => 'Hydrafacial, peeling superficiel : comparez les soins du visage proposés à Bastogne et choisissez selon votre peau, votre temps et vos attentes.',
			'body' => <<<'T'
{prestations {"category":"visage","align":"wide"}}

## Quel soin du visage choisir ?

Partez de votre besoin principal. L’Hydrafacial convient quand la peau manque d’éclat ou d’hydratation et que vous voulez reprendre vos activités aussitôt. Le peeling superficiel s’adresse plutôt à un teint terne ou à un grain de peau irrégulier, avec parfois une légère desquamation les jours suivants.

| Votre besoin | Soin à envisager | Après la séance
| Éclat et hydratation | Hydrafacial | Reprise immédiate, rougeurs légères possibles
| Pores visibles, points noirs | Hydrafacial | Reprise immédiate, rougeurs légères possibles
| Teint terne, grain irrégulier | Peeling superficiel | Tiraillements ou desquamation légère possibles

## Quelles précautions avant un soin du visage ?

Signalez-nous de vive voix un traitement dermatologique, une grossesse, une allergie ou une exposition récente au soleil. Certains soins devront être reportés. Votre médecin reste votre interlocuteur pour toute affection de la peau.

## Pour aller plus loin

- [Comment choisir un soin du visage ?](choisir-soin-visage)
- [Comment préparer sa peau avant un soin ?](preparer-peau)
T,
		),
		'epilation'       => array(
			'title' => 'Nos solutions d’épilation', 'slug' => 'epilation', 'excerpt' => 'Laser pour réduire durablement la pilosité, cire pour un résultat immédiat : les deux méthodes ont leur place, selon votre peau et votre calendrier.',
			'seo_title' => 'Épilation à Bastogne : laser et cire | L’Écrin des Ardennes', 'seo_desc' => 'Épilation laser ou à la cire à Bastogne : différences, nombre de séances, tarifs et conseils pour choisir la méthode qui vous convient.',
			'body' => <<<'T'
{prestations {"category":"epilation","align":"wide"}}

## Laser ou cire : quelle différence ?

La cire retire le poil avec sa racine : la peau est nette tout de suite, et le poil repousse en quelques semaines. Le laser vise le pigment du poil pour freiner sa repousse : il demande plusieurs séances et réduit durablement la pilosité, sans garantir sa disparition totale.

| Critère | Épilation laser | Épilation à la cire
| Résultat | Progressif, sur plusieurs mois | Immédiat
| Fréquence | Séances espacées de 4 à 8 semaines, puis entretien | Toutes les 3 à 5 semaines
| Type de poil | Poils foncés, moins efficace sur poils clairs, roux ou blancs | Tous, à partir de 4 à 5 mm
| Soleil | À éviter avant et après | À éviter 24 à 48 heures
| Entre les séances | Rasage uniquement | Laisser repousser

## Pour aller plus loin

- [Épilation laser ou cire : comment choisir ?](laser-ou-cire)
- [Comment préparer une séance d’épilation ?](preparer-epilation)
- [Quelles précautions après une épilation ?](apres-epilation)
T,
		),
		'spa-bien-etre'   => array(
			'title' => 'Spa et bien-être', 'slug' => 'spa-et-bien-etre', 'excerpt' => 'Sauna, jacuzzi et massages à Bastogne, pour une heure volée à la semaine ou une demi-journée à deux.',
			'seo_title' => 'Spa à Bastogne : sauna, jacuzzi et massages', 'seo_desc' => 'Détente à Bastogne : sauna, jacuzzi et massages relaxants, seul ou à deux. Formules, durées et conseils pour préparer votre visite.',
			'body' => <<<'T'
{prestations {"category":"spa,massage","align":"wide"}}

## Par quoi commencer : sauna, jacuzzi ou massage ?

Un ordre simple fonctionne bien : une douche, le sauna par courtes séances, une douche fraîche, un temps de repos, puis le jacuzzi. Gardez le massage pour la fin : les muscles sont déjà chauds et vous n’avez plus rien d’autre à faire que vous reposer.

## Que prévoir pour votre visite ?

- Un maillot de bain et des sandales.
- Une bouteille d’eau, à boire avant et après.
- Un quart d’heure d’avance pour vous changer sans vous presser.

## Quand vaut-il mieux s’abstenir ?

Demandez l’avis de votre médecin avant de venir au sauna ou au jacuzzi si vous êtes enceinte, si vous avez une maladie cardiaque ou une tension mal équilibrée. Ne venez pas après avoir bu de l’alcool ni en cas de fièvre.

## Pour aller plus loin

- [Comment choisir son massage ?](choisir-massage)
- [Sauna ou jacuzzi : quelles différences ?](sauna-ou-jacuzzi)
- [Comment organiser une journée de détente ?](journee-detente)
T,
		),
		'tarifs'          => array(
			'title' => 'Tarifs', 'slug' => 'tarifs', 'excerpt' => 'Toutes nos formules, avec leur durée et leur prix.',
			'seo_title' => 'Tarifs esthétique, épilation et spa à Bastogne', 'seo_desc' => 'Tarifs des soins du visage, de l’épilation laser et à la cire, des massages et du spa à L’Écrin des Ardennes, Bastogne.',
			'body' => <<<'T'
{tarifs {"align":"wide"}}

## Bon à savoir

Le prix annoncé avant le soin est celui que vous payez. Pour l’épilation laser, un bilan préalable permet d’estimer le nombre de séances. Les actes médicaux ne figurent pas ici : leurs honoraires sont communiqués par le médecin lors de la consultation.
T,
		),
		'reservation'     => array(
			'title' => 'Prendre rendez-vous', 'slug' => 'reservation', 'excerpt' => 'Choisissez un soin, un jour et une heure libre. Nous vous confirmons le rendez-vous par e-mail ou par téléphone.',
			'seo_title' => 'Prendre rendez-vous à Bastogne | L’Écrin des Ardennes', 'seo_desc' => 'Demandez un rendez-vous pour un soin, un massage ou le spa à Bastogne. Ouvert du mardi au dimanche, de 9h à 19h. Sans acompte.',
			'body' => <<<'T'
{rdv}

## Changer ou annuler un rendez-vous

Prévenez-nous dès que possible, idéalement 24 heures à l’avance : le créneau pourra profiter à quelqu’un d’autre. Aucun acompte n’est demandé.
T,
		),
		'guide'           => array(
			'title' => 'Quel soin pour moi ?', 'slug' => 'quel-soin-pour-moi', 'excerpt' => 'Trois questions pour vous orienter. Vos réponses ne sont pas enregistrées.',
			'seo_title' => 'Quel soin choisir ? Trois questions pour vous orienter', 'seo_desc' => 'Hydrafacial, peeling, laser, cire, massage ou spa : répondez à trois questions et recevez un conseil de soin, sans donner aucune donnée personnelle.',
			'body' => <<<'T'
{guide}
T,
		),
		'bons'            => array(
			'title' => 'Bons cadeaux', 'slug' => 'bons-cadeaux', 'excerpt' => 'Offrez un montant ou un soin précis. Le bon arrive par e-mail, prêt à imprimer ou à transférer.',
			'seo_title' => 'Bon cadeau massage, soin ou spa à Bastogne', 'seo_desc' => 'Offrez un massage, un soin du visage ou un moment au spa à Bastogne. Demande en ligne, bon cadeau envoyé par e-mail après règlement.',
			'body' => <<<'T'
## Comment ça marche

1. Vous choisissez un montant ou un soin.
2. Nous vous écrivons pour convenir du règlement. Rien n’est débité en ligne.
3. Une fois le règlement reçu, vous recevez le bon par e-mail, avec un code et sa date d’échéance.

{bon}
T,
		),
		'contact'         => array(
			'title' => 'Contact', 'slug' => 'contact', 'excerpt' => 'Une question sur un soin, un bon cadeau ou une visite à plusieurs ? Écrivez-nous.',
			'seo_title' => 'Contact et accès à Bastogne | L’Écrin des Ardennes', 'seo_desc' => 'Contactez L’Écrin des Ardennes à Bastogne : formulaire, coordonnées et horaires d’ouverture, du mardi au dimanche.',
			'body' => <<<'T'
{coordonnees {"align":"wide"}}

## Écrivez-nous

{contact}
T,
		),
		'faq'             => array(
			'title' => 'Questions fréquentes', 'slug' => 'faq', 'excerpt' => 'Les réponses aux questions qu’on nous pose avant une première visite.',
			'seo_title' => 'Questions fréquentes | L’Écrin des Ardennes, Bastogne', 'seo_desc' => 'Rendez-vous, horaires, préparation d’un soin, spa, consultation médicale : les réponses avant votre visite à L’Écrin des Ardennes.',
			'body' => <<<'T'
## Rendez-vous

? Faut-il prendre rendez-vous ?
Oui. Chaque soin est préparé pour vous, et le spa accueille un nombre limité de personnes. Vous pouvez envoyer une demande en ligne à tout moment ; elle devient ferme quand nous confirmons l’horaire.

? Quels sont les jours d’ouverture ?
Du mardi au dimanche, de 9h à 19h. Le lundi est jour de fermeture.

? Faut-il payer un acompte ?
Non, aucun acompte n’est demandé pour le moment. Vous réglez sur place.

? Comment annuler ou déplacer un rendez-vous ?
Contactez-nous dès que possible, idéalement 24 heures à l’avance. Vous recevez aussi un rappel par e-mail la veille.

? Peut-on offrir un bon cadeau ?
Oui, pour un montant ou pour un soin précis. Faites votre demande sur la page [Bons cadeaux](bons) : nous convenons du règlement avec vous, puis vous recevez le bon par e-mail.

## Soins esthétiques

? Quelle est la différence entre un Hydrafacial et un peeling ?
L’Hydrafacial est un soin réalisé avec un appareil qui nettoie, exfolie légèrement et hydrate en une séance. Le peeling superficiel repose sur l’application d’un acide qui accélère le renouvellement des cellules de surface. Le premier vise surtout l’éclat et l’hydratation, le second le grain et l’uniformité du teint.

? Combien de séances d’épilation laser faut-il prévoir ?
On compte souvent six à huit séances par zone, espacées de quatre à huit semaines, puis un entretien occasionnel. Le nombre exact dépend de la zone, de la couleur des poils et de la peau, et des hormones.

? Quelles précautions prendre avant un soin du visage ?
Évitez le soleil et les gommages dans les jours qui précèdent, et signalez-nous tout traitement dermatologique, allergie ou grossesse. Certains soins devront être adaptés ou reportés.

? Les soins conviennent-ils aux hommes ?
Oui. Les soins du visage, l’épilation, les massages et le spa s’adressent à tous.

## Spa

? Quelle est la différence entre un sauna et un jacuzzi ?
Le sauna est une cabine en bois à chaleur sèche, généralement entre 70 et 90 °C, qui fait transpirer. Le jacuzzi est un bain d’eau chaude, autour de 35 à 38 °C, dont les jets massent le corps. Le premier se pratique par courtes séances, le second offre une détente plus douce.

? Que faut-il apporter au spa ?
Un maillot de bain, des sandales et de l’eau.

## Actes médicaux

? Qui réalise les actes de médecine esthétique ?
Uniquement un médecin, après une consultation. Les esthéticiennes ne réalisent aucune injection.

? Puis-je décrire mes problèmes de santé dans le formulaire ?
Non, n’indiquez aucune information médicale en ligne. Ces questions se traitent de vive voix, ou directement avec le médecin.
T,
		),
		'journal'         => array( 'title' => 'Journal', 'slug' => 'journal', 'excerpt' => 'Des conseils simples pour choisir un soin, s’y préparer et prolonger ses effets.', 'seo_title' => 'Journal beauté et bien-être | L’Écrin des Ardennes', 'seo_desc' => 'Conseils pour choisir un soin du visage, préparer une épilation ou organiser une journée de détente dans les Ardennes.' ),
		'editorial'       => array(
			'title' => 'Politique éditoriale', 'slug' => 'politique-editoriale', 'excerpt' => 'Comment nous écrivons, vérifions et mettons à jour les informations de ce site.',
			'seo_desc' => 'Comment L’Écrin des Ardennes rédige, vérifie et met à jour les informations publiées sur son site.',
			'body' => <<<'T'
## Nos principes

- Nous décrivons les soins tels que nous les pratiquons, avec leurs limites.
- Nous n’annonçons aucun résultat garanti.
- Nous ne publions que des avis réels, avec l’accord de leur auteur.
- Les photographies d’illustration ne représentent pas nécessairement le centre.

## Contenus médicaux

Un contenu qui porte sur un acte médical n’est publié qu’après validation par un professionnel compétent. Quand un contenu a été relu, le nom du relecteur figure en bas de page.

## Mises à jour

La date de dernière mise à jour figure sur chaque fiche de soin et chaque article. Si vous repérez une erreur, [écrivez-nous](contact).

## Une information, pas un avis médical

Les textes de ce site sont généraux. Ils ne remplacent pas l’avis d’un médecin ou d’un pharmacien.
T,
		),
		'mentions'        => array(
			'title' => 'Mentions légales', 'slug' => 'mentions-legales', 'seo_desc' => 'Identité de l’éditeur et de l’hébergeur du site de L’Écrin des Ardennes.',
			'body' => <<<'T'
## Éditeur du site

{legal}

## Actes médicaux

Les actes médicaux sont réalisés sous la responsabilité du médecin qui les pratique. Son identité et son titre professionnel sont communiqués avant toute consultation.

## Propriété intellectuelle

Les textes, le logo et la mise en page de ce site sont protégés. Leur reproduction demande notre accord écrit. Les photographies proviennent de banques d’images sous licence ou du centre.

## Litiges

Le droit belge s’applique. En cas de désaccord, contactez-nous d’abord : nous chercherons une solution. Vous pouvez aussi vous adresser au [Service de médiation pour le consommateur](https://mediationconsommateur.be).
T,
		),
		'confidentialite' => array(
			'title' => 'Politique de confidentialité', 'slug' => 'politique-de-confidentialite', 'excerpt' => 'Quelles données nous recevons, pourquoi, et comment garder la main dessus.',
			'seo_desc' => 'Données collectées par L’Écrin des Ardennes, finalités, durées de conservation et exercice de vos droits.',
			'body' => <<<'T'
## Qui est responsable de vos données

Le responsable du traitement est l’éditeur du site, dont l’identité figure dans les [mentions légales](mentions).

## Les données que nous recevons

- **Demande de rendez-vous :** nom, e-mail, téléphone, soin, jour et heure souhaités, précisions éventuelles.
- **Bon cadeau :** nom, e-mail, téléphone si vous l’indiquez, prénom de la personne qui le reçoit, votre mot.
- **Annonce de l’ouverture :** e-mail uniquement.
- **Formulaire de contact :** nom, e-mail, téléphone si vous l’indiquez, message.

Nous vous demandons de ne transmettre aucune information de santé par ces formulaires.

## Pourquoi nous les utilisons

Nous les utilisons uniquement pour répondre à votre demande et organiser votre rendez-vous. Cela repose sur les démarches que vous nous demandez avant un contrat (article 6.1.b du RGPD). L’annonce de l’ouverture repose sur votre accord, que vous pouvez retirer à tout moment en nous écrivant. Le questionnaire « Quel soin pour moi ? » ne conserve aucune réponse. Nous n’envoyons pas de publicité et nous ne vendons aucune donnée.

## Combien de temps nous les gardons

Les demandes sont supprimées automatiquement douze mois après leur réception. Un bon cadeau est gardé jusqu’à son échéance, et la liste d’annonce jusqu’à l’ouverture du centre, puis elle suit la même règle.

## Qui y a accès

Les personnes du centre chargées des rendez-vous, et notre hébergeur pour les besoins techniques.

## Vos droits

Vous pouvez demander à consulter, corriger, effacer ou recevoir vos données, limiter leur utilisation ou vous y opposer. [Écrivez-nous](contact) : nous répondons dans un délai d’un mois. Vous pouvez aussi introduire une réclamation auprès de l’[Autorité de protection des données](https://www.autoriteprotectiondonnees.be).
T,
		),
		'cookies'         => array(
			'title' => 'Politique des cookies', 'slug' => 'politique-des-cookies', 'seo_desc' => 'Cookies utilisés par le site de L’Écrin des Ardennes et réglage de vos préférences.',
			'body' => <<<'T'
## Cookies nécessaires

Ils font fonctionner le site et ne demandent pas votre accord.

| Nom | Rôle | Durée
| pll_language | Retenir la langue choisie | 1 an
| elysea-consent (stockage local) | Retenir votre choix sur les cookies | 6 mois

## Mesure d’audience

Si un outil de mesure est activé, il ne se lance qu’après votre accord. Vous pouvez changer d’avis à tout moment avec le lien « Gestion des cookies » en bas de page.

## Carte

Le plan d’accès provient d’un service extérieur. Il ne se charge que si vous cliquez sur « Afficher la carte ».
T,
		),
	),
	'prestations' => array(
		'hydrafacial'   => array(
			'sensation' => 'Frais, avec une légère aspiration', 'suites' => 'Reprise immédiate, rougeurs légères possibles', 'seances' => 'Une seule, puis toutes les 4 à 6 semaines si vous le souhaitez',
			'title' => 'Hydrafacial', 'slug' => 'hydrafacial', 'excerpt' => 'Un soin du visage en trois temps qui nettoie, exfolie en douceur et hydrate, sans interrompre votre journée.',
			'seo_title' => 'Hydrafacial à Bastogne : déroulement, durée et tarif', 'seo_desc' => 'Hydrafacial à Bastogne : nettoyage, exfoliation douce et hydratation en 45 à 60 minutes. Déroulement, précautions, tarifs et rendez-vous.',
			'practitioner' => 'Réalisé par une esthéticienne', 'tarifs' => array( 'Soin Signature', 'Soin Deluxe, avec sérum ciblé et masque', 'Cure de 3 soins Signature' ),
			'body' => <<<'T'
## Qu’est-ce que l’Hydrafacial ?

L’Hydrafacial est un soin du visage réalisé avec un appareil qui associe un flux de sérums et une légère aspiration. En une séance, il détache les cellules mortes, vide les pores encombrés et apporte des actifs hydratants. Il ne comporte ni aiguille ni injection.

## Ce que l’on en attend

- Un teint plus frais et une peau plus souple.
- Des pores moins encombrés, notamment sur le nez et le menton.
- Une sensation d’hydratation dès la fin du soin.

L’effet varie d’une personne à l’autre et s’estompe avec le temps. C’est pourquoi beaucoup de personnes renouvellent le soin toutes les quatre à six semaines.

## Comment se déroule la séance ?

1. Nous observons votre peau et choisissons les sérums.
2. Une première étape nettoie et exfolie la surface.
3. L’aspiration douce extrait les impuretés.
4. Des sérums hydratants et antioxydants sont diffusés.
5. Une protection solaire termine le soin si vous sortez aussitôt.
T,
			'infos' => "Durée : 45 minutes pour le soin Signature, 60 minutes pour le Deluxe.\nVenez sans maquillage si possible ; sinon, nous le retirons sur place.\nVous pouvez reprendre vos activités juste après.",
			'precautions' => "Évitez gommages, rétinol et acides pendant les 3 à 5 jours qui précèdent.\nProtégez votre peau du soleil pendant au moins une semaine après.\nAttendez le lendemain pour vous maquiller, si vous le pouvez.",
			'contre' => "Infection, plaie, bouton de fièvre ou poussée inflammatoire sur la zone.\nTraitement par isotrétinoïne en cours ou récent.\nCoup de soleil récent.\nAllergie connue à l’un des composants, notamment aux crustacés selon le sérum utilisé.\nGrossesse : demandez l’avis de votre médecin.",
			'faq' => array(
				array( 'Quelle différence entre Hydrafacial et peeling ?', 'L’Hydrafacial nettoie et hydrate avec un appareil, sans suites particulières. Le peeling applique un acide qui accélère le renouvellement de la surface de la peau et peut provoquer une légère desquamation.' ),
				array( 'L’Hydrafacial fait-il mal ?', 'La plupart des personnes décrivent une sensation de frais et d’aspiration légère. Dites-nous si c’est inconfortable : l’intensité se règle.' ),
				array( 'Combien de temps dure l’effet ?', 'La fraîcheur du teint se remarque surtout pendant les jours qui suivent. Un entretien toutes les quatre à six semaines permet de la prolonger.' ),
				array( 'Convient-il aux peaux sensibles ?', 'Souvent, car les réglages et les sérums s’adaptent. En cas de rosacée, d’eczéma ou de traitement, demandez d’abord l’avis de votre dermatologue.' ),
			),
		),
		'laser'         => array(
			'sensation' => 'Petit claquement d’élastique, peau refroidie', 'suites' => 'Rougeur passagère, pas de soleil pendant 4 semaines', 'seances' => 'Souvent 6 à 8, espacées de 4 à 8 semaines',
			'title' => 'Épilation laser', 'slug' => 'epilation-laser', 'excerpt' => 'Une réduction durable de la pilosité, zone par zone, après un bilan et un essai sur votre peau.',
			'seo_title' => 'Épilation laser à Bastogne : séances, tarifs, conseils', 'seo_desc' => 'Épilation laser à Bastogne : fonctionnement, nombre de séances, précautions et tarifs par zone. Bilan et test préalables offerts.',
			'practitioner' => 'Réalisée par une esthéticienne formée', 'tarifs' => array( 'Bilan et test préalables', 'Lèvre supérieure', 'Aisselles', 'Maillot classique', 'Maillot intégral', 'Demi-jambes', 'Jambes complètes', 'Dos ou torse' ),
			'body' => <<<'T'
## Comment fonctionne l’épilation laser ?

Le laser envoie une lumière que le pigment du poil, la mélanine, absorbe. Elle se transforme en chaleur et abîme le follicule, ce qui freine la repousse. Seuls les poils en phase de croissance réagissent : il faut donc plusieurs séances pour les atteindre tour à tour.

## Une réduction durable, pas une disparition garantie

On parle de réduction durable de la pilosité. Certains poils peuvent repousser, plus fins ou plus clairs, surtout sur les zones sensibles aux hormones. Les poils blancs, roux ou très clairs contiennent peu de mélanine et répondent peu au laser.

## Comment se déroule une séance ?

1. Un bilan vérifie que le laser vous convient, puis nous testons une petite zone.
2. Le jour venu, la zone est nettoyée et vous portez des lunettes de protection.
3. Les impulsions se succèdent, avec un refroidissement de la peau.
4. Nous appliquons un soin apaisant et vous remettons les consignes.

## Combien de séances prévoir ?

Comptez souvent six à huit séances, espacées de quatre à huit semaines selon la zone, puis un entretien occasionnel. Votre bilan donne une estimation plus précise.
T,
			'infos' => "Durée : de 10 à 60 minutes selon la zone.\nRasez la zone 24 heures avant la séance.\nLes tarifs s’entendent par séance.",
			'precautions' => "Pas de cire, de pince ni d’épilateur dans les 4 semaines qui précèdent : le poil doit être présent sous la peau.\nPas de soleil, de cabine ni d’autobronzant dans les 4 semaines qui précèdent.\nProtection solaire élevée pendant 4 semaines après.\nNi sauna ni sport intense pendant 48 heures.",
			'contre' => "Grossesse, par précaution.\nMédicament photosensibilisant : vérifiez avec votre médecin ou votre pharmacien.\nTraitement par isotrétinoïne en cours ou récent.\nPeau bronzée, lésion ou infection sur la zone.\nAntécédent de cancer de la peau, épilepsie photosensible : avis médical préalable.\nTatouage ou grain de beauté sur la zone : il ne sera pas traité.",
			'faq' => array(
				array( 'L’épilation laser est-elle définitive ?', 'Non, pas au sens strict. Elle réduit durablement la pilosité, mais certains poils peuvent revenir et demander un entretien.' ),
				array( 'Est-ce douloureux ?', 'Beaucoup de personnes parlent d’un petit claquement d’élastique. Le refroidissement et les réglages limitent l’inconfort.' ),
				array( 'Peut-on faire une séance en été ?', 'C’est possible sur une peau non exposée, mais il est plus simple de commencer en automne pour éviter le soleil avant et après.' ),
				array( 'Pourquoi raser et ne pas épiler avant ?', 'Le laser a besoin du poil dans son follicule. La cire l’arrache, le rasage le laisse en place.' ),
			),
		),
		'massages'      => array(
			'sensation' => 'Gestes lents, pression à votre goût', 'suites' => 'Aucune suite, gardez un moment calme', 'seances' => 'Une seule, quand vous en avez envie',
			'title' => 'Massages relaxants', 'slug' => 'massages', 'excerpt' => 'Des mains, de l’huile tiède et du silence. Seul ou à deux, de 30 à 90 minutes.',
			'seo_title' => 'Massage relaxant à Bastogne : durées et tarifs', 'seo_desc' => 'Massage relaxant à Bastogne, seul ou en duo, de 30 à 90 minutes. Déroulement, conseils, contre-indications et tarifs.',
			'practitioner' => 'Réalisés par l’équipe du centre', 'tarifs' => array( 'Dos, nuque et épaules', 'Massage relaxant du corps', 'Massage relaxant prolongé', 'Massage en duo, prix pour deux' ),
			'body' => <<<'T'
## Qu’est-ce qu’un massage relaxant ?

Le massage relaxant est un massage de bien-être, à l’huile, fait de gestes lents et enveloppants. Il cherche la détente et le relâchement des tensions ordinaires. Il n’a pas de but médical et ne remplace pas la kinésithérapie.

## Comment se déroule un massage relaxant ?

1. Nous parlons de vos zones de tension et de la pression que vous aimez.
2. Vous vous installez en cabine, sous une serviette qui couvre les zones non massées.
3. Le massage commence en général par le dos, puis suit l’ordre convenu.
4. Vous vous relevez à votre rythme, avec un verre d’eau ou une infusion.

## Quelle durée choisir ?

- **30 minutes :** pour le haut du corps, après une semaine de bureau.
- **60 minutes :** pour l’ensemble du corps, le bon choix pour une première fois.
- **90 minutes :** pour prendre son temps, y compris sur les pieds, les mains et le visage.
T,
			'infos' => "Évitez un repas copieux dans l’heure qui précède.\nSignalez une allergie aux huiles ou aux parfums.\nPour prolonger la détente, associez le massage au sauna ou au jacuzzi.",
			'precautions' => "Buvez de l’eau après la séance.\nGardez un moment calme ensuite, si possible.\nDites-nous aussitôt si la pression ne vous convient pas.",
			'contre' => "Fièvre ou infection.\nPhlébite ou trouble de la circulation : avis médical préalable.\nBlessure, opération récente ou inflammation aiguë.\nPremier trimestre de grossesse ; ensuite, avis médical préalable.\nAffection de la peau étendue ou contagieuse.",
			'faq' => array(
				array( 'Faut-il se déshabiller ?', 'Vous gardez vos sous-vêtements ou nous vous en fournissons un jetable. Une serviette couvre toujours les zones non massées.' ),
				array( 'Peut-on être massés à deux ?', 'Oui, la formule duo permet de recevoir le massage en même temps.' ),
				array( 'Un massage peut-il soigner un mal de dos ?', 'Nos massages visent la détente. Pour une douleur persistante, consultez un médecin ou un kinésithérapeute.' ),
				array( 'Vaut-il mieux aller au sauna avant ou après ?', 'Avant : la chaleur détend les muscles, et vous terminez par le repos.' ),
			),
		),
		'spa'           => array(
			'sensation' => 'Chaleur sèche, puis eau à 35 – 38 °C', 'suites' => 'Repos et eau à boire', 'seances' => 'Une seule suffit',
			'title' => 'Spa, sauna et jacuzzi', 'slug' => 'spa-sauna-jacuzzi', 'excerpt' => 'La chaleur sèche du sauna, les remous du jacuzzi et le temps de ne rien faire.',
			'seo_title' => 'Sauna et jacuzzi à Bastogne : accès, durées, tarifs', 'seo_desc' => 'Sauna et jacuzzi à Bastogne, seul, en duo ou avec un massage. Déroulement, consignes de sécurité, durées et tarifs.',
			'practitioner' => 'Sur rendez-vous', 'tarifs' => array( 'Accès sauna et jacuzzi, par personne', 'Accès prolongé, par personne', 'Accès en duo, prix pour deux', 'Accès et massage relaxant de 60 min' ),
			'body' => <<<'T'
## Quelle différence entre sauna et jacuzzi ?

Le sauna est une cabine en bois où l’air est chaud et sec, en général entre 70 et 90 °C. Le corps transpire, puis se rafraîchit. Le jacuzzi est un bain d’eau chaude, autour de 35 à 38 °C, où des jets massent le corps. Le sauna se pratique par courtes séances, le jacuzzi permet une détente plus longue et plus douce.

## Comment profiter du spa ?

1. Prenez une douche et séchez-vous.
2. Entrez dans le sauna 8 à 12 minutes, assis ou allongé sur une serviette.
3. Rafraîchissez-vous sous la douche, en commençant par les pieds.
4. Reposez-vous au moins dix minutes et buvez de l’eau.
5. Terminez par 15 à 20 minutes de jacuzzi.

Deux passages au sauna suffisent pour une première visite.
T,
			'infos' => "Prévoyez un maillot de bain et des sandales.\nDouche obligatoire avant le sauna et avant le jacuzzi.\nLe spa se réserve, pour préserver le calme du lieu.",
			'precautions' => "Buvez de l’eau avant et après.\nSortez dès que vous ressentez un malaise, un vertige ou un inconfort.\nNe venez pas après avoir bu de l’alcool.\nRetirez vos bijoux : le métal chauffe.",
			'contre' => "Maladie cardiaque ou tension mal équilibrée : avis médical préalable.\nGrossesse : avis médical préalable.\nFièvre, infection ou plaie ouverte.\nÉpilepsie : avis médical préalable.\nÉpilation laser ou peeling récents : attendez le délai indiqué.",
			'faq' => array(
				array( 'Combien de temps rester dans un sauna ?', 'Huit à douze minutes par passage suffisent, en écoutant votre corps. Sortez plus tôt si vous ne vous sentez pas bien.' ),
				array( 'Faut-il commencer par le sauna ou le jacuzzi ?', 'Commencez de préférence par le sauna, puis gardez le jacuzzi pour la fin, après une douche et un temps de repos.' ),
				array( 'Peut-on venir à deux ?', 'Oui, la formule duo couvre deux heures de sauna et de jacuzzi pour deux personnes.' ),
				array( 'Les enfants sont-ils admis ?', 'Le spa est pensé pour les adultes. Contactez-nous avant de venir avec un adolescent.' ),
			),
		),
		'peeling'       => array(
			'sensation' => 'Picotement pendant quelques minutes', 'suites' => 'Tiraillements ou petites peaux pendant 2 à 4 jours', 'seances' => 'Souvent 4, espacées de 2 à 4 semaines',
			'title' => 'Peeling superficiel', 'slug' => 'peeling', 'excerpt' => 'Des acides doux pour lisser le grain de peau et raviver un teint terne, sans aller au-delà de la surface.',
			'seo_title' => 'Peeling du visage à Bastogne : soin superficiel, tarifs', 'seo_desc' => 'Peeling superficiel du visage à Bastogne : principe, déroulement, suites possibles, précautions et tarifs. Soin de surface, sans aiguille.',
			'practitioner' => 'Réalisé par une esthéticienne', 'tarifs' => array( 'Peeling superficiel', 'Peeling superficiel et masque apaisant', 'Cure de 4 peelings superficiels' ),
			'body' => <<<'T'
## Qu’est-ce qu’un peeling superficiel ?

Un peeling superficiel consiste à appliquer sur le visage un acide doux, le plus souvent un acide de fruits, pendant quelques minutes. Il décolle les cellules mortes et stimule le renouvellement de la couche la plus externe de la peau. Les peelings moyens et profonds sont des actes médicaux : ils ne font pas partie de ce soin.

## Ce que l’on en attend

- Un grain de peau plus lisse au toucher.
- Un teint plus uniforme et plus lumineux.
- Une peau qui absorbe mieux les soins quotidiens.

Un peeling superficiel n’efface ni les rides installées ni les cicatrices.

## Comment se déroule la séance ?

1. Nous examinons votre peau et vérifions vos produits habituels.
2. La peau est nettoyée, les zones sensibles protégées.
3. L’acide est posé quelques minutes ; un picotement est normal.
4. Nous le neutralisons, puis appliquons un soin apaisant et une protection solaire.
T,
			'infos' => "Durée : 45 à 60 minutes.\nUne cure compte souvent 4 séances, espacées de 2 à 4 semaines.\nLa saison la moins ensoleillée, d’octobre à mars, est la plus indiquée.",
			'precautions' => "Arrêtez rétinol, gommages et acides 5 à 7 jours avant.\nAprès le soin, protection solaire SPF 50 pendant au moins 4 semaines.\nN’arrachez pas les petites peaux.\nNi sauna, ni piscine, ni sport intense pendant 48 heures.",
			'contre' => "Isotrétinoïne en cours ou récente.\nBouton de fièvre, plaie, eczéma ou infection sur la zone.\nPeau bronzée ou coup de soleil.\nAllergie à l’un des acides utilisés, notamment à l’aspirine pour l’acide salicylique.\nGrossesse et allaitement : avis médical préalable.\nTendance aux cicatrices chéloïdes ou aux taches après inflammation : avis médical préalable.",
			'faq' => array(
				array( 'La peau pèle-t-elle après la séance ?', 'Parfois légèrement, pendant deux à quatre jours. Une crème hydratante simple suffit, sans gommage.' ),
				array( 'Peut-on faire un peeling en été ?', 'Mieux vaut l’éviter : la peau fraîchement exfoliée est plus sensible au soleil et peut se tacher.' ),
				array( 'Hydrafacial ou peeling ?', 'Choisissez l’Hydrafacial pour l’hydratation et une reprise immédiate, le peeling pour le grain de peau et l’uniformité du teint.' ),
				array( 'Combien de séances faut-il ?', 'Une séance donne déjà de l’éclat. Pour le grain de peau, une cure de quatre séances est plus cohérente.' ),
			),
		),
		'cire'          => array(
			'sensation' => 'Pincement bref au retrait', 'suites' => 'Peau sensible pendant 24 à 48 heures', 'seances' => 'Toutes les 3 à 5 semaines',
			'title' => 'Épilation à la cire', 'slug' => 'epilation-cire', 'excerpt' => 'Une peau nette tout de suite, pour trois à cinq semaines, du sourcil aux jambes complètes.',
			'seo_title' => 'Épilation à la cire à Bastogne : zones et tarifs', 'seo_desc' => 'Épilation à la cire à Bastogne : sourcils, aisselles, maillot, jambes, dos. Déroulement, conseils contre les poils incarnés et tarifs.',
			'practitioner' => 'Réalisée par une esthéticienne', 'tarifs' => array( 'Sourcils', 'Lèvre supérieure', 'Aisselles', 'Maillot classique', 'Maillot intégral', 'Demi-jambes', 'Jambes complètes', 'Dos ou torse' ),
			'body' => <<<'T'
## Comment fonctionne l’épilation à la cire ?

La cire tiède enrobe le poil et le retire avec son bulbe. La repousse prend en général trois à cinq semaines, parfois avec un poil plus fin au fil du temps. La cire convient à toutes les couleurs de poils, y compris les poils clairs sur lesquels le laser agit peu.

## Comment se déroule la séance ?

1. La peau est nettoyée et séchée.
2. Nous vérifions la température, puis posons la cire dans le sens du poil.
3. La cire est retirée d’un geste rapide, en tendant la peau.
4. Une lotion apaisante termine le soin.

## Quelle longueur de poil faut-il ?

Quatre à cinq millimètres suffisent, soit deux à trois semaines après un rasage. Un poil trop court n’accroche pas, un poil trop long rend le retrait moins confortable.
T,
			'infos' => "Durée : de 10 à 45 minutes selon la zone.\nPortez des vêtements amples après une épilation du maillot ou des jambes.\nLa cire n’est jamais réutilisée d’une personne à l’autre.",
			'precautions' => "Exfoliez doucement la peau 48 heures avant, pas le jour même.\nÉvitez soleil, piscine, sauna et déodorant alcoolisé pendant 24 à 48 heures.\nHydratez chaque jour, puis exfoliez une fois par semaine contre les poils incarnés.",
			'contre' => "Varices importantes sur la zone.\nPeau lésée, irritée ou brûlée par le soleil.\nRétinol ou isotrétinoïne : la peau peut s’arracher.\nDiabète ou traitement anticoagulant : avis médical préalable.\nAllergie à la cire ou à la résine.",
			'faq' => array(
				array( 'Combien de temps la peau reste-t-elle nette ?', 'Trois à cinq semaines en moyenne, selon la zone et la vitesse de pousse.' ),
				array( 'Comment éviter les poils incarnés ?', 'Exfoliez doucement une fois par semaine, hydratez chaque jour et évitez les vêtements serrés juste après la séance.' ),
				array( 'La cire fait-elle mal ?', 'Le retrait pique brièvement. L’inconfort diminue souvent avec des séances régulières.' ),
				array( 'Peut-on passer de la cire au laser ?', 'Oui, à condition d’arrêter la cire quatre semaines avant et de raser entre-temps.' ),
			),
		),
		'microneedling' => array(
			'title' => 'Microneedling', 'slug' => 'microneedling', 'excerpt' => 'Une technique qui crée des micro-perforations dans la peau. Elle demande une évaluation préalable.',
			'seo_title' => 'Microneedling : principe, déroulement, précautions', 'seo_desc' => 'Le microneedling expliqué simplement : principe, déroulement, suites et contre-indications. Information sans promesse de résultat.',
			'practitioner' => '', 'tarifs' => array( 'Visage', 'Visage, cou et décolleté' ),
			'body' => <<<'T'
## Qu’est-ce que le microneedling ?

Le microneedling consiste à passer sur la peau un stylo muni de très fines aiguilles stériles. Les micro-perforations déclenchent les mécanismes naturels de réparation de la peau. La profondeur utilisée détermine la nature de l’acte et le professionnel habilité à le réaliser.

## Dans quels cas en parle-t-on ?

La technique est évoquée pour la texture de la peau, certaines cicatrices et les ridules. Son intérêt dépend de votre situation : il s’évalue lors d’un entretien, sans résultat garanti.

## Comment se déroule la séance ?

1. Un entretien préalable vérifie l’indication et les contre-indications.
2. La peau est désinfectée ; une crème anesthésiante peut être proposée par le médecin.
3. Le stylo, équipé d’une cartouche stérile à usage unique, est passé sur la zone.
4. Un soin apaisant est appliqué et les consignes sont remises par écrit.
T,
			'infos' => "Durée : 60 à 75 minutes, préparation comprise.\nLes rougeurs durent en général de un à trois jours.\nPlusieurs séances espacées de quatre à six semaines sont souvent envisagées.",
			'precautions' => "Ni soleil, ni sauna, ni sport intense pendant les jours qui suivent.\nPas de maquillage pendant au moins 24 heures.\nProtection solaire élevée pendant quatre semaines.",
			'contre' => "Acné inflammatoire, infection, herpès ou plaie sur la zone.\nIsotrétinoïne en cours ou récente.\nTendance aux cicatrices chéloïdes.\nTrouble de la coagulation ou traitement anticoagulant.\nGrossesse.",
			'faq' => array(
				array( 'Le microneedling est-il un acte médical ?', 'Cela dépend de la profondeur et de la réglementation. La loi belge encadre les actes esthétiques qui traversent la peau.' ),
				array( 'Quelles sont les suites habituelles ?', 'Des rougeurs et une sensation d’échauffement pendant un à trois jours, parfois un léger gonflement.' ),
			),
		),
		'plasma'        => array(
			'title' => 'Plasma Pen', 'slug' => 'plasma-pen', 'excerpt' => 'Un stylo qui produit de petits points de chaleur à la surface de la peau. Une évaluation préalable est indispensable.',
			'seo_title' => 'Plasma Pen : principe, suites et précautions', 'seo_desc' => 'Le Plasma Pen expliqué : principe, déroulement, suites, risques et contre-indications. Information sans promesse de résultat.',
			'practitioner' => '',
			'body' => <<<'T'
## Qu’est-ce que le Plasma Pen ?

Le Plasma Pen est un appareil qui crée un petit arc électrique entre sa pointe et la peau. La chaleur produit de minuscules points de rétraction en surface. Il n’y a ni incision ni injection, mais la peau est bien lésée et doit cicatriser.

## Ce qu’il faut savoir avant de se décider

De petites croûtes apparaissent et persistent en général de cinq à dix jours. Un gonflement est fréquent, surtout autour des yeux. Les risques comprennent des taches pigmentaires, une infection ou une cicatrice, en particulier sur les peaux mates à foncées.

## Comment se déroule la séance ?

1. Un entretien préalable vérifie l’indication et les risques.
2. Une crème anesthésiante peut être proposée par le médecin.
3. Les points sont réalisés un à un sur la zone convenue.
4. Les consignes de cicatrisation sont remises par écrit.
T,
			'infos' => "Prévoyez une semaine à dix jours de suites visibles.\nUn contrôle est prévu après cicatrisation.",
			'precautions' => "N’arrachez pas les croûtes.\nNi soleil, ni sauna, ni piscine jusqu’à cicatrisation complète.\nProtection solaire élevée pendant plusieurs mois.",
			'contre' => "Stimulateur cardiaque ou implant électronique.\nPeau foncée ou tendance aux taches pigmentaires.\nTendance aux cicatrices chéloïdes.\nInfection ou plaie sur la zone.\nIsotrétinoïne en cours ou récente.\nGrossesse et allaitement.",
			'faq' => array(
				array( 'Combien de temps durent les suites ?', 'Les croûtes tombent en général en cinq à dix jours. Une rougeur peut durer plus longtemps.' ),
				array( 'Le Plasma Pen remplace-t-il une chirurgie des paupières ?', 'Non. Ce sont des démarches différentes, à discuter avec un médecin.' ),
			),
		),
		'medecine'      => array(
			'title' => 'Médecine esthétique', 'slug' => 'medecine-esthetique', 'excerpt' => 'Une consultation avec un médecin pour poser vos questions, comprendre les options et décider sans précipitation.',
			'seo_title' => 'Consultation de médecine esthétique à Bastogne', 'seo_desc' => 'Comment se déroule une consultation de médecine esthétique : évaluation, information, délai de réflexion et suivi par un médecin.',
			'practitioner' => 'Consultation avec un médecin',
			'body' => <<<'T'
## Qu’est-ce que la médecine esthétique non chirurgicale ?

Elle regroupe des actes médicaux, comme les injections, dont le but principal est de modifier l’apparence. En Belgique, une loi du 23 mai 2013 les réserve à des médecins qualifiés. Aucun de ces actes n’est réalisé par une esthéticienne.

## Comment se déroule la consultation ?

1. Le médecin écoute votre demande et vos attentes.
2. Il s’informe de vos antécédents et de vos traitements, dans le cadre du secret médical.
3. Il explique les options, dont celle de ne rien faire, ainsi que les risques et les coûts.
4. Vous prenez le temps de réfléchir avant toute décision.

## Une décision médicale, au cas par cas

Le médecin peut refuser ou reporter un acte s’il ne vous convient pas. Aucun résultat ne peut être garanti.
T,
			'infos' => "La consultation ne vous engage à aucun acte.\nApportez la liste de vos médicaments.\nLes informations de santé se transmettent uniquement au médecin, jamais par le formulaire du site.",
			'faq' => array(
				array( 'Qui réalise les actes ?', 'Un médecin. Son nom et son titre professionnel vous sont communiqués avant la consultation.' ),
				array( 'Peut-on décider le jour même ?', 'Prenez le temps qu’il vous faut. Vous pouvez poser vos questions et revenir plus tard.' ),
				array( 'Les mineurs sont-ils reçus ?', 'La loi belge impose des conditions strictes pour les mineurs. Le médecin vous les précisera.' ),
			),
		),
	),
	'articles'    => array(
		'choisir-soin-visage'       => array(
			'title' => 'Comment choisir un soin du visage ?', 'slug' => 'comment-choisir-soin-visage', 'excerpt' => 'Partez de votre besoin, pas du nom du soin. Trois questions suffisent pour s’orienter.',
			'body' => <<<'T'
Pour choisir un soin du visage, identifiez d’abord votre besoin principal, puis le temps de récupération que vous acceptez, enfin votre budget sur trois mois. Le nom du soin vient en dernier.

## Que voulez-vous améliorer en premier ?

- **La peau tiraille ou manque d’éclat :** un soin hydratant comme l’[Hydrafacial](hydrafacial).
- **Le teint est terne, le grain irrégulier :** un [peeling superficiel](peeling).
- **Vous voulez surtout vous détendre :** un soin manuel ou un [massage](massages).

## De combien de temps disposez-vous après ?

Un Hydrafacial permet de sortir aussitôt. Un peeling peut laisser une peau qui pèle deux à quatre jours. Avant un mariage ou une photo, prévoyez au moins deux semaines de marge et évitez d’essayer un soin pour la première fois.

## Quand faut-il voir un médecin ?

Une acné douloureuse, une rougeur persistante, une tache qui change ou une plaie qui ne guérit pas relèvent d’un dermatologue, pas d’un centre esthétique.

## Notre conseil

Commencez par une seule séance, observez votre peau pendant deux semaines, puis décidez. Une cure n’a de sens que si la première séance vous a convenu.
T,
		),
		'hydrafacial-microneedling' => array(
			'title' => 'Hydrafacial ou microneedling : quelles différences ?', 'slug' => 'hydrafacial-ou-microneedling', 'excerpt' => 'L’un nettoie et hydrate en surface, l’autre perfore la peau. Ils ne répondent pas aux mêmes attentes.',
			'body' => <<<'T'
L’Hydrafacial agit à la surface de la peau, sans aiguille. Le microneedling crée des micro-perforations et entraîne des suites de quelques jours. Ce sont deux démarches différentes, qui ne relèvent pas toujours du même professionnel.

## En un coup d’œil

| Critère | Hydrafacial | Microneedling
| Principe | Flux de sérums et aspiration | Fines aiguilles stériles
| Suites | Rougeurs légères et brèves | Rougeurs de un à trois jours
| Fréquence | Toutes les 4 à 6 semaines en entretien | Séances espacées de 4 à 6 semaines
| Cadre | Soin esthétique | Selon la profondeur, acte médical

## Comment décider ?

Un entretien préalable permet de vérifier vos antécédents et de choisir. Aucun des deux ne garantit un résultat, et le microneedling comporte plus de contre-indications.
T,
		),
		'preparer-peau'             => array(
			'title' => 'Comment préparer sa peau avant un soin ?', 'slug' => 'preparer-peau-avant-soin', 'excerpt' => 'Une semaine de gestes simples pour arriver avec une peau calme.',
			'body' => <<<'T'
Pour préparer sa peau, il faut surtout la laisser tranquille : arrêtez les produits irritants cinq à sept jours avant le soin, évitez le soleil et hydratez matin et soir.

## La semaine qui précède

- Suspendez rétinol, gommages et acides exfoliants.
- Évitez le soleil direct et les cabines de bronzage.
- N’essayez aucun nouveau produit.
- Ne modifiez pas un traitement prescrit sans l’avis de votre médecin.

## Le jour même

Venez sans maquillage si possible. Notez les produits que vous utilisez : cette liste nous aide davantage qu’une description de votre type de peau.

## Après le soin

Utilisez un nettoyant doux, une crème simple et une protection solaire. Attendez quelques jours avant de reprendre vos actifs habituels, une semaine après un [peeling](peeling).

## Ce qu’il faut nous signaler

Une grossesse, une allergie, un bouton de fièvre, un traitement contre l’acné ou un coup de soleil récent peuvent conduire à reporter le rendez-vous. Appelez-nous plutôt que de vous déplacer pour rien.
T,
		),
		'laser-ou-cire'             => array(
			'title' => 'Épilation laser ou cire : comment choisir ?', 'slug' => 'epilation-laser-ou-cire', 'excerpt' => 'Couleur du poil, budget, calendrier : les critères qui départagent vraiment les deux méthodes.',
			'body' => <<<'T'
Choisissez le laser si vos poils sont foncés et que vous pouvez suivre plusieurs séances sur une année. Choisissez la cire si vous voulez un résultat immédiat, si vos poils sont clairs ou si vous vous exposez souvent au soleil.

## La couleur du poil passe avant tout

Le [laser](laser) vise la mélanine. Sur un poil blanc, blond clair ou roux, il agit peu. La [cire](cire), elle, retire tous les poils assez longs.

## Comparer les budgets honnêtement

Une séance de laser coûte plus cher qu’une séance de cire. Comparez donc sur la durée : six à huit séances de laser et un entretien occasionnel, face à une dizaine de rendez-vous de cire par an. L’écart dépend de la zone.

## Votre calendrier compte aussi

- **Un événement dans deux semaines :** la cire.
- **Un projet qui commence en automne :** le laser, avec moins de soleil.
- **Des vacances au soleil dans le mois :** reportez le laser.

## Peut-on combiner les deux ?

Pas sur la même zone au même moment : la cire retire le poil dont le laser a besoin. Vous pouvez en revanche traiter les aisselles au laser et garder la cire pour les sourcils.
T,
		),
		'preparer-epilation'        => array(
			'title' => 'Comment préparer une séance d’épilation ?', 'slug' => 'preparer-seance-epilation', 'excerpt' => 'La bonne préparation dépend de la méthode : ce qui aide la cire gêne le laser.',
			'body' => <<<'T'
Avant la cire, laissez pousser le poil jusqu’à 4 ou 5 millimètres. Avant le laser, faites l’inverse : rasez la zone 24 heures plus tôt et n’arrachez aucun poil pendant quatre semaines.

## Avant la cire

- Exfoliez doucement 48 heures avant.
- N’appliquez ni crème ni huile le jour même.
- Évitez le soleil la veille.

## Avant le laser

- Rasez, sans cire, pince ni épilateur électrique depuis quatre semaines.
- Évitez le soleil et l’autobronzant pendant quatre semaines.
- Vérifiez auprès de votre pharmacien si un médicament vous rend sensible à la lumière.

## Dans les deux cas

Portez des vêtements amples et prévoyez une journée sans sport ni sauna. Si la peau est irritée ou lésée, déplacez le rendez-vous.

Pour comparer les méthodes, lisez [notre page consacrée à l’épilation](epilation).
T,
		),
		'apres-epilation'           => array(
			'title' => 'Quelles précautions après une épilation ?', 'slug' => 'precautions-apres-epilation', 'excerpt' => 'Les 48 premières heures font la différence entre une peau apaisée et une peau irritée.',
			'body' => <<<'T'
Pendant les 48 heures qui suivent une épilation, évitez la chaleur, les frottements, le parfum et le soleil. La peau est plus perméable et s’irrite facilement.

## Les 48 premières heures

- Lavez-vous à l’eau tiède, avec un produit doux.
- Évitez sauna, jacuzzi, piscine et sport intense.
- N’appliquez ni parfum ni déodorant alcoolisé.
- Choisissez du coton plutôt que des vêtements serrés.

## Dans les semaines suivantes

Après la cire, exfoliez doucement une fois par semaine et hydratez chaque jour pour limiter les poils incarnés. Après le laser, protégez la zone du soleil pendant quatre semaines. Les poils semblent pousser pendant une à deux semaines : ils sont en train de tomber.

## Quand demander un avis ?

Une rougeur légère est normale pendant un jour ou deux. Des cloques, une douleur qui augmente, du pus ou de la fièvre demandent l’avis rapide d’un médecin.
T,
		),
		'choisir-massage'           => array(
			'title' => 'Comment choisir son massage ?', 'slug' => 'comment-choisir-massage', 'excerpt' => 'Durée, pression, zones : quoi demander pour repartir vraiment détendu.',
			'body' => <<<'T'
Pour choisir un massage, décidez d’abord de la durée, puis de la pression. Une heure à pression douce ou moyenne convient à la plupart des premières fois.

## La durée

Trente minutes suffisent pour le dos, la nuque et les épaules. En soixante minutes, tout le corps est massé sans hâte. Quatre-vingt-dix minutes laissent du temps aux pieds, aux mains et au visage.

## La pression

Une pression légère aide à s’endormir le soir. Une pression plus appuyée convient aux épaules nouées, mais elle ne devrait jamais couper le souffle. Votre avis pendant la séance est toujours bienvenu.

## Seul ou à deux

Le [massage en duo](massages) permet de partager le moment, chacun gardant sa pression et ses préférences.

## Bien-être ou thérapie ?

Un massage relaxant ne traite pas une blessure. Une douleur qui dure, des fourmillements ou une perte de force demandent un avis médical.
T,
		),
		'sauna-ou-jacuzzi'          => array(
			'title' => 'Sauna ou jacuzzi : quelles différences ?', 'slug' => 'sauna-ou-jacuzzi', 'excerpt' => 'Chaleur sèche ou bain à remous : ce que chacun apporte, et dans quel ordre en profiter.',
			'body' => <<<'T'
Le sauna chauffe l’air, le jacuzzi chauffe l’eau. Le premier fait transpirer par courtes séances, le second détend plus longtemps grâce à la chaleur modérée et aux jets.

## Comparaison

| Critère | Sauna | Jacuzzi
| Chaleur | Air sec, 70 à 90 °C | Eau, 35 à 38 °C
| Durée conseillée | 8 à 12 minutes par passage | 15 à 20 minutes
| Sensation | Chaleur intense, puis fraîcheur | Flottement et massage
| Idéal pour | Un vrai temps de coupure | Une détente douce, à deux

## Dans quel ordre ?

Douche, sauna, douche fraîche, repos, puis jacuzzi. Buvez de l’eau entre chaque étape.

## Qui doit être prudent ?

La grossesse, une maladie cardiaque, une tension mal équilibrée ou l’épilepsie demandent un avis médical. L’alcool et la chaleur ne font pas bon ménage : gardez le verre pour plus tard.

Les formules et les horaires se trouvent sur la page [Spa, sauna et jacuzzi](spa).
T,
		),
		'journee-detente'           => array(
			'title' => 'Comment organiser une journée de détente à Bastogne ?', 'slug' => 'journee-detente-bastogne', 'excerpt' => 'Une marche, un repas léger, puis le spa : un programme simple pour une vraie coupure en Ardenne.',
			'body' => <<<'T'
Pour une journée de détente réussie à Bastogne, prévoyez peu de choses : une activité au grand air le matin, un repas léger, puis deux à trois heures de spa et de massage l’après-midi.

## Le matin : marcher

Les environs de Bastogne offrent des chemins de campagne et de forêt. Une à deux heures de marche suffisent. Emportez des vêtements secs pour la suite.

## Le midi : manger léger

La chaleur du sauna et la position allongée se marient mal avec un repas copieux. Terminez de manger au moins une heure avant, et gardez l’alcool pour le soir.

## L’après-midi : ralentir

1. Arrivez un quart d’heure en avance.
2. Commencez par le [sauna et le jacuzzi](spa), pendant une à deux heures.
3. Terminez par un [massage relaxant](massages).

## Le soir : ne rien prévoir

C’est la partie la plus difficile et la plus utile. Un dîner simple, de l’eau et une nuit plus longue prolongent l’effet de la journée.

Pensez à [réserver](reservation), surtout pour un samedi ou un dimanche.
T,
		),
	),
);
