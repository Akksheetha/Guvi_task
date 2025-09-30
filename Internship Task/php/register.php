<?php
$conn = new mysqli('localhost', 'root', '', 'guvi');
$stmt = $conn->prepare("INSERT INTO users (name, email, password, age, dob, contact) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $_POST['name'], $_POST['email'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['age'], $_POST['dob'], $_POST['contact']);
$stmt->execute();
?>
