<?php
require_once "db_connect.php"; // Connects to your DB

// Fetch students from DB
$stmt = $conn->query("SELECT id, fullname, matricule, group_id FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Return JSON
header('Content-Type: application/json');
echo json_encode($students);
?>
