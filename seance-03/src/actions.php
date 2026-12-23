<?php


function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();

    $q = trim($_GET['q'] ?? '');

    $stmt = $pdo->prepare(
        'SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference'
    );
    $stmt->execute(["%$q%"]);

    $equipements = $stmt->fetchAll();

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);

    $eq = $stmt->fetch();

    if (!$eq) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmt = $pdo->prepare(
        'SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC'
    );
    $stmt->execute([$id]);

    $prets = $stmt->fetchAll();

    vue('detail', [
        'eq' => $eq,
        'prets' => $prets
    ], 'Détail');
}

function action_formulaire(): void
{
    $pdo = connecter();

    $equipements = $pdo->query(
        'SELECT * FROM equipements ORDER BY reference'
    )->fetchAll();

    $idChoisi = (int) ($_GET['equipement'] ?? 0);

    $erreurs = [];
    $nom = '';
    $email = '';
    $datePret = '';
    $dateRetour = '';
    $remarques = '';

    vue('formulaire', compact(
        'equipements',
        'idChoisi',
        'erreurs',
        'nom',
        'email',
        'datePret',
        'dateRetour',
        'remarques'
    ), 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $nom = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $datePret = $_POST['date_pret'] ?? '';
    $dateRetour = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');
    $idChoisi = (int) ($_POST['equipement'] ?? 0);

    $erreurs = [];

    if ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire';
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = 'E-mail invalide';
    }

    if ($datePret === '') {
        $erreurs[] = 'La date du prêt est obligatoire';
    }

    if ($dateRetour === '') {
        $erreurs[] = 'La date de retour est obligatoire';
    }

    if ($datePret !== '' && $dateRetour !== '' && $dateRetour < $datePret) {
        $erreurs[] = 'Le retour est antérieur à la sortie';
    }

    $stmt = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
    $stmt->execute([$idChoisi]);

    if ($stmt->fetchColumn() !== 'Disponible') {
        $erreurs[] = 'Équipement pas disponible';
    }

    if (!empty($erreurs)) {
        $equipements = $pdo->query(
            'SELECT * FROM equipements ORDER BY reference'
        )->fetchAll();

        vue('formulaire', compact(
            'equipements',
            'idChoisi',
            'erreurs',
            'nom',
            'email',
            'datePret',
            'dateRetour',
            'remarques'
        ), 'Nouveau prêt');

        return;
    }

    try {
        $pdo->beginTransaction();

        $insert = $pdo->prepare(
            'INSERT INTO prets
            (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
            VALUES (?, ?, ?, ?, ?, ?)'
        );

        $insert->execute([
            $idChoisi,
            $nom,
            $email,
            $datePret,
            $dateRetour,
            $remarques
        ]);

        $update = $pdo->prepare(
            "UPDATE equipements SET etat = 'Prêté' WHERE id = ?"
        );

        $update->execute([$idChoisi]);

        $pdo->commit();
        definir_message('Prêt enregistré');
        rediriger('/equipements/' . $idChoisi);

    } catch (PDOException $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        erreur(500, "Le prêt n'a pas pu être enregistré.");
    }
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare(
        'SELECT equipement_id FROM prets
         WHERE id = ? AND date_retour_effective IS NULL'
    );

    $stmt->execute([$id]);

    $idEquipement = $stmt->fetchColumn();

    if ($idEquipement === false) {
        erreur(404, 'Prêt introuvable ou déjà rendu.');
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'UPDATE prets SET date_retour_effective = ? WHERE id = ?'
        );

        $stmt->execute([date('Y-m-d'), $id]);

        $stmt = $pdo->prepare(
            "UPDATE equipements SET etat = 'Disponible' WHERE id = ?"
        );

        $stmt->execute([$idEquipement]);

        $pdo->commit();
        definir_message('Retour enregistré');
        rediriger('/equipements/' . (int) $idEquipement);

    } catch (PDOException $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        erreur(500, "Le retour n'a pas pu être enregistré.");
    }
}
