<?php
include_once('../includes/header.php');

// Sanitização de entrada
$acao = filter_var(isset($_GET['acao']) ? $_GET['acao'] : 'bemvindo', FILTER_SANITIZE_STRING);

// Definir caminhos em variáveis
$paginas = [
    'bemvindo' => 'conteudo/cadastro_contato.php',
    'editar' => 'conteudo/editar_agendamento.php',
    'perfil' => 'conteudo/perfil.php',
    'relatorio' => 'conteudo/gerar_ingressos.php',  // CORRETO: gerar_ingressos.php
    'gerar_ingresso' => 'conteudo/gerar_ingresso_unico.php',
    'gerar_todos' => 'conteudo/gerar_todos_ingressos.php',
    'editar_filme' => 'conteudo/editar_agendamento.php',
    'deletar_filme' => 'conteudo/deletar_agendamento.php',
    'ver_agendamentos' => 'conteudo/ver_agendamentos.php'
];

$pagina_incluir = isset($paginas[$acao]) ? $paginas[$acao] : $paginas['bemvindo'];

// Incluir a página correspondente
include_once($pagina_incluir);

include_once('../includes/footer.php');
?>