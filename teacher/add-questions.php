<?php
session_start();
include "../includes/mydatabase.php";

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: ../teacher/my-quizzes.php");
    exit();
}

$quiz_id = (int)$_GET['id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q  = $_POST['question'];
    $o1 = $_POST['o1'];
    $o2 = $_POST['o2'];
    $o3 = $_POST['o3'];
    $o4 = $_POST['o4'];
    $correct = (int)$_POST['correct'];
    $points  = (int)$_POST['points'];

    $answers = [$o1, $o2, $o3, $o4];
    $correct_answer = $answers[$correct - 1];

    $stmt = $conn->prepare(
        "INSERT INTO questions
        (texte_question, OPTION_1, OPTION_2, OPTION_3, OPTION_4, reponse_correcte, points, id_quiz)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssssii",
        $q, $o1, $o2, $o3, $o4, $correct_answer, $points, $quiz_id
    );

    if ($stmt->execute()) {
        $message = "Question added";
    }
}

$questions = $conn->query(
    "SELECT * FROM questions WHERE id_quiz = $quiz_id ORDER BY id_question"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Questions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
<div class="max-w-4xl mx-auto p-6">
    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">Add Questions</h1>
        <a href="my-quizzes.php" class="px-4 py-2 bg-green-600 text-white rounded">Done</a>
    </div>

    <?php if($message): ?>
    <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
        <?php echo $message; ?>
    </div>
    <?php endif; ?>

    <div class="grid md:grid-cols-2 gap-6">
        <form method="POST" class="bg-white p-6 rounded shadow space-y-3">
            <textarea name="question" required class="w-full p-2 border rounded" placeholder="Question"></textarea>
            <input name="o1" required class="w-full p-2 border rounded" placeholder="Option 1">
            <input name="o2" required class="w-full p-2 border rounded" placeholder="Option 2">
            <input name="o3" required class="w-full p-2 border rounded" placeholder="Option 3">
            <input name="o4" required class="w-full p-2 border rounded" placeholder="Option 4">
            <select name="correct" class="w-full p-2 border rounded">
                <option value="1">Correct: Option 1</option>
                <option value="2">Correct: Option 2</option>
                <option value="3">Correct: Option 3</option>
                <option value="4">Correct: Option 4</option>
            </select>
            <input type="number" name="points" value="1" min="1" class="w-full p-2 border rounded">
            <button class="w-full bg-indigo-600 text-white py-2 rounded">Add Question</button>
        </form>

        <div class="bg-white p-6 rounded shadow">
            <h2 class="font-bold mb-4">Questions (<?php echo $questions->num_rows; ?>)</h2>
            <div class="space-y-3">
                <?php $i=1; while($q = $questions->fetch_assoc()): ?>
                <div class="bg-gray-50 p-3 rounded flex justify-between">
                    <div>
                        <p class="font-medium"><?php echo $i++; ?>. <?php echo htmlspecialchars($q['texte_question']); ?></p>
                        <p class="text-green-600 text-sm"><?php echo htmlspecialchars($q['reponse_correcte']); ?></p>
                    </div>
                    <a href="delete-question.php?id=<?php echo $q['id_question']; ?>&quiz=<?php echo $quiz_id; ?>" class="text-red-500">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
