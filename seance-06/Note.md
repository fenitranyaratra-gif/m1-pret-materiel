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


Seance 06 : 
C:\Users\FENITRA>docker --version
Docker version 29.10.2, build 57d3ebd

C:\Users\FENITRA>docker run hello-world

Hello from Docker!
This message shows that your installation appears to be working correctly.

To generate this message, Docker took the following steps:
 1. The Docker client contacted the Docker daemon.
 2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
    (amd64)
 3. The Docker daemon created a new container from that image which runs the
    executable that produces the output you are currently reading.
 4. The Docker daemon streamed that output to the Docker client, which sent it
    to your terminal.

To try something more ambitious, you can run an Ubuntu container with:
 $ docker run -it ubuntu bash

Share images, automate workflows, and more with a free Docker ID:
 https://hub.docker.com/

For more examples and ideas, visit:
 https://docs.docker.com/get-started/


C:\Users\FENITRA>docker run --rm hello-world

Hello from Docker!
This message shows that your installation appears to be working correctly.

To generate this message, Docker took the following steps:
 1. The Docker client contacted the Docker daemon.
 2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
    (amd64)
 3. The Docker daemon created a new container from that image which runs the
    executable that produces the output you are currently reading.
 4. The Docker daemon streamed that output to the Docker client, which sent it
    to your terminal.

To try something more ambitious, you can run an Ubuntu container with:
 $ docker run -it ubuntu bash

Share images, automate workflows, and more with a free Docker ID:
 https://hub.docker.com/

For more examples and ideas, visit:
 https://docs.docker.com/get-started/


C:\Users\FENITRA>docker run --rm php:8.3-cli php -v
Unable to find image 'php:8.3-cli' locally
8.3-cli: Pulling from library/php
7f268cb208f4: Pull complete
03387bf029d0: Pull complete
f6cd98373707: Pull complete
729e5e614fa5: Pull complete
2353db6fb655: Pull complete
95e67d9a68c4: Pull complete
fd426132cc46: Pull complete
b07f20d7dfa7: Pull complete
0c512769c254: Pull complete
57f08b5e6e72: Pull complete
f02713bdb8d8: Download complete
90fafbd714e7: Download complete
Digest: sha256:19b402dd653a148ab6f93d2d7e001d17dab084563d6236c357539e105947e6be
Status: Downloaded newer image for php:8.3-cli
PHP 8.3.38 (cli) (built: Dec 19 2026 02:27:54) (NTS)
Copyright (c) The PHP Group
Zend Engine v4.3.38, Copyright (c) Zend Technologies
    with Zend OPcache v8.3.38, Copyright (c), by Zend Technologies

C:\Users\FENITRA>docker run --rm php:8.3-cli php -m
[PHP Modules]
Core
ctype
curl
date
dom
fileinfo
filter
hash
iconv
json
libxml
mbstring
mysqlnd
openssl
pcre
PDO
pdo_sqlite
Phar
posix
random
readline
Reflection
session
SimpleXML
sodium
SPL
sqlite3
standard
tokenizer
xml
xmlreader
xmlwriter
Zend OPcache
zlib

[Zend Modules]
Zend OPcache


C:\Users\FENITRA>docker images
                                                                                                    i Info →   U  In Use
IMAGE                ID             DISK USAGE   CONTENT SIZE   EXTRA
hello-world:latest   8c1bdbe92e92       25.9kB         9.49kB    U
php:8.3-cli          19b402dd653a        750MB          188MB

C:\Users\FENITRA>docker ps -a
CONTAINER ID   IMAGE         COMMAND    CREATED         STATUS                     PORTS     NAMES
56db327dd9df   hello-world   "/hello"   8 minutes ago   Exited (0) 8 minutes ago             quizzical_lalande
b946adcd8398   hello-world   "/hello"   8 minutes ago   Exited (0) 8 minutes ago             sharp_ardinghelli

C:\Users\FENITRA>