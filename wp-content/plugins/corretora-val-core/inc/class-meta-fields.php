<?php
/**
 * Meta Fields do CPT Imóvel — Corretora Val Core
 *
 * Todos os campos são salvos como post_meta.
 * Prefixo: _cv_
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CVC_Meta_Fields {

    /**
     * Campos e seus tipos para sanitização/validação.
     */
    private static array $fields = [
        // Identificação
        '_cv_codigo'         => 'text',

        // Localização
        '_cv_cep'            => 'text',
        '_cv_endereco'       => 'text',
        '_cv_numero'         => 'text',
        '_cv_complemento'    => 'text',
        '_cv_bairro_texto'   => 'text',
        '_cv_cidade_texto'   => 'text',
        '_cv_estado'         => 'text',

        // Financeiro
        '_cv_preco'          => 'float',
        '_cv_preco_condominio' => 'float',
        '_cv_preco_iptu'     => 'float',

        // Características
        '_cv_quartos'        => 'int',
        '_cv_suites'         => 'int',
        '_cv_banheiros'      => 'int',
        '_cv_vagas'          => 'int',
        '_cv_area_total'     => 'float',
        '_cv_area_privativa' => 'float',
        '_cv_andar'          => 'int',
        '_cv_total_andares'  => 'int',

        // Extras
        '_cv_destaque'       => 'bool',
        '_cv_aceita_permuta' => 'bool',
        '_cv_video_url'      => 'url',
        '_cv_tour_virtual'   => 'url',
        '_cv_mapa_lat'       => 'float',
        '_cv_mapa_lng'       => 'float',
    ];

    public static function init(): void {
        add_action( 'add_meta_boxes',  [ __CLASS__, 'add_meta_boxes' ] );
        add_action( 'save_post_imovel', [ __CLASS__, 'save_meta' ], 10, 2 );
        add_action( 'init',            [ __CLASS__, 'register_rest_fields' ] );
    }

    /**
     * Registra as meta boxes no editor.
     */
    public static function add_meta_boxes(): void {
        add_meta_box(
            'cv-imovel-dados',
            __( 'Dados do Imóvel', 'corretora-val-core' ),
            [ __CLASS__, 'render_meta_box' ],
            'imovel',
            'normal',
            'high'
        );
    }

    /**
     * Renderiza a meta box.
     */
    public static function render_meta_box( WP_Post $post ): void {
        wp_nonce_field( 'cv_imovel_meta_save', 'cv_imovel_meta_nonce' );
        $meta = get_post_meta( $post->ID );

        $get = static function ( string $key ) use ( $meta ): string {
            return isset( $meta[ $key ][0] ) ? esc_attr( $meta[ $key ][0] ) : '';
        };
        ?>
        <div class="cv-meta-box" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;padding:8px 0;">

            <div>
                <label for="cv_codigo"><strong><?php esc_html_e( 'Código', 'corretora-val-core' ); ?></strong></label>
                <input type="text" id="cv_codigo" name="_cv_codigo" value="<?php echo $get( '_cv_codigo' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_preco"><strong><?php esc_html_e( 'Preço (R$)', 'corretora-val-core' ); ?></strong></label>
                <input type="number" step="0.01" id="cv_preco" name="_cv_preco" value="<?php echo $get( '_cv_preco' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_preco_condominio"><strong><?php esc_html_e( 'Condomínio (R$)', 'corretora-val-core' ); ?></strong></label>
                <input type="number" step="0.01" id="cv_preco_condominio" name="_cv_preco_condominio" value="<?php echo $get( '_cv_preco_condominio' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_preco_iptu"><strong><?php esc_html_e( 'IPTU (R$/ano)', 'corretora-val-core' ); ?></strong></label>
                <input type="number" step="0.01" id="cv_preco_iptu" name="_cv_preco_iptu" value="<?php echo $get( '_cv_preco_iptu' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_area_privativa"><strong><?php esc_html_e( 'Área Privativa (m²)', 'corretora-val-core' ); ?></strong></label>
                <input type="number" step="0.01" id="cv_area_privativa" name="_cv_area_privativa" value="<?php echo $get( '_cv_area_privativa' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_area_total"><strong><?php esc_html_e( 'Área Total (m²)', 'corretora-val-core' ); ?></strong></label>
                <input type="number" step="0.01" id="cv_area_total" name="_cv_area_total" value="<?php echo $get( '_cv_area_total' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_quartos"><strong><?php esc_html_e( 'Quartos', 'corretora-val-core' ); ?></strong></label>
                <input type="number" min="0" id="cv_quartos" name="_cv_quartos" value="<?php echo $get( '_cv_quartos' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_suites"><strong><?php esc_html_e( 'Suítes', 'corretora-val-core' ); ?></strong></label>
                <input type="number" min="0" id="cv_suites" name="_cv_suites" value="<?php echo $get( '_cv_suites' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_banheiros"><strong><?php esc_html_e( 'Banheiros', 'corretora-val-core' ); ?></strong></label>
                <input type="number" min="0" id="cv_banheiros" name="_cv_banheiros" value="<?php echo $get( '_cv_banheiros' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_vagas"><strong><?php esc_html_e( 'Vagas', 'corretora-val-core' ); ?></strong></label>
                <input type="number" min="0" id="cv_vagas" name="_cv_vagas" value="<?php echo $get( '_cv_vagas' ); ?>" style="width:100%">
            </div>

            <div style="grid-column:1/-1">
                <label for="cv_endereco"><strong><?php esc_html_e( 'Endereço', 'corretora-val-core' ); ?></strong></label>
                <input type="text" id="cv_endereco" name="_cv_endereco" value="<?php echo $get( '_cv_endereco' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_bairro_texto"><strong><?php esc_html_e( 'Bairro (texto livre)', 'corretora-val-core' ); ?></strong></label>
                <input type="text" id="cv_bairro_texto" name="_cv_bairro_texto" value="<?php echo $get( '_cv_bairro_texto' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_cep"><strong><?php esc_html_e( 'CEP', 'corretora-val-core' ); ?></strong></label>
                <input type="text" id="cv_cep" name="_cv_cep" value="<?php echo $get( '_cv_cep' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_video_url"><strong><?php esc_html_e( 'Vídeo (URL YouTube/Vimeo)', 'corretora-val-core' ); ?></strong></label>
                <input type="url" id="cv_video_url" name="_cv_video_url" value="<?php echo $get( '_cv_video_url' ); ?>" style="width:100%">
            </div>

            <div>
                <label for="cv_tour_virtual"><strong><?php esc_html_e( 'Tour Virtual (URL)', 'corretora-val-core' ); ?></strong></label>
                <input type="url" id="cv_tour_virtual" name="_cv_tour_virtual" value="<?php echo $get( '_cv_tour_virtual' ); ?>" style="width:100%">
            </div>

            <div style="display:flex;align-items:center;gap:8px">
                <input type="checkbox" id="cv_destaque" name="_cv_destaque" value="1" <?php checked( $get( '_cv_destaque' ), '1' ); ?>>
                <label for="cv_destaque"><strong><?php esc_html_e( 'Destaque na home', 'corretora-val-core' ); ?></strong></label>
            </div>

            <div style="display:flex;align-items:center;gap:8px">
                <input type="checkbox" id="cv_aceita_permuta" name="_cv_aceita_permuta" value="1" <?php checked( $get( '_cv_aceita_permuta' ), '1' ); ?>>
                <label for="cv_aceita_permuta"><strong><?php esc_html_e( 'Aceita permuta', 'corretora-val-core' ); ?></strong></label>
            </div>

        </div>
        <?php
    }

    /**
     * Salva os meta fields com sanitização por tipo.
     */
    public static function save_meta( int $post_id, WP_Post $post ): void {
        // Verifica nonce
        if (
            ! isset( $_POST['cv_imovel_meta_nonce'] ) ||
            ! wp_verify_nonce( sanitize_key( $_POST['cv_imovel_meta_nonce'] ), 'cv_imovel_meta_save' )
        ) {
            return;
        }

        // Não salva em autosave
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        // Verifica permissão
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        foreach ( self::$fields as $key => $type ) {
            $name = ltrim( $key, '_' ); // Remove o _ inicial para o $_POST
            $raw  = $_POST[ $key ] ?? null; // phpcs:ignore WordPress.Security.NonceVerification

            if ( $raw === null && $type !== 'bool' ) {
                delete_post_meta( $post_id, $key );
                continue;
            }

            $value = match ( $type ) {
                'text'  => sanitize_text_field( $raw ?? '' ),
                'float' => (string) floatval( $raw ?? 0 ),
                'int'   => (string) intval( $raw ?? 0 ),
                'bool'  => isset( $_POST[ $key ] ) ? '1' : '0',
                'url'   => esc_url_raw( $raw ?? '' ),
                default => sanitize_text_field( $raw ?? '' ),
            };

            update_post_meta( $post_id, $key, $value );
        }
    }

    /**
     * Registra campos para a REST API.
     */
    public static function register_rest_fields(): void {
        foreach ( self::$fields as $key => $type ) {
            register_rest_field( 'imovel', ltrim( $key, '_' ), [
                'get_callback' => static function ( array $object ) use ( $key ) {
                    return get_post_meta( $object['id'], $key, true );
                },
                'schema' => [
                    'type'    => match ( $type ) {
                        'float' => 'number',
                        'int'   => 'integer',
                        'bool'  => 'boolean',
                        default => 'string',
                    },
                    'context' => [ 'view', 'edit' ],
                ],
            ] );
        }
    }
}
