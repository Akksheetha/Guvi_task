<?php
$conn = new mysqli('localhost', 'root', '', 'guvi');
// To fetch (GET):
$stmt = $conn->prepare("SELECT name, age, dob, contact FROM users WHERE email=?");
$stmt->bind_param("s", $_POST['email']);
$stmt->execute();
$stmt->bind_result($name, $age, $dob, $contact);
$stmt->fetch();
echo json_encode(array('name'=>$name, 'age'=>$age, 'dob'=>$dob, 'contact'=>$contact));

// To update (POST):
if(isset($_POST['name'])) {
  $stmt = $conn->prepare("UPDATE users SET name=?, age=?, dob=?, contact=? WHERE email=?");
  $stmt->bind_param("sssss", $_POST['name'], $_POST['age'], $_POST['dob'], $_POST['contact'], $_POST['email']);
  $stmt->execute();
}
?>
