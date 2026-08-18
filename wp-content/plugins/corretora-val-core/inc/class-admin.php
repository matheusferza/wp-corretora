<?php
/**
 * Customizações do Admin — Corretora Val Core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CVC_Admin {

    public static function init(): void {
        add_action( 'admin_head',          [ __CLASS__, 'admin_styles' ] );
        add_filter( 'manage_imovel_posts_columns',       [ __CLASS__, 'imovel_columns' ] );
        add_action( 'manage_imovel_posts_custom_column', [ __CLASS__, 'imovel_column_content' ], 10, 2 );
        add_filter( 'manage_edit-imovel_sortable_columns', [ __CLASS__, 'sortable_columns' ] );
        add_action( 'pre_get_posts',       [ __CLASS__, 'sort_by_meta' ] );
        add_action( 'admin_notices',       [ __CLASS__, 'flush_notice' ] );
        add_action( 'admin_menu',          [ __CLASS__, 'menu_cleanup' ], 999 );
        add_action( 'init',                [ __CLASS__, 'maybe_flush_rewrite' ], 99 );
    }

    /**
     * CSS mínimo para o admin.
     */
    public static function admin_styles(): void {
        $screen = get_current_screen();
        if ( ! $screen || $screen->post_type !== 'imovel' ) {
            return;
        }
        ?>
        <style>
            .cv-meta-box input[type="text"],
            .cv-meta-box input[type="number"],
            .cv-meta-box input[type="url"] {
                border: 1px solid #dcdcde;
                border-radius: 4px;
                padding: 6px 10px;
                font-size: 13px;
                margin-top: 4px;
            }
            .column-cv_preco { width: 140px; }
            .column-cv_codigo { width: 100px; }
            .column-cv_destaque { width: 80px; text-align:center; }
            .column-cv_destaque .cvc-star { color: #B58A3A; }

            /* Galeria */
            .cv-gallery-preview { display: flex; flex-wrap: wrap; gap: 10px; }
            .cvc-gallery__item {
                position: relative;
                width: 100px;
                height: 80px;
                border-radius: 6px;
                overflow: visible;
            }
            .cvc-gallery__img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 6px;
                border: 1px solid #dcdcde;
                display: block;
            }
            .cvc-gallery__remove {
                position: absolute;
                top: -8px;
                right: -8px;
                width: 22px;
                height: 22px;
                line-height: 1;
                padding: 0;
                border: none;
                border-radius: 50%;
                background: #d63638;
                color: #fff;
                font-size: 14px;
                font-weight: 700;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .cvc-gallery__remove:hover { background: #b32d2e; }
        </style>
        <?php
    }

    /**
     * Colunas da listagem de imóveis.
     */
    public static function imovel_columns( array $columns ): array {
        $new = [];
        $new['cb']          = $columns['cb'];
        $new['title']       = __( 'Título', 'corretora-val-core' );
        $new['cv_codigo']   = __( 'Código', 'corretora-val-core' );
        $new['taxonomy-cv_operacao'] = __( 'Operação', 'corretora-val-core' );
        $new['taxonomy-cv_tipo']     = __( 'Tipo', 'corretora-val-core' );
        $new['taxonomy-cv_cidade']   = __( 'Cidade', 'corretora-val-core' );
        $new['taxonomy-cv_status']   = __( 'Status', 'corretora-val-core' );
        $new['cv_preco']    = __( 'Preço', 'corretora-val-core' );
        $new['cv_destaque'] = __( 'Destaque', 'corretora-val-core' );
        $new['date']        = $columns['date'];

        return $new;
    }

    /**
     * Conteúdo das colunas customizadas.
     */
    public static function imovel_column_content( string $column, int $post_id ): void {
        switch ( $column ) {
            case 'cv_codigo':
                $codigo = get_post_meta( $post_id, '_cv_codigo', true );
                echo $codigo ? esc_html( $codigo ) : '<span style="color:#aaa">—</span>';
                break;

            case 'cv_preco':
                $preco = (float) get_post_meta( $post_id, '_cv_preco', true );
                echo $preco ? esc_html( 'R$ ' . number_format( $preco, 0, ',', '.' ) ) : '<span style="color:#aaa">—</span>';
                break;

            case 'cv_destaque':
                $destaque = get_post_meta( $post_id, '_cv_destaque', true );
                if ( $destaque === '1' ) {
                    echo '<span class="dashicons dashicons-star-filled cvc-star" aria-label="' . esc_attr__( 'Em destaque', 'corretora-val-core' ) . '"></span>';
                } else {
                    echo '—';
                }
                break;
        }
    }

    /**
     * Colunas ordenáveis.
     */
    public static function sortable_columns( array $columns ): array {
        $columns['cv_preco']  = 'cv_preco';
        $columns['cv_codigo'] = 'cv_codigo';
        return $columns;
    }

    /**
     * Aplica a ordenação por meta quando a coluna ordenável é usada.
     */
    public static function sort_by_meta( WP_Query $query ): WP_Query {
        if ( ! is_admin() || ! $query->is_main_query() ) {
            return $query;
        }

        if ( $query->get( 'post_type' ) !== 'imovel' ) {
            return $query;
        }

        $orderby = $query->get( 'orderby' );

        if ( $orderby === 'cv_preco' ) {
            $query->set( 'meta_key', '_cv_preco' );
            $query->set( 'orderby', 'meta_value_num' );
        } elseif ( $orderby === 'cv_codigo' ) {
            $query->set( 'meta_key', '_cv_codigo' );
            $query->set( 'orderby', 'meta_value' );
        }

        return $query;
    }

    /**
     * Oculta menus administrativos não essenciais quando o painel
     * simplificado está ativo (aplicado apenas a não administradores).
     */
    public static function menu_cleanup(): void {
        if ( ! CVC_Settings::get_option( 'simple_admin' ) ) {
            return;
        }

        if ( current_user_can( 'manage_options' ) ) {
            return;
        }

        remove_menu_page( 'edit-comments.php' );    // Comentários.
        remove_menu_page( 'tools.php' );            // Ferramentas.
        remove_menu_page( 'plugins.php' );          // Plugins.
    }

    /**
     * Aviso para dar flush nos rewrite rules após ativação.
     */
    public static function flush_notice(): void {
        if ( ! get_option( 'cvc_flush_rewrite_done' ) ) {
            echo '<div class="notice notice-warning is-dismissible"><p>';
            esc_html_e( 'Corretora Val Core: acesse Configurações → Links permanentes e clique em Salvar para atualizar as URLs.', 'corretora-val-core' );
            echo '</p></div>';
        }
    }

    /**
     * Faz flush dos rewrite rules uma vez após ativação ou mudança no CPT.
     */
    public static function maybe_flush_rewrite(): void {
        if ( get_option( 'cvc_flush_rewrite_done' ) !== CVC_VERSION ) {
            flush_rewrite_rules();
            update_option( 'cvc_flush_rewrite_done', CVC_VERSION );
        }
    }
}
