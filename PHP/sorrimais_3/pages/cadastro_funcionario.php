<?php
include('includes/protect.php');
include('includes/conexao.php');

if ($_SESSION['tipo'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $tipo = $_POST['tipo'];

    $sql = "INSERT INTO usuarios (nome, email, senha, tipo)
            VALUES ('$nome', '$email', '$senha', '$tipo')";

    if ($conn->query($sql) === TRUE) {
        $msg = "Funcionário cadastrado com sucesso!";
    } else {
        $msg = "Erro: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Funcionário</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h3 class="text-primary mb-4 text-center">Cadastrar Funcionário</h3>

  <?php if (isset($msg)): ?>
    <div class="alert alert-info"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm mx-auto" style="max-width: 450px;">
    <div class="mb-3">
      <label class="form-label">Nome</label>
      <input type="text" name="nome" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">E-mail</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Senha</label>
      <input type="password" name="senha" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Tipo de Funcionário</label>
      <select name="tipo" class="form-select" required>
        <option value="dentista">Dentista</option>
        <option value="recepcionista">Recepcionista</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
    <a href="dashboard_admin.php" class="btn btn-outline-secondary w-100 mt-2">Voltar</a>
  </form>
</div>
</body>
</html>
