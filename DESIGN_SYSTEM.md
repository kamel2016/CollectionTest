# Design system

## Idée directrice

Un écrin protège ce qui a de la valeur. Le site reprend cette idée par **un filet doré ouvert à un angle**, comme un couvercle soulevé. Il encadre la photo de présentation et le panneau des tarifs, et forme le logo provisoire avec une ligne de relief ardennais. Tout le reste est calme : photos, espace, typographie.

Le deuxième motif, des courbes de relief, n'apparaît qu'une fois, dans la section « Ce que vous pouvez attendre de nous ».

## Couleurs

| Nom | Valeur | Usage |
|---|---|---|
| Ivoire | `#F8F5F0` | Fond principal |
| Beige champagne | `#E8DED0` | Fonds de section, séparations |
| Taupe | `#A89988` | Décor uniquement |
| Taupe foncé | `#655A4E` | Texte secondaire |
| Noir doux | `#242424` | Texte, boutons, pied de page |
| Blanc | `#FFFFFF` | Champs, sous-menus |
| Doré | `#B89B72` | Filets et décor uniquement |
| Doré foncé | `#7A5F37` | Prix, marqueurs, survol |

Les deux teintes foncées complètent la palette du client : le doré et le taupe d'origine sont trop peu contrastés pour du texte.

## Typographie

- **Cormorant Garamond** pour les titres, graisse 400 à 600.
- **Manrope** pour les textes et l'interface.
- Polices variables hébergées dans le thème, licence OFL. Des polices de repli ajustées limitent le décalage au chargement.
- Les tailles sont définies dans `theme.json`, avec adaptation à la largeur d'écran.

## Règles

- Un texte de corps ne dépasse pas 44 rem de large.
- Pas de sur-titres, de majuscules décoratives ni de flèches dans les boutons.
- Angles droits partout. Pas d'ombre portée.
- Une seule animation au chargement : l'ouverture de la photo d'accueil. Elle est désactivée si le visiteur préfère moins de mouvement.
- Un bouton dit ce qu'il fait, avec les mêmes mots partout : « Prendre rendez-vous », ou « Être prévenu de l'ouverture » avant l'ouverture.
- Les largeurs de bascule sont en `em` : la mise en page suit aussi la taille de texte choisie par le visiteur. Le menu complet apparaît à partir de 80em (1280 px).

## Composants

| Composant | Où | Fichier |
|---|---|---|
| Bannière, texte et photo, soins signature, questions, appel | Compositions de l'éditeur | `patterns/` |
| Soins phares, guide, heures libres, bon cadeau, résumé du soin | Accueil, fiches, réservation | plugin, `blocks.php`, `guide.php`, `slots.php`, `vouchers.php` |
| Carte de soin, tarifs, avis, équipe, coordonnées, formulaires | Blocs « Élyséa » | plugin, `includes/blocks.php` |
| En-tête, menu, pied de page, barre mobile | Toutes les pages | `header.php`, `footer.php` |

Styles : `wp-content/themes/elysea-premium/assets/css/theme.css`.
