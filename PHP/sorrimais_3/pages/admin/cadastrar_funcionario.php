<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'administrador') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $tipo = $_POST['tipo'];

    // Inserir na tabela usuarios
    $conn->query("INSERT INTO usuarios (nome, email, senha, tipo) VALUES ('$nome', '$email', MD5('$senha'), '$tipo')");

    // Se for dentista ou paciente, criar registro em suas tabelas
    $id_usuario = $conn->insert_id;
    if ($tipo == 'dentista') {
        $conn->query("INSERT INTO dentistas (id_usuario) VALUES ($id_usuario)");
    } elseif ($tipo == 'paciente') {
        $conn->query("INSERT INTO pacientes (id_usuario) VALUES ($id_usuario)");
    }

    $msg = "Funcionário cadastrado com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Funcionário</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Cadastrar Novo Funcionário</h3>

  <?php if ($msg): ?>
    <div class="alert alert-success"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm" style="max-width:500px;">
    <div class="mb-3"><label class="form-label">Nome</label><input type="text" name="nome" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">E-mail</label><input type="email" name="email" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Senha</label><input type="password" name="senha" class="form-control" required></div>
    <div class="mb-3">
      <label class="form-label">Tipo</label>
      <select name="tipo" class="form-select" required>
        <option value="">Selecione</option>
        <option value="dentista">Dentista</option>
        <option value="recepcionista">Recepcionista</option>
        <option value="administrador">Administrador</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
    <a href="dashboard_admin.php" class="btn btn-outline-secondary w-100 mt-2">Voltar</a>
  </form>
</div>
</body>
</html>
