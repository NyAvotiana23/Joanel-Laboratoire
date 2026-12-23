<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

// Donne false si l'id est absent ou n'est pas un entier
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT); 

$requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$requete->execute([$id]);
$eq = $requete->fetch();

if ($eq) {
    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);
    $prets = $requete->fetchAll();
} else {
    http_response_code(404);
}

function date_fr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}

$titre = 'Détail du matériel';
$page = 'liste';
include __DIR__ . '/inc/header.php';
?>
  <main>
    <p><a href="liste.php">← Retour à la liste</a></p>

    <?php if (!$eq): ?>
      <div class="alert alert-danger" role="alert">Équipement introuvable.</div>
    <?php else: ?>
      <div class="card mb-4">
        <div class="card-body">
          <h2 class="card-title h5">
            <?= e($eq['reference']) ?> · <?= e($eq['designation']) ?>
            <span class="badge rounded-pill text-bg-<?= $couleurs[$eq['etat']] ?>"><?= e($eq['etat']) ?></span>
          </h2>
          <?php if ($eq['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary" href="formulaire.php?equipement=<?= (int) $eq['id'] ?>">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <h3 class="h5">Historique des prêts</h3>
      <?php if (empty($prets)): ?>
        <p>Aucun prêt</p>
      <?php else: ?>
        <ul>
          <?php foreach ($prets as $pret): ?>
            <li>
              <?= e($pret['emprunteur']) ?> · sortie le <?= e(date_fr($pret['date_sortie'])) ?>,
              retour prévu le <?= e(date_fr($pret['date_retour_prevue'])) ?><?php if ($pret['date_retour_effective']): ?>,
              rendu le <?= e(date_fr($pret['date_retour_effective'])) ?><?php else: ?>
              <form class="d-inline" action="retour.php" method="post">
                <input type="hidden" name="pret" value="<?= (int) $pret['id'] ?>">
                <button class="btn btn-sm btn-outline-primary" type="submit">Enregistrer le retour</button>
              </form>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
  </main>
<?php include __DIR__ . '/inc/footer.php'; ?>
