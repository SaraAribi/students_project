<?php
require_once "db_connect.php";

// Fetch all students for dropdown
$allStudents = $conn->query("SELECT id, fullname FROM students")->fetchAll(PDO::FETCH_ASSOC);

// Initialize variables
$selectedStudent = null;
$message = "";

// If a student is selected from dropdown
if (isset($_POST['student_id'])) {
    $studentId = $_POST['student_id'];

    // Fetch student info
    $stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
    $stmt->execute([$studentId]);
    $selectedStudent = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$selectedStudent) {
        $message = "Student not found!";
    }
}

// If update form submitted
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $fullname = $_POST['fullname'];
    $matricule = $_POST['matricule'];
    $group_id = $_POST['group_id'];

    $stmt = $conn->prepare("UPDATE students SET fullname=?, matricule=?, group_id=? WHERE id=?");
    $stmt->execute([$fullname, $matricule, $group_id, $id]);
    $message = "Student updated successfully!";
    
    // Refresh the selected student info
    $stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
    $stmt->execute([$id]);
    $selectedStudent = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h2>Update Student</h2>

<?php if ($message) echo "<p style='color:green;'>$message</p>"; ?>

<!-- Select student -->
<form method="POST">
    <label for="student_id">Select Student:</label>
    <select name="student_id" id="student_id" onchange="this.form.submit()">
        <option value="">-- Choose --</option>
        <?php foreach($allStudents as $s): ?>
            <option value="<?= $s['id'] ?>" <?= (isset($selectedStudent) && $selectedStudent['id']==$s['id']) ? "selected" : "" ?>>
                <?= $s['fullname'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<?php if ($selectedStudent): ?>
<form method="POST">
    <input type="hidden" name="id" value="<?= $selectedStudent['id'] ?>">
    <label>Full Name:</label>
    <input type="text" name="fullname" value="<?= $selectedStudent['fullname'] ?>"><br>
    
    <label>Matricule:</label>
    <input type="text" name="matricule" value="<?= $selectedStudent['matricule'] ?>"><br>
    
    <label>Group ID:</label>
    <input type="text" name="group_id" value="<?= $selectedStudent['group_id'] ?>"><br>
    
    <button type="submit" name="update">Update Student</button>
</form>
<?php endif; ?>
