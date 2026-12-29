<div class="mb-3">
  <a class="nav-link" href="<?= url('/equipements') ?>">← Retour à la liste</a>
</div>

<div class="card mb-3">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h5 class="card-title mb-0"><?= e($eq['reference']) ?> · <?= e($eq['designation']) ?></h5>
      <h6 class="card-subtitle mt-0 text-body-secondary"><?= e($eq['etat']) ?></h6>
    </div>
    <?php if ($eq['etat'] === 'Disponible'): ?>
      <a href="<?= url('/prets/nouveau?equipement=' . $eq['id']) ?>" class="card-link">Emprunter</a>
    <?php endif; ?>
  </div>
</div>

<h3>Historique des prêts</h3>
<?php if (!$prets): ?>
  <p>Aucun prêt.</p>
<?php else: ?>
  <ul>
    <?php foreach ($prets as $pret): ?>
      <li>
        <?= e($pret['emprunteur']) ?> · sorti le <?= e($pret['date_sortie']) ?>,
        retour prévu le <?= e($pret['date_retour_prevue']) ?>
        <?php if ($pret['date_retour_effective'] !== null): ?>
          , rendu le <?= e($pret['date_retour_effective']) ?>
        <?php else: ?>
          <form action="<?= url('/prets/' . $pret['id'] . '/retour') ?>" method="post" class="d-inline">
            <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
          </form>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>