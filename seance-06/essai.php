<?php

require __DIR__ . '/config/config.php';
require RACINE . '/app/autoload.php';

use App\Models\Equipement;

$resultats = Equipement::tous();

echo '<pre>';
print_r($resultats);
echo '</pre>';