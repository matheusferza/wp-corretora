<?php
/**
 * page.php — Template padrão para páginas institucionais.
 *
 * Corrige o fallback para index.php quando page.php não existe.
 * Convenção idêntica ao front-page.php corrigido: usa get_header() /
 * get_footer() nativos, sem chamadas diretas duplicadas a cv_get_part().
 *
 * @package corretora-val
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

    <?php
    /* ── Page Header ──────────────────────────────────────── */
    $has_thumb = has_post_thumbnail();
    ?>

    <?php if ( $has_thumb ) : ?>
    <div class="cv-page-hero" aria-hidden="true">
        <?php the_post_thumbnail( 'full', [ 'class' => 'cv-page-hero__img', 'loading' => 'eager', 'decoding' => 'async' ] ); ?>
        <div class="cv-page-hero__overlay"></div>
    </div>
    <?php endif; ?>

    <header class="cv-page-header<?php echo $has_thumb ? ' cv-page-header--over-image' : ''; ?>">
        <div class="cv-container">

            <?php /* Breadcrumb ─────────────────────────────────── */ ?>
            <nav class="cv-breadcrumb" aria-label="<?php esc_attr_e( 'Navegação estrutural', 'corretora-val' ); ?>">
                <ol class="cv-breadcrumb__list">
                    <li class="cv-breadcrumb__item">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="cv-breadcrumb__link">
                            <?php esc_html_e( 'Início', 'corretora-val' ); ?>
                        </a>
                    </li>
                    <li class="cv-breadcrumb__sep" aria-hidden="true">›</li>
                    <li class="cv-breadcrumb__item cv-breadcrumb__item--current" aria-current="page">
                        <?php the_title(); ?>
                    </li>
                </ol>
            </nav>

            <?php /* Título H1 ───────────────────────────────────── */ ?>
            <h1 class="cv-page-header__title cv-h1">
                <?php the_title(); ?>
            </h1>

        </div>
    </header>

    <main id="cv-main" class="cv-main" role="main">
        <div class="cv-container">
            <div class="cv-page-content">

                <?php
                $content = get_the_content();
                if ( $content ) :
                    the_content();
                else :
                ?>
                    <div class="cv-empty-state">
                        <!-- PENDENTE DE VALIDAÇÃO -->
                        <p><?php esc_html_e( 'Conteúdo em breve.', 'corretora-val' ); ?></p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </main>

<?php endwhile; ?>

<?php get_footer(); ?>
