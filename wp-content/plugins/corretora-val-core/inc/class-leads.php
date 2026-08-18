<?php
/**
 * Leads — Corretora Val Core
 *
 * CPT "lead" (não público), recepção via AJAX (admin-ajax.php),
 * notificação por e-mail e shortcode [cv_lead_form].
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CVC_Leads {

    const STATUS = [
        'novo'        => 'Novo',
        'contato'     => 'Contato iniciado',
        'qualificado' => 'Qualificado',
        'visita'      => 'Visita agendada',
        'propçãosta'    => 'Propçãosta',
        'negociacao'  => 'Negociação',
        'fechado'     => 'Fechado',
        'perdido'     => 'Perdido',
    ];

    public static function init(): void {
        add_action( 'init',                [ __CLASS__, 'register_post_type' ] );
        add_action( 'add_meta_boxes',      [ __CLASS__, 'add_meta_boxes' ] );
        add_action( 'save_post_lead',      [ __CLASS__, 'save_meta' ], 10, 2 );
        add_filter( 'manage_lead_posts_columns',       [ __CLASS__, 'lead_columns' ] );
        add_action( 'manage_lead_posts_custom_column', [ __CLASS__, 'lead_column_content' ], 10, 2 );
        add_action( 'admin_head',          [ __CLASS__, 'admin_styles' ] );
        add_action( 'wp_ajax_cv_lead_submit',        [ __CLASS__, 'handle_submit' ] );
        add_action( 'wp_ajax_nopriv_cv_lead_submit', [ __CLASS__, 'handle_submit' ] );
        add_shortcode( 'cv_lead_form',     [ __CLASS__, 'render_shortcode' ] );
    }

    /**
     * Registra o CPT "lead" (somente admin).
     */
    public static function register_post_type(): void {
        $labels = [
            'name'               => _x( 'Leads', 'Post Type General Name', 'corretora-val-core' ),
            'singular_name'      => _x( 'Lead', 'Post Type Singular Name', 'corretora-val-core' ),
            'menu_name'          => __( 'Leads', 'corretora-val-core' ),
            'edit_item'          => __( 'Editar Lead', 'corretora-val-core' ),
            'view_item'          => __( 'Ver Lead', 'corretora-val-core' ),
            'search_items'       => __( 'Buscar Leads', 'corretora-val-core' ),
            'not_found'          => __( 'Nenhum lead encontrado.', 'corretora-val-core' ),
            'not_found_in_trash' => __( 'Nenhum lead na lixeira.', 'corretora-val-core' ),
            'all_items'          => __( 'Todos os Leads', 'corretora-val-core' ),
        ];

        register_post_type( 'lead', [
            'label'               => __( 'Leads', 'corretora-val-core' ),
            'labels'              => $labels,
            'description'         => __( 'Leads captados no site da Corretora Val.', 'corretora-val-core' ),
            'public'              => false,
            'publicly_queryable'  => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'query_var'           => false,
            'rewrite'             => false,
            'capability_type'     => 'post',
            'has_archive'         => false,
            'hierarchical'        => false,
            'exclude_from_search' => true,
            'menu_position'       => 6,
            'menu_icon'           => 'dashicons-email-alt',
            'supports'            => [ 'title' ],
        ] );
    }

    /**
     * Meta box com dados do lead e status.
     */
    public static function add_meta_boxes(): void {
        add_meta_box(
            'cv-lead-dados',
            __( 'Dados do Lead', 'corretora-val-core' ),
            [ __CLASS__, 'render_meta_box' ],
            'lead',
            'normal',
            'high'
        );
    }

    public static function render_meta_box( WP_Post $post ): void {
        wp_nonce_field( 'cv_lead_meta_save', 'cv_lead_meta_nonce' );

        $meta = get_post_meta( $post->ID );
        $get  = static function ( string $key ) use ( $meta ): string {
            return isset( $meta[ $key ][0] ) ? esc_attr( $meta[ $key ][0] ) : '';
        };

        $imovel_id = (int) $get( '_lead_imovel' );
        ?>
        <div class="cv-lead-box" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;padding:8px 0;">

            <div>
                <label><strong><?php esc_html_e( 'Nome', 'corretora-val-core' ); ?></strong></label>
                <p style="margin:4px 0 0;"><?php echo $get( '_lead_nome' ) ? esc_html( $get( '_lead_nome' ) ) : '—'; ?></p>
            </div>

            <div>
                <label><strong><?php esc_html_e( 'E-mail', 'corretora-val-core' ); ?></strong></label>
                <p style="margin:4px 0 0;">
                    <?php if ( $get( '_lead_email' ) ) : ?>
                        <a href="mailto:<?php echo esc_attr( $get( '_lead_email' ) ); ?>"><?php echo esc_html( $get( '_lead_email' ) ); ?></a>
                    <?php else : ?>—<?php endif; ?>
                </p>
            </div>

            <div>
                <label><strong><?php esc_html_e( 'WhatsApp / Telefone', 'corretora-val-core' ); ?></strong></label>
                <p style="margin:4px 0 0;"><?php echo $get( '_lead_telefone' ) ? esc_html( $get( '_lead_telefone' ) ) : '—'; ?></p>
            </div>

            <div>
                <label><strong><?php esc_html_e( 'Origem', 'corretora-val-core' ); ?></strong></label>
                <p style="margin:4px 0 0;"><?php echo esc_html( ucfirst( $get( '_lead_origem' ) ?: 'contato' ) ); ?></p>
            </div>

            <?php if ( $imovel_id ) : ?>
                <div style="grid-column:1/-1">
                    <label><strong><?php esc_html_e( 'Imóvel de interesse', 'corretora-val-core' ); ?></strong></label>
                    <p style="margin:4px 0 0;">
                        <a href="<?php echo esc_url( get_edit_post_link( $imovel_id ) ); ?>" target="_blank" rel="noopener">
                            <?php echo esc_html( get_the_title( $imovel_id ) ?: '#' . $imovel_id ); ?>
                        </a>
                    </p>
                </div>
            <?php endif; ?>

            <div style="grid-column:1/-1">
                <label for="cv_lead_mensagem"><strong><?php esc_html_e( 'Mensagem', 'corretora-val-core' ); ?></strong></label>
                <p style="margin:4px 0 0; white-space:pre-wrap;"><?php echo $get( '_lead_mensagem' ) ? esc_html( $get( '_lead_mensagem' ) ) : '—'; ?></p>
            </div>

            <div style="grid-column:1/-1">
                <label for="cv_lead_status"><strong><?php esc_html_e( 'Status', 'corretora-val-core' ); ?></strong></label>
                <select id="cv_lead_status" name="_lead_status" style="width:100%;margin-top:4px;">
                    <?php foreach ( self::STATUS as $key => $label ) : ?>
                        <option value="<?php echo esc_attr( $key ); ?>" <?php selected( $get( '_lead_status' ), $key ); ?>>
                            <?php echo esc_html( $label ); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>
        <?php
    }

    /**
     * Salva o status do lead (demais campos são somente leitura).
     */
    public static function save_meta( int $post_id, WP_Post $post ): void {
        if (
            ! isset( $_POST['cv_lead_meta_nonce'] ) ||
            ! wp_verify_nonce( sanitize_key( $_POST['cv_lead_meta_nonce'] ), 'cv_lead_meta_save' )
        ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $status = sanitize_key( $_POST['_lead_status'] ?? 'novo' );

        if ( ! isset( self::STATUS[ $status ] ) ) {
            $status = 'novo';
        }

        update_post_meta( $post_id, '_lead_status', $status );
    }

    /**
     * Colunas da listagem de leads.
     */
    public static function lead_columns( array $columns ): array {
        $new = [];
        $new['cb']          = $columns['cb'];
        $new['title']       = __( 'Lead', 'corretora-val-core' );
        $new['lead_nome']   = __( 'Nome', 'corretora-val-core' );
        $new['lead_email']  = __( 'E-mail', 'corretora-val-core' );
        $new['lead_telefone'] = __( 'Telefone', 'corretora-val-core' );
        $new['lead_imovel'] = __( 'Imóvel', 'corretora-val-core' );
        $new['lead_origem'] = __( 'Origem', 'corretora-val-core' );
        $new['lead_status'] = __( 'Status', 'corretora-val-core' );
        $new['date']        = $columns['date'];

        return $new;
    }

    public static function lead_column_content( string $column, int $post_id ): void {
        $get = static function ( string $key ) use ( $post_id ): string {
            return (string) get_post_meta( $post_id, $key, true );
        };

        switch ( $column ) {
            case 'lead_nome':
                echo $get( '_lead_nome' ) ? esc_html( $get( '_lead_nome' ) ) : '—';
                break;

            case 'lead_email':
                $email = $get( '_lead_email' );
                echo $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '—';
                break;

            case 'lead_telefone':
                echo $get( '_lead_telefone' ) ? esc_html( $get( '_lead_telefone' ) ) : '—';
                break;

            case 'lead_imovel':
                $imovel_id = (int) $get( '_lead_imovel' );
                if ( $imovel_id ) {
                    echo '<a href="' . esc_url( get_edit_post_link( $imovel_id ) ) . '">' . esc_html( get_the_title( $imovel_id ) ?: '#' . $imovel_id ) . '</a>';
                } else {
                    echo '—';
                }
                break;

            case 'lead_origem':
                $origem = $get( '_lead_origem' );
                echo $origem ? esc_html( ucfirst( $origem ) ) : '—';
                break;

            case 'lead_status':
                $status = $get( '_lead_status' );
                $label  = self::STATUS[ $status ] ?? $status ?: '—';
                echo '<span class="cv-lead-status cv-lead-status--' . esc_attr( $status ?: 'novo' ) . '">' . esc_html( $label ) . '</span>';
                break;
        }
    }

    public static function admin_styles(): void {
        $screen = get_current_screen();
        if ( ! $screen || $screen->post_type !== 'lead' ) {
            return;
        }
        ?>
        <style>
            .cv-lead-status {
                display: inline-block;
                padding: 3px 10px;
                border-radius: 999px;
                font-size: 12px;
                font-weight: 600;
                background: #f0f0f1;
                color: #2c3338;
            }
            .cv-lead-status--novo        { background: #e8f0fe; color: #1967d2; }
            .cv-lead-status--contato     { background: #fef7e0; color: #b26a00; }
            .cv-lead-status--qualificado { background: #e6f4ea; color: #137333; }
            .cv-lead-status--visita      { background: #e4f4fb; color: #0b57d0; }
            .cv-lead-status--propçãosta    { background: #f3e8fd; color: #7627bb; }
            .cv-lead-status--negociacao  { background: #fef1f1; color: #c5221f; }
            .cv-lead-status--fechado     { background: #e6f4ea; color: #137333; }
            .cv-lead-status--perdido     { background: #f1f3f4; color: #5f6368; }
        </style>
        <?php
    }

    /**
     * Processa o envio do formulário de lead via AJAX.
     */
    public static function handle_submit(): void {
        check_ajax_referer( 'cv_lead_nonce', 'nonce' );

        // Honeypot: se preenchido, é bot. Responde sucesso silenciosamente.
        if ( ! empty( $_POST['website'] ) ) {
            wp_send_json_success( [ 'message' => __( 'Mensagem enviada com sucesso! Em breve entraremos em contato.', 'corretora-val-core' ) ] );
        }

        $nome     = sanitize_text_field( $_POST['nome'] ?? '' );
        $email    = sanitize_email( $_POST['email'] ?? '' );
        $telefone = sanitize_text_field( $_POST['telefone'] ?? '' );
        $mensagem = sanitize_textarea_field( $_POST['mensagem'] ?? '' );
        $origem   = sanitize_key( $_POST['origem'] ?? 'contato' );
        $imovel_id = absint( $_POST['imovel_id'] ?? 0 );

        if ( $origem === '' || strlen( $origem ) > 20 ) {
            $origem = 'contato';
        }

        if ( empty( $nome ) || ( empty( $email ) && empty( $telefone ) ) ) {
            wp_send_json_error(
                [ 'message' => __( 'Informe seu nome e um contato (e-mail ou WhatsApp).', 'corretora-val-core' ) ],
                400
            );
        }

        $lead_id = wp_insert_post( [
            'post_type'   => 'lead',
            'post_status' => 'publish',
            'post_title'  => sprintf(
                /* translators: %s: nome do lead. */
                __( 'Lead: %s', 'corretora-val-core' ),
                $nome
            ),
            'meta_input'  => [
                '_lead_nome'     => $nome,
                '_lead_email'    => $email,
                '_lead_telefone' => $telefone,
                '_lead_mensagem' => $mensagem,
                '_lead_imovel'   => $imovel_id,
                '_lead_origem'   => $origem,
                '_lead_status'   => 'novo',
            ],
        ] );

        if ( is_wp_error( $lead_id ) ) {
            wp_send_json_error(
                [ 'message' => __( 'Não foi possível enviar. Tente novamente.', 'corretora-val-core' ) ],
                500
            );
        }

        self::notify_admin( $lead_id, $nome, $email, $telefone, $mensagem, $imovel_id, $origem );

        wp_send_json_success(
            [ 'message' => __( 'Mensagem enviada com sucesso! Em breve entraremos em contato.', 'corretora-val-core' ) ]
        );
    }

    /**
     * Envia e-mail de notificação para o e-mail configurado.
     */
    private static function notify_admin( int $lead_id, string $nome, string $email, string $telefone, string $mensagem, int $imovel_id, string $origem ): void {
        $to = CVC_Settings::get_option( 'contact_email' );

        if ( ! $to ) {
            return;
        }

        $subject = sprintf(
            /* translators: %s: nome do lead. */
            __( '[Corretora Val] Novo lead: %s', 'corretora-val-core' ),
            $nome
        );

        $rows = [
            __( 'Nome', 'corretora-val-core' )     => $nome,
            __( 'E-mail', 'corretora-val-core' )   => $email ?: '—',
            __( 'Telefone', 'corretora-val-core' ) => $telefone ?: '—',
            __( 'Origem', 'corretora-val-core' )   => ucfirst( $origem ),
        ];

        if ( $imovel_id ) {
            $rows[ __( 'Imóvel', 'corretora-val-core' ) ] = get_the_title( $imovel_id ) ?: '#' . $imovel_id;
        }

        if ( $mensagem ) {
            $rows[ __( 'Mensagem', 'corretora-val-core' ) ] = $mensagem;
        }

        $html  = '<h2>' . esc_html__( 'Novo lead recebido pelo site', 'corretora-val-core' ) . '</h2>';
        $html .= '<table style="border-collapse:collapse;width:100%;">';

        foreach ( $rows as $label => $value ) {
            $html .= '<tr>';
            $html .= '<td style="border:1px solid #ddd;padding:8px;font-weight:bold;">' . esc_html( $label ) . '</td>';
            $html .= '<td style="border:1px solid #ddd;padding:8px;">' . esc_html( $value ) . '</td>';
            $html .= '</tr>';
        }

        $html .= '</table>';
        $html .= '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $lead_id . '&action=edit' ) ) . '">' . esc_html__( 'Ver lead no painel', 'corretora-val-core' ) . '</a></p>';

        wp_mail( $to, $subject, $html, [ 'Content-Type: text/html; charset=UTF-8' ] );
    }

    /**
     * Shortcode do formulário de contato/interesse.
     *
     * Atributos: origem (contato|imovel), imovel_id (opcional).
     */
    public static function render_shortcode( array $atts ): string {
        $atts = shortcode_atts( [
            'origem'   => 'contato',
            'imovel_id' => 0,
            'title'    => '',
        ], $atts, 'cv_lead_form' );

        $atts['origem']   = in_array( $atts['origem'], [ 'contato', 'imovel', 'proprietario' ], true ) ? $atts['origem'] : 'contato';
        $atts['imovel_id'] = absint( $atts['imovel_id'] );

        if ( $atts['imovel_id'] === 0 && is_singular( 'imovel' ) ) {
            $atts['imovel_id'] = get_the_ID();
        }

        wp_enqueue_script( 'cv-leads', CVC_URI . 'assets/js/leads.js', [], CVC_VERSION, true );
        wp_localize_script( 'cv-leads', 'cvLeads', [
            'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'cv_lead_nonce' ),
            'messages' => [
                'success' => __( 'Mensagem enviada com sucesso! Em breve entraremos em contato.', 'corretora-val-core' ),
                'error'   => __( 'Não foi possível enviar. Verifique os campos e tente novamente.', 'corretora-val-core' ),
            ],
        ] );

        ob_start();

        if ( $atts['title'] ) {
            echo '<h3 class="cv-lead-form__title">' . esc_html( $atts['title'] ) . '</h3>';
        }
        ?>
        <form class="cv-lead-form" data-cv-lead-form novalidate>
            <div class="cv-form-row">
                <div class="cv-form-field">
                    <label for="cv-lead-nome"><?php esc_html_e( 'Nome *', 'corretora-val-core' ); ?></label>
                    <input type="text" id="cv-lead-nome" name="nome" required autocomplete="name">
                </div>
                <div class="cv-form-field">
                    <label for="cv-lead-email"><?php esc_html_e( 'E-mail', 'corretora-val-core' ); ?></label>
                    <input type="email" id="cv-lead-email" name="email" autocomplete="email">
                </div>
            </div>
            <div class="cv-form-row">
                <div class="cv-form-field">
                    <label for="cv-lead-telefone"><?php esc_html_e( 'WhatsApp / Telefone', 'corretora-val-core' ); ?></label>
                    <input type="tel" id="cv-lead-telefone" name="telefone" autocomplete="tel">
                </div>
            </div>
            <div class="cv-form-field">
                <label for="cv-lead-mensagem"><?php esc_html_e( 'Mensagem', 'corretora-val-core' ); ?></label>
                <textarea id="cv-lead-mensagem" name="mensagem" rows="4"></textarea>
            </div>

            <input type="hidden" name="origem" value="<?php echo esc_attr( $atts['origem'] ); ?>">
            <input type="hidden" name="imovel_id" value="<?php echo esc_attr( $atts['imovel_id'] ); ?>">

            <div class="cv-lead-hp" aria-hidden="true">
                <label for="cv-lead-website"><?php esc_html_e( 'Website', 'corretora-val-core' ); ?></label>
                <input type="text" id="cv-lead-website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <button type="submit" class="cv-btn cv-btn--primary cv-btn--block">
                <?php esc_html_e( 'Enviar mensagem', 'corretora-val-core' ); ?>
            </button>

            <p class="cv-lead-form__status" role="status" aria-live="polite"></p>
        </form>
        <?php
        return ob_get_clean();
    }
}
