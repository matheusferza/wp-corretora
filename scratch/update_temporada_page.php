<?php
define( 'ABSPATH', '' );
$wp_load = dirname( __DIR__ ) . '/wp-load.php';
require_once $wp_load;

$page = get_page_by_path( 'temporada' );
if ( ! $page ) {
    die( "Página 'temporada' não encontrada.\n" );
}

$whatsapp_url = 'https://wa.me/554733000000';
$contato_url  = '/contato/';

$content = <<<GUTENBERG
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Temporada com organização, experiência e rentabilidade</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Seu imóvel bem cuidado, e seus hóspedes bem recebidos.</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>A locação por temporada exige mais do que anunciar um imóvel — exige organização, agilidade e cuidado com os detalhes que fazem toda a diferença na experiência de quem chega e na rentabilidade de quem é dono. Cuidamos dessa operação com a mesma atenção e transparência que aplicamos em todos os nossos serviços.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Por que locar por temporada com a Corretora Val</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li><strong>Foco em rentabilidade</strong> — cuidamos da operação pensando no retorno do proprietário.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Experiência para o hóspede</strong> — cada detalhe do processo é pensado para receber bem, do primeiro contato à saída.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Organização e compromisso com a excelência</strong> — cada etapa é conduzida com atenção.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Atendimento humano e personalizado</strong> — comunicação direta, sem intermediários automatizados.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Experiência de mercado</strong> — mais de três décadas de trajetória imobiliária, com atuação em Balneário Camboriú e Camboriú.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Como funciona a temporada com a Corretora Val</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><!-- PENDENTE DE VALIDAÇÃO: descrever o processo (ex: avaliação do imóvel, fotos, divulgação/plataformas utilizadas, check-in/check-out, limpeza entre hóspedes, comunicação com hóspedes, repasse ao proprietário), conforme fluxo real utilizado pela Corretora Val. --></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Valores e condições</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><!-- PENDENTE DE VALIDAÇÃO: detalhar taxa de administração de temporada, período mínimo de locação, política de cancelamento e forma de repasse, conforme informações fornecidas pela Valdete. --></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Quer saber mais?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Fale com a gente e entenda como podemos cuidar da temporada do seu imóvel com a atenção que ele merece.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"cv-btn cv-btn--gold"} -->
<div class="wp-block-button cv-btn cv-btn--gold"><a class="wp-block-button__link wp-element-button cv-btn cv-btn--gold" href="{$whatsapp_url}" target="_blank" rel="noopener noreferrer">Falar no WhatsApp</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"cv-btn cv-btn--ghost"} -->
<div class="wp-block-button cv-btn cv-btn--ghost"><a class="wp-block-button__link wp-element-button cv-btn cv-btn--ghost" href="{$contato_url}">Enviar mensagem</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
GUTENBERG;

$updated = wp_update_post( [
    'ID'           => $page->ID,
    'post_content' => trim( $content ),
] );

if ( is_wp_error( $updated ) ) {
    die( "Erro ao atualizar a página: " . $updated->get_error_message() . "\n" );
}

echo "Sucesso! Página Temporada (ID={$page->ID}) atualizada com conteúdo Gutenberg institucional base.\n";
