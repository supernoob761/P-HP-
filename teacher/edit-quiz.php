<?php
session_start();
include "../includes/mydatabase.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];

$quiz_id = $_GET['id'];

$categories = $conn->query("SELECT * FROM quiz_cata");

$quiz = $conn->query(
    "SELECT * FROM main_quiz WHERE id_quiz = $quiz_id"
)->fetch_assoc();

if (!$quiz) {
    die("Quiz not found");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $cat = $_POST['category'];
    $duration = $_POST['duration'];

    $stmt = $conn->prepare(
        // "INSERT INTO main_quiz (quiz_title, description, id_categorie, id_Student, duree_minutes, date_creation)
        //  VALUES (?, ?, ?, ?, ?, NOW())"
        "UPDATE main_quiz 
             SET quiz_title = ?, description = ?, id_categorie = ?, duree_minutes = ?
             WHERE id_quiz = ?"
    );
    $stmt->bind_param("ssiii", $title, $desc, $cat,$duration, $quiz_id);
    $stmt->execute();

    
    header("Location: ../teacher/add-questions.php?id=$quiz_id");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Quiz</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-10 bg-gray-100">
<form method="POST" class="bg-white p-6 rounded shadow max-w-lg mx-auto space-y-4">
    <h2 class="text-xl font-bold">Edit Quiz</h2>

    <input name="title"
       value="<?= htmlspecialchars($quiz['quiz_title']) ?>"
       required class="w-full p-2 border">

<textarea name="description"
          class="w-full p-2 border"><?= htmlspecialchars($quiz['description']) ?></textarea>

    <select name="category" class="w-full p-2 border">
        <?php while($c = $categories->fetch_assoc()): ?>
            <option value="<?= $c['id_catagorie'] ?>"
    <?= $c['id_catagorie'] == $quiz['id_categorie'] ? 'selected' : '' ?>>
    <?= htmlspecialchars($c['Catagorie']) ?>
</option>
        <?php endwhile; ?>
    </select>

    <input type="number" name="duration"
       value="<?= $quiz['duree_minutes'] ?>"
       required class="w-full p-2 border">

    <button class="bg-indigo-600 text-white px-4 py-2 rounded">Next → Edit Questions</button>
</form>
</body>
</html>
