<?php
include('includes/protect.php');
include('includes/conexao.php');

if ($_SESSION['tipo'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];

    $sql = "INSERT INTO convenios (nome, descricao) VALUES ('$nome', '$descricao')";
    $conn->query($sql);
    $msg = "Convênio cadastrado com sucesso!";
}

$convenios = $conn->query("SELECT * FROM convenios ORDER BY criado_em DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Convênios - SorriMais</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h3 class="text-primary mb-4 text-center">Cadastrar Convênio</h3>

  <?php if (isset($msg)): ?>
    <div class="alert alert-success"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm mx-auto" style="max-width: 500px;">
    <div class="mb-3">
      <label class="form-label">Nome do Convênio</label>
      <input type="text" name="nome" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Descrição</label>
      <textarea name="descricao" class="form-control" rows="3"></textarea>
    </div>
    <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
  </form>

  <h4 class="text-secondary mt-5">Convênios Cadastrados</h4>
  <table class="table table-bordered mt-3">
    <thead class="table-primary">
      <tr>
        <th>Nome</th>
        <th>Descrição</th>
        <th>Data</th>
      </tr>
    </thead>
    <tbody>
      <?php while($c = $convenios->fetch_assoc()): ?>
        <tr>
          <td><?= $c['nome'] ?></td>
          <td><?= $c['descricao'] ?></td>
          <td><?= date('d/m/Y', strtotime($c['criado_em'])) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <a href="dashboard_admin.php" class="btn btn-outline-secondary mt-3">Voltar</a>
</div>
</body>
</html>
