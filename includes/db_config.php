<?php
/**
 * Database connection settings for FreshCoop Farms.
 * This is the PHP/MySQL equivalent of a Web.config connection string.
 * Edit these four values to match your local MySQL setup (XAMPP/WAMP default
 * is host=localhost, user=root, password="").
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'freshcoop_farms');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Returns a shared mysqli connection, or null + sets $GLOBALS['db_error']
 * on failure so pages can show a friendly message instead of crashing.
 */
function getDbConnection(): ?mysqli {
    static $conn = null;
    if ($conn !== null) {
        return $conn;
    }
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            throw new Exception($conn->connect_error);
        }
        return $conn;
    } catch (Exception $e) {
        $GLOBALS['db_error'] = $e->getMessage();
        return null;
    }
}
