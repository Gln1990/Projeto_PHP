<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'recepcionista') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];
    $data_nascimento = $_POST['data_nascimento'];

    // Inserir na tabela usuarios
    $conn->query("INSERT INTO usuarios (nome, email, senha, tipo) VALUES ('$nome', '$email', MD5('$senha'), 'paciente')");
    $id_usuario = $conn->insert_id;

    // Inserir na tabela pacientes
    $sql = "INSERT INTO pacientes (id_usuario, telefone, endereco, data_nascimento) 
        VALUES ($id_usuario, '$telefone', '$endereco', '$data_nascimento')";

    $msg = "Paciente cadastrado com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Paciente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Cadastrar Novo Paciente</h3>

  <?php if ($msg): ?>
    <div class="alert alert-success"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm" style="max-width: 500px;">
    <div class="mb-3"><label class="form-label">Nome</label><input type="text" name="nome" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">E-mail</label><input type="email" name="email" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Senha</label><input type="password" name="senha" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">CPF</label><input type="text" name="cpf" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Telefone</label><input type="text" name="telefone" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Endereço</label><input type="text" name="endereco" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Data de Nascimento</label><input type="date" name="data_nascimento" class="form-control" required></div>
    <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
    <a href="/dashboard_recepcionista.php" class="btn btn-outline-secondary w-100 mt-2">Voltar</a>
  </form>
</div>
</body>
</html>
