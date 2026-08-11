<?php
/**
 * Scratch: remove o item "Administração" do Menu Principal
 * (theme_location 'primary' e 'mobile'), pois ele já existe
 * como botão CTA hardcoded em .cv-header__actions.
 *
 * Execute com o PHP do Local:
 *   & "C:\...\php.exe" -c "...\php.ini" scratch/remove_admin_menu_item.php
 */

define( 'ABSPATH', '' );

// Carrega o WordPress
$wp_load = dirname( __DIR__ ) . '/wp-load.php';
if ( ! file_exists( $wp_load ) ) {
    die( "wp-load.php não encontrado em: $wp_load\n" );
}
require_once $wp_load;

// Localiza o menu 'Menu Principal'
$menu = wp_get_nav_menu_object( 'Menu Principal' );
if ( ! $menu ) {
    die( "Menu 'Menu Principal' não encontrado.\n" );
}

$items = wp_get_nav_menu_items( $menu->term_id );
if ( ! $items ) {
    die( "Nenhum item encontrado no menu.\n" );
}

$removed = 0;
foreach ( $items as $item ) {
    // Compara slug da página ou título
    $obj_slug = get_post_field( 'post_name', $item->object_id );
    if ( $obj_slug === 'administracao' || strtolower( $item->title ) === 'administração' ) {
        wp_delete_post( $item->ID, true ); // deleta o post do tipo nav_menu_item
        echo "Removido: '{$item->title}' (ID: {$item->ID})\n";
        $removed++;
    }
}

if ( $removed === 0 ) {
    echo "Nenhum item 'Administração' encontrado no menu. Verifique manualmente.\n";
} else {
    echo "Total removido: $removed item(s).\n";
    echo "Pronto! 'Administração' permanece apenas como botão CTA em .cv-header__actions.\n";
}
