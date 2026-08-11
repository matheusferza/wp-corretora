<?php
require_once __DIR__ . '/../wp-load.php';

// Estrutura oficial de páginas conforme sitemap (Seção 23.5)
$pages_to_create = [
    [
        'title'   => 'Quem Somos',
        'slug'    => 'quem-somos',
        'content' => '<!-- PENDENTE DE VALIDAÇÃO: Conteúdo institucional da página Quem Somos -->'
    ],
    [
        'title'   => 'Venda',
        'slug'    => 'venda',
        'content' => '<!-- PENDENTE DE VALIDAÇÃO: Conteúdo da página de imóveis à Venda -->'
    ],
    [
        'title'   => 'Locação Anual',
        'slug'    => 'locacao-anual',
        'content' => '<!-- PENDENTE DE VALIDAÇÃO: Conteúdo da página de Locação Anual -->'
    ],
    [
        'title'   => 'Temporada',
        'slug'    => 'temporada',
        'content' => '<!-- PENDENTE DE VALIDAÇÃO: Conteúdo da página de imóveis para Temporada -->'
    ],
    [
        'title'   => 'Administração',
        'slug'    => 'administracao',
        'content' => '<!-- PENDENTE DE VALIDAÇÃO: Conteúdo da página de Administração de Imóveis -->'
    ],
    [
        'title'   => 'Histórias',
        'slug'    => 'historias',
        'content' => '<!-- PENDENTE DE VALIDAÇÃO: Conteúdo da página de Histórias de Clientes -->'
    ],
    [
        'title'   => 'Blog',
        'slug'    => 'blog',
        'content' => '<!-- PENDENTE DE VALIDAÇÃO: Página de Blog -->'
    ],
    [
        'title'   => 'Contato',
        'slug'    => 'contato',
        'content' => '<!-- PENDENTE DE VALIDAÇÃO: Formulário e Informações de Contato -->'
    ]
];

$page_ids = [];

foreach ( $pages_to_create as $p_data ) {
    $existing = get_page_by_path( $p_data['slug'] );
    if ( ! $existing ) {
        $id = wp_insert_post([
            'post_title'   => $p_data['title'],
            'post_name'    => $p_data['slug'],
            'post_content' => $p_data['content'],
            'post_status'  => 'publish',
            'post_type'    => 'page'
        ]);
        echo "Página criada: {$p_data['title']} (ID: {$id})" . PHP_EOL;
        $page_ids[$p_data['slug']] = $id;
    } else {
        echo "Página já existente: {$p_data['title']} (ID: {$existing->ID})" . PHP_EOL;
        $page_ids[$p_data['slug']] = $existing->ID;
    }
}

// Criar o Menu Principal
$menu_name = 'Menu Principal';
$menu_exists = wp_get_nav_menu_object( $menu_name );

if ( $menu_exists ) {
    wp_delete_nav_menu( $menu_exists->term_id );
    echo "Menu antigo removido para recriação limpa." . PHP_EOL;
}

$menu_id = wp_create_nav_menu( $menu_name );
echo "Menu criado com ID: {$menu_id}" . PHP_EOL;

// Ordem dos itens conforme sitemap oficial (Seção 23.5):
// INÍCIO, QUEM SOMOS, VENDA, LOCAÇÃO ANUAL, TEMPORADA, ADMINISTRAÇÃO, HISTÓRIAS, BLOG, CONTATO

// 1. Início (Custom Link)
wp_update_nav_menu_item( $menu_id, 0, [
    'menu-item-title'   => 'Início',
    'menu-item-url'     => home_url( '/' ),
    'menu-item-status'  => 'publish',
    'menu-item-type'    => 'custom',
    'menu-item-position'=> 1
] );

// 2. Páginas na ordem exata
$order = 2;
$sitemap_order = ['quem-somos', 'venda', 'locacao-anual', 'temporada', 'administracao', 'historias', 'blog', 'contato'];

foreach ( $sitemap_order as $slug ) {
    if ( isset( $page_ids[$slug] ) ) {
        $p_obj = get_post( $page_ids[$slug] );
        wp_update_nav_menu_item( $menu_id, 0, [
            'menu-item-title'     => $p_obj->post_title,
            'menu-item-object'    => 'page',
            'menu-item-object-id' => $p_obj->ID,
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
            'menu-item-position'  => $order++
        ] );
    }
}

// Atribuir às localizações 'primary' e 'mobile'
$locations = get_nav_menu_locations();
$locations['primary'] = $menu_id;
$locations['mobile']  = $menu_id;
set_theme_mod( 'nav_menu_locations', $locations );

echo "Menu '{$menu_name}' atribuído com sucesso às localizações 'primary' e 'mobile'!" . PHP_EOL;
