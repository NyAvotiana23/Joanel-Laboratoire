<p><a href="<?= e(url('/equipements')) ?>">← Retour à la liste</a></p>

<div class="card mb-4">
  <div class="card-body">
    <h2 class="card-title h5">
      <?= e($eq['reference']) ?> · <?= e($eq['designation']) ?>
      <span class="badge rounded-pill text-bg-<?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span>
    </h2>
    <?php if ($eq['etat'] === 'Disponible'): ?>
      <a class="btn btn-primary" href="<?= e(url('/prets/nouveau?equipement=' . $eq['id'])) ?>">Emprunter</a>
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
        <form class="d-inline" action="<?= e(url('/prets/' . $pret['id'] . '/retour')) ?>" method="post">
          <button class="btn btn-sm btn-outline-primary" type="submit">Enregistrer le retour</button>
        </form>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
