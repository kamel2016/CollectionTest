# Audit du 24 décembre 2026

Mesures faites en local avec WordPress 7.2, PHP 8.3 et Polylang 3.9.3. Elles changeront avec l'hébergement : refaites-les en ligne.

## Performance, Lighthouse mobile simulé

| Page | Performance | Accessibilité | Bonnes pratiques | SEO | LCP | CLS | TBT |
|---|---|---|---|---|---|---|---|
| Accueil | 99 | 100 | 100 | 100 | 1,8 s | 0 | 100 ms |
| Hydrafacial | 100 | 100 | 100 | 100 | 1,8 s | 0 | 0 ms |
| Réservation | 100 | 100 | 100 | 100 | 0,9 s | 0 | 0 ms |

Une mesure par page. L'INP demande de vrais visiteurs ; le TBT n'en est qu'une approximation.

## Contrôles

| Contrôle | Résultat |
|---|---|
| Liens internes (155 adresses, trois langues) | Aucun lien cassé |
| Titres en double | Aucun |
| JSON-LD | Syntaxe valide sur toutes les pages |
| Débordement à 320, 375, 768, 1024, 1440 et 1920 px (24 pages) | Aucun |
| Accessibilité axe, WCAG 2.2 AA (24 pages, 2 largeurs) | 1 alerte, sans suite : un lien passe sous la barre mobile fixe à une position de défilement |
| Parcours (réservation, contact, clavier, langues, sans JavaScript) | 18 sur 18 |
| Rank Math actif | Balises et fiche d'établissement non doublées |
| GA4 | Aucun appel avant accord ni après refus |
| Erreurs PHP et JavaScript | Aucune relevée |

axe détecte une partie des problèmes seulement. Aucun test avec un lecteur d'écran n'a été fait.

## Corrigé pendant l'audit

- Menu de bureau dépassant l'écran.
- Contraste insuffisant sur la grande photo d'ambiance.
- Case d'accord qui bougeait au moment du clic.
- Liens vers les articles cassés sur une installation neuve.
- Textes alternatifs restés en français sur les pages anglaises et néerlandaises.

## Pas testé

- Test des résultats enrichis de Google et validateur schema.org : demandent un site en ligne.
- Lecteur d’écran et envoi réel d'e-mails : le serveur local n'en envoie pas. Contenu, destinataire et langue du message de confirmation ont été vérifiés.
- Yoast SEO, Safari, Firefox, téléphones réels.

## Reste à faire

1. Adresse, téléphone et coordonnées : sans eux, la fiche d'établissement est incomplète.
2. Équipe nommée et relecture médicale.
3. Photos réelles.
4. Google Business Profile.
