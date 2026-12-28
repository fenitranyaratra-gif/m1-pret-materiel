<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $requete): void
    {
        $autorisees = [];

        foreach ($this->routes as [$methode, $motif, $action]) {
            if (preg_match($motif, $requete->chemin(), $captures) !== 1) {
                continue;
            }

            if ($methode !== $requete->methode()) {
                $autorisees[] = $methode;
                continue;
            }

            [$classe, $fonction] = $action;
            array_shift($captures);
            $controleur = new $classe($requete);
            $controleur->$fonction(...array_map('intval', $captures));
            return;
        }

        $controleur = new Controller($requete);

        if ($autorisees !== []) {
            header('Allow: ' . implode(', ', $autorisees));
            $controleur->erreur(405, 'Méthode non autorisée');
            return;
        }

        $controleur->erreur(404, 'Page introuvable');
    }
}
