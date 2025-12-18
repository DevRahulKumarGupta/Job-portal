<?php
include '../config/database.php';

// Simple session check
if (empty($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get user data directly from database
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT id, name, email, phone, skills, bio, role FROM users WHERE id = ?");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $user_id);

if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    session_destroy();
    header("Location: ../login.php");
    exit();
}

$user = $result->fetch_assoc();
$stmt->close();

// Ensure we have data
if (!$user) {
    session_destroy();
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - JobHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <header class="sticky top-0 z-50 bg-white shadow">
        <nav class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="../index.php" class="text-2xl font-bold text-blue-600">JobHub</a>
                <div class="flex gap-4">
                    <a href="post-job.php" class="text-gray-700 hover:text-blue-600">Post Job</a>
                    <a href="my-jobs.php" class="text-gray-700 hover:text-blue-600">My Jobs</a>
                    <a href="my-applications.php" class="text-gray-700 hover:text-blue-600">Applications</a>
                    <a href="../logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid md:grid-cols-4 gap-6">
            <!-- Sidebar -->
            <aside class="bg-white rounded-lg shadow p-6">
                <div class="text-center mb-6">
                    <div class="text-5xl font-bold text-blue-600 mb-2">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <p class="text-gray-900 font-bold"><?php echo htmlspecialchars($user['name']); ?></p>
                    <p class="text-gray-600 text-sm"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                <nav class="space-y-2">
                    <a href="profile.php" class="block px-4 py-2 rounded bg-blue-100 text-blue-600 font-semibold">Profile</a>
                    <a href="post-job.php" class="block px-4 py-2 rounded hover:bg-gray-100 text-gray-700">Post Job</a>
                    <a href="my-jobs.php" class="block px-4 py-2 rounded hover:bg-gray-100 text-gray-700">My Jobs</a>
                    <a href="my-applications.php" class="block px-4 py-2 rounded hover:bg-gray-100 text-gray-700">Applications</a>
                </nav>
            </aside>

            <!-- Profile Form -->
            <div class="md:col-span-3 bg-white rounded-lg shadow p-8">
                <h1 class="text-3xl font-bold mb-6">Update Profile</h1>

                <form id="profileForm" class="space-y-6">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Full Name</label>
                        <input type="text" id="name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none">
                        <p id="nameError" class="text-red-600 text-sm mt-1"></p>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Email (Cannot change)</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled class="w-full px-4 py-2 border rounded-lg bg-gray-100">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Phone</label>
                        <input type="text" id="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none" placeholder="1234567890">
                        <p id="phoneError" class="text-red-600 text-sm mt-1"></p>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Skills (comma-separated)</label>
                        <textarea id="skills" rows="4" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none" placeholder="PHP, JavaScript, MySQL"><?php echo htmlspecialchars($user['skills'] ?? ''); ?></textarea>
                        <p id="skillsError" class="text-red-600 text-sm mt-1"></p>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Bio</label>
                        <textarea id="bio" rows="4" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none" placeholder="Tell us about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                    </div>

                    <div id="alertBox" class="hidden p-4 rounded text-sm"></div>

                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-bold">Save Changes</button>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        const form = document.getElementById('profileForm');
        const nameInput = document.getElementById('name');
        const phoneInput = document.getElementById('phone');
        const skillsInput = document.getElementById('skills');
        const alertBox = document.getElementById('alertBox');

        const validators = {
            name: (value) => {
                if (!value || value.trim().length < 3) return ['Name must be at least 3 characters'];
                if (!/^[a-zA-Z\s]+$/.test(value)) return ['Name should only contain letters'];
                return [];
            },
            phone: (value) => {
                const num = value.replace(/[^0-9]/g, '');
                if (!num || num.length < 10 || num.length > 15) return ['Phone must be 10-15 digits'];
                return [];
            },
            skills: (value) => {
                if (!value || value.trim().length === 0) return ['Please enter at least one skill'];
                return [];
            }
        };

        nameInput.addEventListener('blur', () => {
            const errors = validators.name(nameInput.value);
            document.getElementById('nameError').textContent = errors.join(', ');
            nameInput.classList.toggle('border-red-500', errors.length > 0);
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

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const nameErrors = validators.name(nameInput.value);
            const phoneErrors = validators.phone(phoneInput.value);
            const skillsErrors = validators.skills(skillsInput.value);

            if (nameErrors.length > 0 || phoneErrors.length > 0 || skillsErrors.length > 0) {
                showAlert('Please fix the errors above', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('name', nameInput.value);
            formData.append('phone', phoneInput.value);
            formData.append('skills', skillsInput.value);
            formData.append('bio', document.getElementById('bio').value);

            try {
                const response = await fetch('../api/update-profile.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                });

                const data = await response.json();
                
                if (data.success) {
                    showAlert('Profile updated successfully!', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert(data.message || 'Update failed', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Update failed. Please try again.', 'error');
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