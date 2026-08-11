<?php
define( 'ABSPATH', '' );
$wp_load = dirname( __DIR__ ) . '/wp-load.php';
require_once $wp_load;

$page = get_page_by_path( 'administracao' );
if ( ! $page ) {
    die( "Página 'administracao' não encontrada.\n" );
}

$whatsapp_url = 'https://wa.me/554733000000';
$contato_url  = '/contato/';

$content = <<<GUTENBERG
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Administração de Imóveis com quem entende de patrimônio</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Segurança para proprietários, tranquilidade para inquilinos.</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Delegar a administração do seu imóvel é confiar que ele continuará sendo cuidado como se você mesmo estivesse por perto. Cuidamos da gestão do seu patrimônio com responsabilidade, transparência e organização — para que você tenha a tranquilidade de saber que tudo está sendo bem administrado, e o inquilino tenha um acompanhamento próximo e humano.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Por que administrar seu imóvel com a Corretora Val</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li><strong>Transparência em todas as etapas</strong> — você acompanha de perto o que acontece com o seu patrimônio, sem surpresas.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Organização e compromisso com a excelência</strong> — cada processo é conduzido com atenção aos detalhes.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Atendimento humano e personalizado</strong> — você fala diretamente com quem administra, não com um sistema automatizado.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Experiência de mercado</strong> — mais de três décadas de trajetória no setor imobiliário, hoje com foco em Balneário Camboriú e Camboriú.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">O que a administração inclui</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><!-- PENDENTE DE VALIDAÇÃO: detalhar aqui os serviços inclusos no contrato de administração (ex: cobrança de aluguel, vistorias, intermediação de manutenção, repasse ao proprietário, renovação de contrato, etc.), taxa de administração e prazos, conforme informações fornecidas pela Valdete. --></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Como funciona</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><!-- PENDENTE DE VALIDAÇÃO: descrever o passo a passo do processo (ex: avaliação do imóvel, assinatura do contrato de administração, divulgação/captação de inquilino, gestão mensal), conforme fluxo real utilizado pela Corretora Val. --></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Quer saber mais?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Fale com a gente e entenda como podemos cuidar do seu patrimônio com a atenção que ele merece.</p>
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

echo "Sucesso! Página Administração (ID={$page->ID}) totalmente corrigida sem duplicação e no padrão de botões Opção A.\n";
