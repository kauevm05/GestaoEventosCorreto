<?php $eventos = $eventos ?? []; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <div class="d-flex justify-content-between mb-4">
        <h2>Gestão de Eventos</h2>
        <a href="index.php?acao=cadastrar" class="btn btn-primary">Novo Evento</a>
    </div>

    <?php include "src/views/mensagem.php"; ?>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th><th>Nome</th><th>Data</th><th>Local</th><th>Ingresso</th><th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($eventos as $ev): ?>
            <tr>
                <td><?= $ev['id'] ?></td>
                <td><?= htmlspecialchars($ev['nome']) ?></td>
                <td><?= date('d/m/Y', strtotime($ev['data_evento'])) ?></td>
                <td><?= htmlspecialchars($ev['local_evento']) ?></td>
                <td>R$ <?= number_format($ev['preco_ingresso'], 2, ',', '.') ?></td>
                <td>
                    <a href="index.php?acao=editar&id=<?= $ev['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="index.php?acao=excluir&id=<?= $ev['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
                </td>
            </tr>
        <?php endforeach; if (empty($eventos)): ?>
            <tr><td colspan="6">Nenhum evento cadastrado.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

</body>
</html>