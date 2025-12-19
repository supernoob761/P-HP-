<?php
$conn = new mysqli("localhost", "root", "", "QuizC0de");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
