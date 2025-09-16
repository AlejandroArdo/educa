<?php
/**
 * Edilberto Hub functions and definitions
 *
 * @package Edilberto_Hub
 */

if ( ! defined( '_S_VERSION' ) ) {
    // Replace the version number of the theme on each release.
    define( '_S_VERSION', '1.0.0' );
}

// All theme functionality will be added below.

/**
 * Enqueue scripts and styles.
 */
function edilberto_hub_scripts() {
    wp_enqueue_style( 'edilberto-hub-style', get_stylesheet_uri(), array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'edilberto_hub_scripts' );

/**
 * Register Custom Post Type for Courses.
 */
function edilberto_hub_register_course_cpt() {
    $labels = array(
        'name'                  => _x( 'Cursos', 'Post Type General Name', 'edilberto-hub' ),
        'singular_name'         => _x( 'Curso', 'Post Type Singular Name', 'edilberto-hub' ),
        'menu_name'             => __( 'Cursos', 'edilberto-hub' ),
        'name_admin_bar'        => __( 'Curso', 'edilberto-hub' ),
        'archives'              => __( 'Archivo de Cursos', 'edilberto-hub' ),
        'attributes'            => __( 'Atributos de Curso', 'edilberto-hub' ),
        'parent_item_colon'     => __( 'Curso Padre:', 'edilberto-hub' ),
        'all_items'             => __( 'Todos los Cursos', 'edilberto-hub' ),
        'add_new_item'          => __( 'Añadir Nuevo Curso', 'edilberto-hub' ),
        'add_new'               => __( 'Añadir Nuevo', 'edilberto-hub' ),
        'new_item'              => __( 'Nuevo Curso', 'edilberto-hub' ),
        'edit_item'             => __( 'Editar Curso', 'edilberto-hub' ),
        'update_item'           => __( 'Actualizar Curso', 'edilberto-hub' ),
        'view_item'             => __( 'Ver Curso', 'edilberto-hub' ),
        'view_items'            => __( 'Ver Cursos', 'edilberto-hub' ),
        'search_items'          => __( 'Buscar Curso', 'edilberto-hub' ),
    );
    $args = array(
        'label'                 => __( 'Curso', 'edilberto-hub' ),
        'description'           => __( 'Contenido de Cursos', 'edilberto-hub' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-welcome-learn-more',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'rewrite'               => array('slug' => 'curso'),
    );
    register_post_type( 'curso', $args );
}
add_action( 'init', 'edilberto_hub_register_course_cpt', 0 );
