<?php
include '../config/database.php';

if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query("
    SELECT a.*, j.title, u.name, u.email 
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN users u ON a.user_id = u.id
    ORDER BY a.applied_at DESC
    LIMIT 100
");
$applications = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Applications - JobHub</title>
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
                    <i class="fas fa-file-alt text-blue-600"></i> Manage Applications
                </h2>

                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                    <?php echo count($applications); ?> Applications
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
                                <th class="px-6 py-3 text-left font-bold">Job</th>
                                <th class="px-6 py-3 text-left font-bold">Applicant</th>
                                <th class="px-6 py-3 text-left font-bold">Status</th>
                                <th class="px-6 py-3 text-left font-bold">Applied</th>
                                <th class="px-6 py-3 text-left font-bold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($applications as $app): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4"><?php echo $app['id']; ?></td>
                                <td class="px-6 py-4 font-semibold"><?php echo htmlspecialchars($app['title']); ?></td>
                                <td class="px-6 py-4"><?php echo htmlspecialchars($app['name']); ?></td>
                                <td class="px-6 py-4">
                                    <select
                                        onchange="updateAppStatus(<?php echo $app['id']; ?>, this.value)"
                                        class="px-3 py-1 rounded text-sm
                                        <?php
                                            $colors = [
                                                'accepted' => 'bg-green-100 text-green-800',
                                                'rejected' => 'bg-red-100 text-red-800',
                                                'reviewed' => 'bg-blue-100 text-blue-800',
                                                'pending' => 'bg-yellow-100 text-yellow-800'
                                            ];
                                            echo $colors[$app['status']] ?? $colors['pending'];
                                        ?>">
                                        <option value="pending" <?= $app['status']==='pending'?'selected':'' ?>>Pending</option>
                                        <option value="reviewed" <?= $app['status']==='reviewed'?'selected':'' ?>>Reviewed</option>
                                        <option value="accepted" <?= $app['status']==='accepted'?'selected':'' ?>>Accepted</option>
                                        <option value="rejected" <?= $app['status']==='rejected'?'selected':'' ?>>Rejected</option>
                                    </select>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?php echo date('M d, Y', strtotime($app['applied_at'])); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <button onclick="viewApp(<?php echo $app['id']; ?>)"
                                            class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                                        View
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

<!-- View Modal -->
<div id="viewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 w-full max-w-2xl max-h-screen overflow-y-auto">
        <h2 class="text-2xl font-bold mb-4">Application Details</h2>
        <div id="appDetails" class="space-y-3 mb-6"></div>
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
            if (window.innerWidth < 1024) sidebar.classList.add('-translate-x-full');
        });
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) sidebar?.classList.remove('-translate-x-full');
    });

    function viewApp(id) {
        fetch('../api/get-application.php?id=' + id)
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    const a = d.data;
                    document.getElementById('appDetails').innerHTML = `
                        <p><strong>Job:</strong> ${a.title}</p>
                        <p><strong>Applicant:</strong> ${a.name}</p>
                        <p><strong>Email:</strong> ${a.email}</p>
                        <p><strong>Status:</strong> ${a.status}</p>
                        <p class="bg-gray-100 p-3 rounded whitespace-pre-wrap">${a.cover_letter}</p>
                    `;
                    document.getElementById('viewModal').classList.remove('hidden');
                }
            });
    }

    function closeViewModal() {
        document.getElementById('viewModal').classList.add('hidden');
    }

    function updateAppStatus(id, status) {
        fetch('../api/update-app-status.php', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({ app_id:id, status })
        });
    }
</script>
</body>
</html>
