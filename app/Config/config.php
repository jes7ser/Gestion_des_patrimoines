<?php
// app/Config/config.php

define('APP_NAME', 'Gestion Patrimoine Communal');
// Auto-detect BASE_URL
$scriptPath = dirname($_SERVER['SCRIPT_NAME']);
$scriptPath = str_replace('\\', '/', $scriptPath); // Windows fix
if (substr($scriptPath, -1) !== '/') {
    $scriptPath .= '/';
}
define('BASE_URL', $scriptPath);

// Database Credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_patrimoine');
define('DB_USER', 'root');
define('DB_PASS', '');

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); 

session_start();
?>
