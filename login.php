<?php 
include 'config/database.php';

// If already logged in, redirect to dashboard
if (is_logged_in()) {
    $user = get_current_user();
    if ($user && $user['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: dashboard/profile.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JobHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="bg-white rounded-lg shadow-md w-full max-w-md p-8">
            <h2 class="text-3xl font-bold text-center mb-6">Login to JobHub</h2>

            <form id="loginForm" class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Email</label>
                    <input type="email" id="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="your@email.com">
                    <p id="emailError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="Password">
                    <p id="passwordError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <div id="alertBox" class="hidden p-4 rounded text-sm"></div>

                <button type="submit" id="submitBtn" class="w-full bg-blue-600 text-white py-2 rounded-lg font-bold hover:bg-blue-700 transition">
                    <span id="btnText">Login</span>
                    <span id="spinner" class="hidden">⏳ Logging in...</span>
                </button>
            </form>

            <p class="text-center mt-4">Don't have account? <a href="register.php" class="text-blue-600 hover:underline">Register</a></p>
        </div>
    </div>

    <script>
        const form = document.getElementById('loginForm');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const alertBox = document.getElementById('alertBox');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const spinner = document.getElementById('spinner');

        const validators = {
            email: (value) => {
                const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return regex.test(value) ? [] : ['Invalid email address'];
            },
            password: (value) => {
                return value && value.length > 0 ? [] : ['Password is required'];
            }
        };

        emailInput.addEventListener('blur', () => {
            const errors = validators.email(emailInput.value);
            document.getElementById('emailError').textContent = errors.join(', ');
            emailInput.classList.toggle('border-red-500', errors.length > 0);
        });

        passwordInput.addEventListener('blur', () => {
            const errors = validators.password(passwordInput.value);
            document.getElementById('passwordError').textContent = errors.join(', ');
            passwordInput.classList.toggle('border-red-500', errors.length > 0);
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const emailErrors = validators.email(emailInput.value);
            const passwordErrors = validators.password(passwordInput.value);

            if (emailErrors.length > 0 || passwordErrors.length > 0) {
                showAlert('Please fix the errors above', 'error');
                return;
            }

            submitBtn.disabled = true;
            btnText.classList.add('hidden');
            spinner.classList.remove('hidden');

            const formData = new FormData();
            formData.append('email', emailInput.value);
            formData.append('password', passwordInput.value);

            try {
                const response = await fetch('api/login.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin' // Important: keep session cookies
                });

                const data = await response.json();

                if (data.success) {
                    showAlert('Login successful! Redirecting...', 'success');
                    
                    // Wait a moment then redirect with full path
                    setTimeout(() => {
                        // Use absolute path to ensure session is maintained
                        window.location.href = data.data.redirect;
                    }, 800);
                } else {
                    showAlert(data.message, 'error');
                    submitBtn.disabled = false;
                    btnText.classList.remove('hidden');
                    spinner.classList.add('hidden');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Login failed. Please try again.', 'error');
                submitBtn.disabled = false;
                btnText.classList.remove('hidden');
                spinner.classList.add('hidden');
            }
        });

        function showAlert(msg, type) {
            alertBox.textContent = msg;
            alertBox.className = 'p-4 rounded text-sm ' + 
                (type === 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700');
            alertBox.classList.remove('hidden');
        }
    </script>
</body>
</html>