<?php
session_start();
include "../includes/mydatabase.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$teacher_name = $_SESSION['user_name'];

$query = "SELECT 
    r.id_resultat,
    r.score,
    r.date_passage,
    r.total_questions,
    u.user_Name,
    u.user_Email,
    q.quiz_title,
    c.Catagorie
FROM resultats r
JOIN user_table u ON r.id_Student = u.id_user
JOIN main_quiz q ON r.id_quiz = q.id_quiz
JOIN quiz_cata c ON q.id_categorie = c.id_catagorie
ORDER BY r.date_passage DESC";

$result = $conn->query($query);

$names = explode(' ', $teacher_name);
$teacher_initials = strtoupper(substr($names[0],0,1));
if(isset($names[1])) $teacher_initials .= strtoupper(substr($names[1],0,1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Results</title>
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
        transform: scale(0.95);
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

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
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

.animate-slideInRight {
    animation: slideInRight 0.5s ease-out forwards;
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

.btn-logout {
    transition: all 0.3s ease;
}

.btn-logout:hover {
    background: #7f1d1d;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(127, 29, 29, 0.3);
}

.table-row {
    transition: all 0.3s ease;
}

.table-row:hover {
    background: linear-gradient(to right, rgba(220, 38, 38, 0.05), rgba(153, 27, 27, 0.05));
    transform: translateX(4px);
}

.avatar {
    transition: all 0.3s ease;
}

.table-row:hover .avatar {
    transform: scale(1.1) rotate(5deg);
}

.status-badge {
    transition: all 0.3s ease;
}

.table-row:hover .status-badge {
    transform: scale(1.05);
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
}

.delay-1 { animation-delay: 0.1s; }
.delay-2 { animation-delay: 0.2s; }
.delay-3 { animation-delay: 0.3s; }
.delay-4 { animation-delay: 0.4s; }

thead {
    background: linear-gradient(135deg, rgba(220, 38, 38, 0.1) 0%, rgba(153, 27, 27, 0.1) 100%);
}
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
<li><a href="../teacher/my-quizzes.php" class="nav-link flex items-center gap-2 px-6 py-3 rounded-xl text-slate-700 hover:bg-white/50 font-semibold transition-all"><i class="fas fa-clipboard-list"></i> My Quizzes</a></li>
<li><a href="results.php" class="nav-link flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-red-600 to-red-800 text-white font-semibold shadow-lg"><i class="fas fa-chart-bar"></i> Results</a></li>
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
    <div class="mb-12 animate-fadeInUp">
        <h2 class="text-4xl font-extrabold text-gray-800 mb-2">
            Student Results <i class="fas fa-chart-bar text-red-600"></i>
        </h2>
        <p class="text-gray-600 text-lg font-medium">Track and analyze student performance across all quizzes</p>
    </div>

    <div class="glass-effect rounded-3xl shadow-2xl overflow-hidden animate-scaleIn delay-1">
        <div class="p-8 border-b border-slate-200 bg-gradient-to-r from-red-50 to-rose-50">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold text-slate-800 flex items-center gap-3">
                    <div class="bg-gradient-to-br from-red-600 to-red-800 p-3 rounded-xl shadow-lg">
                        <i class="fas fa-trophy text-white"></i>
                    </div>
                    Recent Results
                </h3>
                <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl shadow-md">
                    <i class="fas fa-filter text-red-600"></i>
                    <span class="text-sm font-semibold text-slate-700">All Time</span>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-8 py-5 text-left text-xs font-bold text-red-600 uppercase tracking-wider">Student</th>
                        <th class="px-8 py-5 text-left text-xs font-bold text-red-600 uppercase tracking-wider">Quiz</th>
                        <th class="px-8 py-5 text-left text-xs font-bold text-red-600 uppercase tracking-wider">Category</th>
                        <th class="px-8 py-5 text-left text-xs font-bold text-red-600 uppercase tracking-wider">Score</th>
                        <th class="px-8 py-5 text-left text-xs font-bold text-red-600 uppercase tracking-wider">Date</th>
                        <th class="px-8 py-5 text-left text-xs font-bold text-red-600 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <?php if($result->num_rows > 0): 
                        $row_index = 0;
                        while($row = $result->fetch_assoc()):
                            $percentage = ($row['score'] / $row['total_questions']) * 100;
                            $status_class = $score_class = "";
                            if ($percentage >= 90) { $status="Excellent"; $status_class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white"; $score_class="text-emerald-600"; }
                            elseif ($percentage >= 80) { $status="Good"; $status_class="bg-gradient-to-r from-green-500 to-green-600 text-white"; $score_class="text-green-600"; }
                            elseif ($percentage >= 70) { $status="Average"; $status_class="bg-gradient-to-r from-amber-500 to-amber-600 text-white"; $score_class="text-amber-600"; }
                            else { $status="Needs Support"; $status_class="bg-gradient-to-r from-red-500 to-red-600 text-white"; $score_class="text-red-600"; }

                            $names = explode(' ',$row['user_Name']);
                            $initials = strtoupper(substr($names[0],0,1));
                            if(isset($names[1])) $initials .= strtoupper(substr($names[1],0,1));

                            $colors=['red','rose','orange','amber','pink'];
                            $random_color = $colors[array_rand($colors)];

                            $date = date('M d, Y',strtotime($row['date_passage']));
                            $time = date('g:i A',strtotime($row['date_passage']));
                            
                            $delay_class = 'delay-' . (($row_index % 4) + 1);
                            $row_index++;
                        ?>
                        <tr class="table-row animate-slideInRight <?php echo $delay_class; ?>">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="avatar w-12 h-12 bg-gradient-to-br from-<?php echo $random_color; ?>-400 to-<?php echo $random_color; ?>-600 rounded-xl flex items-center justify-center text-white font-bold shadow-lg">
                                        <?php echo $initials; ?>
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 text-base"><?php echo $row['user_Name']; ?></p>
                                        <p class="text-sm text-slate-500 flex items-center gap-1">
                                            <i class="fas fa-envelope text-xs"></i>
                                            <?php echo $row['user_Email']; ?>
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <p class="font-semibold text-slate-800"><?php echo $row['quiz_title']; ?></p>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-4 py-2 bg-gradient-to-r from-red-400 to-red-600 text-white rounded-xl text-xs font-bold shadow-md">
                                    <?php echo $row['Catagorie']; ?>
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col gap-1">
                                    <span class="text-2xl font-extrabold <?php echo $score_class; ?>"><?php echo round($percentage); ?>%</span>
                                    <span class="text-xs text-slate-500 font-semibold"><?php echo $row['score']; ?> / <?php echo $row['total_questions']; ?> correct</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col gap-1">
                                    <p class="font-semibold text-slate-800 flex items-center gap-2">
                                        <i class="fas fa-calendar-alt text-red-600 text-xs"></i>
                                        <?php echo $date; ?>
                                    </p>
                                    <span class="text-xs text-slate-500 flex items-center gap-2">
                                        <i class="fas fa-clock text-xs"></i>
                                        <?php echo $time; ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="status-badge px-4 py-2 <?php echo $status_class; ?> rounded-xl text-xs font-bold shadow-lg flex items-center gap-2 w-fit">
                                    <?php if($percentage >= 80): ?>
                                        <i class="fas fa-check-circle"></i>
                                    <?php elseif($percentage >= 70): ?>
                                        <i class="fas fa-minus-circle"></i>
                                    <?php else: ?>
                                        <i class="fas fa-exclamation-circle"></i>
                                    <?php endif; ?>
                                    <?php echo $status; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-8 py-20 text-center">
                                <div class="animate-float inline-block mb-6">
                                    <i class="fas fa-inbox text-gray-300 text-8xl"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-slate-700 mb-2">No results found</h3>
                                <p class="text-slate-500">Student results will appear here once quizzes are completed</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>