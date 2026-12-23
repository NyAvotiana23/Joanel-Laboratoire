<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = trim($_GET['q'] ?? '');

$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
$requete->execute(['%' . $q . '%']);
$equipements = $requete->fetchAll();
$couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

$titre = 'Équipements';
$page = 'liste';
include __DIR__ . '/inc/header.php';
?>
  <main>
    <h2>Équipements</h2>
    <form class="d-flex gap-2 mb-3" action="liste.php" method="get">
      <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Désignation" aria-label="Rechercher une désignation">
      <button class="btn btn-primary" type="submit">Rechercher</button>
    </form>
     <?php if (empty($equipements))  { ?>
         <p>Aucun équipement</p>
      <?php } else { ?>
    <div class="table-responsive">
    <table class="table table-striped table-hover table-sm">
      <thead>
        <tr>
          <th>Référence</th>
          <th>Désignation</th>
          <th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        
         <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><span class="badge rounded-pill text-bg-<?= $couleurs[$eq['etat']] ?>"><?= e($eq['etat']) ?></span></td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
      </tbody>
    </table>
    </div>
      <?php } ?>

  </main>
<?php include __DIR__ . '/inc/footer.php'; ?>
