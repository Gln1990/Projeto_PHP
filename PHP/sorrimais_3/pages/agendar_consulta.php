<?php
include('includes/protect.php');
include('includes/conexao.php');

if ($_SESSION['tipo'] != 'paciente') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_paciente = $_SESSION['id'];
    $data = $_POST['data'];
    $hora = $_POST['hora'];

    $sql = "INSERT INTO consultas (id_paciente, data_consulta, hora)
            VALUES ('$id_paciente', '$data', '$hora')";

    if ($conn->query($sql) === TRUE) {
        $msg = "Consulta agendada com sucesso!";
    } else {
        $msg = "Erro ao agendar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Agendar Consulta - SorriMais</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h3 class="text-center text-primary mb-4">Agendar Consulta</h3>

  <?php if (isset($msg)): ?>
    <div class="alert alert-info"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm mx-auto" style="max-width: 400px;">
    <div class="mb-3">
      <label class="form-label">Data da Consulta</label>
      <input type="date" name="data" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Hora da Consulta</label>
      <input type="time" name="hora" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Agendar</button>
    <a href="dashboard_paciente.php" class="btn btn-outline-secondary w-100 mt-2">Voltar</a>
  </form>
</div>

</body>
</html>
