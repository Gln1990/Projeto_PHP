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

// Buscar prontuários dos pacientes atendidos
$prontuarios = $conn->query("
    SELECT p.id, u.nome AS paciente, pr.descricao, pr.data_registro
    FROM prontuarios pr
    JOIN pacientes p ON pr.id_paciente = p.id
    JOIN usuarios u ON p.id_usuario = u.id
    WHERE pr.id_dentista=$id_dentista
    ORDER BY pr.data_registro DESC
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Prontuários dos Pacientes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Prontuários dos Pacientes</h3>

  <table class="table table-bordered">
    <thead class="table-primary">
      <tr>
        <th>Paciente</th>
        <th>Data</th>
        <th>Descrição</th>
      </tr>
    </thead>
    <tbody>
      <?php while($pr = $prontuarios->fetch_assoc()): ?>
        <tr>
          <td><?= $pr['paciente'] ?></td>
          <td><?= date('d/m/Y H:i', strtotime($pr['data_registro'])) ?></td>
          <td><?= $pr['descricao'] ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <a href="dashboard_dentista.php" class="btn btn-outline-secondary mt-3">Voltar</a>
</div>
</body>
</html>
