<?php
require_once "db_connect.php";

$students = $conn->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $attendance = $_POST['attendance'] ?? [];
    $date = date('Y-m-d');

    // Check if session exists
    $stmt = $conn->prepare("SELECT COUNT(*) FROM attendance_sessions WHERE date=?");
    $stmt->execute([$date]);
    if ($stmt->fetchColumn() > 0) {
        die("Attendance for today has already been taken.");
    }

    // Create session
    $stmt = $conn->prepare("INSERT INTO attendance_sessions (course_id, group_id, date, opened_by, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([1, 1, $date, 1, 'open']);
    $session_id = $conn->lastInsertId();

    // Record attendance
    $stmt = $conn->prepare("INSERT INTO attendance_records (session_id, student_id, status) VALUES (?, ?, ?)");
    foreach ($attendance as $student_id => $status) {
        $stmt->execute([$session_id, $student_id, $status]);
    }

    echo "Attendance recorded!";
    exit;
}
?>

<form method="POST">
    <?php foreach($students as $s): ?>
        <label>
            <?= $s['fullname'] ?>:
            <select name="attendance[<?= $s['id'] ?>]">
                <option value="present">Present</option>
                <option value="absent">Absent</option>
            </select>
        </label><br>
    <?php endforeach; ?>
    <button type="submit">Submit Attendance</button>
</form>
