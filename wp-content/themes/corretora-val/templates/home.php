<?php
/**
 * Template Name: Página Inicial (Home)
 * Description: Template exclusivo para a página inicial da Corretora Val.
 */

get_header();
cv_get_part( 'header' );
?>

<main id="cv-main" class="cv-main" role="main">

    <!-- HERO SECTION -->
    <section class="cv-section cv-hero" id="hero">
        <div class="cv-container">
            <div class="cv-hero__content" data-cv-fade>
                <span class="cv-section-label">Imobiliária de Alto Padrão</span>
                <h1 class="cv-h1 cv-hero__title">
                    Sua imobiliária de confiança em <span class="cv-text-red">Balneário Camboriú</span>.
                </h1>
                <p class="cv-hero__subtitle cv-text-muted cv-text-lg">
                    Venda, locação, temporada e administração de imóveis com atendimento exclusivo e máxima segurança.
                </p>
                <div class="cv-hero__actions">
                    <a href="<?php echo esc_url( home_url( '/imoveis' ) ); ?>" class="cv-btn cv-btn--primary cv-btn--xl">
                        Ver Imóveis Disponíveis
                    </a>
                    <a href="<?php echo esc_url( home_url( '/contato' ) ); ?>" class="cv-btn cv-btn--ghost cv-btn--xl">
                        Falar com Corretor
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- IMÓVEIS EM DESTAQUE -->
    <section class="cv-section cv-section--sm" id="destaques">
        <div class="cv-container">
            <div class="cv-section__header" style="margin-bottom: var(--cv-space-10);">
                <span class="cv-section-label">Oportunidades</span>
                <h2 class="cv-h2">Imóveis em Destaque</h2>
            </div>

            <div class="cv-posts-grid">
                <?php
                $destaques_query = new WP_Query( [
                    'post_type'      => 'imovel',
                    'posts_per_page' => 6,
                    'meta_key'       => '_cv_destaque',
                    'meta_value'     => '1',
                ] );

                if ( $destaques_query->have_posts() ) :
                    while ( $destaques_query->have_posts() ) : $destaques_query->the_post();
                        $preco     = get_post_meta( get_the_ID(), '_cv_preco', true );
                        $quartos   = get_post_meta( get_the_ID(), '_cv_quartos', true );
                        $vagas     = get_post_meta( get_the_ID(), '_cv_vagas', true );
                        $area      = get_post_meta( get_the_ID(), '_cv_area_privativa', true );
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'cv-card' ); ?>>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>" class="cv-card__thumb" tabindex="-1" aria-hidden="true">
                                    <?php the_post_thumbnail( 'cv-card', [ 'loading' => 'lazy' ] ); ?>
                                </a>
                            <?php endif; ?>

                            <div class="cv-card__body">
                                <span class="cv-badge cv-badge--red" style="margin-bottom: var(--cv-space-2);">Destaque</span>
                                <h3 class="cv-card__title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                
                                <?php if ( $preco ) : ?>
                                    <p class="cv-h4 cv-text-red" style="margin-bottom: var(--cv-space-3);">
                                        <?php echo esc_html( cv_format_price( (float) $preco ) ); ?>
                                    </p>
                                <?php endif; ?>

                                <div class="cv-text-sm cv-text-muted" style="display:flex;gap:var(--cv-space-4);margin-bottom:var(--cv-space-4);">
                                    <?php if ( $quartos ) : ?><span><b><?php echo esc_html( $quartos ); ?></b> Qts</span><?php endif; ?>
                                    <?php if ( $vagas ) : ?><span><b><?php echo esc_html( $vagas ); ?></b> Vagas</span><?php endif; ?>
                                    <?php if ( $area ) : ?><span><b><?php echo esc_html( $area ); ?></b> m²</span><?php endif; ?>
                                </div>

                                <a href="<?php the_permalink(); ?>" class="cv-btn cv-btn--ghost cv-btn--sm cv-btn--block">
                                    Ver Detalhes
                                </a>
                            </div>
                        </article>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <div class="cv-empty-state" style="grid-column: 1/-1;">
                        <p>Nenhum imóvel em destaque cadastrado no momento.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

</main>

<?php
cv_get_part( 'footer' );
wp_footer();
