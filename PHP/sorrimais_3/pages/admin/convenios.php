<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'administrador') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';
$msg = '';

// Inserir convênio
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $conn->query("INSERT INTO convenios (nome) VALUES ('$nome')");
    $msg = "Convênio cadastrado com sucesso!";
}

// Buscar convênios
$convenios = $conn->query("SELECT * FROM convenios ORDER BY nome ASC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Gerenciar Convênios</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Gerenciar Convênios</h3>

  <?php if ($msg): ?>
    <div class="alert alert-success"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm mb-4" style="max-width:500px;">
    <div class="mb-3"><label class="form-label">Nome do Convênio</label><input type="text" name="nome" class="form-control" required></div>
    <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
  </form>

  <h5>Convênios Cadastrados</h5>
  <ul class="list-group mb-3">
    <?php while($c = $convenios->fetch_assoc()): ?>
      <li class="list-group-item"><?= $c['nome'] ?></li>
    <?php endwhile; ?>
  </ul>

  <a href="dashboard_admin.php" class="btn btn-outline-secondary">Voltar</a>
</div>
</body>
</html>
