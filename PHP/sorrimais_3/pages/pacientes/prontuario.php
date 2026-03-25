<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'paciente') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';
$id_paciente = $_SESSION['id'];

$prontuarios = $conn->query("SELECT p.descricao, p.data_registro, u.nome AS dentista
                             FROM prontuarios p
                             JOIN dentistas d ON p.id_dentista = d.id
                             JOIN usuarios u ON d.id_usuario = u.id
                             WHERE p.id_paciente=$id_paciente
                             ORDER BY p.data_registro DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Prontuário</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Meu Prontuário</h3>

  <table class="table table-bordered">
    <thead class="table-primary">
      <tr>
        <th>Dentista</th>
        <th>Data</th>
        <th>Descrição</th>
      </tr>
    </thead>
    <tbody>
      <?php while($p = $prontuarios->fetch_assoc()): ?>
        <tr>
          <td><?= $p['dentista'] ?></td>
          <td><?= date('d/m/Y H:i', strtotime($p['data_registro'])) ?></td>
          <td><?= $p['descricao'] ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <a href="dashboard_paciente.php" class="btn btn-outline-secondary mt-3">Voltar</a>
</div>
</body>
</html>
