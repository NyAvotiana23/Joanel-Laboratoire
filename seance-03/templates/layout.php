<?php $chemin = chemin_courant(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
</head>
<body class="container my-4">
  <header>
    <h1><?= e(NOM_APPLICATION) ?></h1>
    <nav class="navbar navbar-expand-sm">
      <a class="navbar-brand <?= $chemin === '/' ? 'active fw-bold' : '' ?>" href="<?= e(url('/')) ?>">Accueil</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse navbar-nav" id="menu">
        <a class="nav-link <?= str_starts_with($chemin, '/equipements') ? 'active fw-bold' : '' ?>" href="<?= e(url('/equipements')) ?>">Équipements</a>
        <a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active fw-bold' : '' ?>" href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a>
      </div>
    </nav>
  </header>
  <main>
    <?php if ($message): ?>
      <div class="alert alert-success" role="status"><?= e($message) ?></div>
    <?php endif; ?>
    <?= $contenu /* HTML produit par le gabarit, déjà échappé */ ?>
  </main>
  <footer class="text-center text-secondary small border-top mt-4 py-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
