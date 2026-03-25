<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'recepcionista') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';

// Buscar dentistas
$dentistas = $conn->query("SELECT d.id, u.nome FROM dentistas d JOIN usuarios u ON d.id_usuario = u.id");

// Visualizar escalas de todos dentistas
$escalas = $conn->query("
    SELECT e.id, u.nome AS dentista, e.dia_semana, e.horario_inicio, e.horario_fim
    FROM escalas e
    JOIN dentistas d ON e.id_dentista = d.id
    JOIN usuarios u ON d.id_usuario = u.id
    ORDER BY u.nome, FIELD(e.dia_semana,'segunda','terca','quarta','quinta','sexta','sabado')
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Escalas dos Dentistas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Escalas dos Dentistas</h3>

  <table class="table table-bordered">
    <thead class="table-primary">
      <tr>
        <th>Dentista</th>
        <th>Dia</th>
        <th>Início</th>
        <th>Fim</th>
      </tr>
    </thead>
    <tbody>
      <?php while($e = $escalas->fetch_assoc()): ?>
        <tr>
          <td><?= $e['dentista'] ?></td>
          <td><?= ucfirst($e['dia_semana']) ?></td>
          <td><?= date('H:i', strtotime($e['horario_inicio'])) ?></td>
          <td><?= date('H:i', strtotime($e['horario_fim'])) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <a href="dashboard_recepcionista.php" class="btn btn-outline-secondary mt-3">Voltar</a>
</div>
</body>
</html>
