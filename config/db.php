<?php
/**
 * Database Configuration for Hotel Shree Ram Village
 * Default settings are pre-configured for XAMPP / phpMyAdmin (localhost).
 * Update DB_HOST, DB_NAME, DB_USER, DB_PASS if deploying to live hosting.
 */

define('DB_HOST', getenv('SRV_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('SRV_DB_PORT') ?: '3306');
define('DB_NAME', getenv('SRV_DB_NAME') ?: 'shreeramvillage');
define('DB_USER', getenv('SRV_DB_USER') ?: 'root');
define('DB_PASS', getenv('SRV_DB_PASS') !== false ? getenv('SRV_DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Returns a shared PDO instance or null if database is not yet initialized.
 *
 * @param string|null $errorMessage Populated if connection fails.
 * @return PDO|null
 */
function getDbConnection(&$errorMessage = null)
{
    static $pdo = null;
    static $checked = false;

    if ($checked) {
        return $pdo;
    }

    $checked = true;
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        $errorMessage = $e->getMessage();
        $pdo = null;
    }

    return $pdo;
}
