<?php
/**
 * Structure du contenu de départ. Les textes se trouvent dans fr.php, en.php et nl.php.
 * Tarifs : [minutes, prix TTC]. Propositions à valider par le centre.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

return array(
	'images'      => array(
		'hero'          => 'Femme détendue pendant un soin dans un spa lumineux',
		'accueil'       => 'Espace d’accueil clair et épuré',
		'visage'        => 'Soin du visage appliqué au pinceau',
		'hydrafacial'   => 'Soin du visage réalisé avec un appareil',
		'peeling'       => 'Application d’un soin sur le visage',
		'microneedling' => 'Soin du visage au stylo de microneedling',
		'plasma'        => 'Soin esthétique du contour de l’œil',
		'laser'         => 'Séance d’épilation laser sur une jambe',
		'cire'          => 'Épilation à la cire',
		'massage'       => 'Massage relaxant du dos',
		'massage-salle' => 'Cabine de massage préparée avec des serviettes',
		'sauna'         => 'Intérieur d’un sauna en bois',
		'jacuzzi'       => 'Bain à remous dans un spa',
		'spa'           => 'Espace de détente d’un spa',
		'medecine'      => 'Consultation avec un médecin',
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
		array( 'key' => 'epilation', 'image' => 'laser' ),
		array( 'key' => 'spa-bien-etre', 'image' => 'spa' ),
		array( 'key' => 'tarifs' ),
		array( 'key' => 'reservation' ),
		array( 'key' => 'contact' ),
		array( 'key' => 'faq' ),
		array( 'key' => 'journal' ),
		array( 'key' => 'editorial' ),
		array( 'key' => 'mentions' ),
		array( 'key' => 'confidentialite' ),
		array( 'key' => 'cookies' ),
	),
	'prestations' => array(
		array( 'key' => 'hydrafacial', 'terms' => array( 'visage' ), 'featured' => true, 'image' => 'hydrafacial', 'tarifs' => array( array( 45, 140 ), array( 60, 180 ), array( 45, 390 ) ) ),
		array( 'key' => 'laser', 'terms' => array( 'epilation' ), 'featured' => true, 'image' => 'laser', 'tarifs' => array( array( 30, 0 ), array( 10, 35 ), array( 15, 55 ), array( 20, 70 ), array( 30, 95 ), array( 40, 130 ), array( 60, 220 ), array( 45, 180 ) ) ),
		array( 'key' => 'massages', 'terms' => array( 'massage', 'corps' ), 'featured' => true, 'image' => 'massage', 'gallery' => array( 'massage-salle' ), 'tarifs' => array( array( 30, 45 ), array( 60, 80 ), array( 90, 115 ), array( 60, 150 ) ) ),
		array( 'key' => 'spa', 'terms' => array( 'spa' ), 'featured' => true, 'image' => 'jacuzzi', 'gallery' => array( 'sauna', 'jacuzzi', 'spa' ), 'tarifs' => array( array( 60, 30 ), array( 120, 45 ), array( 120, 85 ), array( 120, 100 ) ) ),
		array( 'key' => 'peeling', 'terms' => array( 'visage' ), 'featured' => true, 'image' => 'peeling', 'tarifs' => array( array( 45, 85 ), array( 60, 105 ), array( 45, 300 ) ) ),
		array( 'key' => 'cire', 'terms' => array( 'epilation' ), 'featured' => true, 'image' => 'cire', 'tarifs' => array( array( 15, 14 ), array( 10, 10 ), array( 15, 16 ), array( 20, 20 ), array( 30, 38 ), array( 25, 26 ), array( 45, 40 ), array( 30, 36 ) ) ),
		array( 'key' => 'microneedling', 'terms' => array( 'visage' ), 'medical' => true, 'image' => 'microneedling', 'tarifs' => array( array( 60, 160 ), array( 75, 210 ) ) ),
		array( 'key' => 'plasma', 'terms' => array( 'visage' ), 'medical' => true, 'image' => 'plasma' ),
		array( 'key' => 'medecine', 'terms' => array( 'medecine-esthetique' ), 'medical' => true, 'image' => 'medecine' ),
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
			'tarifs',
			'contact',
		),
		'pied'      => array( 'services', 'hydrafacial', 'laser', 'massages', 'spa', 'peeling', 'cire', 'faq', 'journal' ),
		'legal'     => array( 'mentions', 'confidentialite', 'cookies', 'editorial' ),
	),
);
