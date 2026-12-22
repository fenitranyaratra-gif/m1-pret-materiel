<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$idChoisi = (int) ($_GET['equipement'] ?? 0);
$erreurs = [];
$nom = '';
$email = '';
$datePret = '';
$dateRetour = '';
$remarques = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nom = trim($_POST['emprunteur'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $datePret = $_POST['date_pret'] ?? '';
  $dateRetour = $_POST['date_retour'] ?? '';
  $remarques = trim($_POST['remarques'] ?? '');
  $idChoisi = (int) ($_POST['equipement'] ?? 0);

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

  if (empty($erreurs)) {
    try {
      $pdo->beginTransaction();

      $insert = $pdo->prepare(
        'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
         VALUES (?, ?, ?, ?, ?, ?)'
      );
      $insert->execute([$idChoisi, $nom, $email, $datePret, $dateRetour, $remarques]);

      $update = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
      $update->execute([$idChoisi]);

      $pdo->commit();

      header('Location: detail.php?id=' . $idChoisi);
      exit;
    } catch (PDOException $ex) {
      $pdo->rollBack();
      $erreurs[] = "Léchoué";
    }
  }
}

$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

$titre = 'Nouveau prêt';
$page = 'formulaire';
require __DIR__ . '/inc/header.php';
?>



<?php if ($erreurs): ?>
  <div class="alert alert-danger">
    <ul>
      <?php foreach ($erreurs as $erreur): ?>
        <li><?= e($erreur) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
<main class="container my-4">
  <h2>Nouveau prêt</h2>
  <form action="#" method="post">
    <div class="mb-3">
      <label for="emprunteur" class="form-label">Emprunteur</label>
      <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($nom) ?>" required />
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">E-mail</label>
      <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required />
    </div>

    <div class="mb-3">
      <label for="equipement" class="form-label">Équipement</label>
      <select class="form-select" id="equipement" name="equipement">
        <?php foreach ($equipements as $eq): ?>
          <?php if ($eq['etat'] == 'Disponible') { ?>
            <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $idChoisi ? 'selected' : '' ?>>
              <?= e($eq['designation']) ?>
            </option>
          <?php } ?>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3 row">
      <div class="col-md-6 mb-3">
        <label for="date_pret" class="form-label">Date du prêt</label>
        <input type="date" class="form-control" id="date_pret" name="date_pret" value="<?= e($datePret) ?>" required />
      </div>
      <div class="col-md-6 mb-3">
        <label for="date_retour" class="form-label">Date de retour prévue</label>
        <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($dateRetour) ?>"
          required />
      </div>
    </div>

    <div class="mb-3">
      <label for="remarques" class="form-label">Remarques</label>
      <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
  </form>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>