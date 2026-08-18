<?php
/**
 * Listagem de imóveis — filtros + grid + paginação.
 * Partial usado por archive-imovel.php e taxonomy.php.
 *
 * @package corretora-val
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$cv_current = static function ( string $key ): string {
    return isset( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
};
?>
<div class="cv-listing">

    <form class="cv-filters" method="get" role="search">
        <div class="cv-filters__row">

            <div class="cv-filters__search">
                <label class="screen-reader-text" for="cv-filtro-busca"><?php esc_html_e( 'Buscar imóvel', 'corretora-val' ); ?></label>
                <input
                    type="search"
                    id="cv-filtro-busca"
                    name="busca"
                    placeholder="<?php esc_attr_e( 'Buscar por endereço, bairro ou código…', 'corretora-val' ); ?>"
                    value="<?php echo esc_attr( $cv_current( 'busca' ) ); ?>"
                >
            </div>

            <?php
            $cv_filters = [
                'operacao' => [ 'cv_operacao', __( 'Operação', 'corretora-val' ) ],
                'tipo'     => [ 'cv_tipo', __( 'Tipo', 'corretora-val' ) ],
                'cidade'   => [ 'cv_cidade', __( 'Cidade', 'corretora-val' ) ],
                'bairro'   => [ 'cv_bairro', __( 'Bairro', 'corretora-val' ) ],
            ];

            foreach ( $cv_filters as $cv_param => $cv_data ) :
                [ $cv_tax, $cv_label ] = $cv_data;
                $cv_terms = get_terms( [ 'taxonomy' => $cv_tax, 'hide_empty' => true ] );

                if ( is_wp_error( $cv_terms ) || empty( $cv_terms ) ) {
                    continue;
                }
                ?>
                <div class="cv-filters__field">
                    <label class="screen-reader-text" for="cv-filtro-<?php echo esc_attr( $cv_param ); ?>"><?php echo esc_html( $cv_label ); ?></label>
                    <select id="cv-filtro-<?php echo esc_attr( $cv_param ); ?>" name="<?php echo esc_attr( $cv_param ); ?>">
                        <option value=""><?php echo esc_html( $cv_label ); ?></option>
                        <?php foreach ( $cv_terms as $cv_term ) : ?>
                            <option value="<?php echo esc_attr( $cv_term->slug ); ?>" <?php selected( $cv_current( $cv_param ), $cv_term->slug ); ?>>
                                <?php echo esc_html( $cv_term->name ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endforeach; ?>

            <div class="cv-filters__field">
                <label class="screen-reader-text" for="cv-filtro-ordem"><?php esc_html_e( 'Ordenar por', 'corretora-val' ); ?></label>
                <select id="cv-filtro-ordem" name="ordem">
                    <option value="recentes" <?php selected( $cv_current( 'ordem' ), 'recentes' ); ?>><?php esc_html_e( 'Mais recentes', 'corretora-val' ); ?></option>
                    <option value="preco-asc" <?php selected( $cv_current( 'ordem' ), 'preco-asc' ); ?>><?php esc_html_e( 'Menor preço', 'corretora-val' ); ?></option>
                    <option value="preco-desc" <?php selected( $cv_current( 'ordem' ), 'preco-desc' ); ?>><?php esc_html_e( 'Maior preço', 'corretora-val' ); ?></option>
                </select>
            </div>

            <button type="submit" class="cv-btn cv-btn--primary">
                <?php esc_html_e( 'Filtrar', 'corretora-val' ); ?>
            </button>
        </div>
    </form>

    <?php if ( have_posts() ) : ?>

        <div class="cv-posts-grid">
            <?php
            while ( have_posts() ) :
                the_post();
                get_template_part( 'parts/card-imovel' );
            endwhile;
            ?>
        </div>

        <?php the_posts_pagination( [
            'mid_size'  => 2,
            'prev_text' => '&larr;',
            'next_text' => '&rarr;',
            'screen_reader_text' => __( 'Navegação de imóveis', 'corretora-val' ),
            'class'     => 'cv-pagination',
        ] ); ?>

    <?php else : ?>

        <div class="cv-empty-state">
            <p><?php esc_html_e( 'Nenhum imóvel encontrado com esses filtros. Tente ajustar a busca.', 'corretora-val' ); ?></p>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'imovel' ) ); ?>" class="cv-btn cv-btn--ghost">
                <?php esc_html_e( 'Limpar filtros', 'corretora-val' ); ?>
            </a>
        </div>

    <?php endif; ?>

</div>
