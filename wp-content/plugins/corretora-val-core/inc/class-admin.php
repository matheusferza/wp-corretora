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
        add_action( 'admin_notices',       [ __CLASS__, 'flush_notice' ] );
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
        $new['cv_destaque'] = __( '⭐', 'corretora-val-core' );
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
                echo $destaque === '1' ? '⭐' : '—';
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
     * Faz flush dos rewrite rules uma vez após ativação.
     */
    public static function maybe_flush_rewrite(): void {
        if ( ! get_option( 'cvc_flush_rewrite_done' ) ) {
            flush_rewrite_rules();
            update_option( 'cvc_flush_rewrite_done', '1' );
        }
    }
}
