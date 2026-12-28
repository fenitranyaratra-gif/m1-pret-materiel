<?php
namespace App\Core;

class Controller
{
    public function __construct(protected Request $requete)
    {
    }

    protected function vue(string $_vue, array $donnees = []): void
    {
        $titre = NOM_APPLICATION;
        extract($donnees);

        ob_start();
        require RACINE . '/app/Views/' . $_vue . '.php';
        $contenu = ob_get_clean();

        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin): never
    {
        header('Location: ' . url($chemin), true, 303);
        exit;
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        $this->vue('erreur', ['titre' => 'Erreur ' . $code, 'code' => $code, 'message' => $message]);
    }
    protected function json(mixed $donnees, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
}