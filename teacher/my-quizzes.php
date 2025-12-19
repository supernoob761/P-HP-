<?php
session_start();
include "../includes/mydatabase.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];
$teacher_name = $_SESSION['user_name'];

$query = "SELECT mq.*, qc.Catagorie 
          FROM main_quiz mq 
          LEFT JOIN quiz_cata qc ON mq.id_categorie = qc.id_catagorie
          ORDER BY mq.date_creation DESC";
$result = $conn->query($query);

$colors = ['red', 'rose', 'orange', 'amber', 'pink', 'red', 'rose', 'orange'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Quizzes</title>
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

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes shimmer {
    0% { background-position: -1000px 0; }
    100% { background-position: 1000px 0; }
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

.animate-float {
    animation: float 3s ease-in-out infinite;
}

.quiz-card {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.quiz-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: left 0.6s ease;
}

.quiz-card:hover::before {
    left: 100%;
}

.quiz-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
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

.btn-logout {
    transition: all 0.3s ease;
}

.btn-logout:hover {
    background: #7f1d1d;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(127, 29, 29, 0.3);
}

.action-btn {
    transition: all 0.3s ease;
}

.action-btn:hover {
    transform: scale(1.1);
}

.stat-item {
    transition: all 0.3s ease;
}

.quiz-card:hover .stat-item {
    transform: scale(1.05);
}

.category-badge {
    transition: all 0.3s ease;
}

.quiz-card:hover .category-badge {
    transform: scale(1.1);
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
}

.delay-1 { animation-delay: 0.1s; }
.delay-2 { animation-delay: 0.2s; }
.delay-3 { animation-delay: 0.3s; }
.delay-4 { animation-delay: 0.4s; }
.delay-5 { animation-delay: 0.5s; }
.delay-6 { animation-delay: 0.6s; }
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
<li><a href="../teacher/dashboard.php" class="nav-link flex items-center gap-2 px-6 py-3 rounded-xl text-slate-700 hover:bg-white/50 font-semibold transition-all"><i class="fas fa-home"></i> Dashboard</a></li>
<li><a href="../teacher/categories.php" class="nav-link flex items-center gap-2 px-6 py-3 rounded-xl text-slate-700 hover:bg-white/50 font-semibold transition-all"><i class="fas fa-folder"></i> Categories</a></li>
<li><a href="../teacher/my-quizzes.php" class="nav-link flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-red-600 to-red-800 text-white font-semibold shadow-lg"><i class="fas fa-clipboard-list"></i> My Quizzes</a></li>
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
<div class="flex items-center justify-between mb-12 animate-fadeInUp">
    <div>
        <h2 class="text-4xl font-extrabold text-gray-800 mb-2">
            My Quizzes <i class="fas fa-clipboard-list text-red-600"></i>
        </h2>
        <p class="text-gray-600 text-lg font-medium">Create and manage your quizzes</p>
    </div>
    <a href="create-quiz.php" class="btn-primary text-white px-8 py-4 rounded-xl font-bold flex items-center gap-3 text-lg">
        <i class="fas fa-plus"></i> Create Quiz
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
<?php 
$index = 0;
while($quiz = $result->fetch_assoc()): 
    $color = $colors[$index % count($colors)];
    $quiz_id = $quiz['id_quiz'];
    $question_count = $conn->query("SELECT COUNT(*) as total FROM questions WHERE id_quiz = $quiz_id")->fetch_assoc()['total'];
    $participant_count = $conn->query("SELECT COUNT(DISTINCT id_Student) as total FROM resultats WHERE id_quiz = $quiz_id")->fetch_assoc()['total'];
    $delay_class = 'delay-' . (($index % 6) + 1);
    $index++;
?>
<div class="quiz-card glass-effect rounded-2xl shadow-xl overflow-hidden animate-scaleIn <?php echo $delay_class; ?>">
    <div class="p-8">
        <div class="flex items-start justify-between mb-6">
            <span class="category-badge px-4 py-2 bg-gradient-to-r from-<?php echo $color; ?>-400 to-<?php echo $color; ?>-600 text-white rounded-xl text-sm font-bold shadow-lg">
                <?php echo htmlspecialchars($quiz['Catagorie'] ?? 'General'); ?>
            </span>
            <div class="flex gap-2">
                <button onclick="deleteQuiz(<?php echo $quiz_id; ?>)" class="action-btn p-3 bg-gradient-to-br from-red-50 to-red-100 rounded-xl hover:from-red-100 hover:to-red-200 shadow-md">
                    <i class="fas fa-trash text-red-600 text-lg"></i>
                </button>
                <button onclick="editQuiz(<?php echo $quiz_id; ?>)" class="action-btn p-3 bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl hover:from-amber-100 hover:to-amber-200 shadow-md">
                    <i class="fas fa-sync text-amber-600 text-lg"></i>
                </button>
            </div>
        </div>
        
        <h3 class="text-2xl font-extrabold text-gray-800 mb-3 line-clamp-2"><?php echo htmlspecialchars($quiz['quiz_title']); ?></h3>
        <p class="text-gray-600 text-sm mb-6 line-clamp-2"><?php echo htmlspecialchars($quiz['description']); ?></p>
        
        <div class="flex items-center gap-3 mb-6">
            <div class="stat-item flex items-center gap-2 bg-gradient-to-br from-red-50 to-red-100 px-4 py-3 rounded-xl flex-1">
                <div class="bg-red-500 p-2 rounded-lg">
                    <i class="fas fa-question-circle text-white text-sm"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-600 font-semibold">Questions</p>
                    <p class="text-lg font-bold text-red-600"><?php echo $question_count; ?></p>
                </div>
            </div>
            <div class="stat-item flex items-center gap-2 bg-gradient-to-br from-orange-50 to-orange-100 px-4 py-3 rounded-xl flex-1">
                <div class="bg-orange-500 p-2 rounded-lg">
                    <i class="fas fa-users text-white text-sm"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-600 font-semibold">Participants</p>
                    <p class="text-lg font-bold text-orange-600"><?php echo $participant_count; ?></p>
                </div>
            </div>
        </div>
        
        <a href="results.php" class="btn-primary block w-full py-4 text-white rounded-xl text-center font-bold text-lg">
            <i class="fas fa-chart-bar mr-2"></i> View Results
        </a>
    </div>
</div>
<?php endwhile; ?>
</div>

<?php if($result->num_rows == 0): ?>
<div class="text-center py-20 animate-fadeInUp">
    <div class="animate-float inline-block mb-6">
        <i class="fas fa-clipboard-list text-gray-300 text-8xl"></i>
    </div>
    <h3 class="text-4xl font-extrabold mb-3 bg-gradient-to-r from-red-600 to-red-800 bg-clip-text text-transparent">No quizzes yet</h3>
    <p class="text-gray-600 text-lg mb-8 font-medium">Create your first quiz to get started</p>
    <a href="create-quiz.php" class="btn-primary inline-flex items-center gap-3 text-white px-10 py-5 rounded-xl font-bold text-lg">
        <i class="fas fa-plus"></i> Create Your First Quiz
    </a>
</div>
<?php endif; ?>
</div>

<script>
function deleteQuiz(id){
    if(confirm('Are you sure you want to delete this quiz?')){
        window.location.href='../teacher/delete-quiz.php?id='+id;
    }
}
function editQuiz(id){
    window.location.href='../teacher/edit-quiz.php?id='+id;
}
</script>

</body>
</html>