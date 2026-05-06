<?php
$pageTitle = 'Blog Posts';
$active    = 'blogs';
ob_start();
?>

<div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 overflow-hidden">
  <div class="flex items-center justify-between px-5 py-4 border-b border-white/10">
    <h2 class="font-display text-lg font-bold text-white"><?= count($rows) ?> blog posts</h2>
    <a href="<?= base_url('admin/blogs/create') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-[11px] font-bold tracking-wider shadow-md shadow-red-600/40 hover:-translate-y-0.5 transition">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      New post
    </a>
  </div>

  <?php if (empty($rows)): ?>
    <div class="px-5 py-16 text-center">
      <h3 class="font-display text-xl font-bold text-white">No blog posts yet</h3>
      <p class="mt-2 text-sm text-white/55"><a href="<?= base_url('admin/blogs/create') ?>" class="text-red-400 hover:text-red-300">Write your first post →</a></p>
    </div>
  <?php else: ?>
    <ul class="divide-y divide-white/5">
      <?php foreach ($rows as $r): ?>
        <li class="flex items-start gap-4 px-5 py-4 hover:bg-white/[0.02] transition">
          <?php if (!empty($r['image'])): ?>
            <img src="<?= base_url($r['image']) ?>" alt="" class="w-20 h-14 rounded-lg object-cover ring-1 ring-white/10 flex-shrink-0">
          <?php else: ?>
            <div class="w-20 h-14 rounded-lg bg-gradient-to-br from-red-500/20 to-amber-400/15 ring-1 ring-white/10 flex-shrink-0"></div>
          <?php endif; ?>
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap mb-1">
              <?php $sc = $r['status'] === 'published' ? 'emerald' : 'amber'; ?>
              <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-<?= $sc ?>-500/15 ring-1 ring-<?= $sc ?>-400/30 text-[9px] tracking-[0.2em] font-bold text-<?= $sc ?>-300 uppercase">
                <?= esc($r['status']) ?>
              </span>
              <?php if (!empty($r['category'])): ?>
                <span class="text-[10px] tracking-[0.2em] font-bold text-red-300 uppercase"><?= esc($r['category']) ?></span>
              <?php endif; ?>
              <?php if ($r['is_featured']): ?>
                <span class="text-amber-300 text-xs">★ Featured</span>
              <?php endif; ?>
            </div>
            <h3 class="font-display font-bold text-white text-base md:text-lg leading-tight truncate"><?= esc($r['title']) ?></h3>
            <?php if (!empty($r['excerpt'])): ?>
              <p class="mt-1 text-[12px] text-white/55 line-clamp-2"><?= esc($r['excerpt']) ?></p>
            <?php endif; ?>
            <div class="mt-1.5 text-[10px] tracking-wider text-white/35 font-mono"><?= esc(date('M d, Y', strtotime($r['created_at']))) ?> · <?= (int) $r['mins_read'] ?> min read</div>
          </div>
          <div class="flex items-center gap-1 flex-shrink-0">
            <a href="<?= base_url('admin/blogs/edit/' . $r['id']) ?>" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-amber-500/10 ring-1 ring-amber-400/25 text-amber-300 hover:bg-amber-500/25 transition" title="Edit">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
            </a>
            <form method="post" action="<?= base_url('admin/blogs/delete/' . $r['id']) ?>" data-confirm="Delete &quot;<?= esc($r['title']) ?>&quot;?" class="inline">
              <?= csrf_field() ?>
              <button type="submit" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-red-500/10 ring-1 ring-red-400/25 text-red-300 hover:bg-red-500/25 transition" title="Delete">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 01-2 2H9a2 2 0 01-2-2L5 6"/></svg>
              </button>
            </form>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
