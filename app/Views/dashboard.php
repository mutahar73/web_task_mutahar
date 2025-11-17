<?php
ob_start();

/** @var array $user */
/** @var array|null $stats */

// Safe values so that we don't get warnings if something is missing
$totalPosts  = (int)($stats['posts'] ?? 0);
$memberSince = $user['created_at'] ?? null;
?>

<div class="space-y-6">

    <!-- Welcome card -->
    <div class="glass-card p-6">
        <h2 class="text-xl font-bold mb-1">
            Hi, <?= htmlspecialchars($user['name'] ?? 'User') ?> 👋
        </h2>
        <p class="text-sm text-gray-600">
            You're logged in as <?= htmlspecialchars($user['email'] ?? '') ?>
        </p>
    </div>

    <!-- Stats row -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Total posts -->
        <div class="glass-card p-5 text-center">
            <p class="text-xs text-gray-500 mb-1">Total Posts</p>
            <p class="text-2xl font-bold"><?= $totalPosts ?></p>
        </div>

        <!-- Member since -->
        <div class="glass-card p-5 text-center">
            <p class="text-xs text-gray-500 mb-1">Member Since</p>
            <p class="text-sm font-semibold">
                <?= htmlspecialchars($memberSince ?? '—') ?>
            </p>
        </div>

        <!-- Test email -->
        <div class="glass-card p-5 text-center">
            <p class="text-xs text-gray-500 mb-2">Test Email</p>
            <a href="/test-mail"
               class="inline-flex items-center justify-center px-4 py-2 rounded-full
                      bg-blue-500 text-white text-sm font-semibold shadow hover:bg-blue-600 transition">
                Send
            </a>
        </div>
    </div>

    <!-- Quick actions -->
    <div class="flex flex-wrap gap-3">
        <a href="/create-post"
           class="inline-flex items-center justify-center px-4 py-2 rounded-full
                  bg-indigo-600 text-white text-sm font-semibold shadow hover:bg-indigo-700 transition">
            + Create Post
        </a>

        <a href="/posts"
           class="inline-flex items-center justify-center px-4 py-2 rounded-full
                  border border-gray-300 text-gray-700 text-sm hover:bg-gray-100 transition">
            View Posts
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>