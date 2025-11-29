<?php
require_once "config.php";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    file_put_contents("db_error.log", $e->getMessage(), FILE_APPEND);
    die("Connection failed: " . $e->getMessage());
}
