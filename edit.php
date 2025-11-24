<?php
require "config.php";

$id = $_GET['id'];

// Fetch current record
$stmt = $conn->prepare("SELECT * FROM professionals WHERE id = :id");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    die("Record not found.");
}

if (isset($_POST['update'])) {

    $stmt = $conn->prepare("UPDATE professionals SET 
        firstName = :firstName,
        lastName = :lastName,
        profession = :profession,
        age = :age,
        email = :email,
        contactNumber = :contactNumber
        WHERE id = :id");

    $stmt->execute([
        ':firstName' => $_POST['firstName'],
        ':lastName' => $_POST['lastName'],
        ':profession' => $_POST['profession'],
        ':age' => $_POST['age'],
        ':email' => $_POST['email'],
        ':contactNumber' => $_POST['contactNumber'],
        ':id' => $id
    ]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>
</head>
<body>

<h2>Edit Professional</h2>

<form method="POST">
    First Name: <input type="text" name="firstName" value="<?= $row['firstName'] ?>" required><br><br>
    Last Name: <input type="text" name="lastName" value="<?= $row['lastName'] ?>" required><br><br>
    Profession: <input type="text" name="profession" value="<?= $row['profession'] ?>" required><br><br>
    Age: <input type="number" name="age" value="<?= $row['age'] ?>" required><br><br>
    Email: <input type="email" name="email" value="<?= $row['email'] ?>" required><br><br>
    Contact Number: <input type="text" name="contactNumber" value="<?= $row['contactNumber'] ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
