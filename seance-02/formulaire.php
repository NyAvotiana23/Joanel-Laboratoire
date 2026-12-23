<?php
require __DIR__ . '/inc/db.php';

// Vérifie qu'une date existe et qu'elle est au format AAAA-MM-JJ
function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

$pdo = connecter();
$disponibles = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

$erreurs = [];
$nom = trim($_POST['nom'] ?? '');
$email = trim($_POST['email'] ?? '');
$equipement = (int) ($_POST['equipement'] ?? $_GET['equipement'] ?? 0);
$date_sortie = $_POST['date_sortie'] ?? '';
$date_retour = $_POST['date_retour'] ?? '';
$remarques = trim($_POST['remarques'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if (!in_array($equipement, array_column($disponibles, 'id'))) {
        $erreurs[] = "L'équipement choisi n'est pas disponible.";
    }
    if (!date_valide($date_sortie)) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!date_valide($date_retour)) {
        $erreurs[] = 'La date de retour prévu est obligatoire.';
    }
    if (date_valide($date_sortie) && date_valide($date_retour) && $date_retour < $date_sortie) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
    }

    if (empty($erreurs)) {
        $pdo->beginTransaction();

        
        $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
        $maj->execute([$equipement]);

        if ($maj->rowCount() === 1) {
            $ajout = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                                    VALUES (?, ?, ?, ?, ?, ?)');
            $ajout->execute([$equipement, $nom, $email, $date_sortie, $date_retour, $remarques]);
            $pdo->commit();

            header('Location: detail.php?id=' . $equipement);
            exit;
        }

        $pdo->rollBack();
        $erreurs[] = "L'équipement vient d'être prêté.";
    }
}

$titre = 'Nouveau prêt';
$page = 'formulaire';
include __DIR__ . '/inc/header.php';
?>
    <main>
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

        <form action="formulaire.php" method="post">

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
    </main>
<?php include __DIR__ . '/inc/footer.php'; ?>
