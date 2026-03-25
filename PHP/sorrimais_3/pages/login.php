<?php
session_start();
include __DIR__ . '/../includes/conexao.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = md5($_POST['senha']);

    $query = $conn->query("SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'");
    
    if ($query->num_rows > 0) {
        $usuario = $query->fetch_assoc();
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['tipo'] = $usuario['tipo'];

        // Redirecionar para dashboard correto
        switch($usuario['tipo']) {
            case 'paciente':
                header("Location: pacientes/dashboard.php");
                exit();
            case 'recepcionista':
                header("Location: recepcionista/dashboard.php");
                exit();
            case 'dentista':
                header("Location: dentista/dashboard.php");
                exit();
            case 'administrador':
                header("Location: admin/dashboard.php");
                exit();
        }
    } else {
        $msg = "E-mail ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Login SorriMais</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow-sm p-4">
        <h3 class="text-center text-primary mb-4">Login</h3>

        <?php if($msg): ?>
          <div class="alert alert-danger"><?= $msg ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Senha</label>
            <input type="password" name="senha" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Entrar</button>
          <a href="../index.php" class="btn btn-outline-secondary w-100 mt-2">Voltar</a>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
