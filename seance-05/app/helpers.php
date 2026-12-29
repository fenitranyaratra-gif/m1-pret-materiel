<?php

function url(string $chemin = '/'): string
{
    return $chemin;
}

function e(mixed $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    return rtrim($chemin, '/') ?: '/';
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté' => 'text-bg-warning',
        default => 'text-bg-danger',
    };
}

function ecrire_message(string $message): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $_SESSION['message'] = $message;
}

function lire_message(): ?string
{
    if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
        session_start();
    }
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    return $message;
}
function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    $chemin = (string) parse_url(Flight::request()->url, PHP_URL_PATH);

    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre, 'chemin' => $chemin]);
}
function erreur(int $code, string $message): void
{
    ob_start();
    afficher('erreur', ['message' => $message], 'Erreur');
    Flight::halt($code, ob_get_clean());
}
