<?php
namespace App\Controllers;

use Flight;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController
{
    public function liste(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));

        afficher('liste', [
            'equipements' => Equipement::tous($q),
            'q' => $q,
        ], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $eq = Equipement::trouver($id);

        if ($eq === false) {
            erreur(404, 'Équipement introuvable');
            return;
        }

        afficher('detail', [
            'eq' => $eq,
            'prets' => Pret::deEquipement($id),
        ], $eq['designation']);
    }

    public function api(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));
        Flight::json(Equipement::tous($q));
    }
    public function apiDetail(string $id): void
    {
        $eq = Equipement::trouver((int) $id);

        if ($eq === false) {
            Flight::json(['erreur' => 'Équipement introuvable'], 404);
            return;
        }

        Flight::json($eq);
    }
}