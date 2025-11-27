<?php if(isset($_SESSION['usuario_id'])): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-check-square"></i> Tarefas</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="tarefas.php">Gerenciar Tudo</a></li>
      </ul>
      <span class="navbar-text text-white me-3">
        <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['nome_usuario'] ?? ''); ?>
      </span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
    </div>
  </div>
</nav>
<?php endif; ?>