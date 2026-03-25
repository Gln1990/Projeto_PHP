<?php
include('includes/protect.php');
include('includes/conexao.php');

if ($_SESSION['tipo'] != 'recepcionista') {
    header("Location: login.php");
    exit();
}

$resultado = $conn->query("SELECT c.id, u.nome, c.data_consulta, c.hora, c.status
                           FROM consultas c
                           JOIN usuarios u ON u.id = c.id_paciente
                           ORDER BY c.data_consulta ASC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Consultas - Recepcionista</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="text-primary">Consultas Agendadas</h2>

  <table class="table table-striped table-bordered mt-4">
    <thead class="table-primary">
      <tr>
        <th>Paciente</th>
        <th>Data</th>
        <th>Hora</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php while($linha = $resultado->fetch_assoc()): ?>
        <tr>
          <td><?= $linha['nome'] ?></td>
          <td><?= date('d/m/Y', strtotime($linha['data_consulta'])) ?></td>
          <td><?= $linha['hora'] ?></td>
          <td><?= ucfirst($linha['status']) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <a href="dashboard_recepcionista.php" class="btn btn-secondary mt-3">Voltar</a>
</div>
</body>
</html>
