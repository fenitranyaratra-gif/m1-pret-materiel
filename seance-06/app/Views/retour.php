<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée');
}

$pdo = connecter();
$idPret = (int) ($_POST['pret_id'] ?? 0);

$stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL');
$stmt->execute([$idPret]);
$idEquipement = $stmt->fetchColumn();

if ($idEquipement === false) {
    http_response_code(404);
    exit('Prêt introuvable ou déjà rendu');
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
    $stmt->execute([date('Y-m-d'), $idPret]);

    $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
    $stmt->execute([$idEquipement]);

    $pdo->commit();
} catch (PDOException $ex) {
    $pdo->rollBack();
    http_response_code(500);
    exit("Le retour n'a pas pu être enregistré");
}

header('Location: detail.php?id=' . (int) $idEquipement);
exit;