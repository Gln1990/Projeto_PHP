<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'administrador') {
    header("Location: ../login.php");
    exit();
}
include '../../includes/conexao.php';

$funcionarios = $conn->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'];
$convenios = $conn->query("SELECT COUNT(*) AS total FROM convenios")->fetch_assoc()['total'];

$hoje = date('Y-m-d');
$semana_inicio = date('Y-m-d', strtotime('monday this week'));
$mes_inicio = date('Y-m-01');

$consultas_semana = $conn->query("SELECT COUNT(*) AS total FROM consultas WHERE data_consulta BETWEEN '$semana_inicio' AND '$hoje'")->fetch_assoc()['total'];
$consultas_mes = $conn->query("SELECT COUNT(*) AS total FROM consultas WHERE data_consulta BETWEEN '$mes_inicio' AND '$hoje'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Administrador</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <nav class="col-md-2 bg-primary text-white vh-100 p-3">
      <h4>SorriMais</h4>
      <ul class="nav flex-column mt-4">
        <li class="nav-item"><a href="dashboard.php" class="nav-link text-white">Resumo</a></li>
        <li class="nav-item"><a href="cadastrar_funcionario.php" class="nav-link text-white">Cadastrar Funcionário</a></li>
        <li class="nav-item"><a href="graficos.php" class="nav-link text-white">Gráficos</a></li>
        <li class="nav-item"><a href="convenios.php" class="nav-link text-white">Convênios</a></li>
        <li class="nav-item"><a href="relatorios.php" class="nav-link text-white">Relatórios</a></li>
        <li class="nav-item"><a href="../logout.php" class="nav-link text-white">Sair</a></li>
      </ul>
    </nav>

    <main class="col-md-10 p-4">
      <h2 class="text-primary mb-4">Bem-vindo(a), <?= $_SESSION['nome'] ?>!</h2>
      <div class="row g-4">
        <div class="col-md-3">
          <div class="card shadow-sm p-3">
            <h5>Funcionários</h5>
            <p class="fs-3 fw-bold"><?= $funcionarios ?></p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card shadow-sm p-3">
            <h5>Convênios</h5>
            <p class="fs-3 fw-bold"><?= $convenios ?></p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card shadow-sm p-3">
            <h5>Consultas Semanais</h5>
            <p class="fs-3 fw-bold"><?= $consultas_semana ?></p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card shadow-sm p-3">
            <h5>Consultas Mensais</h5>
            <p class="fs-3 fw-bold"><?= $consultas_mes ?></p>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>
</body>
</html>
