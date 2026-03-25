<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'administrador') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';

// Relatórios semanais e mensais
$hoje = date('Y-m-d');
$semana_inicio = date('Y-m-d', strtotime('monday this week'));
$mes_inicio = date('Y-m-01');

// Consultas semanais
$semanais = $conn->query("SELECT COUNT(*) AS total FROM consultas WHERE data_consulta BETWEEN '$semana_inicio' AND '$hoje'");

// Consultas mensais
$mensais = $conn->query("SELECT COUNT(*) AS total FROM consultas WHERE data_consulta BETWEEN '$mes_inicio' AND '$hoje'");

$s_semana = $semanais->fetch_assoc()['total'];
$s_mes = $mensais->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Relatórios</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Relatórios</h3>

  <div class="row">
    <div class="col-md-6">
      <div class="card shadow-sm p-3 mb-3">
        <h5>Consultas Semanais</h5>
        <p class="fs-4"><?= $s_semana ?></p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm p-3 mb-3">
        <h5>Consultas Mensais</h5>
        <p class="fs-4"><?= $s_mes ?></p>
      </div>
    </div>
  </div>

  <a href="../../../dashboard.php" class="btn btn-outline-secondary mt-3">Voltar</a>
</div>
</body>
</html>
