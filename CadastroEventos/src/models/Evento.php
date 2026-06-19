<?php
class Evento {
    private $conn;
    private $table_name = "eventos";

    public $id, $nome, $data_evento, $local_evento, $preco_ingresso;

    public function __construct($db) {
        $this->conn = $db;
    }
    // CREATE
    public function criar() {
        $query = "INSERT INTO {$this->table_name} (nome, data_evento, local_evento, preco_ingresso) VALUES (:nome, :data_evento, :local_evento, :preco_ingresso)";
        return $this->conn->prepare($query)->execute([
            ':nome' => $this->nome,
            ':data_evento' => $this->data_evento,
            ':local_evento' => $this->local_evento,
            ':preco_ingresso' => $this->preco_ingresso
        ]);
    }
    // READ (Todos)
    public function listarTodos() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_name} ORDER BY data_evento ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // READ (Apenas um por ID)
    public function buscarPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_name} WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // UPDATE
    public function atualizar() {
        $query = "UPDATE {$this->table_name} SET nome = :nome, data_evento = :data_evento, local_evento = :local_evento, preco_ingresso = :preco_ingresso WHERE id = :id";
        return $this->conn->prepare($query)->execute([
            ':nome' => $this->nome,
            ':data_evento' => $this->data_evento,
            ':local_evento' => $this->local_evento,
            ':preco_ingresso' => $this->preco_ingresso,
            ':id' => $this->id
        ]);
    }
    // DELETE
    public function deletar($id) {
        return $this->conn->prepare("DELETE FROM {$this->table_name} WHERE id = :id")->execute([':id' => $id]);
    }
}
?>