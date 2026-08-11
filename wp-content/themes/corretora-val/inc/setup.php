<?php
/**
 * Configuração principal do tema.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function corretora_val_setup() {

    // Suporte a tradução
    load_theme_textdomain( 'corretora-val', CV_THEME_DIR . '/languages' );

    // Tag <title> gerenciada pelo WordPress
    add_theme_support( 'title-tag' );

    // Imagens destacadas
    add_theme_support( 'post-thumbnails' );

    // HTML5 semântico
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ] );

    // Logo personalizada
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    // Editor alinhado com tema.json
    add_theme_support( 'editor-styles' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );

    // Menus de navegação
    register_nav_menus( [
        'primary'   => __( 'Menu Principal', 'corretora-val' ),
        'footer'    => __( 'Menu Rodapé', 'corretora-val' ),
        'mobile'    => __( 'Menu Mobile', 'corretora-val' ),
    ] );
}
add_action( 'after_setup_theme', 'corretora_val_setup' );

/**
 * Tamanhos de imagem customizados.
 */
function corretora_val_image_sizes() {
    add_image_size( 'cv-card',       800, 600, true );
    add_image_size( 'cv-hero',      1920, 800, true );
    add_image_size( 'cv-thumbnail',  400, 300, true );
    add_image_size( 'cv-gallery',   1200, 900, true );
}
add_action( 'after_setup_theme', 'corretora_val_image_sizes' );
