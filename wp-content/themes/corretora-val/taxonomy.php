<?php
/**
 * taxonomy.php — Listagem de imóveis por taxonomia (operação, tipo, cidade, bairro).
 *
 * Reutiliza o mesmo layout de archive-imovel.php.
 *
 * @package corretora-val
 */

get_header();

$cv_taxonomy  = get_queried_object();
$cv_term_title = $cv_taxonomy->name ?? __( 'Imóveis', 'corretora-val' );
?>

<div class="cv-page-header">
    <div class="cv-container">
        <h1 class="cv-page-header__title cv-h1">
            <?php echo esc_html( $cv_term_title ); ?>
        </h1>
        <?php if ( ! empty( $cv_taxonomy->description ) ) : ?>
            <p class="cv-text-muted"><?php echo esc_html( $cv_taxonomy->description ); ?></p>
        <?php else : ?>
            <p class="cv-text-muted">
                <?php esc_html_e( 'Selecione os imóveis ideais para você com os filtros abaixo.', 'corretora-val' ); ?>
            </p>
        <?php endif; ?>
    </div>
</div>

<main id="cv-main" class="cv-main" role="main">
    <div class="cv-container">
        <?php get_template_part( 'parts/listing-imoveis' ); ?>
    </div>
</main>

<?php
get_footer();
