<?php
/**
 * Funções auxiliares do tema.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Inclui um partial do tema (parts/).
 *
 * @param string $slug  Nome do arquivo sem extensão.
 * @param array  $args  Variáveis a passar para o partial.
 */
function cv_get_part( string $slug, array $args = [] ): void {
    $file = CV_THEME_DIR . '/parts/' . $slug . '.php';

    if ( ! file_exists( $file ) ) {
        return;
    }

    if ( ! empty( $args ) ) {
        extract( $args, EXTR_SKIP ); // phpcs:ignore WordPress.PHP.DontExtract
    }

    include $file;
}

/**
 * Retorna a URL da logo ou um fallback de texto.
 */
function cv_get_logo(): string {
    if ( has_custom_logo() ) {
        $logo_id  = get_theme_mod( 'custom_logo' );
        $logo_url = wp_get_attachment_image_url( $logo_id, 'full' );

        return '<img src="' . esc_url( $logo_url ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="cv-logo__image">';
    }

    return '<span class="cv-logo__text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
}

/**
 * Exibe o logo linkado.
 */
function cv_logo(): void {
    echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="cv-logo" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . ' — Início">';
    echo cv_get_logo(); // phpcs:ignore WordPress.Security.EscapeOutput
    echo '</a>';
}

/**
 * Formata preço em BRL.
 *
 * @param float $price  Valor numérico.
 */
function cv_format_price( float $price ): string {
    return 'R$ ' . number_format( $price, 0, ',', '.' );
}

/**
 * Retorna o número de itens no menu.
 *
 * @param string $location  Localização do menu.
 */
function cv_menu_item_count( string $location ): int {
    $menu = wp_get_nav_menu_object( get_nav_menu_locations()[ $location ] ?? 0 );

    if ( ! $menu ) {
        return 0;
    }

    return (int) $menu->count;
}

/**
 * Retorna classes CSS limpas (sem espaços extras).
 *
 * @param string[] $classes
 */
function cv_classes( array $classes ): string {
    return implode( ' ', array_filter( array_map( 'trim', $classes ) ) );
}

/**
 * Retorna o <img> de capa do imóvel: imagem destacada, primeira foto da
 * galeria ou um placeholder neutro.
 *
 * @param string $size Tamanho da imagem (registrado no tema).
 * @return string HTML da imagem (já escapado).
 */
function cv_get_imovel_cover( string $size = 'cv-card' ): string {
    $post_id = get_the_ID();

    if ( has_post_thumbnail( $post_id ) ) {
        return get_the_post_thumbnail( $post_id, $size, [ 'loading' => 'lazy' ] );
    }

    $gallery = get_post_meta( $post_id, '_cv_galeria', true );
    $gallery = array_filter( array_map( 'absint', explode( ',', $gallery ) ) );

    if ( $gallery ) {
        return wp_get_attachment_image( $gallery[0], $size, false, [ 'loading' => 'lazy' ] );
    }

    return '<span class="cv-card__thumb-fallback" aria-hidden="true"></span>';
}

/**
 * Retorna o texto de localização do imóvel (bairro · cidade).
 * Prefere as taxonomias e cai para os campos de texto livre.
 */
function cv_get_imovel_location( int $post_id = 0 ): string {
    $post_id = $post_id ?: get_the_ID();

    $bairro = get_post_meta( $post_id, '_cv_bairro_texto', true );
    $cidade = get_post_meta( $post_id, '_cv_cidade_texto', true );

    if ( ! $bairro ) {
        $bairro_term = get_the_terms( $post_id, 'cv_bairro' );
        if ( $bairro_term && ! is_wp_error( $bairro_term ) ) {
            $bairro = $bairro_term[0]->name;
        }
    }

    if ( ! $cidade ) {
        $cidade_term = get_the_terms( $post_id, 'cv_cidade' );
        if ( $cidade_term && ! is_wp_error( $cidade_term ) ) {
            $cidade = $cidade_term[0]->name;
        }
    }

    return trim( $bairro . ' · ' . $cidade, ' ·' );
}

/**
 * Filtra a consulta principal da listagem de imóveis (arquivo + taxonomias)
 * a partir dos parâmetros GET: busca, operacao, tipo, cidade, bairro e ordem.
 * Imóveis com status Vendido/Alugado/Inativo ficam ocultos do site.
 */
function corretora_val_imoveis_query( WP_Query $query ): WP_Query {
    if ( is_admin() || ! $query->is_main_query() ) {
        return $query;
    }

    $is_archive = is_post_type_archive( 'imovel' );
    $is_tax     = is_tax( [ 'cv_operacao', 'cv_tipo', 'cv_cidade', 'cv_bairro' ] );

    if ( ! $is_archive && ! $is_tax ) {
        return $query;
    }

    $tax_query   = $query->get( 'tax_query' ) ?: [];
    $taxonomies  = [
        'operacao' => 'cv_operacao',
        'tipo'     => 'cv_tipo',
        'cidade'   => 'cv_cidade',
        'bairro'   => 'cv_bairro',
    ];

    foreach ( $taxonomies as $param => $taxonomy ) {
        $slug = sanitize_title( $_GET[ $param ] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification

        if ( $slug !== '' ) {
            $tax_query[] = [
                'taxonomy' => $taxonomy,
                'field'    => 'slug',
                'terms'    => $slug,
            ];
        }
    }

    // Esconde imóveis vendidos/alugados/inativos da vitrine.
    $tax_query[] = [
        'taxonomy' => 'cv_status',
        'field'    => 'slug',
        'terms'    => [ 'vendido', 'alugado', 'inativo' ],
        'operator' => 'NOT IN',
    ];

    $query->set( 'tax_query', $tax_query );

    $busca = sanitize_text_field( $_GET['busca'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification
    if ( $busca !== '' ) {
        $query->set( 's', $busca );
    }

    $ordem = sanitize_key( $_GET['ordem'] ?? 'recentes' ); // phpcs:ignore WordPress.Security.NonceVerification

    if ( $ordem === 'preco-asc' || $ordem === 'preco-desc' ) {
        $query->set( 'meta_key', '_cv_preco' );
        $query->set( 'orderby', 'meta_value_num' );
        $query->set( 'order', $ordem === 'preco-asc' ? 'ASC' : 'DESC' );
    }

    return $query;
}
add_filter( 'pre_get_posts', 'corretora_val_imoveis_query' );

/**
 * Emite versões longa e curta do título de itens de menu específicos.
 * CSS controla qual versão é exibida conforme o breakpoint.
 * O span .cv-nav__label-short recebe aria-hidden="true" para não duplicar
 * a leitura por leitores de tela.
 *
 * @param string   $title  Título do item.
 * @param WP_Post  $item   Objeto do item de menu.
 * @param stdClass $args   Argumentos do wp_nav_menu().
 * @param int      $depth  Profundidade do item no menu.
 * @return string
 */
function cv_nav_abbreviate_item_title( string $title, WP_Post $item, stdClass $args, int $depth ): string {
    if ( $depth !== 0 ) {
        return $title;
    }

    // Mapa de abreviações: texto completo => texto curto para desktop apertado.
    $abbreviations = [
        'Locação Anual' => 'Locação',
    ];

    $plain = wp_strip_all_tags( $title );

    if ( isset( $abbreviations[ $plain ] ) ) {
        $full  = esc_html( $plain );
        $short = esc_html( $abbreviations[ $plain ] );

        return '<span class="cv-nav__label-full">' . $full . '</span>'
             . '<span class="cv-nav__label-short" aria-hidden="true">' . $short . '</span>';
    }

    return $title;
}
add_filter( 'nav_menu_item_title', 'cv_nav_abbreviate_item_title', 10, 4 );
