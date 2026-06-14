<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutorial — PHP MVC Post App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="bg-[#0f172a] text-white min-h-screen">

<!-- Navigation -->
<nav class="bg-[#1e293b] border-b border-slate-700">
    <div class="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between">
        <!-- Logo -->
        <a href="/" class="text-xl font-bold text-[#3b82f6] hover:text-blue-400 transition">📝 Tutorial</a>

        <div class="flex items-center gap-4">
            <a href="/feed" class="text-slate-300 hover:text-white transition text-sm">Feed</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/posts/create" class="bg-[#3b82f6] hover:bg-blue-500 text-white text-sm font-medium px-4 py-2 rounded-lg transition">+ New Post</a>
                <a href="/profile" class="text-slate-300 hover:text-white transition text-sm">Profile</a>
                <a href="/logout" class="text-slate-400 hover:text-red-400 transition text-sm">Logout</a>
            <?php else: ?>
                <a href="/login" class="text-slate-300 hover:text-white transition text-sm">Login</a>
                <a href="/register" class="bg-[#3b82f6] hover:bg-blue-500 text-white text-sm font-medium px-4 py-2 rounded-lg transition">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="max-w-4xl mx-auto px-4 py-8">
