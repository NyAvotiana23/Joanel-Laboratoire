<?php
function repartir(string $methode, string $chemin, array $routes): void
{
    $methodes_permises = [];

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $methodes_permises[] = $methode_route;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve); // retire le chemin complet, garde les parties capturées
        $action(...array_map('intval', $trouve));
        return;
    }

    if ($methodes_permises) {
        header('Allow: ' . implode(', ', $methodes_permises)); // obligatoire avec un 405
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}
