<?php
/**
 * Footer do tema — Corretora Val Boutique
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<footer class="cv-footer" role="contentinfo">
    <div class="cv-container">

        <div class="cv-footer__grid">

            <!-- Coluna 1: Marca & Manifesto -->
            <div class="cv-footer__brand">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="cv-logo" aria-label="<?php esc_attr_e( 'Corretora Val — Início', 'corretora-val' ); ?>">
                    <span class="cv-logo__text">Corretora <span>Val</span></span>
                </a>
                <p class="cv-footer__tagline">
                    "Confiança que abre portas."
                </p>
                <p class="cv-text-sm" style="color: rgba(255,255,255,0.7); max-width: 32ch; line-height: 1.6;">
                    Venda, locação anual, temporada e administração de imóveis patrimoniais em Balneário Camboriú e Camboriú.
                </p>
            </div>

            <!-- Coluna 2: Imóveis -->
            <div class="cv-footer__col">
                <h3 class="cv-footer__col-title"><?php esc_html_e( 'Imóveis', 'corretora-val' ); ?></h3>
                <ul class="cv-footer__links">
                    <li><a href="<?php echo esc_url( home_url( '/imoveis/venda' ) ); ?>"><?php esc_html_e( 'Imóveis à Venda', 'corretora-val' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/imoveis/locacao' ) ); ?>"><?php esc_html_e( 'Locação Anual', 'corretora-val' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/imoveis/temporada' ) ); ?>"><?php esc_html_e( 'Temporada', 'corretora-val' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/administracao' ) ); ?>"><?php esc_html_e( 'Administração', 'corretora-val' ); ?></a></li>
                </ul>
            </div>

            <!-- Coluna 3: Institucional -->
            <div class="cv-footer__col">
                <h3 class="cv-footer__col-title"><?php esc_html_e( 'Institucional', 'corretora-val' ); ?></h3>
                <ul class="cv-footer__links">
                    <li><a href="<?php echo esc_url( home_url( '/quem-somos' ) ); ?>"><?php esc_html_e( 'Nossa História (Desde 1990)', 'corretora-val' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>"><?php esc_html_e( 'Blog & Notícias', 'corretora-val' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/contato' ) ); ?>"><?php esc_html_e( 'Contato', 'corretora-val' ); ?></a></li>
                </ul>
            </div>

            <!-- Coluna 4: Atendimento & CRECI -->
            <div class="cv-footer__col">
                <h3 class="cv-footer__col-title"><?php esc_html_e( 'Atendimento', 'corretora-val' ); ?></h3>
                <address style="font-style:normal; line-height: 1.8; font-size: 0.875rem; color: rgba(255,255,255,0.75);">
                    <p>Balneário Camboriú e Camboriú — SC</p>
                    <p><a href="<?php echo esc_url( function_exists( 'cvc_whatsapp_url' ) ? cvc_whatsapp_url() : 'https://wa.me/554733000000' ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--cv-gold-light); font-weight:600;"><?php echo esc_html( function_exists( 'cvc_get_setting' ) ? cvc_get_setting( 'whatsapp_display' ) : '(47) 3300-0000' ); ?> / WhatsApp</a></p>
                    <p><a href="mailto:<?php echo esc_attr( function_exists( 'cvc_get_setting' ) ? cvc_get_setting( 'contact_email' ) : 'contato@corretoraval.com.br' ); ?>" style="color:rgba(255,255,255,0.75);"><?php echo esc_html( function_exists( 'cvc_get_setting' ) ? cvc_get_setting( 'contact_email' ) : 'contato@corretoraval.com.br' ); ?></a></p>
                    <p style="margin-top:8px; color:var(--cv-gold-light); font-weight:600;">CRECI/SC 56372-F</p>
                </address>
            </div>

        </div><!-- /.cv-footer__grid -->

        <div class="cv-footer__bottom">
            <p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Corretora Val. <?php esc_html_e( 'Todos os direitos reservados.', 'corretora-val' ); ?></p>
            <p><?php esc_html_e( 'Valdete Gonçalves de Melo — Desde 1990', 'corretora-val' ); ?></p>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
