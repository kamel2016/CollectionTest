# Audit du 25 décembre 2026

Mesures faites en local avec WordPress 7.2, PHP 8.3 et Polylang 3.9.3. Elles changeront avec l'hébergement : refaites-les en ligne.

## Performance, Lighthouse mobile simulé

| Page | Performance | Accessibilité | Bonnes pratiques | SEO | LCP | CLS | TBT |
|---|---|---|---|---|---|---|---|
| Accueil | 99 | 100 | 100 | 100 | 1,8 s | 0 | 10 ms |
| Hydrafacial | 100 | 100 | 100 | 100 | 1,7 s | 0 | 0 ms |
| Spa | 99 | 100 | 100 | 100 | 1,8 s | 0,004 | 0 ms |

Une mesure par page. L'INP demande de vrais visiteurs ; le TBT n'en est qu'une approximation.

## Contrôles

| Contrôle | Résultat |
|---|---|
| Liens internes, trois langues | Aucun lien cassé ni redirigé |
| Titres en double | Aucun |
| JSON-LD | Syntaxe valide sur toutes les pages |
| Débordement à 320, 375, 768, 1024, 1440 et 1920 px | Aucun |
| Zoom 400 %, texte à 200 %, espacement de texte élargi | Aucun débordement ni texte coupé |
| Accessibilité axe, WCAG 2.2 AA (2 largeurs) | Alertes `target-size` sans suite : un élément passe sous la barre mobile fixe à une position de défilement |
| Parcours, mode ouverture prochaine | 31 sur 31 |
| Parcours, centre ouvert, dont deux envois simultanés pour la même heure | 37 sur 37 |
| Règles des créneaux, bons, rappels et guide | 31 sur 31 |
| GA4 | Aucun appel avant accord ni après refus |
| Rank Math actif (première version, 24 décembre) | Balises et fiche d'établissement non doublées |

axe détecte une partie des problèmes seulement. Aucun test avec un lecteur d'écran n'a été fait.

## Corrigé pendant l'audit

- Coordonnées, tarifs, cartes de soins et formulaire de contact absents des pages intérieures.
- Liens anglais et néerlandais écrits sans leur langue, donc redirigés.
- Menu néerlandais trop large entre 1200 et 1280 px.
- Menu de bureau dépassant l'écran.
- Contraste insuffisant sur la grande photo d'ambiance.
- Case d'accord qui bougeait au moment du clic.
- Liens vers les articles cassés sur une installation neuve.
- Textes alternatifs restés en français sur les pages anglaises et néerlandaises.

## Pas testé

- Test des résultats enrichis de Google et validateur schema.org : demandent un site en ligne.
- Lecteur d’écran et envoi réel d'e-mails : le serveur local n'en envoie pas. Contenu, destinataire et langue des messages ont été vérifiés.
- Yoast SEO, Safari, Firefox, téléphones réels.

## Reste à faire

1. Adresse, téléphone et coordonnées : sans eux, la fiche d'établissement est incomplète.
2. Équipe nommée et relecture médicale.
3. Photos réelles.
4. Google Business Profile.
