<?php
$conn = new mysqli('localhost', 'root', '', 'guvi');
$stmt = $conn->prepare("SELECT password FROM users WHERE email=?");
$stmt->bind_param("s", $_POST['email']);
$stmt->execute();
$stmt->bind_result($hashed_pw);
$stmt->fetch();
if(password_verify($_POST['password'], $hashed_pw)) {
    echo "success";
    // Redis session set logic here
} else {
    echo "failure";
}
?>
