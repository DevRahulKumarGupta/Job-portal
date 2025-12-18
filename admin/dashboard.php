<?php
include '../config/database.php';

if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$user_count = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='user'")->fetch_assoc()['total'];
$job_count = $conn->query("SELECT COUNT(*) as total FROM jobs")->fetch_assoc()['total'];
$app_count = $conn->query("SELECT COUNT(*) as total FROM applications")->fetch_assoc()['total'];
$pending_apps = $conn->query("SELECT COUNT(*) as total FROM applications WHERE status='pending'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - JobHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-gray-900 text-white shadow-lg fixed h-screen overflow-y-auto transition-all duration-300 z-40 lg:relative lg:translate-x-0 -translate-x-full">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-700">
                <h1 class="text-2xl font-bold flex items-center gap-2">
                    <i class="fas fa-briefcase text-blue-500"></i> JobHub Admin
                </h1>
            </div>

            <!-- Navigation Menu -->
            <nav class="mt-6">
                <a href="dashboard.php" class="flex items-center gap-3 px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition border-l-4 border-transparent hover:border-blue-500">
                    <i class="fas fa-chart-line text-lg"></i>
                    <span>Dashboard</span>
                </a>

                <a href="manage-users.php" class="flex items-center gap-3 px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition border-l-4 border-transparent hover:border-blue-500">
                    <i class="fas fa-users text-lg"></i>
                    <span>Manage Users</span>
                </a>

                <a href="manage-jobs.php" class="flex items-center gap-3 px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition border-l-4 border-transparent hover:border-blue-500">
                    <i class="fas fa-briefcase text-lg"></i>
                    <span>Manage Jobs</span>
                </a>

                <a href="manage-applications.php" class="flex items-center gap-3 px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition border-l-4 border-transparent hover:border-blue-500">
                    <i class="fas fa-file-alt text-lg"></i>
                    <span>Applications</span>
                </a>

                <div class="border-t border-gray-700 mt-6 pt-6">
                    <a href="../index.php" class="flex items-center gap-3 px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition border-l-4 border-transparent hover:border-green-500">
                        <i class="fas fa-home text-lg"></i>
                        <span>Back to Site</span>
                    </a>

                    <a href="../logout.php" class="flex items-center gap-3 px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-red-400 transition border-l-4 border-transparent hover:border-red-500">
                        <i class="fas fa-sign-out-alt text-lg"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white shadow-md sticky top-0 z-30">
                <div class="flex items-center justify-between px-6 py-4">
                    <button id="sidebarToggle" class="lg:hidden text-gray-800 text-2xl">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h2 class="text-xl font-bold text-gray-800">Dashboard</h2>
                    <div class="text-right">
                        <p class="text-gray-600 text-sm">Welcome, Admin</p>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-auto p-6">
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Users -->
                    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition transform hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Total Users</p>
                                <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo $user_count; ?></p>
                            </div>
                            <div class="bg-blue-100 p-4 rounded-full">
                                <i class="fas fa-users text-2xl text-blue-600"></i>
                            </div>
                        </div>
                        <a href="manage-users.php" class="text-blue-600 hover:text-blue-800 text-sm mt-4 inline-block">View All →</a>
                    </div>

                    <!-- Total Jobs -->
                    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition transform hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Total Jobs</p>
                                <p class="text-3xl font-bold text-green-600 mt-2"><?php echo $job_count; ?></p>
                            </div>
                            <div class="bg-green-100 p-4 rounded-full">
                                <i class="fas fa-briefcase text-2xl text-green-600"></i>
                            </div>
                        </div>
                        <a href="manage-jobs.php" class="text-blue-600 hover:text-blue-800 text-sm mt-4 inline-block">View All →</a>
                    </div>

                    <!-- Total Applications -->
                    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition transform hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Total Applications</p>
                                <p class="text-3xl font-bold text-purple-600 mt-2"><?php echo $app_count; ?></p>
                            </div>
                            <div class="bg-purple-100 p-4 rounded-full">
                                <i class="fas fa-file-alt text-2xl text-purple-600"></i>
                            </div>
                        </div>
                        <a href="manage-applications.php" class="text-blue-600 hover:text-blue-800 text-sm mt-4 inline-block">View All →</a>
                    </div>

                    <!-- Pending Applications -->
                    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition transform hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Pending Applications</p>
                                <p class="text-3xl font-bold text-orange-600 mt-2"><?php echo $pending_apps; ?></p>
                            </div>
                            <div class="bg-orange-100 p-4 rounded-full">
                                <i class="fas fa-hourglass-end text-2xl text-orange-600"></i>
                            </div>
                        </div>
                        <a href="manage-applications.php" class="text-blue-600 hover:text-blue-800 text-sm mt-4 inline-block">Review →</a>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">
                        <i class="fas fa-lightning-bolt text-yellow-500"></i> Quick Actions
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="manage-users.php" class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg border-2 border-blue-200 hover:border-blue-400 transition text-center">
                            <i class="fas fa-user-plus text-2xl text-blue-600 mb-2"></i>
                            <p class="text-gray-800 font-semibold">Manage Users</p>
                        </a>
                        <a href="manage-jobs.php" class="bg-green-50 hover:bg-green-100 p-4 rounded-lg border-2 border-green-200 hover:border-green-400 transition text-center">
                            <i class="fas fa-briefcase text-2xl text-green-600 mb-2"></i>
                            <p class="text-gray-800 font-semibold">Manage Jobs</p>
                        </a>
                        <a href="manage-applications.php" class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg border-2 border-purple-200 hover:border-purple-400 transition text-center">
                            <i class="fas fa-file-alt text-2xl text-purple-600 mb-2"></i>
                            <p class="text-gray-800 font-semibold">View Applications</p>
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });

        // Close sidebar when clicking on a link (mobile)
        const sidebarLinks = sidebar.querySelectorAll('a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    sidebar.classList.add('-translate-x-full');
                }
            });
        });

        // Close sidebar on window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                sidebar.classList.remove('-translate-x-full');
            }
        });
    </script>
</body>
</html>