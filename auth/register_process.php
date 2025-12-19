<?php
include "../includes/mydatabase.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

$check = $conn->prepare("SELECT id_user FROM user_table WHERE user_Email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("Email already exists");
}

$stmt = $conn->prepare("
INSERT INTO user_table (user_Name, user_Email, user_PassWord, user_Role)
VALUES (?, ?, ?, ?)
");

$stmt->bind_param("ssss", $name, $email, $password, $role);
$stmt->execute();

header("Location: ../auth/login.php");
exit;
?>
