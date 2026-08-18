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

/**
 * Injeta o item "Imóveis" no menu principal automaticamente,
 * caso ainda não exista um link para /imoveis/.
 */
function corretora_val_inject_imoveis_menu( string $items, stdClass $args ): string {
    if ( $args->theme_location !== 'primary' ) {
        return $items;
    }

    // Só injeta se ainda não houver um link para /imoveis/
    if ( str_contains( $items, '/imoveis/' ) ) {
        return $items;
    }

    $imoveis_url  = home_url( '/imoveis/' );
    $current_class = is_post_type_archive( 'imovel' ) || is_singular( 'imovel' )
        ? ' current-menu-item'
        : '';

    $new_item = sprintf(
        '<li class="menu-item menu-item-imoveis%s"><a href="%s">%s</a></li>',
        esc_attr( $current_class ),
        esc_url( $imoveis_url ),
        esc_html__( 'Imóveis', 'corretora-val' )
    );

    // Insere após o primeiro <li> (após "Início")
    $pos = strpos( $items, '</li>' );
    if ( $pos !== false ) {
        return substr( $items, 0, $pos + 5 ) . $new_item . substr( $items, $pos + 5 );
    }

    return $new_item . $items;
}
add_filter( 'wp_nav_menu_items', 'corretora_val_inject_imoveis_menu', 10, 2 );

