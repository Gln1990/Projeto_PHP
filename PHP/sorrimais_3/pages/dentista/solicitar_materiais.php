<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'dentista') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $material = $_POST['material'];
    $quantidade = $_POST['quantidade'];
    $data = date('Y-m-d H:i:s');

    // Inserir solicitação em tabela (você pode criar tabela "materiais" se quiser registrar)
    $conn->query("INSERT INTO materiais_solicitados (material, quantidade, data_solicitacao) VALUES ('$material', $quantidade, '$data')");
    $msg = "Solicitação enviada com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Solicitar Materiais</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Solicitar Materiais</h3>

  <?php if ($msg): ?>
    <div class="alert alert-success"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm" style="max-width:500px;">
    <div class="mb-3">
      <label class="form-label">Material</label>
      <input type="text" name="material" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Quantidade</label>
      <input type="number" name="quantidade" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Enviar Solicitação</button>
    <a href="dashboard_dentista.php" class="btn btn-outline-secondary w-100 mt-2">Voltar</a>
  </form>
</div>
</body>
</html>
