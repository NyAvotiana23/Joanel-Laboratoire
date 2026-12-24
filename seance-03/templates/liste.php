<h2>Équipements</h2>
<form class="d-flex gap-2 mb-3" action="<?= e(url('/equipements')) ?>" method="get">
  <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Désignation" aria-label="Rechercher une désignation">
  <button class="btn btn-primary" type="submit">Rechercher</button>
</form>
<?php if (empty($equipements)): ?>
  <p>Aucun équipement</p>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover table-sm">
      <thead>
        <tr>
          <th>Référence</th>
          <th>Désignation</th>
          <th>État</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td><span class="badge rounded-pill text-bg-<?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . $eq['id'])) ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
