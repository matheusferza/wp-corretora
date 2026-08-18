<?php
/**
 * Card de imóvel — partial reutilizável.
 * Uso: dentro de um loop com the_post() já chamado.
 *
 * @package corretora-val
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$cv_preco     = get_post_meta( get_the_ID(), '_cv_preco', true );
$cv_quartos   = get_post_meta( get_the_ID(), '_cv_quartos', true );
$cv_banheiros = get_post_meta( get_the_ID(), '_cv_banheiros', true );
$cv_vagas     = get_post_meta( get_the_ID(), '_cv_vagas', true );
$cv_area      = get_post_meta( get_the_ID(), '_cv_area_privativa', true );

$cv_operacao = get_the_terms( get_the_ID(), 'cv_operacao' );
?>
<article <?php post_class( 'cv-card' ); ?>>
    <a href="<?php the_permalink(); ?>" class="cv-card__thumb" aria-label="<?php echo esc_attr( wp_strip_all_tags( get_the_title() ) ); ?>">
        <?php echo cv_get_imovel_cover( 'cv-card' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        <?php if ( ! empty( $cv_operacao ) && ! is_wp_error( $cv_operacao ) ) : ?>
            <span class="cv-card__badge"><?php echo esc_html( $cv_operacao[0]->name ); ?></span>
        <?php endif; ?>
    </a>

    <div class="cv-card__body">
        <?php
        $cv_location = cv_get_imovel_location();
        if ( $cv_location ) :
            ?>
            <p class="cv-card__location"><?php echo esc_html( $cv_location ); ?></p>
        <?php endif; ?>

        <h3 class="cv-card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <?php if ( $cv_preco && function_exists( 'cv_format_price' ) ) : ?>
            <p class="cv-card__price"><?php echo esc_html( cv_format_price( (float) $cv_preco ) ); ?></p>
        <?php endif; ?>

        <div class="cv-card__features">
            <?php if ( $cv_quartos ) : ?><span><strong><?php echo esc_html( $cv_quartos ); ?></strong> qts</span><?php endif; ?>
            <?php if ( $cv_banheiros ) : ?><span><strong><?php echo esc_html( $cv_banheiros ); ?></strong> ban</span><?php endif; ?>
            <?php if ( $cv_vagas ) : ?><span><strong><?php echo esc_html( $cv_vagas ); ?></strong> vagas</span><?php endif; ?>
            <?php if ( $cv_area ) : ?><span><strong><?php echo esc_html( $cv_area ); ?></strong> m²</span><?php endif; ?>
        </div>
    </div>
</article>
