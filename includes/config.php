<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = "sql110.infinityfree.com";
$dbname = "if0_42569556_neocare";
$username = "if0_42569556";
$password = "69Jxh6VJpK8Mz";

try{

    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}catch(PDOException $e){

    die($e->getMessage());

}