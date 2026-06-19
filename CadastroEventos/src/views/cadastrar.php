<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Evento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container w-50 mt-5">

    <h3>Novo Evento</h3>
    <form action="index.php?acao=cadastrar" method="POST">
        <label>Nome do Evento</label>
        <input type="text" class="form-control mb-3" name="nome" required>

        <label>Data do Evento</label>
        <input type="date" class="form-control mb-3" name="data_evento" required>

        <label>Local / Endereço</label>
        <input type="text" class="form-control mb-3" name="local_evento" required>

        <label>Preço do Ingresso (R$)</label>
        <input type="number"  class="form-control mb-4" name="preco_ingresso" step="0.01" required>

        <a href="index.php?acao=listar" class="btn btn-secondary">Voltar</a>
        <button type="submit" class="btn btn-success">Salvar Evento</button>
    </form>

</body>
</html>