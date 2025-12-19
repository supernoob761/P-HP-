<?php
session_start();
include "../includes/mydatabase.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];


$categories = $conn->query("SELECT * FROM quiz_cata");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $cat = $_POST['category'];
    $duration = $_POST['duration'];

    $stmt = $conn->prepare(
        "INSERT INTO main_quiz (quiz_title, description, id_categorie, id_Student, duree_minutes, date_creation)
         VALUES (?, ?, ?, ?, ?, NOW())"
    );
    $stmt->bind_param("ssiii", $title, $desc, $cat, $teacher_id, $duration);
    $stmt->execute();

    $quiz_id = $stmt->insert_id;
    header("Location: ../teacher/add-questions.php?id=$quiz_id");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Quiz</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-10 bg-gray-100">
<form method="POST" class="bg-white p-6 rounded shadow max-w-lg mx-auto space-y-4">
    <h2 class="text-xl font-bold">Create Quiz</h2>

    <input name="title" placeholder="Quiz title" required class="w-full p-2 border">
    <textarea name="description" placeholder="Description" class="w-full p-2 border"></textarea>

    <select name="category" class="w-full p-2 border">
        <?php while($c = $categories->fetch_assoc()): ?>
            <option value="<?= $c['id_catagorie'] ?>">
                <?= htmlspecialchars($c['Catagorie']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <input type="number" name="duration" placeholder="Duration (minutes)" required class="w-full p-2 border">

    <button class="bg-indigo-600 text-white px-4 py-2 rounded">Next → Add Questions</button>
</form>
</body>
</html>
