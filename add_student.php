<?php
require_once "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $matricule = $_POST['matricule'] ?? '';
    $group_id = $_POST['group_id'] ?? '';

    if ($fullname && $matricule && $group_id) {
        $stmt = $conn->prepare("INSERT INTO students (fullname, matricule, group_id) VALUES (?, ?, ?)");
        $stmt->execute([$fullname, $matricule, $group_id]);
        echo "Student Added Successfully!";
    } else {
        echo "Please fill all fields.";
    }
    exit;
}
?>

<form method="POST">
    Full Name: <input type="text" name="fullname"><br>
    Matricule: <input type="text" name="matricule"><br>
    Group ID: <input type="text" name="group_id"><br>
    <button type="submit">Add Student</button>
</form>
