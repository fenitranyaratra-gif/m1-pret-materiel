<?php $chemin = chemin_courant(); ?>

<!doctype html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
</head>

<body>
  <header>
    <div class="container">
      <nav class="navbar navbar-expand-lg">
        <h1><a href="<?= url('/') ?>" class="navbar-brand"><?= e(NOM_APPLICATION) ?></a></h1>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
          aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
          <div class="navbar-nav">
            <a class="nav-link <?= str_starts_with($chemin, '/equipements') ? 'active' : '' ?>"
              href="<?= url('/equipements') ?>">Équipements</a>
            <a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>"
              href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
            <button type="button" id="btn-theme" class="btn btn-sm btn-outline-secondary">Sombre / clair</button>
          </div>
        </div>
      </nav>
    </div>
  </header>

  <main class="container my-4">
    <?php if ($message = lire_message()): ?>
      <div class="alert alert-success"><?= e($message) ?></div>
    <?php endif; ?>
    <?= $contenu ?>
  </main>

  <footer class="border-top py-3 text-center text-secondary">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const html = document.documentElement;
    const bouton = document.getElementById("btn-theme");
    html.setAttribute("data-bs-theme", localStorage.getItem("theme") || "light");
    bouton.addEventListener("click", () => {
      const nouveau = html.getAttribute("data-bs-theme") === "dark" ? "light" : "dark";
      html.setAttribute("data-bs-theme", nouveau);
      localStorage.setItem("theme", nouveau);
    });
  </script>
</body>

</html>