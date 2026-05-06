<?php
$pageTitle = 'Categories';
$active    = 'categories';
ob_start();
?>

<div class="flex items-center justify-between gap-3 mb-5">
  <div>
    <p class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">Catalog</p>
    <h2 class="font-display text-xl md:text-2xl font-bold text-white">All categories <span class="text-white/35 text-base font-normal">· <?= count($rows) ?></span></h2>
  </div>
  <a href="<?= base_url('admin/categories/create') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-[11px] font-bold tracking-wider shadow-md shadow-red-600/40 hover:-translate-y-0.5 transition flex-shrink-0">
    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    New category
  </a>
</div>

<?php if (empty($rows)): ?>
  <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 px-5 py-16 text-center">
    <h3 class="font-display text-xl font-bold text-white">No categories yet</h3>
    <p class="mt-2 text-sm text-white/55"><a href="<?= base_url('admin/categories/create') ?>" class="text-red-400 hover:text-red-300">Create your first category →</a></p>
  </div>
<?php else: ?>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4">
    <?php foreach ($rows as $r):
      $color = $r['color'] ?? 'red';
      $sc    = $r['status'] === 'active' ? 'emerald' : 'rose';
    ?>
      <div class="group relative rounded-2xl bg-white/[0.03] ring-1 ring-white/10 hover:ring-white/25 hover:bg-white/[0.06] overflow-hidden transition-all">
        <!-- Tone halo -->
        <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full bg-<?= esc($color) ?>-500/20 blur-2xl pointer-events-none"></div>

        <div class="relative p-5">
          <!-- Top row: icon + status -->
          <div class="flex items-start justify-between gap-2 mb-4">
            <span class="inline-flex w-12 h-12 items-center justify-center rounded-xl bg-<?= esc($color) ?>-500/15 ring-1 ring-<?= esc($color) ?>-400/25 text-<?= esc($color) ?>-300">
              <span class="font-display font-bold text-xl"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></span>
            </span>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-<?= $sc ?>-500/15 ring-1 ring-<?= $sc ?>-400/30 text-[9px] tracking-[0.2em] font-bold text-<?= $sc ?>-300 uppercase">
              <span class="w-1 h-1 rounded-full bg-<?= $sc ?>-400"></span><?= esc($r['status']) ?>
            </span>
          </div>

          <!-- Name -->
          <h3 class="font-display font-bold text-xl md:text-2xl text-white leading-tight tracking-tight"><?= esc($r['name']) ?></h3>
          <div class="mt-1 text-[11px] text-white/45 font-mono">/<?= esc($r['slug']) ?></div>
          <?php if (!empty($r['description'])): ?>
            <p class="mt-2 text-[12px] text-white/55 line-clamp-2 leading-relaxed"><?= esc($r['description']) ?></p>
          <?php endif; ?>

          <!-- Meta -->
          <div class="mt-4 pt-4 border-t border-white/10 flex items-center justify-between gap-2">
            <div class="flex items-center gap-3 text-[10px] tracking-wider text-white/45">
              <span class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-<?= esc($color) ?>-500"></span>
                <?= esc($color) ?>
              </span>
              <span class="text-white/25">·</span>
              <span class="font-mono">order #<?= esc($r['sort_order']) ?></span>
            </div>
            <div class="flex items-center gap-1">
              <a href="<?= base_url('admin/categories/edit/' . $r['id']) ?>" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-amber-500/10 ring-1 ring-amber-400/25 text-amber-300 hover:bg-amber-500/25 transition" title="Edit">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
              </a>
              <form method="post" action="<?= base_url('admin/categories/delete/' . $r['id']) ?>" data-confirm="Delete &quot;<?= esc($r['name']) ?>&quot;?" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-red-500/10 ring-1 ring-red-400/25 text-red-300 hover:bg-red-500/25 transition" title="Delete">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 01-2 2H9a2 2 0 01-2-2L5 6"/></svg>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
