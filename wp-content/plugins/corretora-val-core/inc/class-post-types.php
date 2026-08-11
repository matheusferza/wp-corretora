<?php
/**
 * Custom Post Types — Corretora Val Core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CVC_Post_Types {

    public static function init(): void {
        add_action( 'init', [ __CLASS__, 'register_imovel' ], 0 );
    }

    /**
     * Registra o CPT "imovel".
     */
    public static function register_imovel(): void {

        $labels = [
            'name'                  => _x( 'Imóveis', 'Post Type General Name', 'corretora-val-core' ),
            'singular_name'         => _x( 'Imóvel', 'Post Type Singular Name', 'corretora-val-core' ),
            'menu_name'             => __( 'Imóveis', 'corretora-val-core' ),
            'name_admin_bar'        => __( 'Imóvel', 'corretora-val-core' ),
            'add_new'               => __( 'Adicionar Novo', 'corretora-val-core' ),
            'add_new_item'          => __( 'Adicionar Novo Imóvel', 'corretora-val-core' ),
            'new_item'              => __( 'Novo Imóvel', 'corretora-val-core' ),
            'edit_item'             => __( 'Editar Imóvel', 'corretora-val-core' ),
            'view_item'             => __( 'Ver Imóvel', 'corretora-val-core' ),
            'all_items'             => __( 'Todos os Imóveis', 'corretora-val-core' ),
            'search_items'          => __( 'Buscar Imóveis', 'corretora-val-core' ),
            'not_found'             => __( 'Nenhum imóvel encontrado.', 'corretora-val-core' ),
            'not_found_in_trash'    => __( 'Nenhum imóvel encontrado na lixeira.', 'corretora-val-core' ),
            'featured_image'        => __( 'Foto Principal', 'corretora-val-core' ),
            'set_featured_image'    => __( 'Definir foto principal', 'corretora-val-core' ),
            'remove_featured_image' => __( 'Remover foto principal', 'corretora-val-core' ),
            'use_featured_image'    => __( 'Usar como foto principal', 'corretora-val-core' ),
        ];

        $args = [
            'label'               => __( 'Imóvel', 'corretora-val-core' ),
            'labels'              => $labels,
            'description'         => __( 'Imóveis cadastrados na Corretora Val.', 'corretora-val-core' ),
            'public'              => true,
            'publicly_queryable'  => true,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'query_var'           => true,
            'rewrite'             => [
                'slug'       => 'imovel',
                'with_front' => false,
            ],
            'capability_type'     => 'post',
            'has_archive'         => 'imoveis',
            'hierarchical'        => false,
            'menu_position'       => 5,
            'menu_icon'           => 'dashicons-building',
            'show_in_rest'        => true,
            'supports'            => [
                'title',
                'editor',
                'thumbnail',
                'excerpt',
                'revisions',
                'custom-fields',
            ],
        ];

        register_post_type( 'imovel', $args );
    }
}
