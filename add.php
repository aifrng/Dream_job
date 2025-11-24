<?php
require "config.php";

if (isset($_POST['submit'])) {

    $stmt = $conn->prepare("INSERT INTO professionals 
        (firstName, lastName, profession, age, email, contactNumber, dateAdded)
        VALUES (:firstName, :lastName, :profession, :age, :email, :contactNumber, NOW())");

    $stmt->execute([
        ':firstName' => $_POST['firstName'],
        ':lastName' => $_POST['lastName'],
        ':profession' => $_POST['profession'],
        ':age' => $_POST['age'],
        ':email' => $_POST['email'],
        ':contactNumber' => $_POST['contactNumber']
    ]);

    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add New</title>
</head>
<body>
<h2>Add New Professional</h2>

<form method="POST">
    First Name: <input type="text" name="firstName" required><br><br>
    Last Name: <input type="text" name="lastName" required><br><br>
    Profession: <input type="text" name="profession" required><br><br>
    Age: <input type="number" name="age" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Contact Number: <input type="text" name="contactNumber" required><br><br>

    <button type="submit" name="submit">Save</button>
</form>

</body>
</html>
