<?php
session_start();
include "../includes/mydatabase.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM quiz_cata WHERE id_catagorie = $id");
$category = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['cat_name']);
    $desc = trim($_POST['description']);

    if ($name) {
        $stmt = $conn->prepare("UPDATE quiz_cata 
             SET Catagorie = ?, description = ?
             WHERE id_catagorie = ?");
        $stmt->bind_param("ssi", $name, $desc, $id);
        if ($stmt->execute()) {
            header("Location: ../teacher/categories.php");
            exit();
        } else {
            $error = "DB error: " . $stmt->error;
        }
    } else {
        $error = "Category name required";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Category</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">

<div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Edit Category</h2>
    <?php if(!empty($error)): ?>
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
      <input name="cat_name"
       value="<?= htmlspecialchars($category['Catagorie']) ?>"
       class="w-full px-4 py-2 border mb-4 rounded"
       required>
        <textarea name="description" placeholder="Description (optional)" class="w-full px-4 py-2 border mb-6 rounded"><?= htmlspecialchars($category['description']) ?></textarea>
        <button class="w-full bg-indigo-600 text-white py-3 rounded font-bold hover:bg-indigo-700"><i class="fas fa-plus mr-2"></i>Update</button>
    </form>

    <p class="text-center mt-6 text-gray-600">
        <a href="categories.php" class="text-indigo-600 hover:text-indigo-700">&larr; Back to Categories</a>
    </p>
</div>

</body>
</html>
