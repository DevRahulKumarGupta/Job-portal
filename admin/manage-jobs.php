<?php
include '../config/database.php';

if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query("
    SELECT j.*, u.name AS company_name 
    FROM jobs j 
    JOIN users u ON j.user_id = u.id 
    ORDER BY j.created_at DESC 
    LIMIT 100
");
$jobs = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Jobs - JobHub</title>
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
                    <i class="fas fa-briefcase text-blue-600"></i> Manage Jobs
                </h2>

                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                    <?php echo count($jobs); ?> Jobs
                </span>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 overflow-auto p-6">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left font-bold">ID</th>
                                <th class="px-6 py-3 text-left font-bold">Title</th>
                                <th class="px-6 py-3 text-left font-bold">Company</th>
                                <th class="px-6 py-3 text-left font-bold">Location</th>
                                <th class="px-6 py-3 text-left font-bold">Type</th>
                                <th class="px-6 py-3 text-left font-bold">Posted</th>
                                <th class="px-6 py-3 text-left font-bold">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php foreach ($jobs as $job): ?>
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm"><?php echo $job['id']; ?></td>
                                <td class="px-6 py-4 font-semibold">
                                    <?php echo htmlspecialchars($job['title']); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php echo htmlspecialchars($job['company_name']); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php echo htmlspecialchars($job['location']); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded text-sm bg-gray-100">
                                        <?php echo htmlspecialchars($job['job_type']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?php echo date('M d, Y', strtotime($job['created_at'])); ?>
                                </td>
                                <td class="px-6 py-4 space-x-2">
                                    <button onclick="viewJob(<?php echo $job['id']; ?>)"
                                            class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <button onclick="deleteJob(<?php echo $job['id']; ?>)"
                                            class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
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

<!-- View Job Modal -->
<div id="viewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 w-full max-w-2xl max-h-screen overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">Job Details</h2>
            <button onclick="closeViewModal()">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div id="jobDetails" class="space-y-3 mb-6"></div>
        <button onclick="closeViewModal()" class="w-full bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            Close
        </button>
    </div>
</div>

<script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    sidebarToggle?.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });

    sidebar?.querySelectorAll('a').forEach(link => {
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

    function viewJob(jobId) {
        fetch('../api/get-job.php?id=' + jobId)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const j = data.data;
                    document.getElementById('jobDetails').innerHTML = `
                        <p><strong>Title:</strong> ${j.title}</p>
                        <p><strong>Company:</strong> ${j.company_name}</p>
                        <p><strong>Location:</strong> ${j.location}</p>
                        <p><strong>Type:</strong> ${j.job_type}</p>
                        <p><strong>Description:</strong></p>
                        <p class="bg-gray-100 p-3 rounded whitespace-pre-wrap">${j.description}</p>
                    `;
                    document.getElementById('viewModal').classList.remove('hidden');
                }
            });
    }

    function closeViewModal() {
        document.getElementById('viewModal').classList.add('hidden');
    }

    function deleteJob(jobId) {
        if (!confirm('Are you sure you want to delete this job?')) return;

        fetch('../api/delete-job.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ job_id: jobId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Job deleted successfully');
                location.reload();
            } else {
                alert(data.message);
            }
        });
    }
</script>
</body>
</html>
