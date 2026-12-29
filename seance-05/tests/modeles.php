<?php
// 1. Base temporaire, définie AVANT la configuration
$fichier = tempnam(sys_get_temp_dir(), 'pret_');
define('DB_FILE', $fichier);

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

// Sécurité : on s'arrête si la configuration n'utilise pas la base temporaire
if (DB_FILE !== $fichier) {
    exit("DB_FILE n'est pas la base temporaire, arrêt.\n");
}

// 2. Création de la base
Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

// 3. Fonction de vérification
$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    echo ($condition ? 'OK    ' : 'ÉCHEC ') . $message . PHP_EOL;
    if (!$condition) {
        $echecs++;
    }
}

// 4. Vérifications
verifier(count(Equipement::tous()) === 4, 'tous() renvoie les 4 équipements');
verifier(count(Equipement::tous('Caméra')) === 1, 'tous() filtre par désignation');
verifier(Equipement::trouver(1) !== false, 'trouver() un identifiant existant');
verifier(Equipement::trouver(999) === false, 'trouver() un identifiant inexistant');
verifier(count(Equipement::disponibles()) === 2, 'disponibles() renvoie 2 équipements');

$valide = [
    'equipement_id' => '3',
    'emprunteur' => 'Test',
    'email' => 'test@example.com',
    'date_sortie' => '2026-12-28',
    'date_retour_prevue' => '2026-12-30',
    'remarques' => '',
];

verifier(Pret::valider($valide) === [], 'valider() accepte un prêt correct');
verifier(Pret::valider(array_merge($valide, ['email' => 'faux'])) !== [], 'valider() refuse un e-mail invalide');
verifier(Pret::valider(array_merge($valide, ['equipement_id' => '2'])) !== [], 'valider() refuse un équipement déjà prêté');

Pret::enregistrer($valide);
verifier(Equipement::trouver(3)['etat'] === 'Prêté', "enregistrer() passe l'équipement à « Prêté »");

// Le prêt n°3 (équipement 2) est en cours dans schema.sql
Pret::rendre(3);
verifier(Equipement::trouver(2)['etat'] === 'Disponible', "rendre() repasse l'équipement à « Disponible »");

// 5. Nettoyage : on ferme la connexion avant de supprimer (obligatoire sous Windows)
(new ReflectionProperty(Database::class, 'pdo'))->setValue(null, null);
unlink($fichier);

exit($echecs === 0 ? 0 : 1);