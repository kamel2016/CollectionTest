# Guide d'administration

## Avant l'ouverture

Le site est en mode **Ouverture prochaine** (Réglages › Centre esthétique). Les visiteurs voient les soins et peuvent laisser leur e-mail. Ils ne peuvent ni réserver, ni demander un bon cadeau. Indiquez la date d'ouverture quand vous la connaissez.

## Le jour de l'ouverture

1. Remplissez l'adresse, le téléphone, les informations légales et l'accès au centre (parking, bus, entrée de plain-pied).
2. Remplacez les photos, ajoutez l'équipe, vérifiez les prix, puis cochez **Tarifs validés**.
3. Indiquez combien de professionnels reçoivent en même temps, et le battement entre deux rendez-vous.
4. Décochez **Ouverture prochaine**.
5. Faites une réservation d'essai jusqu'à l'e-mail de confirmation, puis annulez-la.
6. Dans **Demandes**, filtrez « À prévenir de l'ouverture », cochez tout, choisissez l'export CSV et écrivez à ces adresses. Le site n'envoie pas ce message tout seul.

## Premiers réglages

**Réglages › Centre esthétique** regroupe tout ce qui se répète sur le site : adresse, téléphone, horaires, réseaux, informations légales, mesure d'audience. Un champ vide n'affiche rien.

- **Changer de ville :** modifiez l'adresse ici, puis cherchez « Bastogne » dans les pages, car le nom figure aussi dans des textes.
- **WhatsApp :** le bouton apparaît quand vous renseignez le numéro.

## Rendez-vous

Le client choisit un soin, un jour et une heure libre. L'heure est bloquée dès l'envoi, même avant votre réponse.

1. Ouvrez **Demandes**. Un e-mail vous prévient aussi.
2. Ouvrez la demande. L'heure et la durée sont déjà remplies ; ajoutez au besoin le praticien ou la salle.
3. Choisissez « Confirmée » ou « Annulée », puis mettez à jour. La confirmation part dans la langue du client. Une annulation libère l'heure.

Le client reçoit un rappel entre 2 et 24 heures avant. Il n'en reçoit pas s'il vient d'être confirmé.

Ce qui détermine les heures libres :

| Réglage | Où |
|---|---|
| Horaires, fermetures (un jour ou une période par ligne), nombre de professionnels, battement | Réglages › Centre esthétique |
| Durée du soin | Fiche du soin |
| Nombre de clients en même temps pour ce soin | Fiche du soin |
| Soin sans professionnel, comme le spa | Fiche du soin, case « Le client est autonome » |

Un rendez-vous pris par téléphone n'est pas connu du site : faites-le aussi depuis la page de réservation. Le site ne se synchronise pas avec un agenda extérieur.

« Notification e-mail non envoyée » signale que le serveur n'a pas pu envoyer le message : vérifiez le SMTP (voir `DEPLOYMENT.md`).

Les demandes sont supprimées après 12 mois. Ce délai se règle.

## Bons cadeaux

Il n'y a pas de paiement en ligne. Le client fait une demande, vous convenez du règlement.

1. Une fois l'argent reçu, ouvrez la demande et choisissez « Payé, bon émis ». Le site crée un code et envoie le bon, à imprimer ou à transférer.
2. Quand la personne vient, cherchez son code dans **Demandes** et choisissez « Bon utilisé ».

La validité est de 12 mois et se règle. Faites valider vos conditions de vente avant d'ouvrir les bons.

## Le guide « Quel soin pour moi ? »

Trois questions mènent à un ou deux soins. Rien n'est enregistré, et aucun acte médical n'est proposé. Les correspondances se règlent dans la fiche de chaque soin, champ « Mots-clés pour « Quel soin pour moi ? » ».

## Modifier un soin

**Prestations** : texte dans l'éditeur ; durées, prix et galerie dans l'encadré du dessous. Durées et prix sont recopiés dans les autres langues ; les textes et les libellés se modifient langue par langue.

Quand vos prix sont définitifs, cochez **Tarifs validés**. La mention « tarifs indicatifs » disparaît et les prix sont transmis aux moteurs de recherche.

## Publier une page médicale

Médecine esthétique, microneedling et Plasma Pen sont en brouillon. Pour en publier une :

1. Faites valider le texte par le médecin, et le cadre légal par un juriste.
2. Cochez la case de validation dans la fiche, puis publiez.

Sans cette case, WordPress remet la page en brouillon. C'est voulu. La page rejoint ensuite d'elle-même les menus et listes prévus. Répétez l'opération pour chaque langue.

## Photos

Remplacez une photo par l'image mise en avant de la page. Décrivez-la dans « Texte alternatif ». Largeur conseillée : 1600 à 2000 pixels.

## Avis et équipe

- **Avis clients :** publiez seulement de vrais avis, avec l'accord écrit de la personne. Sans avis, la section n'apparaît pas.
- **Équipe :** ajoutez nom, fonction et qualifications vérifiables. Sans fiche, la section n'apparaît pas.

## Ajouter une page

Dans l'éditeur, le bouton + puis **Compositions** propose cinq modèles : bannière, texte et photo, soins signature, questions, appel au rendez-vous.

## Utiliser un autre outil de réservation

Réglages › Centre esthétique › Rendez-vous accepte le shortcode d'une extension comme Amelia, ou un lien externe comme Salonkee. Ces services peuvent être payants. Aucun n'est installé.
