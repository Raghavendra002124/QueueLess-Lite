
<?php

$databaseUrl = getenv("DATABASE_URL");

try {

    if ($databaseUrl) {

        $db = parse_url($databaseUrl);

        $host = $db["host"];
        $port = $db["port"] ?? 3306;
        $dbname = ltrim($db["path"], "/");
        $username = urldecode($db["user"]);
        $password = urldecode($db["pass"]);

    } else {

        // Local XAMPP database settings
        $host = "localhost";
        $port = 3306;
        $dbname = "queueless";
        $username = "root";
        $password = "";

    }

    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log($e->getMessage());
    die("Database connection failed. Please check your settings.");

}
