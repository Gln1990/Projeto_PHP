<?php
session_start();
// verifica tipo
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'recepcionista') {
    header("Location: ../login.php");
    exit();
}

// use caminho seguro para a conexão (ajuste se necessário)
include __DIR__ . '/../../includes/conexao.php';

// cancelar consulta (opcional)
$msg = '';
if (isset($_GET['cancel'])) {
    $id = (int) $_GET['cancel'];
    $conn->query("UPDATE consultas SET status='cancelada' WHERE id=$id");
    if ($conn->affected_rows > 0) {
        $msg = "Consulta cancelada com sucesso!";
    } else {
        $msg = "Não foi possível cancelar (verifique o id).";
    }
}

// detectar se existe coluna 'horario' na tabela consultas
$hasHorario = $conn->query("SHOW COLUMNS FROM consultas LIKE 'horario'")->num_rows > 0;

// montar a query corretamente: pegar nomes dos pacientes e dentistas a partir da tabela usuarios
if ($hasHorario) {
    $sql = "
      SELECT c.id, c.data_consulta, c.horario, c.status,
             up.nome AS paciente, ud.nome AS dentista
      FROM consultas c
      JOIN pacientes p ON c.id_paciente = p.id
      JOIN usuarios up ON p.id_usuario = up.id
      JOIN dentistas d ON c.id_dentista = d.id
      JOIN usuarios ud ON d.id_usuario = ud.id
      WHERE c.status = 'agendada'
      ORDER BY c.data_consulta ASC, c.horario ASC
    ";
} else {
    // caso data_consulta já seja DATETIME
    $sql = "
      SELECT c.id, c.data_consulta, c.status,
             up.nome AS paciente, ud.nome AS dentista
      FROM consultas c
      JOIN pacientes p ON c.id_paciente = p.id
      JOIN usuarios up ON p.id_usuario = up.id
      JOIN dentistas d ON c.id_dentista = d.id
      JOIN usuarios ud ON d.id_usuario = ud.id
      WHERE c.status = 'agendada'
      ORDER BY c.data_consulta ASC
    ";
}

$resultado = $conn->query($sql);
if (!$resultado) {
    die("Erro na consulta SQL: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Agendamentos - Recepção</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Gerenciar Agendamentos</h3>

  <?php if ($msg): ?>
    <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <table class="table table-bordered">
    <thead class="table-primary">
      <tr>
        <th>Paciente</th>
        <th>Dentista</th>
        <th>Data e Hora</th>
        <th>Status</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php while($c = $resultado->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($c['paciente']) ?></td>
          <td><?= htmlspecialchars($c['dentista']) ?></td>
          <td>
            <?php
              if ($hasHorario) {
                  // data_consulta (DATE) + horario (TIME)
                  echo date('d/m/Y H:i', strtotime($c['data_consulta'] . ' ' . $c['horario']));
              } else {
                  // data_consulta já é DATETIME
                  echo date('d/m/Y H:i', strtotime($c['data_consulta']));
              }
            ?>
          </td>
          <td><?= htmlspecialchars($c['status']) ?></td>
          <td>
            <a href="?cancel=<?= (int)$c['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Cancelar esta consulta?')">Cancelar</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <a href="dashboard_recepcionista.php" class="btn btn-outline-secondary mt-3">Voltar</a>
</div>
</body>
</html>
