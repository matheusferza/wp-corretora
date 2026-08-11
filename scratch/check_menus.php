<?php
require_once __DIR__ . '/../wp-load.php';

echo "=== PAGES ===" . PHP_EOL;
$pages = get_pages(['post_status' => 'publish,draft']);
foreach ( $pages as $p ) {
    echo "ID: {$p->ID} | Title: {$p->post_title} | Slug: {$p->post_name}" . PHP_EOL;
}

echo PHP_EOL . "=== MENUS ===" . PHP_EOL;
$menus = wp_get_nav_menus();
foreach ( $menus as $m ) {
    echo "ID: {$m->term_id} | Name: {$m->name} | Slug: {$m->slug}" . PHP_EOL;
}

echo PHP_EOL . "=== MENU LOCATIONS ===" . PHP_EOL;
var_dump( get_nav_menu_locations() );
