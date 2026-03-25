<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'administrador') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';

// Dados fictícios para exemplo
$meses = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
$valores = [];

foreach($meses as $mes){
    $result = $conn->query("SELECT SUM(valor) AS total FROM pagamentos WHERE MONTH(data_pagamento)=".array_search($mes,$meses)." + 1");
    $row = $result->fetch_assoc();
    $valores[] = $row['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Gráficos de Rendimentos</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Gráficos de Rendimentos</h3>

  <canvas id="graficoRendimentos" height="100"></canvas>

  <a href="dashboard_admin.php" class="btn btn-outline-secondary mt-3">Voltar</a>
</div>

<script>
const ctx = document.getElementById('graficoRendimentos');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($meses) ?>,
        datasets: [{
            label: 'Rendimentos (R$)',
            data: <?= json_encode($valores) ?>,
            borderColor: 'blue',
            backgroundColor: 'rgba(0,0,255,0.1)',
            tension: 0.3
        }]
    },
    options: {
        responsive: true
    }
});
</script>
</body>
</html>
