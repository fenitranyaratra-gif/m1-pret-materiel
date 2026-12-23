<h2>Nouveau prêt</h2>

<?php if ($erreurs): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($erreurs as $erreur): ?>
        <li><?= e($erreur) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form action="<?= url('/prets/nouveau') ?>" method="post">
  <div class="mb-3">
    <label for="emprunteur" class="form-label">Emprunteur</label>
    <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($nom) ?>" required>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">E-mail</label>
    <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
  </div>

  <div class="mb-3">
    <label for="equipement" class="form-label">Équipement</label>
    <select class="form-select" id="equipement" name="equipement">
      <?php foreach ($equipements as $eq): ?>
        <?php if ($eq['etat'] === 'Disponible'): ?>
          <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $idChoisi ? 'selected' : '' ?>>
            <?= e($eq['designation']) ?>
          </option>
        <?php endif; ?>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="date_pret" class="form-label">Date du prêt</label>
      <input type="date" class="form-control" id="date_pret" name="date_pret" value="<?= e($datePret) ?>" required>
    </div>
    <div class="col-md-6 mb-3">
      <label for="date_retour" class="form-label">Date de retour prévue</label>
      <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($dateRetour) ?>" required>
    </div>
  </div>

  <div class="mb-3">
    <label for="remarques" class="form-label">Remarques</label>
    <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
  </div>

  <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
</form>