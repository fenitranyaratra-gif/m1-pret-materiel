<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($titre) ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
</head>
<body>
  <header>
    <div class="container">
      <nav class="navbar navbar-expand-lg">
        <h1><a href="index.php" class="navbar-brand">Prêt de matériel</a></h1>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
          aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
          <div class="navbar-nav">
            <a class="nav-link <?= $page === 'liste' ? 'active' : '' ?>" href="liste.php">Équipements</a>
            <a class="nav-link <?= $page === 'formulaire' ? 'active' : '' ?>" href="formulaire.php">Nouveau prêt</a>
            <button type="button" id="btn-theme" class="btn btn-sm btn-outline-secondary">Sombre / clair</button>
          </div>
        </div>
      </nav>
    </div>
  </header>
  <main class="container my-4"></main>