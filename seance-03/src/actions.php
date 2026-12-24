<?php
function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    // filter_input donne null si le champ est absent, false si c'est un tableau
    $q = trim((string) filter_input(INPUT_GET, 'q'));

    $requete = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $requete->execute(['%' . $q . '%']);

    vue('liste', ['q' => $q, 'equipements' => $requete->fetchAll()], 'Équipements');
}

function action_detail(int $id): void
{
    $requete = connecter()->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $eq = $requete->fetch();

    if (!$eq) {
        erreur(404, 'Équipement introuvable.');
    }

    $requete = connecter()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);

    vue('detail', ['eq' => $eq, 'prets' => $requete->fetchAll()], 'Détail du matériel');
}

function equipements_disponibles(): array
{
    return connecter()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
}

function action_formulaire(): void
{
    vue('formulaire', [
        'disponibles' => equipements_disponibles(),
        'erreurs' => [],
        'nom' => '',
        'email' => '',
        'equipement' => (int) filter_input(INPUT_GET, 'equipement'),
        'date_sortie' => '',
        'date_retour' => '',
        'remarques' => '',
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $nom = trim((string) filter_input(INPUT_POST, 'nom'));
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $equipement = (int) filter_input(INPUT_POST, 'equipement');
    $date_sortie = (string) filter_input(INPUT_POST, 'date_sortie');
    $date_retour = (string) filter_input(INPUT_POST, 'date_retour');
    $remarques = trim((string) filter_input(INPUT_POST, 'remarques'));

    $erreurs = [];
    if ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if (!in_array($equipement, array_column(equipements_disponibles(), 'id'))) {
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
        $pdo = connecter();
        $pdo->beginTransaction();

        // rowCount vaut 0 si quelqu'un a emprunté l'équipement entre-temps
        $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
        $maj->execute([$equipement]);

        if ($maj->rowCount() === 1) {
            $ajout = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                                    VALUES (?, ?, ?, ?, ?, ?)');
            $ajout->execute([$equipement, $nom, $email, $date_sortie, $date_retour, $remarques]);
            $pdo->commit();

            deposer_message('Prêt enregistré.');
            rediriger("/equipements/$equipement");
        }

        $pdo->rollBack();
        $erreurs[] = "L'équipement vient d'être prêté.";
    }

    vue('formulaire', [
        'disponibles' => equipements_disponibles(),
        'erreurs' => $erreurs,
        'nom' => $nom,
        'email' => $email,
        'equipement' => $equipement,
        'date_sortie' => $date_sortie,
        'date_retour' => $date_retour,
        'remarques' => $remarques,
    ], 'Nouveau prêt');
}

function action_retour(int $id): void
{
    $pdo = connecter();

    // Seulement un prêt qui n'est pas encore rendu
    $requete = $pdo->prepare('SELECT * FROM prets WHERE id = ? AND date_retour_effective IS NULL');
    $requete->execute([$id]);
    $pret = $requete->fetch();

    if (!$pret) {
        erreur(404, 'Prêt en cours introuvable.');
    }

    $pdo->beginTransaction();

    $requete = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
    $requete->execute([date('Y-m-d'), $id]);

    $requete = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
    $requete->execute([$pret['equipement_id']]);

    $pdo->commit();

    deposer_message('Retour enregistré.');
    rediriger('/equipements/' . $pret['equipement_id']);
}
