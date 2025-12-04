<?php
// DELETAR_AGENDAMENTO.PHP - CÓDIGO QUE FUNCIONA
// Apenas 5 linhas essenciais

session_start();
include('../../config/conexao.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conect->exec("DELETE FROM tb_agendamentos WHERE id_agendamento = $id");
    $_SESSION['mensagem'] = "✅ Agendamento excluído!";
}

echo '<script>window.location.href = "../../paginas/home.php";</script>';
?>