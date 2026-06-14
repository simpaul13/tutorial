<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold text-white mb-6">Create Account</h1>

    <?php $flash = getFlash(); if ($flash): ?>
        <div class="mb-4 p-3 rounded-lg text-sm <?= $flash['type'] === 'error' ? 'bg-red-500/20 text-red-300 border border-red-500/30' : 'bg-green-500/20 text-green-300 border border-green-500/30' ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/register" class="space-y-4">
        <div>
            <label for="username" class="block text-sm font-medium text-slate-300 mb-1">Username</label>
            <input type="text" name="username" id="username" required
                   class="form-input w-full bg-[#1e293b] border border-slate-600 rounded-lg px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] transition"
                   placeholder="johndoe">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Email</label>
            <input type="email" name="email" id="email" required
                   class="form-input w-full bg-[#1e293b] border border-slate-600 rounded-lg px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] transition"
                   placeholder="you@example.com">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-300 mb-1">Password</label>
            <input type="password" name="password" id="password" required
                   class="form-input w-full bg-[#1e293b] border border-slate-600 rounded-lg px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] transition"
                   placeholder="••••••••">
        </div>

        <div>
            <label for="confirm_password" class="block text-sm font-medium text-slate-300 mb-1">Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm_password" required
                   class="form-input w-full bg-[#1e293b] border border-slate-600 rounded-lg px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] transition"
                   placeholder="••••••••">
        </div>

        <button type="submit" class="btn-primary w-full bg-[#3b82f6] hover:bg-blue-500 text-white font-semibold py-2.5 rounded-lg transition">
            Register
        </button>
    </form>

    <p class="mt-4 text-center text-slate-400 text-sm">
        Already have an account? <a href="/login" class="text-[#3b82f6] hover:text-blue-400 transition">Login here</a>
    </p>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
