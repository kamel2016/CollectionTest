# L'Écrin des Ardennes

Site WordPress d'un centre esthétique et spa à Bastogne, en français, anglais et néerlandais.

| Dossier | Contenu |
|---|---|
| `wp-content/themes/elysea-premium` | Thème : apparence, gabarits, polices, compositions |
| `wp-content/plugins/elysea-core` | Plugin : prestations, rendez-vous, SEO, cookies, contenus de départ |
| `tests` | Tests dans un vrai navigateur |
| `bin/build.sh` | Crée les archives à installer |

Le contenu et les demandes vivent dans le plugin : changer de thème ne fait rien perdre.

## Essayer sans hébergement

[Ouvrir le site dans WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/kamel2016/CollectionTest/claude/quirky-euler-qdfflp/blueprint.json). Un WordPress temporaire s'installe dans le navigateur, administration comprise. Les e-mails ne partent pas, et les modifications peuvent être perdues à la fermeture. Le lien suit la branche indiquée dans `blueprint.json`.

## Prérequis

WordPress 6.6 ou plus (testé avec 7.2), PHP 8.2 ou plus (testé avec 8.3), MySQL ou MariaDB. Une seule extension tierce : [Polylang](https://wordpress.org/plugins/polylang/), gratuite.

## Installation

1. `./bin/build.sh` crée `dist/elysea-premium.zip` et `dist/elysea-core.zip`.
2. Apparence › Thèmes : installez et **activez d'abord** le thème.
3. Extensions : installez et activez Polylang, puis `elysea-core.zip`. Passez l'assistant de Polylang.
4. Réglages › Centre esthétique : cliquez sur le bouton de création des contenus de départ.

Il crée les langues, pages, prestations, articles, menus et images. Le relancer ne modifie pas un contenu existant.

Avec WP-CLI, dans cet ordre :

```sh
wp language core install fr_FR && wp site switch-language fr_FR
wp theme activate elysea-premium
wp plugin install polylang --activate
wp plugin activate elysea-core
wp elysea seed
```

En local : `docker compose up -d`, puis http://localhost:8080. Ce fichier n'a pas été exécuté pendant le développement, faute de Docker ; le site a tourné sur PHP et MariaDB installés directement.

## Tests

```sh
npm install && npx playwright install chromium
npm test          # parcours : inscription ou réservation, bons, contact, menus, langues
npm run audit     # 27 pages, 6 largeurs, accessibilité axe, zoom 400 %, texte agrandi
npm run liens     # liens internes, titres, JSON-LD, images
wp eval-file tests/logique.php   # créneaux, bons cadeaux, rappels, guide
```

`npm test` s'adapte au mode du site. Pour tester la réservation, décochez « Ouverture prochaine » dans Réglages › Centre esthétique.

`SITE_URL` change l'adresse testée. `npm test` envoie de vraies demandes : ne le lancez pas sur le site en ligne. Le formulaire accepte 6 envois par heure et par adresse IP.

## Autres documents

[Guide d'administration](ADMIN_GUIDE.md), [brief et points à fournir](PROJECT_BRIEF.md), [design](DESIGN_SYSTEM.md), [mise en ligne](DEPLOYMENT.md), [images](IMAGE_SOURCES.md), [stratégie SEO](SEO_GEO_STRATEGY.md), [audit](SEO_GEO_AUDIT.md).
