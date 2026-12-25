<?php
/**
 * Structure du contenu de départ. Les textes se trouvent dans fr.php, en.php et nl.php.
 * Tarifs : [minutes, prix TTC]. Propositions à valider par le centre.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

return array(
	// Textes alternatifs : français, anglais, néerlandais. Pas de photo pour les actes médicaux.
	'images'      => array(
		'hero'          => array( 'Serviette roulée et bougie sur une table de soin', 'Rolled towel and candle on a treatment table', 'Opgerolde handdoek en kaars op een behandeltafel' ),
		'accueil'       => array( 'Cabine de soin avec table drapée de blanc et bougie allumée', 'Treatment room with a white-draped table and a lit candle', 'Behandelkamer met wit bedekte tafel en brandende kaars' ),
		'visage'        => array( 'Femme allongée, les yeux fermés, pendant un nettoyage du visage', 'Woman lying down, eyes closed, during a facial cleanse', 'Liggende vrouw met gesloten ogen tijdens een gezichtsreiniging' ),
		'hydrafacial'   => array( 'Esthéticienne réalisant un soin du visage avec un appareil', 'Beautician giving a facial with a device', 'Schoonheidsspecialiste geeft een gezichtsbehandeling met een toestel' ),
		'peeling'       => array( 'Produit de soin appliqué au pinceau sur le visage', 'Skincare product brushed onto the face', 'Verzorgingsproduct wordt met een penseel op het gezicht aangebracht' ),
		'laser'         => array( 'Pièce à main d’épilation laser posée sur une jambe', 'Laser hair removal handpiece on a leg', 'Handstuk voor laserontharing op een been' ),
		'epilation'     => array( 'Gros plan d’une séance d’épilation laser', 'Close-up of a laser hair removal session', 'Close-up van een laserontharing' ),
		'cire'          => array( 'Bande de cire appliquée sur une jambe', 'Wax strip applied to a leg', 'Harsstrip op een been' ),
		'massage'       => array( 'Mains massant un dos', 'Hands massaging a back', 'Handen masseren een rug' ),
		'massage-salle' => array( 'Cabine de massage aux murs verts, lumière douce', 'Massage room with green walls and soft light', 'Massagekamer met groene muren en zacht licht' ),
		'sauna'         => array( 'Sauna en bois avec poêle à pierres', 'Wooden sauna with a stone heater', 'Houten sauna met steenkachel' ),
		'jacuzzi'       => array( 'Bassin de détente en pierre claire', 'Relaxation pool in pale stone', 'Ontspanningsbad in lichte steen' ),
		'spa'           => array( 'Bain à remous rond sous une charpente en bois', 'Round hot tub beneath timber beams', 'Rond bubbelbad onder houten balken' ),
	),
	'terms'       => array(
		'visage'              => array( 'Visage', 'Face', 'Gezicht' ),
		'corps'               => array( 'Corps', 'Body', 'Lichaam' ),
		'epilation'           => array( 'Épilation', 'Hair removal', 'Ontharing' ),
		'spa'                 => array( 'Spa', 'Spa', 'Spa' ),
		'massage'             => array( 'Massage', 'Massage', 'Massage' ),
		'medecine-esthetique' => array( 'Médecine esthétique', 'Aesthetic medicine', 'Esthetische geneeskunde' ),
	),
	'pages'       => array(
		array( 'key' => 'accueil', 'image' => 'hero' ),
		array( 'key' => 'centre', 'image' => 'accueil' ),
		array( 'key' => 'services' ),
		array( 'key' => 'soins-visage', 'image' => 'visage' ),
		array( 'key' => 'epilation', 'image' => 'epilation' ),
		array( 'key' => 'spa-bien-etre', 'image' => 'spa' ),
		array( 'key' => 'tarifs' ),
		array( 'key' => 'reservation' ),
		array( 'key' => 'guide' ),
		array( 'key' => 'bons' ),
		array( 'key' => 'contact' ),
		array( 'key' => 'faq' ),
		array( 'key' => 'journal' ),
		array( 'key' => 'editorial' ),
		array( 'key' => 'mentions' ),
		array( 'key' => 'confidentialite' ),
		array( 'key' => 'cookies' ),
	),
	'prestations' => array(
		array( 'key' => 'hydrafacial', 'terms' => array( 'visage' ), 'featured' => true, 'guide' => 'eclat vite moment', 'image' => 'hydrafacial', 'photos' => array( 3 => 'visage' ), 'tarifs' => array( array( 45, 140 ), array( 60, 180 ), array( 45, 390 ) ) ),
		array( 'key' => 'laser', 'terms' => array( 'epilation' ), 'featured' => true, 'guide' => 'poils dure', 'image' => 'laser', 'photos' => array( 3 => 'epilation' ), 'tarifs' => array( array( 30, 0 ), array( 10, 35 ), array( 15, 55 ), array( 20, 70 ), array( 30, 95 ), array( 40, 130 ), array( 60, 220 ), array( 45, 180 ) ) ),
		array( 'key' => 'massages', 'terms' => array( 'massage', 'corps' ), 'featured' => true, 'guide' => 'detente moment dure', 'image' => 'massage', 'photos' => array( 2 => 'massage-salle' ), 'tarifs' => array( array( 30, 45 ), array( 60, 80 ), array( 90, 115 ), array( 60, 150 ) ) ),
		array( 'key' => 'spa', 'terms' => array( 'spa' ), 'featured' => true, 'guide' => 'detente vite moment', 'autonome' => true, 'image' => 'jacuzzi', 'photos' => array( 2 => 'sauna' ), 'tarifs' => array( array( 60, 30 ), array( 120, 45 ), array( 120, 85 ), array( 120, 100 ) ) ),
		array( 'key' => 'peeling', 'terms' => array( 'visage' ), 'guide' => 'grain eclat dure', 'image' => 'peeling', 'photos' => array( 3 => 'visage' ), 'tarifs' => array( array( 45, 85 ), array( 60, 105 ), array( 45, 300 ) ) ),
		array( 'key' => 'cire', 'terms' => array( 'epilation' ), 'guide' => 'poils vite', 'image' => 'cire', 'tarifs' => array( array( 15, 14 ), array( 10, 10 ), array( 15, 16 ), array( 20, 20 ), array( 30, 38 ), array( 25, 26 ), array( 45, 40 ), array( 30, 36 ) ) ),
		array( 'key' => 'microneedling', 'terms' => array( 'visage' ), 'medical' => true, 'tarifs' => array( array( 60, 160 ), array( 75, 210 ) ) ),
		array( 'key' => 'plasma', 'terms' => array( 'visage' ), 'medical' => true ),
		array( 'key' => 'medecine', 'terms' => array( 'medecine-esthetique' ), 'medical' => true ),
	),
	'articles'    => array(
		array( 'key' => 'choisir-soin-visage', 'image' => 'visage' ),
		array( 'key' => 'hydrafacial-microneedling', 'medical' => true, 'image' => 'hydrafacial' ),
		array( 'key' => 'preparer-peau', 'image' => 'peeling' ),
		array( 'key' => 'laser-ou-cire', 'image' => 'laser' ),
		array( 'key' => 'preparer-epilation', 'image' => 'cire' ),
		array( 'key' => 'apres-epilation', 'image' => 'cire' ),
		array( 'key' => 'choisir-massage', 'image' => 'massage' ),
		array( 'key' => 'sauna-ou-jacuzzi', 'image' => 'sauna' ),
		array( 'key' => 'journee-detente', 'image' => 'spa' ),
	),
	'menus'       => array(
		'principal' => array(
			'soins-visage'  => array( 'hydrafacial', 'peeling', 'microneedling', 'plasma', 'medecine' ),
			'epilation'     => array( 'laser', 'cire' ),
			'spa-bien-etre' => array( 'massages', 'spa' ),
			'centre',
			'tarifs'        => array( 'guide', 'bons' ),
			'contact',
		),
		'pied'      => array( 'services', 'hydrafacial', 'laser', 'massages', 'spa', 'peeling', 'cire', 'guide', 'bons', 'faq', 'journal' ),
		'legal'     => array( 'mentions', 'confidentialite', 'cookies', 'editorial' ),
	),
);
