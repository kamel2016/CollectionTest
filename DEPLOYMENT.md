# Mise en ligne

## Choisir

- **Domaine :** par exemple `lecrindesardennes.be`. Disponibilité non vérifiée.
- **Hébergement :** PHP 8.2 ou plus, HTTPS, sauvegardes quotidiennes, serveur dans l'Union européenne.
- **SMTP :** indispensable pour que les e-mails arrivent. Utilisez celui de l'hébergeur avec une extension SMTP, et activez SPF, DKIM et DMARC sur le domaine.

## Étapes

1. Installez WordPress, puis suivez l'installation du `README.md`.
2. Remplissez Réglages › Centre esthétique.
3. Traitez la liste « À fournir » de `PROJECT_BRIEF.md`.
4. Inscrivez votre adresse sur « Être prévenu de l'ouverture » et vérifiez que l'e-mail arrive.
5. Gardez la case « Demander aux moteurs de recherche de ne pas indexer ce site » cochée pendant les essais (Réglages › Lecture). Décochez-la dès que le site peut être vu, même avant l'ouverture du centre.
6. Soumettez `/wp-sitemap.xml` à Google Search Console et Bing Webmaster Tools.
7. Le jour de l'ouverture, suivez la liste du `ADMIN_GUIDE.md`.

## Sécurité

Dans `wp-config.php` :

```php
define( 'DISALLOW_FILE_EDIT', true );
define( 'WP_DEBUG', false );
```

Prévoyez aussi un mot de passe unique et la double authentification pour chaque compte, les mises à jour automatiques mineures, et une sauvegarde testée par restauration.

## Cache

Excluez du cache de page la réservation, le contact, les bons cadeaux et les adresses contenant `?bon=`, dans les trois langues : elles contiennent un jeton de sécurité ou un bon. Excluez aussi `/wp-json/elysea/`, qui donne les heures libres. Mettez en cache long les fichiers `css`, `js`, `woff2` et `webp`.

La limite d'envois du formulaire repose sur l'adresse IP. Derrière un proxy comme Cloudflare, demandez à l'hébergeur de transmettre l'adresse réelle du visiteur.

## Tâches planifiées

Les rappels de rendez-vous et la suppression des anciennes demandes utilisent WP-Cron, déclenché par les visites. **Une tâche du serveur est nécessaire pour des rappels à l'heure** : faites appeler `wp-cron.php` toutes les 15 minutes, puis ajoutez `define( 'DISABLE_WP_CRON', true );` dans `wp-config.php`.
