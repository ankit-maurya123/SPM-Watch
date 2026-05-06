<?php
$pageTitle = 'SEO / Meta Tags';
$active    = 'metatags';
ob_start();
?>

<div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 overflow-hidden">
  <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-white/10">
    <div>
      <h2 class="font-display text-lg font-bold text-white"><?= count($rows) ?> page meta tags</h2>
      <p class="text-[11px] text-white/45 mt-0.5">Manage title, description, keywords and OG image for every public page.</p>
    </div>
    <a href="<?= base_url('admin/metatags/create') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-[11px] font-bold tracking-wider shadow-md shadow-red-600/40 hover:-translate-y-0.5 transition flex-shrink-0">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      New page
    </a>
  </div>

  <?php if (empty($rows)): ?>
    <div class="px-5 py-16 text-center">
      <div class="inline-flex w-14 h-14 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 mb-3">
        <svg class="w-6 h-6 text-white/45" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M2 12h20M12 2a15.3 15.3 0 010 20M12 2a15.3 15.3 0 000 20"/></svg>
      </div>
      <h3 class="font-display text-xl font-bold text-white">No meta tags yet</h3>
      <p class="mt-2 text-sm text-white/55">Add SEO meta for every public page — <a href="<?= base_url('admin/metatags/create') ?>" class="text-red-400 hover:text-red-300">add the first one →</a></p>
    </div>
  <?php else: ?>
    <ul class="divide-y divide-white/5">
      <?php foreach ($rows as $r): ?>
        <li class="hover:bg-white/[0.02] transition">
          <div class="flex items-start gap-4 px-5 py-4">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-500/30 to-amber-400/20 ring-1 ring-white/10 flex items-center justify-center text-amber-300 flex-shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M2 12h20"/></svg>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 flex-wrap mb-1">
                <span class="text-[10px] tracking-[0.3em] font-bold text-amber-300 uppercase font-mono"><?= esc($r['page_key']) ?></span>
                <?php $sc = $r['status'] === 'active' ? 'emerald' : 'rose'; ?>
                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-<?= $sc ?>-500/15 ring-1 ring-<?= $sc ?>-400/30 text-[8px] tracking-[0.2em] font-bold text-<?= $sc ?>-300 uppercase"><?= esc($r['status']) ?></span>
              </div>
              <h3 class="font-display font-bold text-white text-base md:text-lg leading-tight truncate"><?= esc($r['page_title']) ?></h3>
              <div class="text-[11px] text-red-300 font-mono truncate mt-0.5"><?= esc($r['page_url']) ?></div>
              <p class="mt-1.5 text-[12px] text-white/55 line-clamp-2"><?= esc($r['meta_description']) ?></p>
            </div>
            <div class="flex items-center gap-1 flex-shrink-0">
              <a href="<?= base_url('admin/metatags/show/' . $r['id']) ?>" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-white/5 ring-1 ring-white/10 text-white/65 hover:bg-white/15 hover:text-white transition" title="View">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
              </a>
              <a href="<?= base_url('admin/metatags/edit/' . $r['id']) ?>" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-amber-500/10 ring-1 ring-amber-400/25 text-amber-300 hover:bg-amber-500/25 transition" title="Edit">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
              </a>
              <form method="post" action="<?= base_url('admin/metatags/delete/' . $r['id']) ?>" data-confirm="Delete meta tag for &quot;<?= esc($r['page_title']) ?>&quot;?" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-red-500/10 ring-1 ring-red-400/25 text-red-300 hover:bg-red-500/25 transition" title="Delete">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 01-2 2H9a2 2 0 01-2-2L5 6"/></svg>
                </button>
              </form>
            </div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
