<?php
/**
 * single-imovel.php — Página de detalhe do imóvel.
 *
 * @package corretora-val
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

    <?php
    $cv_meta = get_post_meta( get_the_ID() );
    $cv_get  = static function ( string $key ) use ( $cv_meta ) {
        return isset( $cv_meta[ $key ][0] ) ? $cv_meta[ $key ][0] : '';
    };

    $cv_preco         = (float) $cv_get( '_cv_preco' );
    $cv_condominio    = (float) $cv_get( '_cv_preco_condominio' );
    $cv_iptu          = (float) $cv_get( '_cv_preco_iptu' );
    $cv_quartos       = (int) $cv_get( '_cv_quartos' );
    $cv_suites        = (int) $cv_get( '_cv_suites' );
    $cv_banheiros     = (int) $cv_get( '_cv_banheiros' );
    $cv_vagas         = (int) $cv_get( '_cv_vagas' );
    $cv_area_privativa = (float) $cv_get( '_cv_area_privativa' );
    $cv_area_total    = (float) $cv_get( '_cv_area_total' );
    $cv_andar         = (int) $cv_get( '_cv_andar' );
    $cv_total_andares = (int) $cv_get( '_cv_total_andares' );
    $cv_mapa_lat      = $cv_get( '_cv_mapa_lat' );
    $cv_mapa_lng      = $cv_get( '_cv_mapa_lng' );
    $cv_video_url     = $cv_get( '_cv_video_url' );
    $cv_tour_virtual  = $cv_get( '_cv_tour_virtual' );

    $cv_operacao = get_the_terms( get_the_ID(), 'cv_operacao' );
    $cv_status   = get_the_terms( get_the_ID(), 'cv_status' );

    // Galeria: imagem destacada + fotos da galeria.
    $cv_gallery = [];
    if ( has_post_thumbnail() ) {
        $cv_gallery[] = [
            'full' => (string) get_the_post_thumbnail_url( get_the_ID(), 'full' ),
            'thumb' => (string) get_the_post_thumbnail_url( get_the_ID(), 'cv-thumbnail' ),
            'alt'  => get_the_title(),
        ];
    }
    foreach ( array_filter( array_map( 'absint', explode( ',', $cv_get( '_cv_galeria' ) ) ) ) as $cv_att_id ) {
        $cv_gallery[] = [
            'full'  => (string) wp_get_attachment_image_url( $cv_att_id, 'cv-gallery' ),
            'thumb' => (string) wp_get_attachment_image_url( $cv_att_id, 'cv-thumbnail' ),
            'alt'   => get_the_title(),
        ];
    }

    $cv_wa_url = function_exists( 'cvc_whatsapp_url' ) ? cvc_whatsapp_url() : 'https://wa.me/554733000000';
    $cv_wa_url = add_query_arg( 'text', sprintf(
        /* translators: %1$s: título do imóvel, %2$s: URL. */
        __( 'Olá! Tenho interesse no imóvel "%1$s" (%2$s).', 'corretora-val' ),
        wp_strip_all_tags( get_the_title() ),
        get_permalink()
    ), $cv_wa_url );
    ?>

    <nav class="cv-breadcrumb cv-container" aria-label="<?php esc_attr_e( 'Trilha de navegação', 'corretora-val' ); ?>">
        <ol class="cv-breadcrumb__list">
            <li class="cv-breadcrumb__item">
                <a class="cv-breadcrumb__link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Início', 'corretora-val' ); ?></a>
                <span class="cv-breadcrumb__sep" aria-hidden="true">/</span>
            </li>
            <li class="cv-breadcrumb__item">
                <a class="cv-breadcrumb__link" href="<?php echo esc_url( get_post_type_archive_link( 'imovel' ) ); ?>"><?php esc_html_e( 'Imóveis', 'corretora-val' ); ?></a>
                <span class="cv-breadcrumb__sep" aria-hidden="true">/</span>
            </li>
            <li class="cv-breadcrumb__item cv-breadcrumb__item--current" aria-current="page">
                <?php the_title(); ?>
            </li>
        </ol>
    </nav>

    <main id="cv-main" class="cv-main" role="main">
        <div class="cv-container">

            <!-- Header do imóvel -->
            <header class="cv-imovel-header">
                <div class="cv-imovel-header__badges">
                    <?php if ( ! empty( $cv_operacao ) && ! is_wp_error( $cv_operacao ) ) : ?>
                        <span class="cv-card__badge cv-card__badge--static"><?php echo esc_html( $cv_operacao[0]->name ); ?></span>
                    <?php endif; ?>
                    <?php if ( ! empty( $cv_status ) && ! is_wp_error( $cv_status ) ) : ?>
                        <span class="cv-card__badge cv-card__badge--static cv-card__badge--gold"><?php echo esc_html( $cv_status[0]->name ); ?></span>
                    <?php endif; ?>
                </div>

                <h1 class="cv-h1 cv-imovel-header__title"><?php the_title(); ?></h1>

                <?php $cv_location = cv_get_imovel_location(); ?>
                <?php if ( $cv_location ) : ?>
                    <p class="cv-imovel-header__location"><?php echo esc_html( $cv_location ); ?></p>
                <?php endif; ?>
            </header>

            <div class="cv-imovel-layout">

                <!-- Coluna principal -->
                <div class="cv-imovel-main">

                    <!-- Galeria -->
                    <?php if ( $cv_gallery ) : ?>
                        <div class="cv-gallery" data-cv-gallery>
                            <div class="cv-gallery__main">
                                <img
                                    src="<?php echo esc_url( $cv_gallery[0]['full'] ); ?>"
                                    alt="<?php echo esc_attr( $cv_gallery[0]['alt'] ); ?>"
                                    data-cv-gallery-main
                                    loading="eager"
                                    decoding="async"
                                >
                            </div>

                            <?php if ( count( $cv_gallery ) > 1 ) : ?>
                                <div class="cv-gallery__thumbs" role="list">
                                    <?php foreach ( $cv_gallery as $cv_index => $cv_img ) : ?>
                                        <button
                                            type="button"
                                            role="listitem"
                                            class="cv-gallery__thumb<?php echo $cv_index === 0 ? ' is-active' : ''; ?>"
                                            data-cv-gallery-thumb
                                            data-src="<?php echo esc_url( $cv_img['full'] ); ?>"
                                            data-alt="<?php echo esc_attr( $cv_img['alt'] ); ?>"
                                            aria-label="<?php echo esc_attr( sprintf( __( 'Ver foto %1$d de %2$d', 'corretora-val' ), $cv_index + 1, count( $cv_gallery ) ) ); ?>"
                                        >
                                            <img src="<?php echo esc_url( $cv_img['thumb'] ); ?>" alt="" loading="lazy" decoding="async">
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Características -->
                    <?php
                    $cv_features = array_filter( [
                        'quartos'  => $cv_quartos ? sprintf( __( '%d quartos', 'corretora-val' ), $cv_quartos ) : '',
                        'suites'   => $cv_suites ? sprintf( __( '%d suítes', 'corretora-val' ), $cv_suites ) : '',
                        'banheiros' => $cv_banheiros ? sprintf( __( '%d banheiros', 'corretora-val' ), $cv_banheiros ) : '',
                        'vagas'    => $cv_vagas ? sprintf( __( '%d vagas', 'corretora-val' ), $cv_vagas ) : '',
                        'area_privativa' => $cv_area_privativa ? sprintf( __( '%s m² privativos', 'corretora-val' ), number_format( $cv_area_privativa, 0, ',', '.' ) ) : '',
                        'area_total' => $cv_area_total ? sprintf( __( '%s m² totais', 'corretora-val' ), number_format( $cv_area_total, 0, ',', '.' ) ) : '',
                        'andar'    => $cv_andar ? ( $cv_total_andares ? sprintf( __( '%dº de %d andares', 'corretora-val' ), $cv_andar, $cv_total_andares ) : sprintf( __( '%dº andar', 'corretora-val' ), $cv_andar ) ) : '',
                    ] );

                    if ( $cv_features ) :
                        ?>
                        <section class="cv-imovel-section" aria-label="<?php esc_attr_e( 'Características', 'corretora-val' ); ?>">
                            <h2 class="cv-h3"><?php esc_html_e( 'Características', 'corretora-val' ); ?></h2>
                            <ul class="cv-imovel-features">
                                <?php foreach ( $cv_features as $cv_label => $cv_value ) : ?>
                                    <li>
                                        <span class="cv-imovel-features__icon" aria-hidden="true">
                                            <?php
                                            echo match ( $cv_label ) {
                                                'quartos'   => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 20V8l9-5 9 5v12"/><path d="M7 20v-6h10v6"/></svg>',
                                                'suites'    => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 20v-9h16v9"/><path d="M2 20h20"/><path d="M8 20v-5h8v5"/></svg>',
                                                'banheiros' => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 12h16M6 12v6a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-6"/><path d="M7 6h10"/></svg>',
                                                'vagas'     => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19h16l-2-7H6l-2 7Z"/><path d="M7 12V6h10v6"/></svg>',
                                                default     => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="14" rx="1"/><path d="M3 9h18"/></svg>',
                                            };
                                            ?>
                                        </span>
                                        <span><?php echo esc_html( $cv_value ); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </section>
                    <?php endif; ?>

                    <!-- Descrição -->
                    <?php $cv_content = get_the_content(); ?>
                    <?php if ( $cv_content ) : ?>
                        <section class="cv-imovel-section cv-imovel-description" aria-label="<?php esc_attr_e( 'Descrição', 'corretora-val' ); ?>">
                            <h2 class="cv-h3"><?php esc_html_e( 'Sobre o imóvel', 'corretora-val' ); ?></h2>
                            <?php the_content(); ?>
                        </section>
                    <?php endif; ?>

                    <!-- Mídia extra -->
                    <?php if ( $cv_video_url || $cv_tour_virtual ) : ?>
                        <section class="cv-imovel-section" aria-label="<?php esc_attr_e( 'Mídia', 'corretora-val' ); ?>">
                            <h2 class="cv-h3"><?php esc_html_e( 'Mídia', 'corretora-val' ); ?></h2>
                            <div class="cv-imovel-actions">
                                <?php if ( $cv_video_url ) : ?>
                                    <a class="cv-btn cv-btn--ghost" href="<?php echo esc_url( $cv_video_url ); ?>" target="_blank" rel="noopener noreferrer">
                                        <?php esc_html_e( 'Assistir vídeo', 'corretora-val' ); ?>
                                    </a>
                                <?php endif; ?>
                                <?php if ( $cv_tour_virtual ) : ?>
                                    <a class="cv-btn cv-btn--ghost" href="<?php echo esc_url( $cv_tour_virtual ); ?>" target="_blank" rel="noopener noreferrer">
                                        <?php esc_html_e( 'Tour virtual', 'corretora-val' ); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <!-- Mapa -->
                    <?php if ( $cv_mapa_lat && $cv_mapa_lng ) : ?>
                        <section class="cv-imovel-section" aria-label="<?php esc_attr_e( 'Localização', 'corretora-val' ); ?>">
                            <h2 class="cv-h3"><?php esc_html_e( 'Localização', 'corretora-val' ); ?></h2>
                            <div class="cv-imovel-map">
                                <iframe
                                    src="<?php echo esc_url( 'https://www.google.com/maps?q=' . rawurlencode( $cv_mapa_lat . ',' . $cv_mapa_lng ) . '&output=embed' ); ?>"
                                    width="100%"
                                    height="360"
                                    style="border:0;"
                                    allowfullscreen
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    title="<?php esc_attr_e( 'Mapa de localização do imóvel', 'corretora-val' ); ?>"
                                ></iframe>
                            </div>
                        </section>
                    <?php endif; ?>

                </div>

                <!-- Sidebar -->
                <aside class="cv-imovel-aside">

                    <div class="cv-imovel-aside__card">
                        <?php if ( $cv_preco && function_exists( 'cv_format_price' ) ) : ?>
                            <p class="cv-imovel-aside__price"><?php echo esc_html( cv_format_price( $cv_preco ) ); ?></p>
                        <?php endif; ?>

                        <?php if ( $cv_condominio || $cv_iptu ) : ?>
                            <dl class="cv-imovel-aside__fees">
                                <?php if ( $cv_condominio ) : ?>
                                    <div><dt><?php esc_html_e( 'Condomínio', 'corretora-val' ); ?></dt><dd><?php echo esc_html( cv_format_price( $cv_condominio ) ); ?></dd></div>
                                <?php endif; ?>
                                <?php if ( $cv_iptu ) : ?>
                                    <div><dt><?php esc_html_e( 'IPTU', 'corretora-val' ); ?></dt><dd><?php echo esc_html( cv_format_price( $cv_iptu ) ); ?></dd></div>
                                <?php endif; ?>
                            </dl>
                        <?php endif; ?>

                        <a class="cv-btn cv-btn--gold cv-btn--block" href="<?php echo esc_url( $cv_wa_url ); ?>" target="_blank" rel="noopener noreferrer">
                            <?php esc_html_e( 'Falar no WhatsApp', 'corretora-val' ); ?>
                        </a>

                        <a class="cv-btn cv-btn--ghost cv-btn--block" href="<?php echo esc_url( home_url( '/contato' ) ); ?>">
                            <?php esc_html_e( 'Enviar mensagem', 'corretora-val' ); ?>
                        </a>
                    </div>

                    <?php echo do_shortcode( '[cv_lead_form origem="imovel" title="' . esc_attr__( 'Tenho interesse neste imóvel', 'corretora-val' ) . '"]' ); ?>

                </aside>
            </div>

            <!-- Relacionados -->
            <?php
            $cv_related_ids = wp_get_post_terms( get_the_ID(), 'cv_tipo', [ 'fields' => 'ids' ] );
            $cv_related = new WP_Query( [
                'post_type'      => 'imovel',
                'posts_per_page' => 3,
                'post__not_in'   => [ get_the_ID() ],
                'tax_query'      => $cv_related_ids ? [ [
                    'taxonomy' => 'cv_tipo',
                    'field'    => 'term_id',
                    'terms'    => $cv_related_ids,
                ] ] : [],
                'meta_key'       => '_cv_preco',
                'orderby'        => 'meta_value_num',
                'order'          => 'DESC',
            ] );

            if ( $cv_related->have_posts() ) :
                ?>
                <section class="cv-imovel-related" aria-label="<?php esc_attr_e( 'Imóveis relacionados', 'corretora-val' ); ?>">
                    <h2 class="cv-h3"><?php esc_html_e( 'Você também pode gostar', 'corretora-val' ); ?></h2>
                    <div class="cv-posts-grid">
                        <?php
                        while ( $cv_related->have_posts() ) :
                            $cv_related->the_post();
                            get_template_part( 'parts/card-imovel' );
                        endwhile;
                        wp_reset_postdata();
                        ?>
                    </div>
                </section>
            <?php endif; ?>

        </div>
    </main>

<?php endwhile; ?>

<?php
get_footer();
