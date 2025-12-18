<?php 
include 'config/database.php';

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user = get_current_user();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$search = sanitize($_GET['search'] ?? '');
$filter_type = sanitize($_GET['type'] ?? '');

$query = "SELECT j.*, u.name as employer_name FROM jobs j 
          JOIN users u ON j.user_id = u.id WHERE j.status = 'active'";

if (!empty($search)) {
    $search_term = "%$search%";
    $query .= " AND (j.title LIKE ? OR j.description LIKE ? OR j.required_skills LIKE ?)";
}

if (!empty($filter_type)) {
    $query .= " AND j.job_type = ?";
}

$query .= " ORDER BY j.created_at DESC";

$stmt = $conn->prepare($query);

if (!empty($search) && !empty($filter_type)) {
    $stmt->bind_param("ssss", $search_term, $search_term, $search_term, $filter_type);
} elseif (!empty($search)) {
    $stmt->bind_param("sss", $search_term, $search_term, $search_term);
} elseif (!empty($filter_type)) {
    $stmt->bind_param("s", $filter_type);
}

$stmt->execute();
$jobs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get applied jobs
$app_stmt = $conn->prepare("SELECT job_id FROM applications WHERE user_id = ?");
$app_stmt->bind_param("i", $_SESSION['user_id']);
$app_stmt->execute();
$applied_result = $app_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$applied_jobs = array_column($applied_result, 'job_id');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Jobs - JobHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white shadow">
        <nav class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="index.php" class="text-2xl font-bold text-blue-600">JobHub</a>
                <div class="flex gap-4">
                    <a href="dashboard/profile.php" class="text-gray-700 hover:text-blue-600">Profile</a>
                    <a href="dashboard/my-applications.php" class="text-gray-700 hover:text-blue-600">My Applications</a>
                    <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold mb-8">Browse Jobs</h1>

        <!-- Search & Filter -->
        <div class="bg-white p-6 rounded-lg shadow mb-8">
            <form id="filterForm" class="grid md:grid-cols-3 gap-4">
                <input type="text" id="search" name="search" placeholder="Search by title, skill..." class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none" value="<?php echo htmlspecialchars($search); ?>">
                <select id="type" name="type" class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    <option value="">All Types</option>
                    <option value="Full-time" <?php echo $filter_type === 'Full-time' ? 'selected' : ''; ?>>Full-time</option>
                    <option value="Part-time" <?php echo $filter_type === 'Part-time' ? 'selected' : ''; ?>>Part-time</option>
                    <option value="Contract" <?php echo $filter_type === 'Contract' ? 'selected' : ''; ?>>Contract</option>
                    <option value="Internship" <?php echo $filter_type === 'Internship' ? 'selected' : ''; ?>>Internship</option>
                </select>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">Search</button>
            </form>
        </div>

        <!-- Jobs List -->
        <div class="space-y-4">
            <?php 
            // Parse user skills safely
            $user_skills_str = $user['skills'] ?? '';
            $user_skills = array_filter(array_map('trim', explode(',', $user_skills_str)));
            $user_skills = array_map('strtolower', $user_skills);
            
            if (empty($jobs)): 
            ?>
                <div class="text-center py-12 bg-white rounded-lg shadow">
                    <p class="text-gray-600 text-lg">No jobs found. Try adjusting your search.</p>
                </div>
            <?php else: ?>
                <?php foreach ($jobs as $job): 
                    $is_applied = in_array($job['id'], $applied_jobs);
                    
                    // Parse job skills safely
                    $job_skills_str = $job['required_skills'] ?? '';
                    $job_skills = array_filter(array_map('trim', explode(',', $job_skills_str)));
                    $job_skills = array_map('strtolower', $job_skills);
                    
                    // Calculate skill match
                    $skill_match = 0;
                    foreach ($user_skills as $skill) {
                        if (in_array($skill, $job_skills)) {
                            $skill_match++;
                        }
                    }
                    $match_percentage = count($job_skills) > 0 ? round(($skill_match / count($job_skills)) * 100) : 0;
                ?>
                    <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold text-gray-900"><?php echo htmlspecialchars($job['title']); ?></h3>
                                <p class="text-gray-600">by <?php echo htmlspecialchars($job['employer_name']); ?></p>
                                <p class="text-gray-700 mt-2"><?php echo htmlspecialchars(substr($job['description'], 0, 150)) . '...'; ?></p>
                                
                                <div class="mt-4 flex flex-wrap gap-2">
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded text-sm"><?php echo htmlspecialchars($job['job_type']); ?></span>
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded text-sm"><?php echo htmlspecialchars($job['location']); ?></span>
                                    <?php if (!empty($job['salary'])): ?>
                                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded text-sm"><?php echo htmlspecialchars($job['salary']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="text-right ml-4">
                                <div class="text-3xl font-bold text-green-600"><?php echo $match_percentage; ?>%</div>
                                <p class="text-gray-600 text-sm">Match</p>
                                
                                <?php if (!$is_applied): ?>
                                    <a href="apply-job.php?id=<?php echo $job['id']; ?>" class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition inline-block text-sm font-bold">Apply Now</a>
                                <?php else: ?>
                                    <button disabled class="mt-4 bg-gray-400 text-white px-4 py-2 rounded inline-block text-sm font-bold">Applied</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>


    <script>
        document.getElementById('filterForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const params = new URLSearchParams();
            if (document.getElementById('search').value) {
                params.append('search', document.getElementById('search').value);
            }
            if (document.getElementById('type').value) {
                params.append('type', document.getElementById('type').value);
            }
            window.location.href = 'browse-jobs.php?' + params.toString();
        });
    </script>
</body>
</html>