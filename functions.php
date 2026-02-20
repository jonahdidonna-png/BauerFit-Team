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

// ─────────────────────────────────────────────────────────────
// INSERIMENTO AUTOMATICO DEI DATI DEMO ALL'ATTIVAZIONE DEL TEMA
// ─────────────────────────────────────────────────────────────
function bauer_insert_demo_data() {

    if ( get_option('bauer_demo_data_inserted') ) return;

    // ── CORSI ──────────────────────────────────────────────
    $corsi = array(
        array(
            'titolo'    => 'Functional Training',
            'excerpt'   => 'Circuiti full body per forza e condizionamento.',
            'content'   => '<h2>Cosa faremo</h2><ul><li>Allenamento a stazioni (manubri, kettlebell, corpo libero).</li><li>Progressioni per tutti: carichi e tempi modulati.</li><li>Obiettivo: forza funzionale + resistenza.</li></ul>',
            'categoria' => 'Forza',
            'durata'    => '50 min',
            'livello'   => 'Tutti i livelli',
            'orari'     => "Lun 19:00\nMer 19:00\nVen 18:30",
            'order'     => 1,
        ),
        array(
            'titolo'    => 'HIIT',
            'excerpt'   => 'Intervalli ad alta intensità per migliorare il fiato.',
            'content'   => '<h2>Cosa faremo</h2><ul><li>Riscaldamento + blocchi a intervalli.</li><li>Recuperi brevi: porta asciugamano e borraccia.</li><li>Consigliato se hai già una base di allenamento.</li></ul>',
            'categoria' => 'Cardio',
            'durata'    => '35 min',
            'livello'   => 'Intermedio',
            'orari'     => "Mar 20:00\nGio 20:00",
            'order'     => 2,
        ),
        array(
            'titolo'    => 'Yoga Flow',
            'excerpt'   => 'Mobilità, respiro e recupero attivo.',
            'content'   => '<h2>Cosa faremo</h2><ul><li>Sequenze fluide + focus su postura e core.</li><li>Perfetto per decomprimere e migliorare mobilità.</li><li>Tappetino consigliato (disponibile in sede).</li></ul>',
            'categoria' => 'Mobilità',
            'durata'    => '60 min',
            'livello'   => 'Tutti i livelli',
            'orari'     => "Lun 08:00\nMer 08:00\nSab 10:30",
            'order'     => 3,
        ),
        array(
            'titolo'    => 'Boxe Conditioning',
            'excerpt'   => 'Tecnica, combinazioni e conditioning (no contatto).',
            'content'   => '<h2>Cosa faremo</h2><ul><li>Colpitori + circuiti: allenamento completo.</li><li>Core e gambe protagonisti.</li><li>Guantoni consigliati (noleggio disponibile).</li></ul>',
            'categoria' => 'Tecnica',
            'durata'    => '55 min',
            'livello'   => 'Tutti i livelli',
            'orari'     => "Mar 19:00\nVen 19:30",
            'order'     => 4,
        ),
    );

    foreach ( $corsi as $corso ) {
        $id = wp_insert_post( array(
            'post_title'   => $corso['titolo'],
            'post_excerpt' => $corso['excerpt'],
            'post_content' => $corso['content'],
            'post_type'    => 'corso',
            'post_status'  => 'publish',
            'menu_order'   => $corso['order'],
        ) );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, 'corso_categoria', $corso['categoria'] );
            update_post_meta( $id, 'corso_durata',    $corso['durata'] );
            update_post_meta( $id, 'corso_livello',   $corso['livello'] );
            update_post_meta( $id, 'corso_orari',     $corso['orari'] );
        }
    }

    // ── EVENTI ─────────────────────────────────────────────
    $eventi = array(
        array(
            'titolo'  => 'Open Day',
            'excerpt' => 'Prova tutti i corsi gratuitamente e incontra i trainer.',
            'content' => '<p>Una giornata per scoprire la palestra: lezioni aperte, consulenze gratuite con i trainer e tour degli spazi.</p>',
            'tipo'    => 'Open Day',
            'data'    => '15 marzo 2026',
            'luogo'   => 'Bauer Fitness — Via Luigi Soderini, 24, 20146 Milano MI',
        ),
        array(
            'titolo'  => 'Summer Challenge',
            'excerpt' => '4 settimane di sfida: allenamento + alimentazione.',
            'content' => '<p>Unisciti alla challenge estiva: obiettivi personalizzati, tracking settimanale e premi per i più costanti.</p>',
            'tipo'    => 'Challenge',
            'data'    => '1 giugno 2026',
            'luogo'   => 'Bauer Fitness — Via Luigi Soderini, 24, 20146 Milano MI',
        ),
        array(
            'titolo'  => 'Seminario Mobilità & Recupero',
            'excerpt' => 'Workshop pratico su stretching, foam rolling e recupero attivo.',
            'content' => '<p>Due ore con Sara dedicate al recupero: tecniche di mobilità, foam rolling e respirazione per atleti di tutti i livelli.</p>',
            'tipo'    => 'Seminario',
            'data'    => '20 aprile 2026',
            'luogo'   => 'Sala corsi — Bauer Fitness',
        ),
    );

    foreach ( $eventi as $evento ) {
        $id = wp_insert_post( array(
            'post_title'   => $evento['titolo'],
            'post_excerpt' => $evento['excerpt'],
            'post_content' => $evento['content'],
            'post_type'    => 'evento',
            'post_status'  => 'publish',
        ) );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, 'evento_tipo',  $evento['tipo'] );
            update_post_meta( $id, 'evento_data',  $evento['data'] );
            update_post_meta( $id, 'evento_luogo', $evento['luogo'] );
        }
    }

    // ── PAGINE STATICHE ────────────────────────────────────
    foreach ( array(
        array( 'titolo' => 'Chi siamo', 'slug' => 'chi-siamo' ),
        array( 'titolo' => 'Contatti',  'slug' => 'contatti' ),
    ) as $pagina ) {
        if ( ! get_page_by_path( $pagina['slug'] ) ) {
            wp_insert_post( array(
                'post_title'  => $pagina['titolo'],
                'post_name'   => $pagina['slug'],
                'post_type'   => 'page',
                'post_status' => 'publish',
            ) );
        }
    }

    update_option( 'bauer_demo_data_inserted', true );
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'bauer_insert_demo_data' );
