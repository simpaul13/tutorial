<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-white mb-6">My Profile</h1>

    <?php $flash = getFlash(); if ($flash): ?>
        <div class="mb-4 p-3 rounded-lg text-sm <?= $flash['type'] === 'error' ? 'bg-red-500/20 text-red-300 border border-red-500/30' : 'bg-green-500/20 text-green-300 border border-green-500/30' ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <!-- Profile Card -->
    <div class="bg-[#1e293b] rounded-xl p-6 border border-slate-700/50 mb-8">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-14 h-14 rounded-full bg-[#3b82f6] flex items-center justify-center text-xl font-bold text-white">
                <?= strtoupper(substr(e($user['username']), 0, 1)) ?>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-white"><?= e($user['username']) ?></h2>
                <p class="text-sm text-slate-400"><?= e($user['email']) ?></p>
            </div>
        </div>
        <p class="text-slate-300 text-sm mb-2">
            <span class="text-slate-500">Bio:</span>
            <?= e($user['bio'] ?: 'No bio yet.') ?>
        </p>
        <p class="text-slate-500 text-xs">Member since <?= e($user['created_at']) ?></p>
    </div>

    <!-- Update Form -->
    <div class="bg-[#1e293b] rounded-xl p-6 border border-slate-700/50 mb-8">
        <h3 class="text-lg font-semibold text-white mb-4">Update Profile</h3>
        <form method="POST" action="/profile/update" class="space-y-4">
            <div>
                <label for="username" class="block text-sm font-medium text-slate-300 mb-1">Username</label>
                <input type="text" name="username" id="username" required
                       class="form-input w-full bg-[#0f172a] border border-slate-600 rounded-lg px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] transition"
                       value="<?= e($user['username']) ?>">
            </div>

            <div>
                <label for="bio" class="block text-sm font-medium text-slate-300 mb-1">Bio</label>
                <textarea name="bio" id="bio" rows="3"
                          class="form-input w-full bg-[#0f172a] border border-slate-600 rounded-lg px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] transition resize-y"
                          placeholder="Tell us about yourself..."><?= e($user['bio'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn-primary bg-[#3b82f6] hover:bg-blue-500 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                Save Changes
            </button>
        </form>
    </div>

    <!-- User's Posts -->
    <h3 class="text-lg font-semibold text-white mb-4">My Posts</h3>
    <?php if (empty($posts)): ?>
        <div class="bg-[#1e293b] rounded-xl p-6 text-center text-slate-400 border border-slate-700/50">
            You haven't posted anything yet.
        </div>
    <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($posts as $post): ?>
                <div class="bg-[#1e293b] rounded-xl p-4 border border-slate-700/50 flex items-center justify-between">
                    <div class="flex-1">
                        <h4 class="text-white font-medium text-sm"><?= e($post['title']) ?></h4>
                        <p class="text-slate-500 text-xs mt-1"><?= e(timeAgo($post['created_at'])) ?></p>
                    </div>
                    <a href="/posts/<?= e($post['id']) ?>/edit" class="text-xs text-[#3b82f6] hover:text-blue-400 transition">Edit</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
