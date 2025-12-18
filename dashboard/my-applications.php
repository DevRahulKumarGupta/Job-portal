<?php
include '../config/database.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

$stmt = $conn->prepare("SELECT a.*, j.title, j.salary, u.name as employer FROM applications a 
                        JOIN jobs j ON a.job_id = j.id 
                        JOIN users u ON j.user_id = u.id 
                        WHERE a.user_id = ? ORDER BY a.applied_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$applications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - JobHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <header class="sticky top-0 z-50 bg-white shadow">
        <nav class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="../index.php" class="text-2xl font-bold text-blue-600">JobHub</a>
                <div class="flex gap-4">
                    <a href="profile.php" class="text-gray-700 hover:text-blue-600">Profile</a>
                    <a href="../browse-jobs.php" class="text-gray-700 hover:text-blue-600">Browse Jobs</a>
                    <a href="../logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">My Applications</h1>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-200 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left font-bold">Job Title</th>
                        <th class="px-6 py-3 text-left font-bold">Company</th>
                        <th class="px-6 py-3 text-left font-bold">Status</th>
                        <th class="px-6 py-3 text-left font-bold">Applied On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($applications)): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-600">
                                You haven't applied to any jobs yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($applications as $app): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4 font-semibold"><?php echo $app['title']; ?></td>
                                <td class="px-6 py-4"><?php echo $app['employer']; ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded text-sm font-semibold <?php 
                                        $colors = [
                                            'accepted' => 'bg-green-100 text-green-800',
                                            'rejected' => 'bg-red-100 text-red-800',
                                            'reviewed' => 'bg-blue-100 text-blue-800',
                                            'pending' => 'bg-yellow-100 text-yellow-800'
                                        ];
                                        echo $colors[$app['status']] ?? $colors['pending'];
                                    ?>">
                                        <?php echo ucfirst($app['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>


</body>
<?php include '../includes/footer.php'; ?>

</html>