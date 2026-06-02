<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'repetiteur_app');
define('DB_PORT', 3306);
define('APP_NAME', 'Répétiteur App');
define('SESSION_TIMEOUT', 3600);
define('PASSWORD_MIN_LENGTH', 8);
define('COMMISSION_PERCENTAGE', 15);
define('MIN_PRICE', 5.00);
define('MAX_PRICE', 1000.00);
define('DEBUG_MODE', true);
define('SCHOOL_LEVELS', ['CP', 'CE1', 'CE2', 'CM1', 'CM2', '6ème', '5ème', '4ème', '3ème', '2nde', '1ère', 'Terminale']);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

define('ROOT_PATH', dirname(dirname(__FILE__)));
define('SRC_PATH', ROOT_PATH . '/src');
define('HELPERS_PATH', SRC_PATH . '/helpers');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
