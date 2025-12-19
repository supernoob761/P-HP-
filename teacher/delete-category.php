<?php
session_start();
include "../includes/mydatabase.php";

if (!isset($_GET['id'])) {
    header("Location: ../teacher/categories.php");
    exit();
}

$id = (int)$_GET['id'];
$conn->query("DELETE FROM main_quiz WHERE id_categorie = $id");
$conn->query("DELETE FROM quiz_cata WHERE id_catagorie = $id");
header("Location: ../teacher/categories.php");
exit();
