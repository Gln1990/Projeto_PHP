<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'recepcionista') {
    header("Location: ../login.php");
    exit();
}
include '../../includes/conexao.php';

// Total de agendamentos futuros
$agendamentos = $conn->query("SELECT COUNT(*) AS total FROM consultas WHERE status='agendada'")->fetch_assoc()['total'];

// Total de pacientes
$pacientes = $conn->query("SELECT COUNT(*) AS total FROM pacientes")->fetch_assoc()['total'];

// Total de dentistas
$dentistas = $conn->query("SELECT COUNT(*) AS total FROM dentistas")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Recepcionista</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <nav class="col-md-2 bg-primary text-white vh-100 p-3">
      <h4>SorriMais</h4>
      <ul class="nav flex-column mt-4">
        <li class="nav-item"><a href="dashboard.php" class="nav-link text-white">Resumo</a></li>
        <li class="nav-item"><a href="agendamentos.php" class="nav-link text-white">Gerenciar Agendamentos</a></li>
        <li class="nav-item"><a href="cadastrar_paciente.php" class="nav-link text-white">Cadastrar Paciente</a></li>
        <li class="nav-item"><a href="escalas.php" class="nav-link text-white">Escalas Dentistas</a></li>
        <li class="nav-item"><a href="logout.php" class="nav-link text-white">Sair</a></li>
      </ul>
    </nav>

    <main class="col-md-10 p-4">
      <h2 class="text-primary mb-4">Bem-vindo(a), <?= $_SESSION['nome'] ?>!</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <h5>Agendamentos Futuros</h5>
            <p class="fs-3 fw-bold"><?= $agendamentos ?></p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <h5>Pacientes Cadastrados</h5>
            <p class="fs-3 fw-bold"><?= $pacientes ?></p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <h5>Dentistas</h5>
            <p class="fs-3 fw-bold"><?= $dentistas ?></p>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>
</body>
</html>
