<?php
session_start();
include "../includes/mydatabase.php";

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Teacher') {
    header("Location: ../auth/login.php");
    exit();
}

$teacher_name = $_SESSION['user_name'];

$total_quizzes = $conn->query("SELECT COUNT(*) as total FROM main_quiz")->fetch_assoc()['total'];
$total_categories = $conn->query("SELECT COUNT(*) as total FROM quiz_cata")->fetch_assoc()['total'];
$active_students = $conn->query("SELECT COUNT(DISTINCT id_Student) as total FROM resultats")->fetch_assoc()['total'];
$success_rate = round($conn->query("SELECT AVG((score / total_questions) * 100) as avg_rate FROM resultats WHERE total_questions > 0")->fetch_assoc()['avg_rate'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QuizHub - Teacher Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes gradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.animate-fadeInUp {
    animation: fadeInUp 0.6s ease-out forwards;
}

.animate-slideInDown {
    animation: slideInDown 0.5s ease-out forwards;
}

.animate-scaleIn {
    animation: scaleIn 0.5s ease-out forwards;
}

.stat-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.gradient-bg {
    background: linear-gradient(-45deg, #dc2626, #991b1b, #ef4444, #b91c1c);
    background-size: 400% 400%;
    animation: gradient 15s ease infinite;
}

.glass-effect {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.nav-link {
    position: relative;
    overflow: hidden;
}

.nav-link::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 3px;
    background: linear-gradient(90deg, #dc2626, #991b1b);
    transition: width 0.3s ease;
}

.nav-link:hover::before {
    width: 100%;
}

.btn-primary {
    background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(220, 38, 38, 0.4);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(220, 38, 38, 0.6);
}

.btn-secondary {
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    border-color: #dc2626;
    color: #dc2626;
}

.btn-logout {
    transition: all 0.3s ease;
}

.btn-logout:hover {
    background: #7f1d1d;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(127, 29, 29, 0.3);
}

.icon-wrapper {
    transition: all 0.3s ease;
}

.stat-card:hover .icon-wrapper {
    transform: scale(1.1) rotate(5deg);
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
}

.delay-1 { animation-delay: 0.1s; }
.delay-2 { animation-delay: 0.2s; }
.delay-3 { animation-delay: 0.3s; }
.delay-4 { animation-delay: 0.4s; }
</style>
</head>
<body>
<nav class="glass-effect sticky top-0 z-50 shadow-lg animate-slideInDown">
<div class="max-w-7xl mx-auto px-6 py-4">
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="bg-gradient-to-br from-red-600 to-red-800 p-3 rounded-xl shadow-lg transform hover:scale-110 transition-transform">
<i class="fas fa-graduation-cap text-white text-2xl"></i>
</div>
<h1 class="text-3xl font-extrabold bg-gradient-to-r from-red-600 to-red-800 bg-clip-text text-transparent">QuizHub</h1>
</div>
<ul class="flex gap-2">
<li><a href="../teacher/dashboard.php" class="nav-link flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-red-600 to-red-800 text-white font-semibold shadow-lg"><i class="fas fa-home"></i> Dashboard</a></li>
<li><a href="../teacher/categories.php" class="nav-link flex items-center gap-2 px-6 py-3 rounded-xl text-slate-700 hover:bg-white/50 font-semibold transition-all"><i class="fas fa-folder"></i> Categories</a></li>
<li><a href="../teacher/my-quizzes.php" class="nav-link flex items-center gap-2 px-6 py-3 rounded-xl text-slate-700 hover:bg-white/50 font-semibold transition-all"><i class="fas fa-clipboard-list"></i> My Quizzes</a></li>
<li><a href="results.php" class="nav-link flex items-center gap-2 px-6 py-3 rounded-xl text-slate-700 hover:bg-white/50 font-semibold transition-all"><i class="fas fa-chart-bar"></i> Results</a></li>
</ul>
<div class="flex items-center gap-4">
<div class="text-right">
<p class="text-sm font-bold text-slate-800"><?php echo htmlspecialchars($teacher_name); ?></p>
<p class="text-xs text-slate-500 font-medium">Teacher</p>
</div>
<div class="w-12 h-12 rounded-full bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center text-white font-bold text-lg shadow-lg transform hover:scale-110 transition-transform">
<?php echo strtoupper(substr($teacher_name, 0, 1)); ?>
</div>
<a href="../auth/logout.php" class="btn-logout bg-red-900 text-white px-4 py-2 rounded-xl font-semibold flex items-center gap-2 shadow-lg">
<i class="fas fa-sign-out-alt"></i> Logout
</a>
</div>
</div>
</div>
</nav>

<div class="max-w-7xl mx-auto px-6 py-12">
<div class="animate-fadeInUp">
<h2 class="text-4xl font-extrabold text-gray-800 mb-4">
Welcome back, <span class="bg-gradient-to-r from-red-600 to-red-800 bg-clip-text text-transparent"><?php echo htmlspecialchars($teacher_name); ?></span>!
</h2>
<p class="text-gray-600 text-lg mb-10 font-medium">Here's an overview of all quizzes in the system</p>
</div>

<div class="flex gap-4 mb-12 animate-fadeInUp delay-1">
<a href="create-quiz.php" class="btn-primary text-white px-8 py-4 rounded-xl font-bold flex items-center gap-3 text-lg">
<i class="fas fa-plus"></i> Create New Quiz
</a>
<a href="create-category.php" class="btn-secondary glass-effect text-gray-700 px-8 py-4 rounded-xl border-2 border-gray-300 font-bold flex items-center gap-3 text-lg">
<i class="fas fa-folder-plus"></i> New Category
</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
<div class="stat-card glass-effect rounded-2xl p-8 shadow-xl animate-scaleIn delay-1">
<div class="icon-wrapper bg-gradient-to-br from-red-400 to-red-600 p-4 rounded-2xl w-fit mb-6 shadow-lg">
<i class="fas fa-book text-white text-3xl"></i>
</div>
<p class="text-gray-600 text-sm mb-2 font-semibold uppercase tracking-wider">Total Quizzes</p>
<p class="text-5xl font-extrabold bg-gradient-to-r from-red-600 to-red-400 bg-clip-text text-transparent"><?php echo $total_quizzes; ?></p>
</div>

<div class="stat-card glass-effect rounded-2xl p-8 shadow-xl animate-scaleIn delay-2">
<div class="icon-wrapper bg-gradient-to-br from-rose-400 to-rose-600 p-4 rounded-2xl w-fit mb-6 shadow-lg">
<i class="fas fa-folder text-white text-3xl"></i>
</div>
<p class="text-gray-600 text-sm mb-2 font-semibold uppercase tracking-wider">Categories</p>
<p class="text-5xl font-extrabold bg-gradient-to-r from-rose-600 to-rose-400 bg-clip-text text-transparent"><?php echo $total_categories; ?></p>
</div>

<div class="stat-card glass-effect rounded-2xl p-8 shadow-xl animate-scaleIn delay-3">
<div class="icon-wrapper bg-gradient-to-br from-orange-400 to-orange-600 p-4 rounded-2xl w-fit mb-6 shadow-lg">
<i class="fas fa-users text-white text-3xl"></i>
</div>
<p class="text-gray-600 text-sm mb-2 font-semibold uppercase tracking-wider">Active Students</p>
<p class="text-5xl font-extrabold bg-gradient-to-r from-orange-600 to-orange-400 bg-clip-text text-transparent"><?php echo $active_students; ?></p>
</div>

<div class="stat-card glass-effect rounded-2xl p-8 shadow-xl animate-scaleIn delay-4">
<div class="icon-wrapper bg-gradient-to-br from-amber-400 to-amber-600 p-4 rounded-2xl w-fit mb-6 shadow-lg">
<i class="fas fa-chart-line text-white text-3xl"></i>
</div>
<p class="text-gray-600 text-sm mb-2 font-semibold uppercase tracking-wider">Success Rate</p>
<p class="text-5xl font-extrabold bg-gradient-to-r from-amber-600 to-amber-400 bg-clip-text text-transparent"><?php echo $success_rate; ?>%</p>
</div>
</div>
</div>
</body>
</html>