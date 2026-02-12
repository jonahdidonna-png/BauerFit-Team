<?php
/**
 * Bauer Fitness Theme Functions
 */

// Registra i Custom Post Types
function bauer_register_post_types() {
    // Custom Post Type: Corsi
    register_post_type('corso', array(
        'labels' => array(
            'name' => 'Corsi',
            'singular_name' => 'Corso',
            'add_new' => 'Aggiungi Corso',
            'add_new_item' => 'Aggiungi Nuovo Corso',
            'edit_item' => 'Modifica Corso',
            'view_item' => 'Visualizza Corso',
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-heart',
        'supports' => array('title', 'editor', 'thumbnail'),
        'rewrite' => array('slug' => 'corsi'),
    ));

    // Custom Post Type: Eventi
    register_post_type('evento', array(
        'labels' => array(
            'name' => 'Eventi',
            'singular_name' => 'Evento',
            'add_new' => 'Aggiungi Evento',
            'add_new_item' => 'Aggiungi Nuovo Evento',
            'edit_item' => 'Modifica Evento',
            'view_item' => 'Visualizza Evento',
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => array('title', 'editor', 'thumbnail'),
        'rewrite' => array('slug' => 'eventi'),
    ));
}
add_action('init', 'bauer_register_post_types');

// Registra i menu
function bauer_register_menus() {
    register_nav_menus(array(
        'primary' => 'Menu Principale',
    ));
}
add_action('init', 'bauer_register_menus');

// Aggiungi supporto per le immagini in evidenza
function bauer_theme_support() {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'bauer_theme_support');

// Carica gli stili del tema
function bauer_enqueue_styles() {
    wp_enqueue_style('bauer-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'bauer_enqueue_styles');

// Funzione helper per la navigazione attiva
function bauer_active_class($page_slug) {
    if (is_page($page_slug) || (is_home() && $page_slug == 'home')) {
        return 'active';
    }
    if (is_post_type_archive('corso') && $page_slug == 'corsi') {
        return 'active';
    }
    if (is_post_type_archive('evento') && $page_slug == 'bollettino') {
        return 'active';
    }
    return '';
}
