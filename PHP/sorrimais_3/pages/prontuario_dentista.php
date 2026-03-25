<?php
include('includes/protect.php');
include('includes/conexao.php');

if ($_SESSION['tipo'] != 'dentista') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_paciente = $_POST['id_paciente'];
    $descricao = $_POST['descricao'];
    $id_dentista = $_SESSION['id'];

    $sql = "INSERT INTO prontuarios (id_paciente, id_dentista, descricao)
            VALUES ('$id_paciente', '$id_dentista', '$descricao')";
    $conn->query($sql);
}

$pacientes = $conn->query("SELECT id, nome FROM usuarios WHERE tipo='paciente'");
$prontuarios = $conn->query("SELECT p.id, u.nome, p.descricao, p.data_registro
                             FROM prontuarios p
                             JOIN usuarios u ON p.id_paciente=u.id
                             ORDER BY p.data_registro DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Prontuário - Dentista</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Registrar Atendimento</h3>
  <form method="POST" class="card p-3 shadow-sm mb-5">
    <div class="mb-3">
      <label class="form-label">Paciente</label>
      <select name="id_paciente" class="form-select" required>
        <option value="">Selecione...</option>
        <?php while($p = $pacientes->fetch_assoc()): ?>
          <option value="<?= $p['id'] ?>"><?= $p['nome'] ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Descrição do Atendimento</label>
      <textarea name="descricao" class="form-control" rows="4" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Salvar</button>
  </form>

  <h4 class="text-secondary">Histórico de Prontuários</h4>
  <table class="table table-striped mt-3">
    <thead class="table-primary">
      <tr>
        <th>Paciente</th>
        <th>Descrição</th>
        <th>Data</th>
      </tr>
    </thead>
    <tbody>
      <?php while($p = $prontuarios->fetch_assoc()): ?>
        <tr>
          <td><?= $p['nome'] ?></td>
          <td><?= $p['descricao'] ?></td>
          <td><?= date('d/m/Y H:i', strtotime($p['data_registro'])) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
