# Mise en ligne

## Choisir

- **Domaine :** par exemple `lecrindesardennes.be`. Disponibilité non vérifiée.
- **Hébergement :** PHP 8.2 ou plus, HTTPS, sauvegardes quotidiennes, serveur dans l'Union européenne.
- **SMTP :** indispensable pour que les e-mails arrivent. Utilisez celui de l'hébergeur avec une extension SMTP, et activez SPF, DKIM et DMARC sur le domaine.

## Étapes

1. Installez WordPress, puis suivez l'installation du `README.md`.
2. Remplissez Réglages › Centre esthétique.
3. Traitez la liste « À fournir » de `PROJECT_BRIEF.md`.
4. Envoyez une vraie demande et confirmez-la. Vérifiez les trois e-mails : le vôtre, l'accusé de réception, la confirmation.
5. Gardez la case « Demander aux moteurs de recherche de ne pas indexer ce site » cochée pendant les essais, puis **décochez-la à l'ouverture** (Réglages › Lecture).
6. Soumettez `/wp-sitemap.xml` à Google Search Console et Bing Webmaster Tools.

## Sécurité

Dans `wp-config.php` :

```php
define( 'DISALLOW_FILE_EDIT', true );
define( 'WP_DEBUG', false );
```

Prévoyez aussi un mot de passe unique et la double authentification pour chaque compte, les mises à jour automatiques mineures, et une sauvegarde testée par restauration.

## Cache

Excluez les pages de réservation et de contact du cache de page, dans les trois langues : elles contiennent un jeton de sécurité. Mettez en cache long les fichiers `css`, `js`, `woff2` et `webp`.

La limite d'envois du formulaire repose sur l'adresse IP. Derrière un proxy comme Cloudflare, demandez à l'hébergeur de transmettre l'adresse réelle du visiteur.

## Tâches planifiées

La suppression des anciennes demandes utilise WP-Cron, déclenché par les visites. Sur un site peu visité, faites appeler `wp-cron.php` par une tâche du serveur.
