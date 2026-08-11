<?php
define( 'ABSPATH', '' );
$wp_load = dirname( __DIR__ ) . '/wp-load.php';
require_once $wp_load;

$page = get_post( 12 );
echo "=== VERIFICAÇÃO PÁGINA TEMPORADA (ID 12) ===\n";
echo "Título: " . $page->post_title . "\n";
echo "Tamanho raw post_content: " . strlen( $page->post_content ) . " bytes\n\n";

$h2_count_raw = substr_count( $page->post_content, '<h2' );
$h3_count_raw = substr_count( $page->post_content, '<h3' );

echo "--- CONTAGEM HEADINGS NO BANCO (RAW) ---\n";
echo "H2 (deve ser exatamente 1): {$h2_count_raw}\n";
echo "H3 (deve ser exatamente 4): {$h3_count_raw}\n\n";

$filtered = apply_filters( 'the_content', $page->post_content );
$h2_count_filt = substr_count( $filtered, '<h2' );
$h3_count_filt = substr_count( $filtered, '<h3' );

echo "--- CONTAGEM HEADINGS RENDERIZADOS (THE_CONTENT) ---\n";
echo "H2 (deve ser exatamente 1): {$h2_count_filt}\n";
echo "H3 (deve ser exatamente 4): {$h3_count_filt}\n\n";

echo "--- CONTEÚDO RENDERIZADO COMPLETO ---\n";
echo $filtered . "\n";
