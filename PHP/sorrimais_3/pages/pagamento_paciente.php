<?php
include('includes/protect.php');
include('includes/conexao.php');

if ($_SESSION['tipo'] != 'paciente') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_paciente = $_SESSION['id'];
    $valor = $_POST['valor'];
    $forma = $_POST['forma'];

    $sql = "INSERT INTO pagamentos (id_paciente, valor, forma_pagamento, status)
            VALUES ('$id_paciente', '$valor', '$forma', 'Pago')";
    $conn->query($sql);
    $msg = "Pagamento realizado com sucesso!";
}

$pagamentos = $conn->query("SELECT * FROM pagamentos WHERE id_paciente='{$_SESSION['id']}' ORDER BY data_pagamento DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Pagamentos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h3 class="text-primary mb-4">Simular Pagamento</h3>

  <?php if (isset($msg)): ?>
    <div class="alert alert-success"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm mb-4 mx-auto" style="max-width: 400px;">
    <div class="mb-3">
      <label class="form-label">Valor (R$)</label>
      <input type="number" step="0.01" name="valor" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Forma de Pagamento</label>
      <select name="forma" class="form-select" required>
        <option value="Cartão">Cartão</option>
        <option value="Pix">Pix</option>
        <option value="Boleto">Boleto</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary w-100">Pagar</button>
  </form>

  <h4 class="text-secondary">Histórico de Pagamentos</h4>
  <table class="table table-bordered mt-3">
    <thead class="table-primary">
      <tr>
        <th>Valor</th>
        <th>Forma</th>
        <th>Status</th>
        <th>Data</th>
      </tr>
    </thead>
    <tbody>
      <?php while($p = $pagamentos->fetch_assoc()): ?>
        <tr>
          <td>R$ <?= number_format($p['valor'], 2, ',', '.') ?></td>
          <td><?= $p['forma_pagamento'] ?></td>
          <td><?= $p['status'] ?></td>
          <td><?= date('d/m/Y H:i', strtotime($p['data_pagamento'])) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
