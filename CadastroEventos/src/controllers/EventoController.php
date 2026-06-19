<?php
require_once "src/config/Database.php";
require_once "src/models/Evento.php";

class EventoController {
    private $evento;

    public function __construct() {
        $database = new Database();
        $this->evento = new Evento($database->getConnection());
    }

    public function listar() {
        $eventos = $this->evento->listarTodos();
        include "src/views/listar.php";
    }

    public function cadastrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->mapearDados();
            $this->redirecionar($this->evento->criar(), 'cadastrado', 'cadastrar');
        }
        include "src/views/cadastrar.php";
    }

    public function editar() {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirecionar(false, '', '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->evento->id = $id;
            $this->mapearDados();
            $this->redirecionar($this->evento->atualizar(), 'editado', 'editar');
        }

        $dados = $this->evento->buscarPorId($id);
        include "src/views/editar.php";
    }

    public function excluir() {
        $id = $_GET['id'] ?? null;
        $sucesso = $id && $this->evento->deletar($id);
        $this->redirecionar($sucesso, 'excluido', 'excluir');
    }

    private function mapearDados() {
        $this->evento->nome           = $_POST['nome'] ?? '';
        $this->evento->data_evento    = $_POST['data_evento'] ?? '';
        $this->evento->local_evento   = $_POST['local_evento'] ?? '';
        $this->evento->preco_ingresso = $_POST['preco_ingresso'] ?? 0;
    }

    private function redirecionar($condicao, $msgSucesso, $msgErro) {
        $param = $condicao ? "sucesso={$msgSucesso}" : "erro={$msgErro}";
        header("Location: index.php?acao=listar" . ($msgSucesso ? "&{$param}" : ""));
        exit();
    }
}
?>