<?php
/**
 * Template Name: Página Inicial (Home Boutique)
 * Description: Template elegante e editorial para a página inicial da Corretora Val.
 */

get_header();
?>

<main id="cv-main" class="cv-main" role="main">

    <!-- HERO SECTION BOUTIQUE -->
    <section class="cv-hero" id="hero">
        <div class="cv-container">
            <div class="cv-hero__inner">
                
                <div class="cv-hero__content" data-cv-fade>
                    <span class="cv-section-label">Balneário Camboriú & Camboriú</span>
                    <h1 class="cv-h1 cv-hero__title">
                        Seu próximo endereço começa <span class="cv-text-gold">aqui</span>.
                    </h1>
                    <p class="cv-hero__subtitle">
                        Imóveis selecionados para venda, locação anual e temporada com atendimento exclusivo e gestão patrimonial de confiança.
                    </p>
                    <div class="cv-hero__actions">
                        <a href="<?php echo esc_url( home_url( '/imoveis' ) ); ?>" class="cv-btn cv-btn--primary cv-btn--xl">
                            Encontrar Meu Imóvel
                        </a>
                        <a href="<?php echo esc_url( home_url( '/administracao' ) ); ?>" class="cv-btn cv-btn--ghost cv-btn--xl">
                            Administrar Imóvel →
                        </a>
                    </div>
                </div>

                <div class="cv-hero__image" style="position:relative;">
                    <div style="aspect-ratio: 4/3; border-radius: var(--cv-radius-md); overflow:hidden; box-shadow: var(--cv-shadow-lg); border: 1px solid var(--cv-border);">
                        <img src="<?php echo esc_url( CV_THEME_URI . '/assets/images/hero-balneario.jpg' ); ?>" alt="Balneário Camboriú Skyline" style="width:100%; height:100%; object-fit:cover;" onerror="this.src='https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=80'">
                    </div>
                    <div style="position:absolute; bottom:-20px; left:-20px; background:var(--cv-purple-deep); color:#fff; padding:16px 24px; border-radius:var(--cv-radius); border:1px solid var(--cv-gold-light); box-shadow:var(--cv-shadow);">
                        <p style="font-family:var(--cv-font-serif); font-size:1.25rem; color:var(--cv-gold-light); margin:0;">Desde 1990</p>
                        <p style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.1em; color:rgba(255,255,255,0.7); margin:0;">Tradição & Confiança</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SEÇÃO DE DESTAQUES EDITORIAL -->
    <section class="cv-section" id="destaques">
        <div class="cv-container">
            
            <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom: var(--cv-space-12); flex-wrap:wrap; gap:16px;">
                <div>
                    <span class="cv-section-label">Oportunidades Selecionadas</span>
                    <h2 class="cv-h2">Imóveis em Destaque</h2>
                </div>
                <a href="<?php echo esc_url( home_url( '/imoveis' ) ); ?>" class="cv-btn cv-btn--ghost cv-btn--sm">
                    Ver Todos os Imóveis →
                </a>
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
                        $bairro    = get_post_meta( get_the_ID(), '_cv_bairro_texto', true );
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'cv-card' ); ?>>
                            <div class="cv-card__thumb">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'cv-card', [ 'loading' => 'lazy' ] ); ?>
                                <?php else : ?>
                                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80" alt="<?php the_title_attribute(); ?>">
                                <?php endif; ?>
                                <span class="cv-card__badge">Destaque</span>
                            </div>

                            <div class="cv-card__body">
                                <p class="cv-card__location"><?php echo $bairro ? esc_html( $bairro . ' · Balneário Camboriú' ) : 'Balneário Camboriú'; ?></p>
                                <h3 class="cv-card__title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                
                                <?php if ( $preco ) : ?>
                                    <p class="cv-card__price">
                                        <?php echo esc_html( cv_format_price( (float) $preco ) ); ?>
                                    </p>
                                <?php endif; ?>

                                <div class="cv-card__features">
                                    <?php if ( $quartos ) : ?><span><strong><?php echo esc_html( $quartos ); ?></strong> qts</span><?php endif; ?>
                                    <?php if ( $vagas ) : ?><span><strong><?php echo esc_html( $vagas ); ?></strong> vagas</span><?php endif; ?>
                                    <?php if ( $area ) : ?><span><strong><?php echo esc_html( $area ); ?></strong> m²</span><?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <div class="cv-empty-state" style="grid-column: 1/-1; padding: 48px; background:var(--cv-surface-white); border-radius:var(--cv-radius); border:1px solid var(--cv-border); text-align:center;">
                        <p class="cv-font-serif cv-h3" style="color:var(--cv-purple-main); margin-bottom:8px;">Nenhum imóvel em destaque cadastrado no momento.</p>
                        <p class="cv-text-muted">Acesse o painel WordPress para adicionar o primeiro imóvel e marcá-lo como destaque.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- SEÇÃO INSTITUCIONAL DA VALDETE -->
    <section class="cv-section cv-section--alt" id="historia">
        <div class="cv-container">
            <div style="display:grid; grid-template-columns: 1fr 1.2fr; gap:var(--cv-space-12); align-items:center;">
                
                <div style="position:relative;">
                    <div style="aspect-ratio: 3/4; border-radius:var(--cv-radius-md); overflow:hidden; box-shadow:var(--cv-shadow-lg); border:1px solid var(--cv-border);">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=800&q=80" alt="Valdete Gonçalves de Melo" style="width:100%; height:100%; object-fit:cover;">
                    </div>
                </div>

                <div>
                    <span class="cv-section-label">Desde 1990</span>
                    <h2 class="cv-h2" style="margin-bottom:var(--cv-space-6);">
                        Há histórias que merecem um lugar especial.
                    </h2>
                    <p class="cv-text-lg cv-text-muted" style="margin-bottom:var(--cv-space-4);">
                        Minha trajetória no mercado imobiliário começou em 1990, em Curitiba. Foram décadas construindo relacionamentos pautados na honestidade, responsabilidade e no respeito ao patrimônio de cada cliente.
                    </p>
                    <p class="cv-text-muted" style="margin-bottom:var(--cv-space-8);">
                        Em Balneário Camboriú, consolidamos a Corretora Val como uma imobiliária familiar que não apenas intermedia negócios, mas cuida e administra imóveis como verdadeiros patrimônios de família.
                    </p>
                    <div>
                        <a href="<?php echo esc_url( home_url( '/quem-somos' ) ); ?>" class="cv-btn cv-btn--primary">
                            Conhecer Nossa História →
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SEÇÃO DE ADMINISTRAÇÃO PATRIMONIAL -->
    <section class="cv-section cv-section--dark" id="administracao">
        <div class="cv-container" style="text-align:center;">
            <span class="cv-section-label" style="color:var(--cv-gold-light);">Gestão de Imóveis</span>
            <h2 class="cv-h2" style="color:#FFFFFF; margin-bottom:var(--cv-space-4);">
                Seu imóvel merece mais do que um anúncio. <br><span class="cv-text-gold">Merece cuidado.</span>
            </h2>
            <p class="cv-text-lg" style="color:rgba(255,255,255,0.8); max-width:60ch; margin-inline:auto; margin-bottom:var(--cv-space-12);">
                Administramos patrimônios com responsabilidade, transparência e organização para que você tenha segurança total mesmo quando não está por perto.
            </p>

            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:var(--cv-space-8); text-align:left; margin-bottom:var(--cv-space-12);">
                
                <div style="background:rgba(255,255,255,0.05); padding:var(--cv-space-8); border-radius:var(--cv-radius); border:1px solid rgba(216,189,130,0.2);">
                    <h3 class="cv-h3" style="color:var(--cv-gold-light); margin-bottom:var(--cv-space-2);">🏠 Patrimônio</h3>
                    <p style="color:rgba(255,255,255,0.75); font-size:0.9375rem;">Zelo e manutenção constante para preservar o valor venal e de mercado do seu imóvel.</p>
                </div>

                <div style="background:rgba(255,255,255,0.05); padding:var(--cv-space-8); border-radius:var(--cv-radius); border:1px solid rgba(216,189,130,0.2);">
                    <h3 class="cv-h3" style="color:var(--cv-gold-light); margin-bottom:var(--cv-space-2);">🤝 Relacionamento</h3>
                    <p style="color:rgba(255,255,255,0.75); font-size:0.9375rem;">Atendimento próximo, direto com a proprietária e alinhado aos seus objetivos.</p>
                </div>

                <div style="background:rgba(255,255,255,0.05); padding:var(--cv-space-8); border-radius:var(--cv-radius); border:1px solid rgba(216,189,130,0.2);">
                    <h3 class="cv-h3" style="color:var(--cv-gold-light); margin-bottom:var(--cv-space-2);">📋 Gestão</h3>
                    <p style="color:rgba(255,255,255,0.75); font-size:0.9375rem;">Prestação de contas clara, seleção criteriosa de inquilinos e acompanhamento jurídico.</p>
                </div>

            </div>

            <a href="<?php echo esc_url( function_exists( 'cvc_whatsapp_url' ) ? cvc_whatsapp_url() : 'https://wa.me/554733000000' ); ?>" target="_blank" rel="noopener noreferrer" class="cv-btn cv-btn--gold cv-btn--xl">
                Quero Administrar Meu Imóvel
            </a>
        </div>
    </section>

</main>

<?php
get_footer();
