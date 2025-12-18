<?php include 'config/database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobHub - Find Your Dream Job</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white shadow">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <a href="index.php" class="text-3xl font-bold text-blue-600">JobHub</a>
                <div class="hidden md:flex space-x-6">
                    <a href="index.php" class="text-gray-700 hover:text-blue-600 transition">Home</a>
                    <a href="browse-jobs.php" class="text-gray-700 hover:text-blue-600 transition">Browse Jobs</a>
                    <?php if(is_logged_in()): 
                        $user = get_current_user();
                        if($user && is_array($user)):
                    ?>
                        <a href="dashboard/profile.php" class="text-gray-700 hover:text-blue-600 transition">Profile</a>
                        <a href="dashboard/my-jobs.php" class="text-gray-700 hover:text-blue-600 transition">My Jobs</a>
                        <?php if(isset($user['role']) && $user['role'] === 'admin'): ?>
                            <a href="admin/dashboard.php" class="text-gray-700 hover:text-blue-600 transition">Admin</a>
                        <?php endif; ?>
                        <a href="logout.php" class="text-red-600 hover:text-red-800 transition">Logout</a>
                    <?php endif; else: ?>
                        <a href="login.php" class="text-gray-700 hover:text-blue-600 transition">Login</a>
                        <a href="register.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Banner -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-4 animate-fade-in">Find Your Dream Job</h1>
            <p class="text-xl mb-8">Discover opportunities that match your skills and aspirations</p>
            <?php if(is_logged_in()): ?>
                <a href="browse-jobs.php" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition">Explore Jobs</a>
            <?php else: ?>
                <a href="register.php" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition">Get Started</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features -->
    <section class="max-w-7xl mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-center mb-12">Why Choose JobHub?</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center p-6 bg-gray-50 rounded-lg hover:shadow-lg transition">
                <div class="text-4xl mb-4">🎯</div>
                <h3 class="text-xl font-bold mb-2">Smart Matching</h3>
                <p class="text-gray-600">AI-powered skill matching to find perfect jobs</p>
            </div>
            <div class="text-center p-6 bg-gray-50 rounded-lg hover:shadow-lg transition">
                <div class="text-4xl mb-4">⚡</div>
                <h3 class="text-xl font-bold mb-2">Quick Apply</h3>
                <p class="text-gray-600">Apply to jobs with just one click</p>
            </div>
            <div class="text-center p-6 bg-gray-50 rounded-lg hover:shadow-lg transition">
                <div class="text-4xl mb-4">📊</div>
                <h3 class="text-xl font-bold mb-2">Track Progress</h3>
                <p class="text-gray-600">Monitor all your applications in real-time</p>
            </div>
        </div>
    </section>

    <?php include './includes/footer.php'; ?>


    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.6s ease-out; }
    </style>
</body>
</html>