<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'paciente') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';
$id_paciente = $_SESSION['id'];

$msg = '';

if (isset($_GET['id'])) {
    $id_consulta = $_GET['id'];
    $conn->query("UPDATE consultas SET status='cancelada' WHERE id=$id_consulta AND id_paciente=$id_paciente");
    $msg = "Consulta cancelada com sucesso!";
}

$consultas = $conn->query("SELECT c.id, c.data_consulta, u.nome AS dentista, c.status 
                            FROM consultas c 
                            JOIN dentistas d ON c.id_dentista = d.id
                            JOIN usuarios u ON d.id_usuario = u.id
                            WHERE c.id_paciente=$id_paciente AND c.status='agendada'");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cancelar Consulta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Cancelar Consulta</h3>

  <?php if ($msg): ?>
    <div class="alert alert-info"><?= $msg ?></div>
  <?php endif; ?>

  <table class="table table-bordered">
    <thead class="table-primary">
      <tr>
        <th>Dentista</th>
        <th>Data e Hora</th>
        <th>Status</th>
        <th>Ação</th>
      </tr>
    </thead>
    <tbody>
      <?php while($c = $consultas->fetch_assoc()): ?>
        <tr>
          <td><?= $c['dentista'] ?></td>
          <td><?= date('d/m/Y H:i', strtotime($c['data_consulta'])) ?></td>
          <td><?= $c['status'] ?></td>
          <td><a href="?id=<?= $c['id'] ?>" class="btn btn-danger btn-sm">Cancelar</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <a href="dashboard_paciente.php" class="btn btn-outline-secondary mt-3">Voltar</a>
</div>
</body>
</html>
