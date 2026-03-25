<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'dentista') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';
$usuario_id = $_SESSION['id'];

// Buscar ID do dentista
$dentista = $conn->query("SELECT id FROM dentistas WHERE id_usuario=$usuario_id")->fetch_assoc();
$id_dentista = $dentista['id'];

// Buscar agendamentos futuros
$consultas = $conn->query("
    SELECT c.id, c.data_consulta, c.status, u.nome AS paciente
    FROM consultas c
    JOIN pacientes p ON c.id_paciente = p.id
    JOIN usuarios u ON p.id_usuario = u.id
    WHERE c.id_dentista=$id_dentista AND c.status='agendada'
    ORDER BY c.data_consulta ASC
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Minha Agenda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Minha Agenda</h3>

  <table class="table table-bordered">
    <thead class="table-primary">
      <tr>
        <th>Paciente</th>
        <th>Data e Hora</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php while($c = $consultas->fetch_assoc()): ?>
        <tr>
          <td><?= $c['paciente'] ?></td>
          <td><?= date('d/m/Y H:i', strtotime($c['data_consulta'])) ?></td>
          <td><?= ucfirst($c['status']) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <a href="dashboard_dentista.php" class="btn btn-outline-secondary mt-3">Voltar</a>
</div>
</body>
</html>
