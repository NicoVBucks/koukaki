<?php

/**
 * Charge les feuilles de style et les scripts du thème.
 *
 * wp_enqueue_scripts est le hook WordPress dédié à l'ajout de ressources.
 * Passer par ce système plutôt qu'un <link> manuel dans le HTML garantit :
 *  - le respect de l'ordre des dépendances (ex. Swiper avant animations.js)
 *  - l'absence de doublons si une extension charge la même librairie
 *  - la possibilité pour d'autres plugins de modifier la file de chargement
 *
 * Ordre des feuilles de style :
 *  1. parent-style  → styles de base du thème parent (foce)
 *  2. child-style   → surcharges du thème enfant ; chargé après pour être
 *                     prioritaire dans la cascade CSS
 *  3. swiper-css    → styles du carrousel (CDN jsDelivr)
 *
 * Scripts :
 *  - swiper-js       → librairie carrousel, chargée en pied de page (true)
 *  - child-animations → script principal déclaré dépendant de swiper-js :
 *                       WordPress s'assure que Swiper est prêt avant lui
 */
function theme_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'parent-style' ) );
    wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11' );

    wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11', true );
    wp_enqueue_script( 'child-animations', get_stylesheet_directory_uri() . '/js/animations.js', array( 'swiper-js' ), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles' );

/**
 * Synchronise les réglages du Customizer entre thème enfant et thème parent.
 *
 * WordPress stocke les options du Customizer (theme_mods) séparément pour
 * chaque thème actif. Sans ce filtre, activer le thème enfant ferait
 * disparaître tous les textes saisis via le thème parent.
 *
 * Deux filtres WordPress sont utilisés :
 *  - pre_update_option : intercepte l'écriture du thème enfant et la
 *    répercute sur l'option du thème parent (les deux restent en sync)
 *  - pre_option : redirige toute lecture du thème enfant vers les données
 *    du thème parent, rendant la transition transparente
 */
if ( get_stylesheet() !== get_template() ) {
    add_filter( 'pre_update_option_theme_mods_' . get_stylesheet(), function ( $value, $old_value ) {
        update_option( 'theme_mods_' . get_template(), $value );
        return $old_value;
    }, 10, 2 );
    add_filter( 'pre_option_theme_mods_' . get_stylesheet(), function ( $default ) {
        return get_option( 'theme_mods_' . get_template(), $default );
    } );
}
