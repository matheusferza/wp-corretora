<?php
$filepath = __DIR__ . '/../SAAS_MASTER_CONTEXT.md';
$content  = file_get_contents( $filepath );

// 1. Atualiza Seção 31 (Decisões Pendentes)
$sec31_target      = "WhatsApp:\n";
$sec31_replacement = "WhatsApp: PENDENTE DE VALIDAÇÃO — número de WhatsApp ainda não confirmado pela cliente. Placeholder atual: 554733000000. Substituir em TODOS os locais (header, footer, todas as páginas) assim que a Valdete fornecer o número real. (ALTA PRIORIDADE)\n";

if ( strpos( $content, $sec31_target ) !== false ) {
    $content = str_replace( $sec31_target, $sec31_replacement, $content );
    echo "Seção 31 atualizada com sucesso.\n";
} else {
    echo "Aviso: Alvo na Seção 31 não encontrado exatamente.\n";
}

// 2. Corrige afirmação de que o número era oficial nos registros recentes
$log_target = "Padronizado para https://wa.me/554733000000, 100% idêntico ao CTA do header (parts/header.php) e footer (parts/footer.php).";
$log_replacement = "PENDENTE DE VALIDAÇÃO: número de WhatsApp ainda não confirmado pela cliente. Placeholder atual: 554733000000 (idêntico ao utilizado temporariamente no header e footer). Substituir em TODOS os locais assim que a Valdete fornecer o número real.";

if ( strpos( $content, $log_target ) !== false ) {
    $content = str_replace( $log_target, $log_replacement, $content );
    echo "Registro do changelog recente corrigido com sucesso.\n";
} else {
    echo "Aviso: Alvo do changelog recente não encontrado exatamente.\n";
}

file_put_contents( $filepath, $content );
echo "SAAS_MASTER_CONTEXT.md atualizado.\n";
