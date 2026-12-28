<?php
namespace App\Models;
use PDO;
use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        $sql = 'SELECT * FROM equipements';

        if ($recherche !== '') {
            $sql .= ' WHERE designation LIKE :recherche';
        }

        $sql .= ' ORDER BY reference ASC';

        $stmt = Database::connexion()->prepare($sql);

        if ($recherche !== '') {
            $stmt->execute([
                ':recherche' => '%' . $recherche . '%'
            ]);
        } else {
            $stmt->execute();
        }

        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->prepare(
            "SELECT * FROM equipements WHERE etat = 'Disponible'"
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare(
            "SELECT COUNT(*) FROM equipements
             WHERE id = :id AND etat = 'Disponible'"
        );

        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public static function decompte(): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT etat, COUNT(*) AS nombre
             FROM equipements
             GROUP BY etat'
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}