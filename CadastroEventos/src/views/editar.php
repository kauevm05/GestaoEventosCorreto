<?php $dados = $dados ?? ['id' => '', 'nome' => '', 'data_evento' => '', 'local_evento' => '', 'preco_ingresso' => '']; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Evento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container w-50 mt-5">

    <h3>Editar Evento</h3>
    <form action="index.php?acao=editar&id=<?= $dados['id'] ?>" method="POST">
        <label>Nome do Evento</label>
        <input type="text" class="form-control mb-3" name="nome" value="<?= htmlspecialchars($dados['nome']) ?>" required>

        <label>Data do Evento</label>
        <input type="date" class="form-control mb-3" name="data_evento" value="<?= $dados['data_evento'] ?>" required>

        <label>Local / Endereço</label>
        <input type="text" class="form-control mb-3" name="local_evento" value="<?= htmlspecialchars($dados['local_evento']) ?>" required>

        <label>Preço do Ingresso (R$)</label>
        <input type="number" step="0.01" class="form-control mb-4" name="preco_ingresso" value="<?= $dados['preco_ingresso'] ?>" required>

        <a href="index.php?acao=listar" class="btn btn-secondary">Voltar</a>
        <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>

</body>
</html>