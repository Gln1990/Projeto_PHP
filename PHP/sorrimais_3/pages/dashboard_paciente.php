<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'paciente') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel do Paciente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-dark bg-primary p-3">
    <div class="container">
      <span class="navbar-brand">Painel do Paciente - <?= $_SESSION['nome'] ?></span>
      <a href="logout.php" class="btn btn-light btn-sm">Sair</a>
    </div>
  </nav>

  <div class="container mt-4">
    <h4 class="text-primary">Bem-vindo, <?= $_SESSION['nome'] ?>!</h4>
    <p>O que deseja fazer hoje?</p>

    <div class="row mt-4">
      <div class="col-md-3"><a href="#" class="btn btn-outline-primary w-100">Agendar Consulta</a></div>
      <div class="col-md-3"><a href="#" class="btn btn-outline-primary w-100">Cancelar Consulta</a></div>
      <div class="col-md-3"><a href="#" class="btn btn-outline-primary w-100">Ver Prontuário</a></div>
      <div class="col-md-3"><a href="#" class="btn btn-outline-primary w-100">Pagamentos</a></div>
    </div>
  </div>
</body>
</html>
