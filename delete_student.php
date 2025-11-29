<?php
require_once "db_connect.php";

// Fetch all students for dropdown
$allStudents = $conn->query("SELECT id, fullname FROM students")->fetchAll(PDO::FETCH_ASSOC);

$message = "";

// If delete form submitted
if (isset($_POST['delete'])) {
    $id = $_POST['student_id'];

    // Check if student exists
    $stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
    $stmt->execute([$id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($student) {
        $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
        $stmt->execute([$id]);
        $message = "Student '{$student['fullname']}' deleted successfully!";

        // Refresh the students list
        $allStudents = $conn->query("SELECT id, fullname FROM students")->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $message = "Student not found!";
    }
}
?>

<h2>Delete Student</h2>

<?php if ($message) echo "<p style='color:green;'>$message</p>"; ?>

<form method="POST">
    <label for="student_id">Select Student to Delete:</label>
    <select name="student_id" id="student_id" required>
        <option value="">-- Choose --</option>
        <?php foreach($allStudents as $s): ?>
            <option value="<?= $s['id'] ?>"><?= $s['fullname'] ?></option>
        <?php endforeach; ?>
    </select>
    <br><br>
    <button type="submit" name="delete" onclick="return confirm('Are you sure you want to delete this student?');">
        Delete Student
    </button>
</form>
