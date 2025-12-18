<?php
include '../config/database.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

$stmt = $conn->prepare("SELECT * FROM jobs WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$jobs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Jobs - JobHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <header class="sticky top-0 z-50 bg-white shadow">
        <nav class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="../index.php" class="text-2xl font-bold text-blue-600">JobHub</a>
                <div class="flex gap-4">
                    <a href="profile.php" class="text-gray-700 hover:text-blue-600">Profile</a>
                    <a href="post-job.php" class="text-gray-700 hover:text-blue-600">Post Job</a>
                    <a href="../logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">My Posted Jobs</h1>
            <a href="post-job.php" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">Post New Job</a>
        </div>

        <div class="space-y-4">
            <?php if (empty($jobs)): ?>
                <div class="bg-white p-8 rounded-lg shadow text-center">
                    <p class="text-gray-600 text-lg mb-4">You haven't posted any jobs yet.</p>
                    <a href="post-job.php" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition inline-block">Post Your First Job</a>
                </div>
            <?php else: ?>
                <?php foreach ($jobs as $job): 
                    $app_count = $conn->query("SELECT COUNT(*) as total FROM applications WHERE job_id = {$job['id']}")->fetch_assoc()['total'];
                ?>
                    <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900"><?php echo $job['title']; ?></h3>
                                <p class="text-gray-600 text-sm"><?php echo $job['location']; ?> • <?php echo $job['job_type']; ?></p>
                            </div>
                            <span class="<?php echo $job['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?> px-3 py-1 rounded text-sm font-semibold">
                                <?php echo ucfirst($job['status']); ?>
                            </span>
                        </div>

                        <p class="text-gray-700 mb-4"><?php echo substr($job['description'], 0, 150) . '...'; ?></p>

                        <div class="flex gap-4">
                            <a href="edit-job.php?id=<?php echo $job['id']; ?>" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm">Edit</a>
                            <a href="job-applications.php?id=<?php echo $job['id']; ?>" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition text-sm">
                                Applications (<?php echo $app_count; ?>)
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
