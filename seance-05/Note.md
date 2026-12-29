<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;


return [
    ['GET',  '#^/$#',                       [AccueilController::class, 'index']],
    ['GET',  '#^/equipements$#',            [EquipementController::class, 'liste']],
    ['GET',  '#^/equipements/([0-9]+)$#',   [EquipementController::class, 'detail']],
    ['GET',  '#^/prets/nouveau$#',          [PretController::class, 'formulaire']],
    ['POST', '#^/prets/nouveau$#',          [PretController::class, 'enregistrer']],
    ['POST', '#^/prets/([0-9]+)/retour$#',  [PretController::class, 'retour']],
    ['GET', '#^/api/equipements$#', [EquipementController::class, 'api']],
];

- Utilisation : Flight::set('flight.handle_errors', false);
- Erreur : 

Fatal error: Uncaught Error: Call to undefined function App\Controllers\afficher() in D:\M1\Exo\m1-pret-materiel\seance-05\app\Controllers\AccueilController.php:10 Stack trace: #0 D:\M1\Exo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php(344): App\Controllers\AccueilController->index() #1 D:\M1\Exo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\Engine.php(659): flight\core\Dispatcher->execute(Array, Array) #2 D:\M1\Exo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\FilteredCallable.php(52): flight\Engine->_start() #3 D:\M1\Exo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php(105): flight\core\FilteredCallable->__invoke() #4 D:\M1\Exo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\Engine.php(149): flight\core\Dispatcher->run('start', Array) #5 D:\M1\Exo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\Flight.php(122): flight\Engine->__call('start', Array) #6 D:\M1\Exo\m1-pret-materiel\seance-05\public\index.php(12): Flight::__callStatic('start', Array) #7 {main} thrown in D:\M1\Exo\m1-pret-materiel\seance-05\app\Controllers\AccueilController.php on line 10