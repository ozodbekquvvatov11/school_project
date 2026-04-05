<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | School Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
</head>
<body class="bg-slate-900 h-screen w-full flex items-center justify-center">

    <div class="bg-white p-10 rounded-xl shadow-2xl w-full max-w-sm">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-slate-800">Welcome Back</h1>
            <p class="text-slate-500 text-sm mt-2">Sign in to access your dashboard</p>
        </div>

        <div id="error-alert" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline" id="error-message"></span>
        </div>

        <form id="loginForm" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                <input type="email" id="email" name="email" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="admin@school.com" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" id="password" name="password" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Enter your password" required>
            </div>

            <button type="submit" id="submitBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-md transition transform active:scale-95 flex justify-center items-center">
                <span>Sign In</span>
                <svg id="spinner" class="animate-spin ml-2 h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>

            <div class="mt-4 p-3 bg-slate-50 border border-slate-100 rounded-lg text-center">
                <p class="text-xs text-slate-500 mb-1">Demo Credentials:</p>
                <p class="text-sm font-mono text-slate-700 font-bold">admin@school.com</p>
                <p class="text-sm font-mono text-slate-700 font-bold">password</p>
            </div>
        </form>

        <div class="mt-6 text-center">
            <p class="text-xs text-slate-400">
                School Management System &copy; <?php echo e(date('Y')); ?>

            </p>
        </div>
    </div>

    <script>
        // Redirect if already authenticated
        if (localStorage.getItem('school_token')) {
            window.location.href = '/admin/dashboard';
        }

        const form = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        const alertBox = document.getElementById('error-alert');
        const errorMsg = document.getElementById('error-message');

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75');
            spinner.classList.remove('hidden');
            alertBox.classList.add('hidden');

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            try {
                const response = await axios.post('/api/login', {
                    email: email,
                    password: password
                });

                if (response.data.token) {
                    localStorage.setItem('school_token', response.data.token);
                    
                    if (response.data.user) {
                        localStorage.setItem('user_info', JSON.stringify(response.data.user));
                    }
                    
                    window.location.href = '/admin/dashboard';
                }

            } catch (error) {
                alertBox.classList.remove('hidden');
                
                if (error.response && error.response.data && error.response.data.message) {
                    errorMsg.innerText = error.response.data.message;
                } else {
                    errorMsg.innerText = 'Login failed. Please check your credentials.';
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-75');
                spinner.classList.add('hidden');
            }
        });
    </script>
</body>
</html><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>