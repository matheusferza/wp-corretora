<?php
/**
 * Dashboard Widget — Corretora Val Core
 *
 * Resumo rápido da operação: total de imóveis, status e destaques.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CVC_Dashboard {

    public static function init(): void {
        add_action( 'wp_dashboard_setup', [ __CLASS__, 'register_widget' ] );
    }

    public static function register_widget(): void {
        wp_add_dashboard_widget(
            'cvc_dashboard_widget',
            __( 'Corretora Val — Resumo da Operação', 'corretora-val-core' ),
            [ __CLASS__, 'render_widget' ]
        );
    }

    public static function render_widget(): void {
        $counts     = (array) wp_count_posts( 'imovel' );
        $unpublished = ( $counts['draft'] ?? 0 ) + ( $counts['pending'] ?? 0 ) + ( $counts['auto-draft'] ?? 0 );
        $total      = (int) array_sum( $counts ) - ( $counts['trash'] ?? 0 );
        $published  = (int) ( $counts['publish'] ?? 0 );

        $featured = new WP_Query( [
            'post_type'      => 'imovel',
            'posts_per_page' => 1,
            'meta_key'       => '_cv_destaque',
            'meta_value'     => '1',
            'fields'         => 'ids',
        ] );

        $statuses = get_terms( [
            'taxonomy'   => 'cv_status',
            'hide_empty' => false,
        ] );

        echo '<div class="cvc-dashboard">';

        echo '<table class="widefat striped" style="border:0;">';
        echo '<tbody>';
        echo '<tr><td><strong>' . esc_html__( 'Total de imóveis', 'corretora-val-core' ) . '</strong></td><td style="text-align:right;">' . (int) $total . '</td></tr>';
        echo '<tr><td><strong>' . esc_html__( 'Publicados', 'corretora-val-core' ) . '</strong></td><td style="text-align:right;">' . (int) $published . '</td></tr>';
        echo '<tr><td><strong>' . esc_html__( 'Rascunhos / pendentes', 'corretora-val-core' ) . '</strong></td><td style="text-align:right;">' . (int) $unpublished . '</td></tr>';
        echo '<tr><td><strong>' . esc_html__( 'Destaques na home', 'corretora-val-core' ) . '</strong></td><td style="text-align:right;">' . (int) $featured->found_posts . '</td></tr>';
        echo '</tbody>';
        echo '</table>';

        if ( ! is_wp_error( $statuses ) && ! empty( $statuses ) ) {
            echo '<h4 style="margin:12px 0 6px;">' . esc_html__( 'Por status', 'corretora-val-core' ) . '</h4>';
            echo '<table class="widefat striped" style="border:0;">';
            echo '<tbody>';

            foreach ( $statuses as $status ) {
                echo '<tr>';
                echo '<td>' . esc_html( $status->name ) . '</td>';
                echo '<td style="text-align:right;">' . (int) $status->count . '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
        }

        echo '</div>';
    }
}
