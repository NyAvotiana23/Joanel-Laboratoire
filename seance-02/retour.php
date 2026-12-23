<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée');
}

$pdo = connecter();
$id = (int) ($_POST['pret'] ?? 0);

// Seulement un prêt qui n'est pas encore rendu
$requete = $pdo->prepare('SELECT * FROM prets WHERE id = ? AND date_retour_effective IS NULL');
$requete->execute([$id]);
$pret = $requete->fetch();

if (!$pret) {
    http_response_code(404);
    exit('Prêt en cours introuvable');
}

$pdo->beginTransaction();

$requete = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
$requete->execute([date('Y-m-d'), $id]);

$requete = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
$requete->execute([$pret['equipement_id']]);

$pdo->commit();

header('Location: detail.php?id=' . $pret['equipement_id']);
