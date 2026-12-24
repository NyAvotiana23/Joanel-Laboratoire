<?php
// Chemin demandé, sans paramètres ni barre finale
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Couleur Bootstrap de la pastille d'état
function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'success',
        'Prêté' => 'warning',
        'En panne' => 'danger',
        default => 'secondary',
    };
}

function date_fr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}

// Vérifie qu'une date existe et qu'elle est au format AAAA-MM-JJ
function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

// Toutes les adresses de l'application passent par ici
function url(string $chemin): string
{
    return '/' . ltrim($chemin, '/');
}

// Exécute un gabarit, capture son affichage, puis l'insère dans la mise en page
function vue(string $gabarit, array $donnees, string $titre): void
{
    extract($donnees, EXTR_SKIP); // EXTR_SKIP : n'écrase pas $gabarit ni $titre

    ob_start();
    require RACINE . "/templates/$gabarit.php";
    $contenu = ob_get_clean();

    $message = lire_message();
    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'texte' => $message], "Erreur $code");
    exit;
}

// Message de confirmation, gardé en session jusqu'à la page suivante
function deposer_message(string $message): void
{
    $_SESSION['message'] = $message;
}

function lire_message(): ?string
{
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']); // affiché une seule fois
    return $message;
}
