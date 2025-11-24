<?php
require "config.php";

// Fetch all records
$stmt = $conn->prepare("SELECT * FROM professionals ORDER BY id DESC");
$stmt->execute();
$professionals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Professionals</title>
</head>
<body>
<h2>Professionals</h2>

<a href="add.php">Add New Professional</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Profession</th>
        <th>Age</th>
        <th>Email</th>
        <th>Contact Number</th>
        <th>Date Added</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($professionals as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['firstName'] ?></td>
            <td><?= $row['lastName'] ?></td>
            <td><?= $row['profession'] ?></td>
            <td><?= $row['age'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['contactNumber'] ?></td>
            <td><?= $row['dateAdded'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> | 
                <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this record?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
