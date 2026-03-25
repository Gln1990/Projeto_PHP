<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'paciente') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';

// Buscar dentistas disponíveis
$dentistas = $conn->query("SELECT d.id, u.nome FROM dentistas d JOIN usuarios u ON d.id_usuario = u.id");

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_paciente = $_SESSION['id'];
    $id_dentista = $_POST['dentista'];
    $data_consulta = $_POST['data_consulta'];

    $sql = "INSERT INTO consultas (id_paciente, id_dentista, data_consulta) 
            VALUES ($id_paciente, $id_dentista, '$data_consulta')";

    if ($conn->query($sql)) {
        $msg = "Consulta agendada com sucesso!";
    } else {
        $msg = "Erro ao agendar consulta: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Agendar Consulta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Agendar Consulta</h3>

  <?php if ($msg): ?>
    <div class="alert alert-info"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm" style="max-width:500px;">
    <div class="mb-3">
      <label class="form-label">Escolha o Dentista</label>
      <select name="dentista" class="form-select" required>
        <option value="">Selecione</option>
        <?php while($d = $dentistas->fetch_assoc()): ?>
          <option value="<?= $d['id'] ?>"><?= $d['nome'] ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Data e Hora</label>
      <input type="datetime-local" name="data_consulta" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Agendar</button>
    <a href="dashboard_paciente.php" class="btn btn-outline-secondary w-100 mt-2">Voltar</a>
  </form>
</div>
</body>
</html>
