<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحة الدخول والتسجيل</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f6f8fc;
            background-size: cover;
            background-position: center;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .overlay {
            position: fixed;
                        background-color: #f6f8fc;

            inset: 0;
            background: rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(8px);
            z-index: 10;
        }
        .hidden-form {
                        background-color: #f6f8fc;

            display: none;
        }
    </style>
</head>
<body>

    <div class="overlay"></div>

    <div class="relative z-20 w-full max-w-[480px] bg-white rounded-[40px] p-10 shadow-2xl mx-4">

        <button class="absolute top-8 right-8 text-gray-800 hover:opacity-70 transition-opacity">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="flex bg-[#F3EBE1] rounded-full p-1.5 mb-10">
            <button id="loginTab" onclick="switchForm('login')" class="flex-1 py-3 text-[17px] font-medium text-[#4A3B2A] transition-all duration-300">Log in</button>
            <button id="registerTab" onclick="switchForm('register')" class="flex-1 py-3 text-[17px] font-semibold text-[#4A3B2A] bg-white rounded-full shadow-sm transition-all duration-300">Register</button>
        </div>

        <form action="model/users/select_users.php" method="POST"  id="loginForm" class="space-y-6 hidden-form">
            <div>
                <label class="block text-[#4A3B2A] text-[15px] font-medium mb-2 ml-1">Email</label>
                <input type="email" name="email" placeholder="Enter your email"
                    class="w-full h-14 px-5 bg-[#FBF8F5] border border-[#E8DFC2] rounded-[20px] focus:outline-none focus:ring-2 focus:ring-[#7D6348] transition-all">
            </div>

            <div>
                <div class="flex justify-between items-center mb-2 ml-1">
                    <label class="block text-[#4A3B2A] text-[15px] font-medium">Password</label>
                    <a href="#" class="text-[#7D6348] text-[13px] font-medium hover:underline">Forgot?</a>
                </div>
                <input type="password" name="password"  placeholder="••••••••"
                    class="w-full h-14 px-5 bg-[#FBF8F5] border border-[#E8DFC2] rounded-[20px] focus:outline-none focus:ring-2 focus:ring-[#7D6348] transition-all">
            </div>

            <button type="submit" class="w-full h-16 bg-[#7D6348] text-white text-[18px] font-semibold rounded-full mt-4 hover:bg-[#6A533D] transition-colors shadow-lg active:scale-[0.98]">
                Sign in
            </button>
        </form>

        <!-- فورم إنشاء حساب (Register) -->
<form action="model/users/insert_users.php" method="POST" id="registerForm" class="space-y-6">
    <div>
        <label class="block text-[#4A3B2A] text-[15px] font-medium mb-2 ml-1">Name</label>
        <input type="text" name="name" placeholder="Your full name" required
            class="w-full h-14 px-5 bg-[#FBF8F5] border border-[#E8DFC2] rounded-[20px] focus:outline-none focus:ring-2 focus:ring-[#7D6348] transition-all">
    </div>

    <div>
        <label class="block text-[#4A3B2A] text-[15px] font-medium mb-2 ml-1">Email</label>
        <input type="email" name="email" placeholder="example@mail.com" required
            class="w-full h-14 px-5 bg-[#FBF8F5] border border-[#E8DFC2] rounded-[20px] focus:outline-none focus:ring-2 focus:ring-[#7D6348] transition-all">
    </div>

    <div>
        <label class="block text-[#4A3B2A] text-[15px] font-medium mb-2 ml-1">Password</label>
        <input type="password" name="password" placeholder="Create password" required
            class="w-full h-14 px-5 bg-[#FBF8F5] border border-[#E8DFC2] rounded-[20px] focus:outline-none focus:ring-2 focus:ring-[#7D6348] transition-all">
    </div>

    <button type="submit" class="w-full h-16 bg-[#7D6348] text-white text-[18px] font-semibold rounded-full mt-4 hover:bg-[#6A533D] transition-colors shadow-lg active:scale-[0.98]">
        Create Account
    </button>
</form>

    </div>

    <script>
        function switchForm(type) {
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const loginTab = document.getElementById('loginTab');
            const registerTab = document.getElementById('registerTab');

            if (type === 'login') {
                loginForm.classList.remove('hidden-form');
                registerForm.classList.add('hidden-form');

                loginTab.classList.add('bg-white', 'rounded-full', 'shadow-sm', 'font-semibold');
                loginTab.classList.remove('font-medium');

                registerTab.classList.remove('bg-white', 'rounded-full', 'shadow-sm', 'font-semibold');
                registerTab.classList.add('font-medium');
            } else {
                registerForm.classList.remove('hidden-form');
                loginForm.classList.add('hidden-form');

                registerTab.classList.add('bg-white', 'rounded-full', 'shadow-sm', 'font-semibold');
                registerTab.classList.remove('font-medium');

                loginTab.classList.remove('bg-white', 'rounded-full', 'shadow-sm', 'font-semibold');
                loginTab.classList.add('font-medium');
            }
        }
    </script>
</body>
</html>
