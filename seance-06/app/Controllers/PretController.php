<?php
namespace App\Controllers;

use Flight;
use App\Models\Equipement;
use App\Models\Pret;

class PretController
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'equipement_id' => Flight::request()->query->equipement ?? '',
            'emprunteur' => '',
            'email' => '',
            'date_sortie' => date('Y-m-d'),
            'date_retour_prevue' => '',
            'remarques' => '',
        ]);
    }

    public function enregistrer(): void
    {
        $post = Flight::request()->data;

        $valeurs = [
            'equipement_id' => trim((string) ($post->equipement ?? '')),
            'emprunteur' => trim((string) ($post->emprunteur ?? '')),
            'email' => trim((string) ($post->email ?? '')),
            'date_sortie' => trim((string) ($post->date_pret ?? '')),
            'date_retour_prevue' => trim((string) ($post->date_retour ?? '')),
            'remarques' => trim((string) ($post->remarques ?? '')),
        ];

        $erreurs = Pret::valider($valeurs);

        if ($erreurs !== []) {
            Flight::response()->status(422);
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        Flight::redirect('/equipements/' . (int) $valeurs['equipement_id']);
    }

    public function retour(string $id): void
    {
        $equipementId = Pret::rendre((int) $id);

        if ($equipementId === null) {
            erreur(404, 'Prêt introuvable ou déjà rendu');
            return;
        }

        Flight::redirect('/equipements/' . $equipementId);
    }

    private function afficherFormulaire(array $v, array $erreurs = []): void
    {
        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'erreurs' => $erreurs,
            'nom' => $v['emprunteur'],
            'email' => $v['email'],
            'idChoisi' => (int) $v['equipement_id'],
            'datePret' => $v['date_sortie'],
            'dateRetour' => $v['date_retour_prevue'],
            'remarques' => $v['remarques'],
        ], 'Nouveau prêt');
    }
}