<?php
/**
 * front-page.php
 * Página inicial oficial da Corretora Val.
 * O WordPress carrega este arquivo automaticamente para a home,
 * substituindo o fallback de blog (index.php).
 */

get_header();
?>

<main id="cv-main" class="cv-main" role="main">

    <!-- ================= HERO ================= -->
    <section class="cv-hero">
        <div class="cv-container cv-hero__inner">
            <div class="cv-hero__content">
                <span class="cv-badge-tradition">
                    <?php esc_html_e( 'Desde 1990 · Balneário Camboriú e Camboriú', 'corretora-val' ); ?>
                </span>

                <h1 class="cv-h1 cv-hero__title">
                    <?php esc_html_e( 'Seu próximo endereço começa aqui.', 'corretora-val' ); ?>
                </h1>

                <p class="cv-hero__subtitle">
                    <?php esc_html_e( 'Mais do que intermediar negócios, administramos patrimônios e aproximamos pessoas de novos capítulos de suas vidas. Venda, locação anual, temporada e administração — com um atendimento humano e familiar.', 'corretora-val' ); ?>
                </p>

                <div class="cv-hero__actions">
                    <a href="#imoveis-destaque" class="cv-btn cv-btn--primary cv-btn--lg">
                        <?php esc_html_e( 'Ver imóveis', 'corretora-val' ); ?>
                    </a>
                    <a href="<?php echo esc_url( function_exists( 'cvc_whatsapp_url' ) ? cvc_whatsapp_url() : 'https://wa.me/554733000000' ); ?>" class="cv-btn cv-btn--gold cv-btn--lg" target="_blank" rel="noopener">
                        <?php esc_html_e( 'Falar no WhatsApp', 'corretora-val' ); ?>
                    </a>
                </div>
            </div>

            <div class="cv-hero__media" aria-hidden="true">
                <div class="cv-hero__media-frame">
                    <?php
                    // PENDENTE DE VALIDAÇÃO: substituir por foto real da Valdete/imóvel.
                    if ( has_custom_logo() ) {
                        the_custom_logo();
                    } else {
                        echo '<div class="cv-hero__media-placeholder"></div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= SERVIÇOS ================= -->
    <section class="cv-section">
        <div class="cv-container">
            <div class="cv-section-header">
                <span class="cv-section-label"><?php esc_html_e( 'O que fazemos', 'corretora-val' ); ?></span>
                <h2 class="cv-h2"><?php esc_html_e( 'Serviços pensados para o seu patrimônio', 'corretora-val' ); ?></h2>
            </div>

            <div class="cv-services-grid">
                <?php
                $cv_services = [
                    [
                        'title' => __( 'Venda', 'corretora-val' ),
                        'text'  => __( 'Intermediação de compra e venda com atendimento personalizado, do início à assinatura.', 'corretora-val' ),
                        'link'  => home_url( '/venda' ),
                    ],
                    [
                        'title' => __( 'Locação Anual', 'corretora-val' ),
                        'text'  => __( 'Gestão e intermediação de imóveis para locação de longo prazo, com segurança para as duas partes.', 'corretora-val' ),
                        'link'  => home_url( '/locacao-anual' ),
                    ],
                    [
                        'title' => __( 'Temporada', 'corretora-val' ),
                        'text'  => __( 'Locação de curta duração com foco em experiência, organização e rentabilidade do imóvel.', 'corretora-val' ),
                        'link'  => home_url( '/temporada' ),
                    ],
                    [
                        'title' => __( 'Administração', 'corretora-val' ),
                        'text'  => __( 'Gestão estratégica do patrimônio para proprietários que buscam tranquilidade e acompanhamento.', 'corretora-val' ),
                        'link'  => home_url( '/administracao' ),
                    ],
                ];

                foreach ( $cv_services as $service ) :
                    ?>
                    <a href="<?php echo esc_url( $service['link'] ); ?>" class="cv-service-card">
                        <h3 class="cv-h4 cv-service-card__title"><?php echo esc_html( $service['title'] ); ?></h3>
                        <p class="cv-service-card__text"><?php echo esc_html( $service['text'] ); ?></p>
                        <span class="cv-service-card__arrow" aria-hidden="true">&rarr;</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ================= IMÓVEIS EM DESTAQUE ================= -->
    <section id="imoveis-destaque" class="cv-section cv-section--alt">
        <div class="cv-container">
            <div class="cv-section-header">
                <span class="cv-section-label"><?php esc_html_e( 'Seleção', 'corretora-val' ); ?></span>
                <h2 class="cv-h2"><?php esc_html_e( 'Imóveis em destaque', 'corretora-val' ); ?></h2>
            </div>

            <?php
            $cv_destaque_query = new WP_Query( [
                'post_type'      => 'imovel',
                'posts_per_page' => 6,
                'meta_key'       => '_cv_destaque',
                'meta_value'     => '1',
            ] );

            if ( $cv_destaque_query->have_posts() ) :
                ?>
                <div class="cv-posts-grid">
                    <?php while ( $cv_destaque_query->have_posts() ) : $cv_destaque_query->the_post(); ?>
                        <article <?php post_class( 'cv-card' ); ?>>
                            <a href="<?php the_permalink(); ?>" class="cv-card__thumb">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'cv-card', [ 'loading' => 'lazy' ] ); ?>
                                <?php endif; ?>
                                <?php
                                $cv_operacao = get_the_terms( get_the_ID(), 'cv_operacao' );
                                if ( ! empty( $cv_operacao ) && ! is_wp_error( $cv_operacao ) ) :
                                    ?>
                                    <span class="cv-card__badge"><?php echo esc_html( $cv_operacao[0]->name ); ?></span>
                                <?php endif; ?>
                            </a>
                            <div class="cv-card__body">
                                <?php
                                $cv_bairro = get_the_terms( get_the_ID(), 'cv_bairro' );
                                $cv_cidade = get_the_terms( get_the_ID(), 'cv_cidade' );
                                if ( ! empty( $cv_bairro ) && ! is_wp_error( $cv_bairro ) ) :
                                    ?>
                                    <div class="cv-card__location">
                                        <?php
                                        echo esc_html( $cv_bairro[0]->name );
                                        if ( ! empty( $cv_cidade ) && ! is_wp_error( $cv_cidade ) ) {
                                            echo ' · ' . esc_html( $cv_cidade[0]->name );
                                        }
                                        ?>
                                    </div>
                                <?php endif; ?>

                                <h3 class="cv-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

                                <?php
                                $cv_preco = get_post_meta( get_the_ID(), '_cv_preco', true );
                                if ( $cv_preco && function_exists( 'cv_format_price' ) ) :
                                    ?>
                                    <div class="cv-card__price"><?php echo esc_html( cv_format_price( (float) $cv_preco ) ); ?></div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <?php
                wp_reset_postdata();
            else :
                ?>
                <div class="cv-empty-state">
                    <p><?php esc_html_e( 'Em breve, novos imóveis selecionados aparecerão aqui.', 'corretora-val' ); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- ================= INSTITUCIONAL — VALDETE ================= -->
    <section class="cv-section">
        <div class="cv-container cv-institutional">
            <div class="cv-institutional__media" aria-hidden="true">
                <div class="cv-institutional__frame">
                    <!-- PENDENTE DE VALIDAÇÃO: foto institucional da Valdete -->
                </div>
            </div>

            <div class="cv-institutional__content">
                <span class="cv-section-label"><?php esc_html_e( 'Quem Somos', 'corretora-val' ); ?></span>
                <h2 class="cv-h2"><?php esc_html_e( 'Minha história. Meu compromisso.', 'corretora-val' ); ?></h2>
                <p class="cv-institutional__lead">
                    <?php esc_html_e( 'Desde 1990, uma trajetória construída com trabalho, família e confiança.', 'corretora-val' ); ?>
                </p>
                <p class="cv-text-muted">
                    <?php esc_html_e( 'A trajetória de Valdete Gonçalves de Melo no mercado imobiliário começou em 1990, em Curitiba, na tradicional Imobiliária Gonzaga. Em 2019, retornou ao mercado imobiliário em Balneário Camboriú — e dessa trajetória nasceu a Corretora Val.', 'corretora-val' ); ?>
                </p>
                <a href="<?php echo esc_url( home_url( '/quem-somos' ) ); ?>" class="cv-btn cv-btn--ghost">
                    <?php esc_html_e( 'Conheça a história completa', 'corretora-val' ); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- ================= MANIFESTO ================= -->
    <section class="cv-section cv-section--dark cv-manifesto">
        <div class="cv-container cv-manifesto__inner">
            <span class="cv-section-label cv-section-label--light"><?php esc_html_e( 'Manifesto', 'corretora-val' ); ?></span>
            <p class="cv-manifesto__text">
                <?php esc_html_e( 'Não acreditamos que imóveis sejam apenas paredes. Cada chave representa um novo começo. Cada contrato simboliza confiança. Cada cliente faz parte da nossa história.', 'corretora-val' ); ?>
            </p>
            <p class="cv-manifesto__signature">
                <?php esc_html_e( 'Confiança que abre portas.', 'corretora-val' ); ?>
                <span class="cv-manifesto__creci"><?php esc_html_e( 'Valdete Gonçalves de Melo · CRECI/SC 56372-F', 'corretora-val' ); ?></span>
            </p>
        </div>
    </section>

    <!-- ================= CTA FINAL ================= -->
    <section class="cv-section cv-section--sm">
        <div class="cv-container cv-cta-final">
            <h2 class="cv-h3"><?php esc_html_e( 'Vamos conversar sobre o seu imóvel?', 'corretora-val' ); ?></h2>
            <div class="cv-hero__actions">
                <a href="<?php echo esc_url( function_exists( 'cvc_whatsapp_url' ) ? cvc_whatsapp_url() : 'https://wa.me/554733000000' ); ?>" class="cv-btn cv-btn--gold cv-btn--lg" target="_blank" rel="noopener">
                    <?php esc_html_e( 'Falar no WhatsApp', 'corretora-val' ); ?>
                </a>
                <a href="<?php echo esc_url( home_url( '/contato' ) ); ?>" class="cv-btn cv-btn--ghost cv-btn--lg">
                    <?php esc_html_e( 'Formulário de contato', 'corretora-val' ); ?>
                </a>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
