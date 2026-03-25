<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'paciente') {
    header("Location: ../login.php");
    exit();
}

include '../../includes/conexao.php';
$id_paciente = $_SESSION['id'];

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valor = $_POST['valor'];
    $metodo = $_POST['metodo'];

    $conn->query("INSERT INTO pagamentos (id_paciente, valor, metodo_pagamento, status) VALUES ($id_paciente, $valor, '$metodo', 'pago')");
    $msg = "Pagamento realizado com sucesso!";
}

$pagamentos = $conn->query("SELECT * FROM pagamentos WHERE id_paciente=$id_paciente ORDER BY data_pagamento DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Pagamentos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="text-primary mb-4">Meus Pagamentos</h3>

  <?php if ($msg): ?>
    <div class="alert alert-success"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm mb-4" style="max-width: 400px;">
    <div class="mb-3">
      <label class="form-label">Valor (R$)</label>
      <input type="number" name="valor" class="form-control" step="0.01" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Método de Pagamento</label>
      <select name="metodo" class="form-select" required>
        <option value="">Selecione</option>
        <option value="cartao">Cartão</option>
        <option value="pix">PIX</option>
        <option value="boleto">Boleto</option>
        <option value="dinheiro">Dinheiro</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary w-100">Pagar</button>
  </form>

  <h5>Histórico de Pagamentos</h5>
  <table class="table table-bordered">
    <thead class="table-primary">
      <tr>
        <th>Valor (R$)</th>
        <th>Método</th>
        <th>Status</th>
        <th>Data</th>
      </tr>
    </thead>
    <tbody>
      <?php while($p = $pagamentos->fetch_assoc()): ?>
        <tr>
          <td><?= number_format($p['valor'],2,',','.') ?></td>
          <td><?= ucfirst($p['metodo']) ?></td>
          <td><?= ucfirst($p['status']) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($p['data_pagamento'])) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <a href="dashboard_paciente.php" class="btn btn-outline-secondary mt-3">Voltar</a>
</div>
</body>
</html>
