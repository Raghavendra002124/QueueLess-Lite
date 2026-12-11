<?php
date_default_timezone_set('Asia/Kolkata');

$databaseUrl = getenv("DATABASE_URL");

try {

    if (getenv("DB_HOST")) {

        // Render / TiDB Cloud settings
        $host = getenv("DB_HOST");
        $port = getenv("DB_PORT") ?: 4000;
        $dbname = getenv("DB_NAME") ?: "queueless";
        $username = getenv("DB_USER");
        $password = getenv("DB_PASS");

    } elseif ($databaseUrl) {

        // DATABASE_URL support
        $db = parse_url($databaseUrl);

        $host = $db["host"];
        $port = $db["port"] ?? 3306;
        $dbname = ltrim($db["path"], "/");
        $username = urldecode($db["user"]);
        $password = urldecode($db["pass"]);

    } else {

        // Local XAMPP settings
        $host = "localhost";
        $port = 3306;
        $dbname = "queueless";
        $username = "root";
        $password = "";

    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ];

    // Enable SSL when a CA certificate is configured
    $sslCa = getenv("DB_SSL_CA");

    if ($sslCa && file_exists($sslCa)) {

        $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;

    }

    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        $options
    );
    // Set database session timezone to Indian Standard Time
    $conn->exec("SET time_zone = '+05:30'");

} catch (PDOException $e) {

    error_log($e->getMessage());
    die("Database connection failed. Please check your settings.");

}
