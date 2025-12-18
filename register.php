
<?php include 'config/database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - JobHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="bg-white rounded-lg shadow-md w-full max-w-md p-8">
            <h2 class="text-3xl font-bold text-center mb-6">Create Account</h2>

            <form id="registerForm" class="space-y-4">
                <!-- Name -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Full Name</label>
                    <input type="text" id="name" name="name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="John Doe">
                    <p id="nameError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Email</label>
                    <input type="email" id="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="you@example.com">
                    <p id="emailError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Phone Number</label>
                    <input type="text" id="phone" name="phone" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="1234567890">
                    <p id="phoneError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <!-- Skills -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Skills (comma-separated)</label>
                    <textarea id="skills" name="skills" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="PHP, JavaScript, MySQL" rows="3"></textarea>
                    <p id="skillsError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="Min 8 characters">
                    <p id="passwordError" class="text-red-600 text-sm mt-1"></p>
                    <div id="passwordStrength" class="mt-2 flex gap-1">
                        <div class="h-1 flex-1 bg-gray-300 rounded"></div>
                        <div class="h-1 flex-1 bg-gray-300 rounded"></div>
                        <div class="h-1 flex-1 bg-gray-300 rounded"></div>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="Confirm password">
                    <p id="confirmError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <!-- Alert Messages -->
                <div id="successAlert" class="hidden bg-green-100 text-green-700 p-4 rounded"></div>
                <div id="errorAlert" class="hidden bg-red-100 text-red-700 p-4 rounded"></div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-bold hover:bg-blue-700 transition">Register</button>
            </form>

            <p class="text-center mt-4">Already have an account? <a href="login.php" class="text-blue-600 hover:underline">Login</a></p>
        </div>
    </div>

    <script>
        const form = document.getElementById('registerForm');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const skillsInput = document.getElementById('skills');
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirmPassword');
        const successAlert = document.getElementById('successAlert');
        const errorAlert = document.getElementById('errorAlert');

        // Validation Functions
        const validators = {
            name: (value) => {
                const error = [];
                if (!value || value.trim().length < 3) error.push('Name must be at least 3 characters');
                if (!/^[a-zA-Z\s]+$/.test(value)) error.push('Name should only contain letters');
                return error;
            },
            email: (value) => {
                const error = [];
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!value || !emailRegex.test(value)) error.push('Invalid email address');
                return error;
            },
            phone: (value) => {
                const error = [];
                const phoneNum = value.replace(/[^0-9]/g, '');
                if (!phoneNum || phoneNum.length < 10 || phoneNum.length > 15) {
                    error.push('Phone must be 10-15 digits');
                }
                return error;
            },
            skills: (value) => {
                const error = [];
                if (!value || value.trim().length === 0) error.push('Please enter at least one skill');
                return error;
            },
            password: (value) => {
                const error = [];
                if (!value || value.length < 8) error.push('Password must be at least 8 characters');
                if (!/[A-Z]/.test(value)) error.push('Password must contain uppercase letter');
                if (!/[0-9]/.test(value)) error.push('Password must contain number');
                return error;
            },
            confirmPassword: (password, confirm) => {
                const error = [];
                if (password !== confirm) error.push('Passwords do not match');
                return error;
            }
        };

        // Real-time validation
        nameInput.addEventListener('blur', () => {
            const errors = validators.name(nameInput.value);
            document.getElementById('nameError').textContent = errors.join(', ');
            nameInput.classList.toggle('border-red-500', errors.length > 0);
        });

        emailInput.addEventListener('blur', () => {
            const errors = validators.email(emailInput.value);
            document.getElementById('emailError').textContent = errors.join(', ');
            emailInput.classList.toggle('border-red-500', errors.length > 0);
        });

        phoneInput.addEventListener('blur', () => {
            const errors = validators.phone(phoneInput.value);
            document.getElementById('phoneError').textContent = errors.join(', ');
            phoneInput.classList.toggle('border-red-500', errors.length > 0);
        });

        skillsInput.addEventListener('blur', () => {
            const errors = validators.skills(skillsInput.value);
            document.getElementById('skillsError').textContent = errors.join(', ');
            skillsInput.classList.toggle('border-red-500', errors.length > 0);
        });

        passwordInput.addEventListener('input', () => {
            const pwd = passwordInput.value;
            const strength = document.getElementById('passwordStrength').querySelectorAll('div');
            
            let score = 0;
            if (pwd.length >= 8) score++;
            if (/[A-Z]/.test(pwd)) score++;
            if (/[0-9]/.test(pwd)) score++;
            if (/[!@#$%^&*]/.test(pwd)) score++;

            strength.forEach((el, idx) => {
                if (idx < score) {
                    el.style.backgroundColor = ['#ef4444', '#f97316', '#eab308', '#22c55e'][score - 1];
                } else {
                    el.style.backgroundColor = '#d1d5db';
                }
            });

            const errors = validators.password(pwd);
            document.getElementById('passwordError').textContent = errors.join(', ');
            passwordInput.classList.toggle('border-red-500', errors.length > 0);
        });

        confirmInput.addEventListener('blur', () => {
            const errors = validators.confirmPassword(passwordInput.value, confirmInput.value);
            document.getElementById('confirmError').textContent = errors.join(', ');
            confirmInput.classList.toggle('border-red-500', errors.length > 0);
        });

        // Form submission
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            // Validate all fields
            const allErrors = {
                name: validators.name(nameInput.value),
                email: validators.email(emailInput.value),
                phone: validators.phone(phoneInput.value),
                skills: validators.skills(skillsInput.value),
                password: validators.password(passwordInput.value),
                confirm: validators.confirmPassword(passwordInput.value, confirmInput.value)
            };

            const hasErrors = Object.values(allErrors).some(err => err.length > 0);
            if (hasErrors) {
                showError('Please fix the errors above');
                return;
            }

            const formData = new FormData();
            formData.append('name', nameInput.value);
            formData.append('email', emailInput.value);
            formData.append('phone', phoneInput.value);
            formData.append('skills', skillsInput.value);
            formData.append('password', passwordInput.value);

            try {
                const response = await fetch('api/register.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                
                if (data.success) {
                    showSuccess('Registration successful! Redirecting to login...');
                    setTimeout(() => window.location.href = 'login.php', 2000);
                } else {
                    showError(data.message);
                }
            } catch (error) {
                showError('Registration failed. Please try again.');
            }
        });

        function showError(msg) {
            errorAlert.textContent = msg;
            errorAlert.classList.remove('hidden');
            successAlert.classList.add('hidden');
        }

        function showSuccess(msg) {
            successAlert.textContent = msg;
            successAlert.classList.remove('hidden');
            errorAlert.classList.add('hidden');
        }
    </script>
</body>
</html>
