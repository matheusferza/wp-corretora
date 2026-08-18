<?php
/**
 * archive-imovel.php — Listagem de imóveis (busca, filtros e paginação).
 *
 * @package corretora-val
 */

get_header();
?>

<div class="cv-page-header">
    <div class="cv-container">
        <h1 class="cv-page-header__title cv-h1">
            <?php esc_html_e( 'Imóveis', 'corretora-val' ); ?>
        </h1>
        <p class="cv-text-muted">
            <?php esc_html_e( 'Venda, locação anual e temporada em Balneário Camboriú e Camboriú.', 'corretora-val' ); ?>
        </p>
    </div>
</div>

<main id="cv-main" class="cv-main" role="main">
    <div class="cv-container">
        <?php get_template_part( 'parts/listing-imoveis' ); ?>
    </div>
</main>

<?php
get_footer();
