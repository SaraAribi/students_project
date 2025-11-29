<?php
require_once "db_connect.php"; // your DB connection

// Get date from query parameter, default to today if not provided
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Prepare & execute query
$stmt = $conn->prepare("SELECT student_id, status FROM attendance WHERE date = :date");
$stmt->execute(['date' => $date]);

$attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Return JSON
header('Content-Type: application/json');
echo json_encode($attendance);
