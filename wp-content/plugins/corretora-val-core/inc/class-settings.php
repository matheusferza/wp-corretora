<?php
/**
 * Configurações da Corretora Val — Corretora Val Core
 *
 * Centraliza dados de contato (WhatsApp, redes sociais, e-mail)
 * usados no tema e nas páginas, evitando valores hardcoded.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CVC_Settings {

    const OPTION = 'corretora_val_settings';

    public static function init(): void {
        add_action( 'admin_menu', [ __CLASS__, 'register_menu' ] );
        add_action( 'admin_init', [ __CLASS__, 'register_settings' ] );
    }

    /**
     * Valores padrão usados quando a opção ainda não foi salva.
     */
    public static function defaults(): array {
        return [
            'whatsapp_number'  => '554733000000',
            'whatsapp_display' => '(47) 3300-0000',
            'contact_email'    => 'contato@corretoraval.com.br',
            'instagram_url'    => '',
            'facebook_url'     => '',
            'simple_admin'     => '0',
        ];
    }

    /**
     * Retorna uma opção de configuração da Corretora Val.
     *
     * @param string     $key     Chave da opção.
     * @param mixed|null $default Fallback caso não exista.
     * @return mixed
     */
    public static function get_option( string $key, $default = null ) {
        $options = get_option( self::OPTION, [] );

        if ( is_array( $options ) && array_key_exists( $key, $options ) ) {
            return $options[ $key ];
        }

        $defaults = self::defaults();

        if ( $default !== null ) {
            return $default;
        }

        return $defaults[ $key ] ?? '';
    }

    /**
     * Monta a URL do WhatsApp com o número configurado (somente dígitos).
     */
    public static function whatsapp_url(): string {
        $number = preg_replace( '/\D+/', '', (string) self::get_option( 'whatsapp_number' ) );

        return 'https://wa.me/' . $number;
    }

    /**
     * Registra o submenu em Configurações.
     */
    public static function register_menu(): void {
        add_options_page(
            __( 'Corretora Val', 'corretora-val-core' ),
            __( 'Corretora Val', 'corretora-val-core' ),
            'manage_options',
            'corretora-val-settings',
            [ __CLASS__, 'render_page' ]
        );
    }

    /**
     * Registra a opção e sua sanitização.
     */
    public static function register_settings(): void {
        register_setting( self::OPTION, self::OPTION, [
            'type'              => 'array',
            'sanitize_callback' => [ __CLASS__, 'sanitize' ],
            'default'           => self::defaults(),
        ] );
    }

    public static function sanitize( $input ): array {
        $clean = [];

        $clean['whatsapp_number']  = preg_replace( '/\D+/', '', sanitize_text_field( $input['whatsapp_number'] ?? '' ) );
        $clean['whatsapp_display'] = sanitize_text_field( $input['whatsapp_display'] ?? '' );
        $clean['contact_email']    = sanitize_email( $input['contact_email'] ?? '' );
        $clean['instagram_url']    = esc_url_raw( $input['instagram_url'] ?? '' );
        $clean['facebook_url']     = esc_url_raw( $input['facebook_url'] ?? '' );
        $clean['simple_admin']     = isset( $input['simple_admin'] ) ? '1' : '0';

        return $clean;
    }

    /**
     * Renderiza a tela de configurações.
     */
    public static function render_page(): void {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        $get = static function ( string $key ): string {
            return esc_attr( (string) CVC_Settings::get_option( $key ) );
        };
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Corretora Val — Configurações', 'corretora-val-core' ); ?></h1>
            <p><?php esc_html_e( 'Centralize aqui os dados de contato exibidos no site. O número de WhatsApp substitui todos os placeholders do tema.', 'corretora-val-core' ); ?></p>

            <form method="post" action="options.php">
                <?php settings_fields( self::OPTION ); ?>

                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">
                            <label for="cv_whatsapp_number"><?php esc_html_e( 'Número de WhatsApp', 'corretora-val-core' ); ?></label>
                        </th>
                        <td>
                            <input type="text" class="regular-text" id="cv_whatsapp_number" name="corretora_val_settings[whatsapp_number]" value="<?php echo $get( 'whatsapp_number' ); ?>">
                            <p class="description"><?php esc_html_e( 'Somente dígitos, com DDI e DDD. Exemplo: 554733000000', 'corretora-val-core' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cv_whatsapp_display"><?php esc_html_e( 'WhatsApp (exibição)', 'corretora-val-core' ); ?></label>
                        </th>
                        <td>
                            <input type="text" class="regular-text" id="cv_whatsapp_display" name="corretora_val_settings[whatsapp_display]" value="<?php echo $get( 'whatsapp_display' ); ?>">
                            <p class="description"><?php esc_html_e( 'Formato de exibição no rodapéé. Exemplo: (47) 3300-0000', 'corretora-val-core' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cv_contact_email"><?php esc_html_e( 'E-mail de contato', 'corretora-val-core' ); ?></label>
                        </th>
                        <td>
                            <input type="email" class="regular-text" id="cv_contact_email" name="corretora_val_settings[contact_email]" value="<?php echo $get( 'contact_email' ); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cv_instagram_url"><?php esc_html_e( 'Instagram (URL)', 'corretora-val-core' ); ?></label>
                        </th>
                        <td>
                            <input type="url" class="regular-text" id="cv_instagram_url" name="corretora_val_settings[instagram_url]" value="<?php echo $get( 'instagram_url' ); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cv_facebook_url"><?php esc_html_e( 'Facebook (URL)', 'corretora-val-core' ); ?></label>
                        </th>
                        <td>
                            <input type="url" class="regular-text" id="cv_facebook_url" name="corretora_val_settings[facebook_url]" value="<?php echo $get( 'facebook_url' ); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cv_simple_admin"><?php esc_html_e( 'Painel simplificado', 'corretora-val-core' ); ?></label>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox" id="cv_simple_admin" name="corretora_val_settings[simple_admin]" value="1" <?php checked( CVC_Settings::get_option( 'simple_admin' ), '1' ); ?>>
                                <?php esc_html_e( 'Ocultar menus administrativos desnecessários (Comentários, Ferramentas, Plugins) para usuários que não são administradores.', 'corretora-val-core' ); ?>
                            </label>
                        </td>
                    </tr>
                </table>

                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}

/**
 * Wrapper global para acessar configurações da Corretora Val.
 */
function cvc_get_setting( string $key, $default = null ) {
    return CVC_Settings::get_option( $key, $default );
}

/**
 * Wrapper global para a URL do WhatsApp configurada.
 */
function cvc_whatsapp_url(): string {
    return CVC_Settings::whatsapp_url();
}
