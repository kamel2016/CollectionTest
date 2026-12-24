<?php
/**
 * Types de contenus et taxonomie.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

function elysea_labels( string $one, string $many, string $new ): array {
	return array(
		'name'          => $many,
		'singular_name' => $one,
		'add_new_item'  => $new,
		'edit_item'     => 'Modifier : ' . $one,
		'all_items'     => $many,
		'search_items'  => 'Rechercher',
		'not_found'     => 'Aucun élément pour le moment.',
	);
}

function elysea_register_types(): void {
	register_taxonomy(
		'categories_prestations',
		'prestations',
		array(
			'labels'             => elysea_labels( 'Catégorie', 'Catégories', 'Ajouter une catégorie' ),
			'hierarchical'       => true,
			// Les pages piliers remplissent ce rôle : pas d'archives en double.
			'publicly_queryable' => false,
			'public'             => true,
			'show_in_nav_menus'  => false,
			'show_admin_column'  => true,
			'show_in_rest'       => true,
			'rewrite'            => false,
		)
	);

	register_post_type(
		'prestations',
		array(
			'labels'        => elysea_labels( 'Prestation', 'Prestations', 'Ajouter une prestation' ),
			'public'        => true,
			'has_archive'   => false,
			'menu_icon'     => 'dashicons-heart',
			'menu_position' => 20,
			'show_in_rest'  => true,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'rewrite'       => array(
				'slug'       => 'prestations',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'avis',
		array(
			'labels'          => elysea_labels( 'Avis', 'Avis clients', 'Ajouter un avis' ),
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-format-quote',
			'menu_position'   => 21,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'page',
		)
	);

	register_post_type(
		'praticiens',
		array(
			'labels'          => elysea_labels( 'Professionnel', 'Équipe', 'Ajouter un professionnel' ),
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-groups',
			'menu_position'   => 22,
			'supports'        => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'capability_type' => 'page',
		)
	);

	// Données personnelles : réservé aux éditeurs et administrateurs, création par le formulaire uniquement.
	$cap = 'edit_others_posts';
	register_post_type(
		'demandes',
		array(
			'labels'          => elysea_labels( 'Demande', 'Demandes', 'Ajouter une demande' ),
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-calendar-alt',
			'menu_position'   => 19,
			'supports'        => array( 'title' ),
			'map_meta_cap'    => true,
			'capability_type' => 'post',
			'capabilities'    => array(
				'edit_posts'             => $cap,
				'edit_others_posts'      => $cap,
				'edit_published_posts'   => $cap,
				'edit_private_posts'     => $cap,
				'publish_posts'          => $cap,
				'read_private_posts'     => $cap,
				'delete_posts'           => $cap,
				'delete_others_posts'    => $cap,
				'delete_published_posts' => $cap,
				'delete_private_posts'   => $cap,
				'create_posts'           => 'do_not_allow',
			),
		)
	);

	register_block_pattern_category( 'elysea', array( 'label' => "L'Écrin des Ardennes" ) );
}
add_action( 'init', 'elysea_register_types', 5 );

// Polylang : contenus traduisibles sans réglage manuel.
add_filter(
	'pll_get_post_types',
	static fn( $types ) => array_merge( $types, array( 'prestations' => 'prestations', 'avis' => 'avis', 'praticiens' => 'praticiens' ) )
);
add_filter(
	'pll_get_taxonomies',
	static fn( $taxonomies ) => array_merge( $taxonomies, array( 'categories_prestations' => 'categories_prestations' ) )
);
