<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
function definir_message(string $message): void
{
    $_SESSION['message'] = $message;
}

function lire_message(): ?string
{
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']); // affiché une seule fois
    return $message;
}
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}
function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}
function classe_etat(string $etat): string
{
    if ($etat === 'Disponible') {
        return 'text-bg-success';
    } elseif ($etat === 'Prêté') {
        return 'text-bg-warning';
    } else {
        return 'text-bg-danger';
    }
}
function url(string $chemin): string
{ 
    return e($chemin);
}
function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees);

    ob_start();
    require __DIR__ . '/../templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    require __DIR__ . '/../templates/layout.php';
}
function rediriger(string $chemin): void
{
    header('Location: ' . $chemin);
    exit;
}
