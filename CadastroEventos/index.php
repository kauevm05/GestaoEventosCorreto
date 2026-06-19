<?php
require_once "src/controllers/EventoController.php";

$controller = new EventoController();
$acao = $_GET['acao'] ?? 'listar';

switch ($acao) {
    case 'cadastrar': $controller->cadastrar(); break;
    case 'editar':    $controller->editar(); break;
    case 'excluir':   $controller->excluir(); break;
    case 'listar':
    default:          $controller->listar(); break;
}
?>