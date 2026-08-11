<?php
$filepath = __DIR__ . '/../SAAS_MASTER_CONTEXT.md';
$content  = file_get_contents( $filepath );

$target = "2. **Link de WhatsApp:** Padronizado para https://wa.me/554733000000, 100% id";
$pos = strpos( $content, $target );
if ( $pos !== false ) {
    $line_end = strpos( $content, "\n", $pos );
    $old_line = substr( $content, $pos, $line_end - $pos );
    $new_line = "2. **Link de WhatsApp:** PENDENTE DE VALIDAÇÃO: número de WhatsApp ainda não confirmado pela cliente. Placeholder atual: 554733000000 (idêntico ao utilizado no header e footer). Substituir em TODOS os locais assim que a Valdete fornecer o número real.";
    $content = str_replace( $old_line, $new_line, $content );
    file_put_contents( $filepath, $content );
    echo "Linha 1926 corrigida com sucesso.\n";
} else {
    echo "Não encontrou alvo na linha 1926.\n";
}
