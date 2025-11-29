<?php
require_once "db_connect.php";

$stmt = $conn->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Students List</h2>
<table border="1">
    <tr>
        <th>ID</th><th>Full Name</th><th>Matricule</th><th>Group</th>
    </tr>
    <?php foreach($students as $s): ?>
    <tr>
        <td><?= $s['id'] ?></td>
        <td><?= $s['fullname'] ?></td>
        <td><?= $s['matricule'] ?></td>
        <td><?= $s['group_id'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
