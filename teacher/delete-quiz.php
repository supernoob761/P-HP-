<?php
session_start();
include "../includes/mydatabase.php";

if (!isset($_GET['id'])) {
    header("Location: ../teacher/my-quizzes.php");
    exit();
}

$quiz_id = $_GET['id'];

$conn->query("DELETE FROM questions WHERE id_quiz = $quiz_id");

$conn->query("DELETE FROM main_quiz WHERE id_quiz = $quiz_id");

header("Location: ../teacher/my-quizzes.php");
exit();
