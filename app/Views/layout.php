<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'AuthBoard' ?></title>

    <!-- Bootstrap + Tailwind -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .glass-card {
            backdrop-filter: blur(18px);
            background: rgba(255, 255, 255, 0.65);
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.4);
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-800">

<!-- NAVBAR -->
<nav class="bg-white/80 backdrop-blur-lg shadow-sm sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="w-3 h-3 rounded-full bg-indigo-600 shadow"></div>
            <span class="font-bold text-lg tracking-wide">AuthBoard</span>
        </div>

        <div class="flex items-center space-x-4 text-sm">
            <?php if (!empty($_SESSION['user'])): ?>
                <a class="hover:text-indigo-600" href="/dashboard">Dashboard</a>
                <a class="hover:text-indigo-600" href="/posts">Posts</a>
                <a class="text-red-500 font-semibold" href="/logout">Logout</a>
            <?php else: ?>
                <a class="hover:text-indigo-600" href="/login">Login</a>
                <a class="hover:text-indigo-600" href="/register">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- FLASH MESSAGES -->
<div class="max-w-xl mx-auto mt-4 px-3">
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-3">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-3">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
</div>

<!-- MAIN -->
<main class="max-w-4xl mx-auto px-4 mt-6">
    <?= $content ?>
</main>

<!-- FOOTER -->
<footer class="text-center mt-12 pb-6 text-gray-500 text-sm">
    AuthBoard © <?= date("Y") ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>