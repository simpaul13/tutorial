<?php require __DIR__ . '/../layouts/header.php'; ?>

<div>
    <h1 class="text-2xl font-bold text-white mb-6">Feed</h1>

    <?php $flash = getFlash(); if ($flash): ?>
        <div class="mb-4 p-3 rounded-lg text-sm <?= $flash['type'] === 'error' ? 'bg-red-500/20 text-red-300 border border-red-500/30' : 'bg-green-500/20 text-green-300 border border-green-500/30' ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($posts)): ?>
        <div class="bg-[#1e293b] rounded-xl p-8 text-center text-slate-400">
            <p class="text-lg">No posts yet.</p>
            <a href="/posts/create" class="mt-3 inline-block text-[#3b82f6] hover:text-blue-400 transition text-sm">Be the first to post →</a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($posts as $post): ?>
                <div class="bg-[#1e293b] rounded-xl p-5 border border-slate-700/50">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h2 class="text-lg font-semibold text-white mb-1"><?= e($post['title']) ?></h2>
                            <p class="text-slate-400 text-sm mb-3 leading-relaxed"><?= e(mb_strimwidth($post['content'], 0, 200, '...')) ?></p>
                            <div class="flex items-center gap-3 text-xs text-slate-500">
                                <span class="text-slate-300 font-medium">by <?= e($post['username']) ?></span>
                                <span>•</span>
                                <span><?= e(timeAgo($post['created_at'])) ?></span>
                            </div>
                        </div>

                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']): ?>
                            <div class="flex items-center gap-2 ml-4">
                                <a href="/posts/<?= e($post['id']) ?>/edit"
                                   class="text-xs text-[#3b82f6] hover:text-blue-400 transition px-2 py-1 rounded border border-[#3b82f6]/30 hover:border-blue-400">
                                    Edit
                                </a>
                                <form method="POST" action="/posts/<?= e($post['id']) ?>/delete" onsubmit="return confirm('Delete this post?')">
                                    <button type="submit" class="text-xs text-red-400 hover:text-red-300 transition px-2 py-1 rounded border border-red-500/30 hover:border-red-400">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
