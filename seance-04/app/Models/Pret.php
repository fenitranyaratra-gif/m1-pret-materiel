<?php
namespace App\Models;

use App\Core\Database;
use DateTime;
use Throwable;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if (!Equipement::estDisponible((int) $valeurs['equipement_id'])) {
            $erreurs[] = "veuillez choisir un équipement disponible.";
        }

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = "veuillez renseigner le nom de l'emprunteur.";
        }

        if (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs[] = "l'adresse e-mail saisie n'est pas correcte.";
        }

        $sortieValide = self::dateValide($valeurs['date_sortie']);
        $retourValide = self::dateValide($valeurs['date_retour_prevue']);

        if (!$sortieValide) {
            $erreurs[] = "la date de sortie n'est pas valide.";
        }

        if (!$retourValide) {
            $erreurs[] = "la date de retour prévue n'est pas valide.";
        } elseif ($sortieValide && $valeurs['date_retour_prevue'] < $valeurs['date_sortie']) {
            $erreurs[] = "la date de retour doit être après la date de sortie.";
        } elseif ($sortieValide) {
            $limite = (new DateTime($valeurs['date_sortie']))->modify('+14 days')->format('Y-m-d');
            if ($valeurs['date_retour_prevue'] > $limite) {
                $erreurs[] = "la durée du prêt ne peut pas dépasser 14 jours.";
            }
        }

        return $erreurs;
    }

    private static function dateValide(string $valeur): bool
    {
        $date = DateTime::createFromFormat('Y-m-d', $valeur);
        return $date !== false && $date->format('Y-m-d') === $valeur;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
            );
            $stmt->execute([
                ':equipement_id' => (int) $valeurs['equipement_id'],
                ':emprunteur' => $valeurs['emprunteur'],
                ':email' => $valeurs['email'],
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour_prevue' => $valeurs['date_retour_prevue'],
                ':remarques' => $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
            ]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
            $stmt->execute([':id' => (int) $valeurs['equipement_id']]);

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function rendre(int $id): ?int
    {
        $pdo = Database::connexion();
        $stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = :id AND date_retour_effective IS NULL');
        $stmt->execute([':id' => $id]);
        $equipementId = $stmt->fetchColumn();

        if ($equipementId === false) {
            return null;
        }

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = :date WHERE id = :id');
            $stmt->execute([':date' => date('Y-m-d'), ':id' => $id]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
            $stmt->execute([':id' => $equipementId]);

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        return (int) $equipementId;
    }
}
