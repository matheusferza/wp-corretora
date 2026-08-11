<?php
/**
 * Funções auxiliares do tema.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Inclui um partial do tema (parts/).
 *
 * @param string $slug  Nome do arquivo sem extensão.
 * @param array  $args  Variáveis a passar para o partial.
 */
function cv_get_part( string $slug, array $args = [] ): void {
    $file = CV_THEME_DIR . '/parts/' . $slug . '.php';

    if ( ! file_exists( $file ) ) {
        return;
    }

    if ( ! empty( $args ) ) {
        extract( $args, EXTR_SKIP ); // phpcs:ignore WordPress.PHP.DontExtract
    }

    include $file;
}

/**
 * Retorna a URL da logo ou um fallback de texto.
 */
function cv_get_logo(): string {
    if ( has_custom_logo() ) {
        $logo_id  = get_theme_mod( 'custom_logo' );
        $logo_url = wp_get_attachment_image_url( $logo_id, 'full' );

        return '<img src="' . esc_url( $logo_url ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="cv-logo__image">';
    }

    return '<span class="cv-logo__text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
}

/**
 * Exibe o logo linkado.
 */
function cv_logo(): void {
    echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="cv-logo" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . ' — Início">';
    echo cv_get_logo(); // phpcs:ignore WordPress.Security.EscapeOutput
    echo '</a>';
}

/**
 * Formata preço em BRL.
 *
 * @param float $price  Valor numérico.
 */
function cv_format_price( float $price ): string {
    return 'R$ ' . number_format( $price, 0, ',', '.' );
}

/**
 * Retorna o número de itens no menu.
 *
 * @param string $location  Localização do menu.
 */
function cv_menu_item_count( string $location ): int {
    $menu = wp_get_nav_menu_object( get_nav_menu_locations()[ $location ] ?? 0 );

    if ( ! $menu ) {
        return 0;
    }

    return (int) $menu->count;
}

/**
 * Retorna classes CSS limpas (sem espaços extras).
 *
 * @param string[] $classes
 */
function cv_classes( array $classes ): string {
    return implode( ' ', array_filter( array_map( 'trim', $classes ) ) );
}
