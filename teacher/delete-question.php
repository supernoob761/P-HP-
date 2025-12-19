<?php
session_start();
include "../includes/mydatabase.php";

if (!isset($_GET['id'], $_GET['quiz'])) {
    header("Location: ../teacher/my-quizzes.php");
    exit();
}

$id = (int)$_GET['id'];
$quiz = (int)$_GET['quiz'];

$conn->query("DELETE FROM questions WHERE id_question = $id");

header("Location: ../teacher/add-questions.php?id=$quiz");
exit();
