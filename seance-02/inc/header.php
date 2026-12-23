<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $titre ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="container my-4">
  <header>
    <h1>Prêt de matériel</h1>
    <nav class="navbar navbar-expand-sm">
      <a class="navbar-brand <?= $page === 'accueil' ? 'active fw-bold' : '' ?>" href="index.php">Accueil</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse navbar-nav" id="menu">
        <a class="nav-link <?= $page === 'liste' ? 'active fw-bold' : '' ?>" href="liste.php">Équipements</a>
        <a class="nav-link <?= $page === 'formulaire' ? 'active fw-bold' : '' ?>" href="formulaire.php">Nouveau prêt</a>
      </div>
    </nav>
  </header>
