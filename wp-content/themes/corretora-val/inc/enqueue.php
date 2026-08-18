<?php
/**
 * Enqueue de estilos e scripts do tema — Corretora Val Boutique.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function corretora_val_enqueue_assets() {

    // Google Fonts — Cormorant Garamond (Headings) + Montserrat (Body & UI)
    wp_enqueue_style(
        'corretora-val-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap',
        [],
        null
    );

    // Estilo principal
    wp_enqueue_style(
        'corretora-val-style',
        CV_THEME_URI . '/assets/css/main.css',
        [ 'corretora-val-fonts' ],
        CV_THEME_VERSION
    );

    // Script principal
    wp_enqueue_script(
        'corretora-val-main',
        CV_THEME_URI . '/assets/js/main.js',
        [],
        CV_THEME_VERSION,
        true  // carrega no footer
    );

    // Passar dados do PHP para o JS
    wp_localize_script( 'corretora-val-main', 'cvTheme', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'cv_nonce' ),
        'siteUrl' => get_site_url(),
    ] );

    // Galeria da página de detalhe do imóvel
    if ( is_singular( 'imovel' ) ) {
        wp_enqueue_script(
            'corretora-val-gallery',
            CV_THEME_URI . '/assets/js/gallery.js',
            [],
            CV_THEME_VERSION,
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'corretora_val_enqueue_assets' );

/**
 * Remove emojis do WordPress para performance.
 */
function corretora_val_disable_emojis() {
    remove_action( 'wp_head',             'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles',     'print_emoji_styles' );
    remove_action( 'admin_print_styles',  'print_emoji_styles' );
    remove_filter( 'the_content_feed',    'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss',    'wp_staticize_emoji' );
    remove_filter( 'wp_mail',             'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'corretora_val_disable_emojis' );
