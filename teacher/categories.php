<?php
session_start();
include "../includes/mydatabase.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$teacher_name = $_SESSION['user_name'];
$teacher_initials = strtoupper(substr($teacher_name, 0, 1));
if (strpos($teacher_name, ' ') !== false) {
    $teacher_initials .= strtoupper(substr(explode(' ', $teacher_name)[1], 0, 1));
}

$result = $conn->query("SELECT * FROM quiz_cata");

$colors = ['red', 'rose', 'orange', 'amber', 'pink', 'red', 'rose', 'orange'];
$icons  = ['fa-book', 'fa-flask', 'fa-calculator', 'fa-globe', 'fa-laptop-code', 'fa-palette', 'fa-landmark', 'fa-language'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QuizHub - Categories</title>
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

.animate-float {
    animation: float 3s ease-in-out infinite;
}

.category-card {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.category-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
}

.category-header {
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.category-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s ease;
}

.category-card:hover .category-header::before {
    left: 100%;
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

.btn-delete {
    transition: all 0.3s ease;
}

.btn-delete:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
}

.btn-logout {
    transition: all 0.3s ease;
}

.btn-logout:hover {
    background: #7f1d1d;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(127, 29, 29, 0.3);
}

.stat-badge {
    transition: all 0.3s ease;
}

.category-card:hover .stat-badge {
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
<li><a href="../teacher/categories.php" class="nav-link flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-red-600 to-red-800 text-white font-semibold shadow-lg"><i class="fas fa-folder"></i> Categories</a></li>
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
    <div class="mb-12 flex justify-between items-center animate-fadeInUp">
        <div>
            <h2 class="text-4xl font-extrabold text-gray-800 mb-2">
                Quiz Categories <i class="fas fa-folder-open text-red-600"></i>
            </h2>
            <p class="text-gray-600 text-lg font-medium">Organize and manage your quiz collection</p>
        </div>
        <a href="create-category.php" class="btn-primary text-white px-8 py-4 rounded-xl font-bold flex items-center gap-3 text-lg">
            <i class="fas fa-plus"></i> Add New
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php
        $i=0;
        while($cat = $result->fetch_assoc()):
            $color = $colors[$i % count($colors)];
            $icon  = $icons[$i % count($icons)];
            $cat_id = $cat['id_catagorie'];
            $quiz_count = $conn->query("SELECT COUNT(*) as total FROM main_quiz WHERE id_categorie=$cat_id")->fetch_assoc()['total'];
            $student_count = $conn->query("SELECT COUNT(DISTINCT r.id_Student) FROM resultats r INNER JOIN main_quiz mq ON r.id_quiz = mq.id_quiz WHERE mq.id_categorie=$cat_id")->fetch_assoc()['COUNT(DISTINCT r.id_Student)'];
            $delay_class = 'delay-' . (($i % 6) + 1);
            $i++;
        ?>
        <div class="category-card glass-effect rounded-2xl shadow-xl overflow-hidden animate-scaleIn <?php echo $delay_class; ?>">
            <div class="category-header bg-gradient-to-br from-<?php echo $color; ?>-400 to-<?php echo $color; ?>-600 p-8 text-white relative">
                <div class="relative z-10">
                    <div class="bg-white/20 backdrop-blur-sm p-4 rounded-2xl w-fit mb-4 shadow-lg">
                        <i class="fas <?php echo $icon; ?> text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold mb-2"><?php echo htmlspecialchars($cat['Catagorie']); ?></h3>
                    <p class="text-sm opacity-90 font-medium"><?php echo htmlspecialchars($cat['description'] ?? 'No description'); ?></p>
                </div>
            </div>
            <div class="p-6">
                <div class="flex justify-between gap-4 mb-4">
                    <div class="stat-badge flex items-center gap-2 bg-gradient-to-br from-red-50 to-red-100 px-4 py-3 rounded-xl flex-1">
                        <div class="bg-red-500 p-2 rounded-lg">
                            <i class="fas fa-clipboard-list text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 font-semibold">Quizzes</p>
                            <p class="text-xl font-bold text-red-600"><?php echo $quiz_count; ?></p>
                        </div>
                    </div>
                    <div class="stat-badge flex items-center gap-2 bg-gradient-to-br from-orange-50 to-orange-100 px-4 py-3 rounded-xl flex-1">
                        <div class="bg-orange-500 p-2 rounded-lg">
                            <i class="fas fa-users text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 font-semibold">Students</p>
                            <p class="text-xl font-bold text-orange-600"><?php echo $student_count; ?></p>
                        </div>
                    </div>
                </div>
                 <div class="flex gap-3">
                    <button onclick="if(confirm('Edit this category?')) location.href='../teacher/edit-category.php?id=<?php echo $cat_id; ?>'" class="btn-delete flex-1 bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 rounded-xl font-bold shadow-lg">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </button>
                    <button onclick="if(confirm('Delete this category?')) location.href='../teacher/delete-category.php?id=<?php echo $cat_id; ?>'" class="btn-delete flex-1 bg-gradient-to-r from-red-500 to-red-600 text-white py-3 rounded-xl font-bold shadow-lg">
                        <i class="fas fa-trash-alt mr-2"></i>Delete
                    </button>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <?php if($result->num_rows==0): ?>
    <div class="text-center py-20 animate-fadeInUp">
        <div class="animate-float inline-block mb-6">
            <i class="fas fa-folder-open text-gray-300 text-8xl"></i>
        </div>
        <h3 class="text-4xl font-extrabold mb-3 bg-gradient-to-r from-red-600 to-red-800 bg-clip-text text-transparent">No categories yet</h3>
        <p class="text-gray-600 text-lg mb-8 font-medium">Create your first category to organize your quizzes</p>
        <a href="create-category.php" class="btn-primary inline-flex items-center gap-3 text-white px-10 py-5 rounded-xl font-bold text-lg">
            <i class="fas fa-plus"></i> Create First Category
        </a>
    </div>
    <?php endif; ?>
</div>
</body>
</html>