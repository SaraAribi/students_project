<?php
require_once "db_connect.php";
$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("UPDATE attendance_sessions SET status='closed' WHERE id=?");
$stmt->execute([$id]);
echo "Session closed!";
