<?php
include '../config/database.php';

if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query("SELECT * FROM users WHERE role='user' ORDER BY created_at DESC LIMIT 100");
$users = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - JobHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include '../includes/admin-sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white shadow-md sticky top-0 z-30">
                <div class="flex items-center justify-between px-6 py-4">
                    <button id="sidebarToggle" class="lg:hidden text-gray-800 text-2xl">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-users text-blue-600"></i> Manage Users
                    </h2>
                    <div class="text-right">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                            <?php echo count($users); ?> Users
                        </span>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-auto p-6">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="px-6 py-3 text-left font-bold text-gray-700">
                                        <i class="fas fa-hashtag"></i> ID
                                    </th>
                                    <th class="px-6 py-3 text-left font-bold text-gray-700">
                                        <i class="fas fa-user"></i> Name
                                    </th>
                                    <th class="px-6 py-3 text-left font-bold text-gray-700">
                                        <i class="fas fa-envelope"></i> Email
                                    </th>
                                    <th class="px-6 py-3 text-left font-bold text-gray-700">
                                        <i class="fas fa-phone"></i> Phone
                                    </th>
                                    <th class="px-6 py-3 text-left font-bold text-gray-700">
                                        <i class="fas fa-calendar"></i> Joined
                                    </th>
                                    <th class="px-6 py-3 text-left font-bold text-gray-700">
                                        <i class="fas fa-cogs"></i> Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr class="border-b hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 text-sm text-gray-600"><?php echo $user['id']; ?></td>
                                        <td class="px-6 py-4 font-semibold text-gray-900"><?php echo htmlspecialchars($user['name']); ?></td>
                                        <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($user['phone']); ?></td>
                                        <td class="px-6 py-4 text-sm text-gray-600"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                        <td class="px-6 py-4 space-x-2">
                                            <button onclick="viewUser(<?php echo $user['id']; ?>)" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <button onclick="editUser(<?php echo $user['id']; ?>)" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 transition">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['name']); ?>')" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 transition">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- View User Modal -->
    <div id="viewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 w-full max-w-md max-h-screen overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-user-circle text-blue-600"></i> User Details
                </h2>
                <button onclick="closeViewModal()" class="text-gray-600 hover:text-gray-900">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <div id="userDetails" class="space-y-3 mb-6"></div>
            <button onclick="closeViewModal()" class="w-full bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Close</button>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 w-full max-w-md max-h-screen overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-user-edit text-green-600"></i> Edit User
                </h2>
                <button onclick="closeEditModal()" class="text-gray-600 hover:text-gray-900">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <form id="editForm" class="space-y-4">
                <input type="hidden" id="editUserId">
                
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-user"></i> Name
                    </label>
                    <input type="text" id="editName" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    <p id="editNameError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-phone"></i> Phone
                    </label>
                    <input type="text" id="editPhone" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    <p id="editPhoneError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-code"></i> Skills
                    </label>
                    <textarea id="editSkills" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none"></textarea>
                    <p id="editSkillsError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-comment"></i> Bio
                    </label>
                    <textarea id="editBio" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none"></textarea>
                </div>

                <div id="editAlert" class="hidden p-3 rounded text-sm"></div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        <i class="fas fa-save"></i> Save
                    </button>
                    <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        sidebarToggle?.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });

        const sidebarLinks = sidebar?.querySelectorAll('a') || [];
        sidebarLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    sidebar.classList.add('-translate-x-full');
                }
            });
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                sidebar?.classList.remove('-translate-x-full');
            }
        });

        // Previous validator and function code here (same as before)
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

        function viewUser(userId) {
            fetch('../api/get-user.php?id=' + userId)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const user = data.data;
                        document.getElementById('userDetails').innerHTML = `
                            <p><strong><i class="fas fa-user"></i> Name:</strong> ${user.name}</p>
                            <p><strong><i class="fas fa-envelope"></i> Email:</strong> ${user.email}</p>
                            <p><strong><i class="fas fa-phone"></i> Phone:</strong> ${user.phone}</p>
                            <p><strong><i class="fas fa-code"></i> Skills:</strong> ${user.skills}</p>
                            <p><strong><i class="fas fa-comment"></i> Bio:</strong> ${user.bio || 'N/A'}</p>
                            <p><strong><i class="fas fa-calendar"></i> Joined:</strong> ${new Date(user.created_at).toLocaleDateString()}</p>
                        `;
                        document.getElementById('viewModal').classList.remove('hidden');
                    }
                });
        }

        function editUser(userId) {
            fetch('../api/get-user.php?id=' + userId)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const user = data.data;
                        document.getElementById('editUserId').value = user.id;
                        document.getElementById('editName').value = user.name;
                        document.getElementById('editPhone').value = user.phone;
                        document.getElementById('editSkills').value = user.skills;
                        document.getElementById('editBio').value = user.bio || '';
                        document.getElementById('editModal').classList.remove('hidden');
                    }
                });
        }

        function closeViewModal() {
            document.getElementById('viewModal').classList.add('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        document.getElementById('editForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const name = document.getElementById('editName').value;
            const phone = document.getElementById('editPhone').value;
            const skills = document.getElementById('editSkills').value;

            const nameErrors = validators.name(name);
            const phoneErrors = validators.phone(phone);
            const skillsErrors = validators.skills(skills);

            document.getElementById('editNameError').textContent = nameErrors.join(', ');
            document.getElementById('editPhoneError').textContent = phoneErrors.join(', ');
            document.getElementById('editSkillsError').textContent = skillsErrors.join(', ');

            if (nameErrors.length > 0 || phoneErrors.length > 0 || skillsErrors.length > 0) {
                return;
            }

            const formData = new FormData();
            formData.append('user_id', document.getElementById('editUserId').value);
            formData.append('name', name);
            formData.append('phone', phone);
            formData.append('skills', skills);
            formData.append('bio', document.getElementById('editBio').value);

            try {
                const response = await fetch('../api/update-user.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                const alertBox = document.getElementById('editAlert');

                if (data.success) {
                    alertBox.textContent = '✓ User updated successfully!';
                    alertBox.className = 'p-3 rounded text-sm bg-green-100 text-green-700';
                    alertBox.classList.remove('hidden');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    alertBox.textContent = data.message;
                    alertBox.className = 'p-3 rounded text-sm bg-red-100 text-red-700';
                    alertBox.classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error:', error);
            }
        });

        function deleteUser(userId, userName) {
            if (confirm(`Are you sure you want to delete ${userName}?`)) {
                fetch('../api/delete-user.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: userId })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('✓ User deleted successfully');
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                });
            }
        }
    </script>
</body>
</html>
