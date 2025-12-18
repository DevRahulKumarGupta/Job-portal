<aside class="bg-white rounded-lg shadow p-6">
    <div class="text-center mb-6">
        <div class="text-5xl font-bold text-blue-600 mb-2">
            <?= strtoupper(substr($user['name'], 0, 1)) ?>
        </div>
        <p class="font-bold"><?= htmlspecialchars($user['name']) ?></p>
        <p class="text-sm text-gray-600"><?= htmlspecialchars($user['email']) ?></p>
    </div>

    <nav class="space-y-2">
        <a href="profile.php" class="block px-4 py-2 rounded hover:bg-gray-100">Profile</a>
        <a href="post-job.php" class="block px-4 py-2 rounded hover:bg-gray-100">Post Job</a>
        <a href="my-jobs.php" class="block px-4 py-2 rounded hover:bg-gray-100">My Jobs</a>
        <a href="my-applications.php" class="block px-4 py-2 rounded hover:bg-gray-100">Applications</a>
    </nav>
</aside>
