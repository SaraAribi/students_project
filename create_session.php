<?php
require_once "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = $_POST['course_id'];
    $group_id = $_POST['group_id'];
    $prof_id = $_POST['prof_id'];
    $date = date('Y-m-d');

    $stmt = $conn->prepare("INSERT INTO attendance_sessions (course_id, group_id, date, opened_by, status) VALUES (?, ?, ?, ?, 'open')");
    $stmt->execute([$course_id, $group_id, $date, $prof_id]);
    echo "Session created! ID: " . $conn->lastInsertId();
    exit;
}
?>

<form method="POST">
    Course ID: <input type="text" name="course_id"><br>
    Group ID: <input type="text" name="group_id"><br>
    Professor ID: <input type="text" name="prof_id"><br>
    <button type="submit">Create Session</button>
</form>
