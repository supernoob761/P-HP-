<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizHub - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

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

        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        body {
            background: linear-gradient(-45deg, #667eea, #764ba2, #f093fb, #4facfe);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .logo-container {
            animation: float 3s ease-in-out infinite;
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .animate-scaleIn {
            animation: scaleIn 0.6s ease-out forwards;
        }

        .input-field {
            transition: all 0.3s ease;
        }

        .input-field:focus {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);
        }

        .role-card {
            transition: all 0.3s ease;
        }

        .role-card:hover {
            transform: translateY(-4px);
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }

        .floating-shapes {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .shape {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .shape:nth-child(1) {
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            top: 20%;
            right: 10%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            bottom: 10%;
            left: 15%;
            animation-delay: 4s;
        }

        .shape:nth-child(4) {
            bottom: 20%;
            right: 15%;
            animation-delay: 1s;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative">
    
    <div class="floating-shapes">
        <div class="shape">
            <i class="fas fa-graduation-cap text-white text-9xl"></i>
        </div>
        <div class="shape">
            <i class="fas fa-book text-white text-7xl"></i>
        </div>
        <div class="shape">
            <i class="fas fa-award text-white text-8xl"></i>
        </div>
        <div class="shape">
            <i class="fas fa-star text-white text-6xl"></i>
        </div>
    </div>

    <div class="w-full max-w-md relative z-10">

        <div class="text-center mb-8 animate-fadeInUp">
            <div class="logo-container inline-block bg-white p-5 rounded-3xl mb-6 shadow-2xl">
                <i class="fas fa-graduation-cap text-6xl bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent"></i>
            </div>
            <h1 class="text-6xl font-extrabold text-white mb-3 drop-shadow-lg">QuizHub</h1>
            <p class="text-xl text-white font-medium drop-shadow-md">Welcome! Please login to continue ✨</p>
        </div>


        <div class="glass-card rounded-3xl shadow-2xl p-10 animate-scaleIn delay-1">
            <h2 class="text-3xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-8 text-center">Sign In</h2>
            

            <div id="errorMessage" class="hidden bg-gradient-to-r from-red-500 to-red-600 text-white px-5 py-4 rounded-2xl mb-6 shadow-lg animate-fadeInUp">
                <div class="flex items-center gap-3">
                    <i class="fas fa-exclamation-circle text-2xl"></i>
                    <span id="errorText" class="font-semibold">Invalid email or password</span>
                </div>
            </div>

            <form id="loginForm">

                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Email</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-4 text-indigo-400 text-lg"></i>
                        <input 
                            type="email" 
                            id="email"
                            class="input-field w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 font-medium"
                            placeholder="your.email@example.com"
                            required
                        >
                    </div>
                </div>


                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-4 text-indigo-400 text-lg"></i>
                        <input 
                            type="password" 
                            id="password"
                            class="input-field w-full pl-12 pr-12 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 font-medium"
                            placeholder="Enter your password"
                            required
                        >
                        <button 
                            type="button"
                            id="togglePassword"
                            class="absolute right-4 top-4 text-gray-400 hover:text-indigo-600 transition-colors"
                        >
                            <i class="fas fa-eye text-lg"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-gray-700 font-bold mb-4 text-sm uppercase tracking-wide">Login As</label>
                    <div class="flex gap-4">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="role" value="Student" class="hidden peer" checked>
                            <div class="role-card border-3 border-gray-200 rounded-2xl p-5 text-center hover:border-indigo-500 peer-checked:border-indigo-500 peer-checked:bg-gradient-to-br peer-checked:from-indigo-50 peer-checked:to-indigo-100 shadow-md hover:shadow-xl">
                                <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 p-3 rounded-xl inline-block mb-2 shadow-lg">
                                    <i class="fas fa-user-graduate text-3xl text-white"></i>
                                </div>
                                <p class="font-bold text-gray-700 text-lg">Student</p>
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="role" value="Teacher" class="hidden peer">
                            <div class="role-card border-3 border-gray-200 rounded-2xl p-5 text-center hover:border-purple-500 peer-checked:border-purple-500 peer-checked:bg-gradient-to-br peer-checked:from-purple-50 peer-checked:to-purple-100 shadow-md hover:shadow-xl">
                                <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-3 rounded-xl inline-block mb-2 shadow-lg">
                                    <i class="fas fa-chalkboard-teacher text-3xl text-white"></i>
                                </div>
                                <p class="font-bold text-gray-700 text-lg">Teacher</p>
                            </div>
                        </label>
                    </div>
                </div>

                <button 
                    type="submit"
                    class="btn-login w-full text-white py-4 rounded-xl font-bold text-lg"
                >
                    Sign In <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </form>

            <p class="text-center text-gray-600 mt-8 text-base">
                Don't have an account? 
                <a href="../auth/register.php" class="text-transparent bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text font-bold hover:from-indigo-700 hover:to-purple-700">Sign Up</a>
            </p>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.querySelector('i').classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                this.querySelector('i').classList.replace('fa-eye-slash', 'fa-eye');
            }
        });

        const loginForm = document.getElementById('loginForm');
        const errorMessage = document.getElementById('errorMessage');

        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const role = document.querySelector('input[name="role"]:checked').value;

            const formData = new FormData();
            formData.append('email', email);
            formData.append('password', password);
            formData.append('role', role);

            try {
                const response = await fetch('../auth/login_process.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    errorMessage.classList.add('hidden');
                    
                    if (role === 'Teacher') {
                        window.location.href = '../teacher/dashboard.php';
                    } else {
                        alert('no exist');
                    }
                } else {

                    document.getElementById('errorText').textContent = result.message || 'Invalid email or password';
                    errorMessage.classList.remove('hidden');
                }
            } catch (error) {

                document.getElementById('errorText').textContent = 'An error occurred. Please try again.';
                errorMessage.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>