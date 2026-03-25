<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'paciente') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';
$id_usuario = $_SESSION['id'];

// Buscar paciente
$sql_paciente = "SELECT id FROM pacientes WHERE id_usuario = $id_usuario";
$result_paciente = $conn->query($sql_paciente);
$paciente = $result_paciente->fetch_assoc();

if ($paciente && isset($paciente['id'])) {
    $id_paciente = $paciente['id'];

    // Contar consultas agendadas
    $sql_consultas = "SELECT COUNT(*) AS total FROM consultas WHERE id_paciente = $id_paciente AND status = 'agendada'";
    $consultas = $conn->query($sql_consultas);
    $total_consultas = $consultas->fetch_assoc()['total'];

    // Contar pagamentos pendentes
    $sql_pagamentos = "SELECT COUNT(*) AS total FROM pagamentos WHERE id_paciente = $id_paciente AND status = 'pendente'";
    $pagamentos = $conn->query($sql_pagamentos);
    $total_pagamentos = $pagamentos->fetch_assoc()['total'];

} else {
    die("Erro: paciente não encontrado para este usuário.");
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Paciente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <!-- MENU LATERAL -->
    <nav class="col-md-2 bg-primary text-white vh-100 p-3">
      <h4>SorriMais</h4>
      <ul class="nav flex-column mt-4">
        <li class="nav-item"><a href="dashboard.php" class="nav-link text-white">Resumo</a></li>
        <li class="nav-item"><a href="agendar_consulta.php" class="nav-link text-white">Agendar Consulta</a></li>
        <li class="nav-item"><a href="cancelar_consulta.php" class="nav-link text-white">Cancelar Consulta</a></li>
        <li class="nav-item"><a href="prontuario.php" class="nav-link text-white">Prontuário</a></li>
        <li class="nav-item"><a href="pagamentos.php" class="nav-link text-white">Pagamentos</a></li>
        <li class="nav-item"><a href="../logout.php" class="nav-link text-white">Sair</a></li>
      </ul>
    </nav>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="col-md-10 p-4">
      <h2 class="text-primary mb-4">Bem-vindo(a), <?= $_SESSION['nome'] ?>!</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <h5>Consultas Agendadas</h5>
            <p class="fs-3 fw-bold"><?= $total_consultas ?></p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <h5>Pagamentos Pendentes</h5>
            <p class="fs-3 fw-bold"><?= $total_pagamentos ?></p>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>
</body>
</html>
