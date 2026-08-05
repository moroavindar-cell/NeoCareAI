<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

try {

    $databaseUrl = getenv("DATABASE_URL");

    if (!$databaseUrl) {
        throw new Exception("DATABASE_URL not found");
    }

    $db = parse_url($databaseUrl);

    $host = $db["host"];
    $port = $db["port"];
    $dbname = ltrim($db["path"], "/");
    $username = $db["user"];
    $password = $db["pass"];

    $conn = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (Exception $e) {

    die("Database Error : " . $e->getMessage());

}