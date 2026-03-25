<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clínica SorriMais</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- MENU -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">SorriMais</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#planos">Planos</a></li>
        <li class="nav-item"><a class="nav-link" href="#sobre">Nossa História</a></li>
        <li class="nav-item"><a class="nav-link" href="#contato">Contato</a></li>
        <li class="nav-item"><a class="nav-link btn btn-light text-primary ms-2" href="pages/login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO / BACKGROUND -->
<header class="hero d-flex align-items-center justify-content-center text-center text-white">
  <div class="container">
    <h1 class="display-4 fw-bold">Sorria com Confiança!</h1>
    <p class="lead">Clínica Odontológica SorriMais - cuidado completo para seu sorriso</p>
    <a href="#planos" class="btn btn-light btn-lg text-primary mt-3">Conheça nossos Planos</a>
  </div>
</header>

<!-- PLANOS -->
<section id="planos" class="py-5">
  <div class="container">
    <h2 class="text-center text-primary mb-4">Nossos Planos</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">Plano Básico</h5>
            <p class="card-text">Consulta de avaliação, limpeza e prevenção básica.</p>
            <p class="fs-4 fw-bold">R$100/mês</p>
            <a href="#contato" class="btn btn-primary">Assinar</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">Plano Intermediário</h5>
            <p class="card-text">Inclui tratamentos preventivos e pequenas restaurações.</p>
            <p class="fs-4 fw-bold">R$200/mês</p>
            <a href="#contato" class="btn btn-primary">Assinar</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">Plano Premium</h5>
            <p class="card-text">Todos os procedimentos, incluindo ortodontia e clareamento.</p>
            <p class="fs-4 fw-bold">R$350/mês</p>
            <a href="#contato" class="btn btn-primary">Assinar</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SOBRE NÓS -->
<section id="sobre" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center text-primary mb-4">Nossa História</h2>
    <p class="text-center">Fundada em 2002 no bairro Itaim Paulista, a Clínica SorriMais se dedica a oferecer atendimento odontológico de qualidade, com profissionais altamente capacitados e tecnologia moderna, garantindo conforto e satisfação aos nossos pacientes.</p>
  </div>
</section>

<!-- GOOGLE MAPS -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center text-primary mb-4">Localização</h2>
    <div class="ratio ratio-16x9">
      <iframe src="https://www.google.com/maps?q=Rua+das+Flores,+Itaim+Paulista,+São+Paulo&output=embed" style="border:0;" allowfullscreen></iframe>
    </div>
  </div>
</section>

<!-- CONTATO -->
<section id="contato" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center text-primary mb-4">Contato</h2>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <form class="card p-4 shadow-sm">
          <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Mensagem</label>
            <textarea class="form-control" rows="4" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100">Enviar</button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- RODAPÉ -->
<footer class="bg-primary text-white py-3 text-center">
  &copy; 2025 SorriMais. Todos os direitos reservados.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
