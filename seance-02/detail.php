<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();

$id = (int) ($_GET['id'] ?? 0);
$eq = false;
$prets = [];

if ($id) {
  $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
  $stmt->execute([$id]);
  $eq = $stmt->fetch();
}

if (!$eq) {
  http_response_code(404);
} else {
  $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
  $stmt->execute([$id]);
  $prets = $stmt->fetchAll();
}

$titre = 'Détail';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>
<main class="container my-4">
  <div class="mb-3">
    <a class="nav-link" href="liste.php">← Retour à la liste</a>
  </div>

  <?php if (!$eq): ?>
    <div class="alert alert-danger">Équipement introuvable.</div>
  <?php else: ?>
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h5 class="card-title mb-0"><?= e($eq['reference']) ?> · <?= e($eq['designation']) ?></h5>
          <h6 class="card-subtitle mt-0 text-body-secondary"><?= e($eq['etat']) ?></h6>
        </div>
        <?php if ($eq['etat'] === 'Disponible'): ?>
          <a href="formulaire.php?equipement=<?= (int) $eq['id'] ?>" class="card-link">Emprunter</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="mb-3">
      <h3>Historique des prêts</h3>
      <?php if (!$prets): ?>
        <p>Aucun prêt.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($prets as $pret): ?>
            <li>
              <?= e($pret['emprunteur']) ?> · sorti le <?= e($pret['date_sortie']) ?>,
              retour prévu le <?= e($pret['date_retour_prevue']) ?>
              <?php if ($pret['date_retour_effective']): ?>
                , rendu le <?= e($pret['date_retour_effective']) ?>
              <?php endif; ?>
              <?php if ($pret['date_retour_effective'] === null): ?>
                <form action="retour.php" method="post" class="d-inline">
                  <input type="hidden" name="pret_id" value="<?= (int) $pret['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
                </form>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>