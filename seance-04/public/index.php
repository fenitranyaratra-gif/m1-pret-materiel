<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';
require RACINE . '/app/helpers.php';

use App\Core\Request;
use App\Core\Router;

$routeur = new Router(require RACINE . '/config/routes.php');

$routeur->repartir(new Request());