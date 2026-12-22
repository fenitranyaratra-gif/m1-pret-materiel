<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = $_GET['q'] ?? '';
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
$stmt->execute(["%$q%"]);
$equipements = $stmt->fetchAll();
$titre = 'Équipements';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>
<main class="container my-4">
  <h2>Équipements</h2>
  <form method="get" class="mb-3">
    <input type="text" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation">
  </form>
  <table class="table table-striped mb-0 table-hover">
    <thead>
      <tr>
        <th scope="col">Référence</th>
        <th scope="col">Désignation</th>
        <th scope="col">État</th>
        <th scope="col">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($equipements !== null) { ?>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td>
              <?= e($eq['reference']) ?>
            </td>
            <td>
              <?= e($eq['designation']) ?>
            </td>
            <td>
              <?php if ($eq['etat'] == 'Disponible') { ?>
                <span class="badge rounded-pill text-bg-success"><?= e($eq['etat']) ?></span>
              <?php } elseif ($eq['etat'] == 'Prêté') { ?>
                <span class="badge rounded-pill text-bg-warning"><?= e($eq['etat']) ?></span>
              <?php } else { ?>
                <span class="badge rounded-pill text-bg-danger"><?= e($eq['etat']) ?></span>
              <?php } ?>
            </td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      <?php } else { ?>
        <tr>
          <td>Aucun équipement</td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>