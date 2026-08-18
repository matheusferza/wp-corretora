<?php
/**
 * Header do tema — Corretora Val Boutique
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="cv-header" id="cv-header" role="banner">
    <div class="cv-container cv-header__inner">

        <div class="cv-header__logo">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="cv-logo" aria-label="<?php esc_attr_e( 'Corretora Val — Início', 'corretora-val' ); ?>">
                <span class="cv-logo__text">Corretora <span>Val</span></span>
            </a>
        </div>

        <nav class="cv-header__nav" id="cv-nav-primary" aria-label="<?php esc_attr_e( 'Menu principal', 'corretora-val' ); ?>">
            <?php
            wp_nav_menu( [
                'theme_location' => 'primary',
                'menu_class'     => 'cv-nav__list',
                'container'      => false,
                'fallback_cb'    => false,
            ] );
            ?>
        </nav>

        <div class="cv-header__actions">
            <a href="<?php echo esc_url( home_url( '/administracao' ) ); ?>" class="cv-btn cv-btn--ghost cv-btn--sm">
                <?php esc_html_e( 'Administração', 'corretora-val' ); ?>
            </a>
            <a href="<?php echo esc_url( function_exists( 'cvc_whatsapp_url' ) ? cvc_whatsapp_url() : 'https://wa.me/554733000000' ); ?>" target="_blank" rel="noopener noreferrer" class="cv-btn cv-btn--gold cv-btn--sm">
                <?php esc_html_e( 'Falar no WhatsApp', 'corretora-val' ); ?>
            </a>
        </div>

        <button class="cv-header__burger" id="cv-burger" aria-label="<?php esc_attr_e( 'Abrir menu', 'corretora-val' ); ?>" aria-expanded="false" aria-controls="cv-nav-mobile">
            <span class="cv-burger__line"></span>
            <span class="cv-burger__line"></span>
            <span class="cv-burger__line"></span>
        </button>

    </div>

    <!-- Mobile Nav -->
    <nav class="cv-header__mobile" id="cv-nav-mobile" aria-label="<?php esc_attr_e( 'Menu mobile', 'corretora-val' ); ?>" hidden>
        <?php
        wp_nav_menu( [
            'theme_location' => 'mobile',
            'menu_class'     => 'cv-nav-mobile__list',
            'container'      => false,
            'fallback_cb'    => false,
        ] );
        ?>
    </nav>

</header>
