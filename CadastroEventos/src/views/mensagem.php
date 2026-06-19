<?php
$mensagens = [
    'cadastrado' => 'Evento cadastrado com sucesso!',
    'editado'    => 'Evento atualizado com sucesso!',
    'excluido'   => 'Evento removido com sucesso!'
];

$sucesso = $_GET['sucesso'] ?? null;
$tipo = $sucesso ? 'success' : (isset($_GET['erro']) ? 'danger' : null);
$texto = $sucesso ? ($mensagens[$sucesso] ?? '') : 'Ocorreu um erro ao processar a operação.';

if ($tipo): ?>
    <div class="alert alert-<?= $tipo ?> alert-dismissible fade show" role="alert">
        <?= $texto ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>