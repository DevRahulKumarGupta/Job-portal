<?php 
include 'config/database.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$job_id = sanitize($_GET['id'] ?? '');
$stmt = $conn->prepare("SELECT j.*, u.name as employer_name FROM jobs j 
                        JOIN users u ON j.user_id = u.id WHERE j.id = ?");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();

if (!$job) {
    redirect('browse-jobs.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply Job - JobHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <header class="sticky top-0 z-50 bg-white shadow">
        <nav class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="index.php" class="text-2xl font-bold text-blue-600">JobHub</a>
                <div class="flex gap-4">
                    <a href="browse-jobs.php" class="text-gray-700 hover:text-blue-600">Browse Jobs</a>
                    <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <div class="max-w-2xl mx-auto px-4 py-12">
        <a href="browse-jobs.php" class="text-blue-600 hover:underline mb-4 inline-block">← Back to Jobs</a>

        <div class="bg-white rounded-lg shadow p-8">
            <h1 class="text-3xl font-bold mb-2"><?php echo $job['title']; ?></h1>
            <p class="text-gray-600 mb-2">by <?php echo $job['employer_name']; ?></p>
            <p class="text-gray-700"><?php echo $job['location']; ?> • <?php echo $job['job_type']; ?></p>

            <hr class="my-6">

            <form id="applyForm" class="space-y-6">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Cover Letter</label>
                    <textarea id="coverLetter" rows="8" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none" placeholder="Tell us why you're a great fit..."></textarea>
                    <p id="coverError" class="text-red-600 text-sm mt-1"></p>
                    <p class="text-gray-500 text-sm mt-1"><span id="charCount">0</span>/1000 characters</p>
                </div>

                <div id="alertBox" class="hidden p-4 rounded"></div>

                <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition font-bold">Submit Application</button>
            </form>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        const form = document.getElementById('applyForm');
        const coverInput = document.getElementById('coverLetter');
        const alertBox = document.getElementById('alertBox');

        const validators = {
            coverLetter: (value) => {
                if (!value || value.trim().length < 50) return ['Cover letter must be at least 50 characters'];
                if (value.length > 1000) return ['Cover letter cannot exceed 1000 characters'];
                return [];
            }
        };

        coverInput.addEventListener('input', () => {
            document.getElementById('charCount').textContent = coverInput.value.length;
            const errors = validators.coverLetter(coverInput.value);
            document.getElementById('coverError').textContent = errors.join(', ');
            coverInput.classList.toggle('border-red-500', errors.length > 0);
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const coverErrors = validators.coverLetter(coverInput.value);
            if (coverErrors.length > 0) {
                showAlert(coverErrors.join(', '), 'error');
                return;
            }

            const formData = new FormData();
            formData.append('job_id', <?php echo $job['id']; ?>);
            formData.append('cover_letter', coverInput.value);

            try {
                const response = await fetch('api/apply-job.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                
                if (data.success) {
                    showAlert('Application submitted successfully!', 'success');
                    setTimeout(() => window.location.href = 'dashboard/my-applications.php', 1500);
                } else {
                    showAlert(data.message, 'error');
                }
            } catch (error) {
                showAlert('Application failed. Try again.', 'error');
            }
        });

        function showAlert(msg, type) {
            alertBox.textContent = msg;
            alertBox.className = 'p-4 rounded ' + 
                (type === 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700');
            alertBox.classList.remove('hidden');
        }
    </script>
</body>
</html>