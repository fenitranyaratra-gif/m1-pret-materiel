<h2>Équipements</h2>
<form method="get" action="<?= url('/equipements') ?>" class="mb-3">
  <input type="text" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation">
</form>
<table class="table table-striped table-hover mb-0">
  <thead>
    <tr><th>Référence</th><th>Désignation</th><th>État</th><th>Action</th></tr>
  </thead>
  <tbody>
    <?php foreach ($equipements as $eq): ?>
      <tr>
        <td><?= e($eq['reference']) ?></td>
        <td><?= e($eq['designation']) ?></td>
        <td><span class="badge rounded-pill <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
        <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . $eq['id']) ?>">Voir</a></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$equipements): ?>
      <tr><td colspan="4">Aucun équipement</td></tr>
    <?php endif; ?>
  </tbody>
</table>