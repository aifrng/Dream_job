<?php
require "config.php";

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM professionals WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: index.php");
exit();
?>
