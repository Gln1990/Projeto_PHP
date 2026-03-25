<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'dentista') {
    header("Location: ../login.php");
    exit();
}
include '../../includes/conexao.php';

$id_usuario = $_SESSION['id'];
$dentista = $conn->query("SELECT id FROM dentistas WHERE id_usuario=$id_usuario")->fetch_assoc();
$id_dentista = $dentista['id'];

$consultas = $conn->query("SELECT COUNT(*) AS total FROM consultas WHERE id_dentista=$id_dentista AND status='agendada'")->fetch_assoc()['total'];
$prontuarios = $conn->query("SELECT COUNT(*) AS total FROM prontuarios WHERE id_dentista=$id_dentista")->fetch_assoc()['total'];
$materiais = $conn->query("SELECT COUNT(*) AS total FROM materiais_solicitados")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Dentista</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <nav class="col-md-2 bg-primary text-white vh-100 p-3">
      <h4>SorriMais</h4>
      <ul class="nav flex-column mt-4">
        <li class="nav-item"><a href="dashboard.php" class="nav-link text-white">Resumo</a></li>
        <li class="nav-item"><a href="agenda.php" class="nav-link text-white">Minha Agenda</a></li>
        <li class="nav-item"><a href="prontuarios.php" class="nav-link text-white">Prontuários</a></li>
        <li class="nav-item"><a href="solicitar_materiais.php" class="nav-link text-white">Solicitar Materiais</a></li>
        <li class="nav-item"><a href="logout.php" class="nav-link text-white">Sair</a></li>
      </ul>
    </nav>

    <main class="col-md-10 p-4">
      <h2 class="text-primary mb-4">Bem-vindo(a), Dr. <?= $_SESSION['nome'] ?>!</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <h5>Consultas Futuras</h5>
            <p class="fs-3 fw-bold"><?= $consultas ?></p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <h5>Prontuários Ativos</h5>
            <p class="fs-3 fw-bold"><?= $prontuarios ?></p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <h5>Materiais Solicitados</h5>
            <p class="fs-3 fw-bold"><?= $materiais ?></p>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>
</body>
</html>
