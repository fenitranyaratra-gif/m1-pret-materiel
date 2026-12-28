<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->afficher([
            'equipement_id' => $this->requete->get('equipement'),
            'emprunteur' => '',
            'email' => '',
            'date_sortie' => date('Y-m-d'),
            'date_retour_prevue' => '',
            'remarques' => '',
        ]);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'equipement_id' => $this->requete->post('equipement'),
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'date_sortie' => $this->requete->post('date_pret'),
            'date_retour_prevue' => $this->requete->post('date_retour'),
            'remarques' => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);

        if ($erreurs !== []) {
            http_response_code(422);
            $this->afficher($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        $this->rediriger('/equipements/' . (int) $valeurs['equipement_id']);
    }

    public function retour(int $id): void
    {
        $equipementId = Pret::rendre($id);

        if ($equipementId === null) {
            $this->erreur(404, 'Prêt introuvable ou déjà rendu');
            return;
        }

        $this->rediriger('/equipements/' . $equipementId);
    }

    private function afficher(array $v, array $erreurs = []): void
    {
        $this->vue('formulaire', [
            'titre' => 'Nouveau prêt',
            'equipements' => Equipement::disponibles(),
            'erreurs' => $erreurs,
            'nom' => $v['emprunteur'],
            'email' => $v['email'],
            'idChoisi' => (int) $v['equipement_id'],
            'datePret' => $v['date_sortie'],
            'dateRetour' => $v['date_retour_prevue'],
            'remarques' => $v['remarques'],
        ]);
    }
}