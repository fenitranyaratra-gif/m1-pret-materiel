
<?php
const NOM_APPLICATION = 'Prêt de matériel';
define('RACINE', dirname(__DIR__));

if (!defined('DB_FILE')) {
    define(
        'DB_FILE',
        getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite'
    );
}
