<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = $this->requete->get('q');

        $this->vue('liste', [
            'titre' => 'Équipements',
            'equipements' => Equipement::tous($q),
            'q' => $q,
        ]);
    }

    public function detail(int $id): void
    {
        $eq = Equipement::trouver($id);

        if ($eq === false) {
            $this->erreur(404, 'Équipement introuvable');
            return;
        }

        $this->vue('detail', [
            'titre' => $eq['designation'],
            'eq' => $eq,
            'prets' => Pret::deEquipement($id),
        ]);
    }
    public function api(): void
    {
        $this->json(Equipement::tous($this->requete->get('q')));
    }
}