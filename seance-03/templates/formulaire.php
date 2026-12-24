<h2>Nouveau prêt</h2>
<?php if (!empty($erreurs)): ?>
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= e(url('/prets/nouveau')) ?>" method="post">

    <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
    <input class="form-control mb-3" type="text" id="emprunteur" name="nom" value="<?= e($nom) ?>" required>

    <label class="form-label" for="email">E-mail</label>
    <input class="form-control mb-3" type="email" id="email" name="email" value="<?= e($email) ?>" required>

    <label class="form-label" for="equipement">Équipement</label>
    <select class="form-select mb-3" id="equipement" name="equipement" required>
        <option value="">Choisir un équipement</option>
        <?php foreach ($disponibles as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>" <?= $eq['id'] == $equipement ? 'selected' : '' ?>>
                <?= e($eq['reference']) ?> · <?= e($eq['designation']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <div class="row">
        <div class="col-md-6">
        <label class="form-label" for="date_sortie">Date de sortie</label>
        <input class="form-control mb-3" type="date" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>" required>
        </div>
        <div class="col-md-6">
        <label class="form-label" for="date_retour">Retour prévu</label>
        <input class="form-control mb-3" type="date" id="date_retour" name="date_retour" value="<?= e($date_retour) ?>" required>
        </div>
    </div>

    <label class="form-label" for="remarques">Remarques</label>
    <textarea class="form-control mb-3" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>

    <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
</form>
