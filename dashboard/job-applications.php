<?php
include '../config/database.php';

if (empty($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$job_id = intval($_GET['id'] ?? 0);

if (!$job_id) {
    header("Location: my-jobs.php");
    exit();
}

// Get job details - verify it belongs to current user
$stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $job_id, $_SESSION['user_id']);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();

if (!$job) {
    header("Location: my-jobs.php");
    exit();
}

// Get applications for this job
$app_stmt = $conn->prepare("SELECT a.*, u.name, u.email, u.phone, u.skills FROM applications a 
                            JOIN users u ON a.user_id = u.id 
                            WHERE a.job_id = ? 
                            ORDER BY a.applied_at DESC");
$app_stmt->bind_param("i", $job_id);
$app_stmt->execute();
$applications = $app_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Applications - JobHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <header class="sticky top-0 z-50 bg-white shadow">
        <nav class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="../index.php" class="text-2xl font-bold text-blue-600">JobHub</a>
                <div class="flex gap-4">
                    <a href="profile.php" class="text-gray-700 hover:text-blue-600">Profile</a>
                    <a href="my-jobs.php" class="text-gray-700 hover:text-blue-600">My Jobs</a>
                    <a href="../logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Back Button -->
        <a href="my-jobs.php" class="text-blue-600 hover:underline mb-4 inline-block">← Back to My Jobs</a>

        <!-- Job Info -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h1 class="text-3xl font-bold mb-2"><?php echo htmlspecialchars($job['title']); ?></h1>
            <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($job['location']); ?> • <?php echo $job['job_type']; ?></p>
            <p class="text-gray-700"><?php echo htmlspecialchars(substr($job['description'], 0, 200)); ?>...</p>
        </div>

        <!-- Applications Count -->
        <div class="bg-blue-50 border-l-4 border-blue-600 p-4 mb-8">
            <p class="text-lg font-bold text-blue-900">
                Total Applications: <span class="text-2xl text-blue-600"><?php echo count($applications); ?></span>
            </p>
        </div>

        <!-- Applications List -->
        <div class="space-y-6">
            <?php if (empty($applications)): ?>
                <div class="bg-white p-8 rounded-lg shadow text-center">
                    <p class="text-gray-600 text-lg">No applications yet for this job.</p>
                </div>
            <?php else: ?>
                <?php foreach ($applications as $app): ?>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900"><?php echo htmlspecialchars($app['name']); ?></h3>
                                <p class="text-gray-600"><?php echo htmlspecialchars($app['email']); ?></p>
                                <p class="text-gray-600"><?php echo htmlspecialchars($app['phone']); ?></p>
                            </div>
                            <div>
                                <span class="inline-block px-4 py-2 rounded text-sm font-bold <?php 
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
                            </div>
                        </div>

                        <!-- Skills -->
                        <div class="mb-4">
                            <p class="text-gray-700 font-bold mb-2">Skills:</p>
                            <div class="flex flex-wrap gap-2">
                                <?php 
                                $skills = array_map('trim', explode(',', $app['skills']));
                                foreach ($skills as $skill): 
                                ?>
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded text-sm"><?php echo htmlspecialchars($skill); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Cover Letter -->
                        <div class="mb-4">
                            <p class="text-gray-700 font-bold mb-2">Cover Letter:</p>
                            <div class="bg-gray-50 p-4 rounded border border-gray-200">
                                <p class="text-gray-700 whitespace-pre-wrap"><?php echo htmlspecialchars($app['cover_letter']); ?></p>
                            </div>
                        </div>

                        <!-- Applied Date -->
                        <p class="text-gray-600 text-sm">Applied on: <?php echo date('M d, Y \a\t H:i A', strtotime($app['applied_at'])); ?></p>

                        <!-- Actions -->
                        <div class="mt-4 flex gap-2">
                            <button onclick="updateStatus(<?php echo $app['id']; ?>, 'reviewed')" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm">Mark as Reviewed</button>
                            <button onclick="updateStatus(<?php echo $app['id']; ?>, 'accepted')" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition text-sm">Accept</button>
                            <button onclick="updateStatus(<?php echo $app['id']; ?>, 'rejected')" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition text-sm">Reject</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        function updateStatus(appId, status) {
            fetch('../api/update-app-status-user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    app_id: appId, 
                    status: status 
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Application status updated!');
                    location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Failed to update status');
            });
        }
    </script>
</body>
</html>