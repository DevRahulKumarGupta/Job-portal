<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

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
        <a href="dashboard.php" class="flex items-center gap-3 px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition border-l-4 border-transparent hover:border-blue-500 <?php echo $current_page === 'dashboard.php' ? 'bg-gray-800 text-white border-blue-500' : ''; ?>">
            <i class="fas fa-chart-line text-lg"></i>
            <span>Dashboard</span>
        </a>

        <a href="manage-users.php" class="flex items-center gap-3 px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition border-l-4 border-transparent hover:border-blue-500 <?php echo $current_page === 'manage-users.php' ? 'bg-gray-800 text-white border-blue-500' : ''; ?>">
            <i class="fas fa-users text-lg"></i>
            <span>Manage Users</span>
        </a>

        <a href="manage-jobs.php" class="flex items-center gap-3 px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition border-l-4 border-transparent hover:border-blue-500 <?php echo $current_page === 'manage-jobs.php' ? 'bg-gray-800 text-white border-blue-500' : ''; ?>">
            <i class="fas fa-briefcase text-lg"></i>
            <span>Manage Jobs</span>
        </a>

        <a href="manage-applications.php" class="flex items-center gap-3 px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition border-l-4 border-transparent hover:border-blue-500 <?php echo $current_page === 'manage-applications.php' ? 'bg-gray-800 text-white border-blue-500' : ''; ?>">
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