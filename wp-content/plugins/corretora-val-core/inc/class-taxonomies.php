<?php
/**
 * Taxonomias — Corretora Val Core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CVC_Taxonomies {

    public static function init(): void {
        add_action( 'init', [ __CLASS__, 'register_all' ], 0 );
    }

    public static function register_all(): void {
        self::register_operacao();
        self::register_tipo_imovel();
        self::register_cidade();
        self::register_bairro();
        self::register_status_imovel();
    }

    /**
     * Operação: Venda | Locação | Temporada | Lançamento
     */
    private static function register_operacao(): void {
        $labels = [
            'name'          => _x( 'Operações', 'taxonomy general name', 'corretora-val-core' ),
            'singular_name' => _x( 'Operação', 'taxonomy singular name', 'corretora-val-core' ),
            'search_items'  => __( 'Buscar Operações', 'corretora-val-core' ),
            'all_items'     => __( 'Todas as Operações', 'corretora-val-core' ),
            'edit_item'     => __( 'Editar Operação', 'corretora-val-core' ),
            'add_new_item'  => __( 'Adicionar Nova Operação', 'corretora-val-core' ),
            'menu_name'     => __( 'Operações', 'corretora-val-core' ),
        ];

        register_taxonomy( 'cv_operacao', [ 'imovel' ], [
            'labels'            => $labels,
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => [ 'slug' => 'operacao' ],
        ] );
    }

    /**
     * Tipo de imóvel: Apartamento | Casa | Cobertura | Studio | Terreno | Comercial...
     */
    private static function register_tipo_imovel(): void {
        $labels = [
            'name'          => _x( 'Tipos de Imóvel', 'taxonomy general name', 'corretora-val-core' ),
            'singular_name' => _x( 'Tipo de Imóvel', 'taxonomy singular name', 'corretora-val-core' ),
            'search_items'  => __( 'Buscar Tipos', 'corretora-val-core' ),
            'all_items'     => __( 'Todos os Tipos', 'corretora-val-core' ),
            'edit_item'     => __( 'Editar Tipo', 'corretora-val-core' ),
            'add_new_item'  => __( 'Adicionar Novo Tipo', 'corretora-val-core' ),
            'menu_name'     => __( 'Tipos', 'corretora-val-core' ),
        ];

        register_taxonomy( 'cv_tipo', [ 'imovel' ], [
            'labels'            => $labels,
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => [ 'slug' => 'tipo' ],
        ] );
    }

    /**
     * Cidade
     */
    private static function register_cidade(): void {
        $labels = [
            'name'          => _x( 'Cidades', 'taxonomy general name', 'corretora-val-core' ),
            'singular_name' => _x( 'Cidade', 'taxonomy singular name', 'corretora-val-core' ),
            'all_items'     => __( 'Todas as Cidades', 'corretora-val-core' ),
            'add_new_item'  => __( 'Adicionar Cidade', 'corretora-val-core' ),
            'menu_name'     => __( 'Cidades', 'corretora-val-core' ),
        ];

        register_taxonomy( 'cv_cidade', [ 'imovel' ], [
            'labels'            => $labels,
            'hierarchical'      => false,
            'public'            => true,
            'show_ui'           => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => [ 'slug' => 'cidade' ],
        ] );
    }

    /**
     * Bairro
     */
    private static function register_bairro(): void {
        $labels = [
            'name'          => _x( 'Bairros', 'taxonomy general name', 'corretora-val-core' ),
            'singular_name' => _x( 'Bairro', 'taxonomy singular name', 'corretora-val-core' ),
            'all_items'     => __( 'Todos os Bairros', 'corretora-val-core' ),
            'add_new_item'  => __( 'Adicionar Bairro', 'corretora-val-core' ),
            'menu_name'     => __( 'Bairros', 'corretora-val-core' ),
        ];

        register_taxonomy( 'cv_bairro', [ 'imovel' ], [
            'labels'            => $labels,
            'hierarchical'      => false,
            'public'            => true,
            'show_ui'           => true,
            'show_in_rest'      => true,
            'show_admin_column' => false,
            'rewrite'           => [ 'slug' => 'bairro' ],
        ] );
    }

    /**
     * Status: Rascunho | Ativo | Reservado | Negociação | Vendido | Alugado | Inativo
     */
    private static function register_status_imovel(): void {
        $labels = [
            'name'          => _x( 'Status', 'taxonomy general name', 'corretora-val-core' ),
            'singular_name' => _x( 'Status', 'taxonomy singular name', 'corretora-val-core' ),
            'all_items'     => __( 'Todos os Status', 'corretora-val-core' ),
            'add_new_item'  => __( 'Adicionar Status', 'corretora-val-core' ),
            'menu_name'     => __( 'Status', 'corretora-val-core' ),
        ];

        register_taxonomy( 'cv_status', [ 'imovel' ], [
            'labels'            => $labels,
            'hierarchical'      => true,
            'public'            => false,
            'show_ui'           => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => false,
        ] );
    }
}
