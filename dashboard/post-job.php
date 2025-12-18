<?php
include '../config/database.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

$user = get_current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Job - JobHub</title>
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
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
            <h1 class="text-3xl font-bold mb-6">Post a New Job</h1>

            <form id="jobForm" class="space-y-6">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Job Title</label>
                    <input type="text" id="title" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none" placeholder="e.g., Senior PHP Developer">
                    <p id="titleError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">Description</label>
                    <textarea id="description" rows="6" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none" placeholder="Job description..."></textarea>
                    <p id="descriptionError" class="text-red-600 text-sm mt-1"></p>
                    <p class="text-gray-500 text-sm mt-1"><span id="descCount">0</span>/500 characters</p>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">Required Skills</label>
                    <textarea id="skills" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none" placeholder="PHP, JavaScript, MySQL (comma-separated)"></textarea>
                    <p id="skillsError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Salary Range</label>
                        <input type="text" id="salary" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none" placeholder="$50,000 - $70,000">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Location</label>
                        <input type="text" id="location" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none" placeholder="New York, USA">
                        <p id="locationError" class="text-red-600 text-sm mt-1"></p>
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">Job Type</label>
                    <select id="jobType" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none">
                        <option value="">Select Job Type</option>
                        <option value="Full-time">Full-time</option>
                        <option value="Part-time">Part-time</option>
                        <option value="Contract">Contract</option>
                        <option value="Internship">Internship</option>
                    </select>
                    <p id="jobTypeError" class="text-red-600 text-sm mt-1"></p>
                </div>

                <div id="alertBox" class="hidden p-4 rounded"></div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition font-bold">Post Job</button>
            </form>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        const form = document.getElementById('jobForm');
        const titleInput = document.getElementById('title');
        const descInput = document.getElementById('description');
        const skillsInput = document.getElementById('skills');
        const locationInput = document.getElementById('location');
        const jobTypeInput = document.getElementById('jobType');
        const alertBox = document.getElementById('alertBox');

        const validators = {
            title: (value) => {
                if (!value || value.trim().length < 5) return ['Title must be at least 5 characters'];
                if (value.length > 150) return ['Title cannot exceed 150 characters'];
                return [];
            },
            description: (value) => {
                if (!value || value.trim().length < 20) return ['Description must be at least 20 characters'];
                if (value.length > 500) return ['Description cannot exceed 500 characters'];
                return [];
            },
            skills: (value) => {
                if (!value || value.trim().length === 0) return ['Please enter required skills'];
                return [];
            },
            location: (value) => {
                if (!value || value.trim().length < 3) return ['Location is required'];
                return [];
            },
            jobType: (value) => {
                if (!value) return ['Please select a job type'];
                return [];
            }
        };

        titleInput.addEventListener('input', () => {
            const errors = validators.title(titleInput.value);
            document.getElementById('titleError').textContent = errors.join(', ');
            titleInput.classList.toggle('border-red-500', errors.length > 0);
        });

        descInput.addEventListener('input', () => {
            document.getElementById('descCount').textContent = descInput.value.length;
            const errors = validators.description(descInput.value);
            document.getElementById('descriptionError').textContent = errors.join(', ');
            descInput.classList.toggle('border-red-500', errors.length > 0);
        });

        skillsInput.addEventListener('blur', () => {
            const errors = validators.skills(skillsInput.value);
            document.getElementById('skillsError').textContent = errors.join(', ');
            skillsInput.classList.toggle('border-red-500', errors.length > 0);
        });

        locationInput.addEventListener('blur', () => {
            const errors = validators.location(locationInput.value);
            document.getElementById('locationError').textContent = errors.join(', ');
            locationInput.classList.toggle('border-red-500', errors.length > 0);
        });

        jobTypeInput.addEventListener('change', () => {
            const errors = validators.jobType(jobTypeInput.value);
            document.getElementById('jobTypeError').textContent = errors.join(', ');
            jobTypeInput.classList.toggle('border-red-500', errors.length > 0);
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const titleErrors = validators.title(titleInput.value);
            const descErrors = validators.description(descInput.value);
            const skillsErrors = validators.skills(skillsInput.value);
            const locationErrors = validators.location(locationInput.value);
            const jobTypeErrors = validators.jobType(jobTypeInput.value);

            if (titleErrors.length > 0 || descErrors.length > 0 || skillsErrors.length > 0 || 
                locationErrors.length > 0 || jobTypeErrors.length > 0) {
                showAlert('Please fix the errors above', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('title', titleInput.value);
            formData.append('description', descInput.value);
            formData.append('required_skills', skillsInput.value);
            formData.append('salary', document.getElementById('salary').value);
            formData.append('location', locationInput.value);
            formData.append('job_type', jobTypeInput.value);

            try {
                const response = await fetch('../api/post-job.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                
                if (data.success) {
                    showAlert('Job posted successfully! Redirecting...', 'success');
                    setTimeout(() => window.location.href = 'my-jobs.php', 1500);
                } else {
                    showAlert(data.message, 'error');
                }
            } catch (error) {
                showAlert('Failed to post job. Try again.', 'error');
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