<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-white mb-6">Edit Post</h1>

    <?php $flash = getFlash(); if ($flash): ?>
        <div class="mb-4 p-3 rounded-lg text-sm <?= $flash['type'] === 'error' ? 'bg-red-500/20 text-red-300 border border-red-500/30' : 'bg-green-500/20 text-green-300 border border-green-500/30' ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/posts/<?= e($post['id']) ?>/edit" class="space-y-4">
        <div>
            <label for="title" class="block text-sm font-medium text-slate-300 mb-1">Title</label>
            <input type="text" name="title" id="title" required
                   class="form-input w-full bg-[#1e293b] border border-slate-600 rounded-lg px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] transition"
                   value="<?= e($post['title']) ?>">
        </div>

        <div>
            <label for="content" class="block text-sm font-medium text-slate-300 mb-1">Content</label>
            <textarea name="content" id="content" rows="8" required
                      class="form-input w-full bg-[#1e293b] border border-slate-600 rounded-lg px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] transition resize-y"><?= e($post['content']) ?></textarea>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary bg-[#3b82f6] hover:bg-blue-500 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                Update Post
            </button>
            <a href="/feed" class="text-slate-400 hover:text-white transition text-sm px-4 py-2.5">Cancel</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
