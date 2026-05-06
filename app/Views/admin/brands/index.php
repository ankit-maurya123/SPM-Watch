<?php ob_start(); ?>

<div class="flex items-center justify-end mb-4">
  <a href="<?= base_url('admin/brands/create') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.22em] uppercase shadow-md">
    + New Brand
  </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5">
  <?php foreach ($brands as $b): ?>
    <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <div class="font-display text-xl font-bold text-white"><?= esc($b['name']) ?></div>
          <div class="font-mono text-[11px] text-amber-300/80 mt-0.5"><?= esc($b['slug']) ?></div>
        </div>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] tracking-wider uppercase font-bold <?= $b['status'] === 'active' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-white/10 text-white/55' ?>">
          <?= esc($b['status']) ?>
        </span>
      </div>
      <?php if (!empty($b['description'])): ?>
        <p class="mt-3 text-sm text-white/60 line-clamp-2"><?= esc($b['description']) ?></p>
      <?php endif; ?>
      <div class="mt-4 flex items-center justify-between text-xs">
        <span class="text-white/55"><span class="text-white font-bold"><?= (int) $b['product_count'] ?></span> products</span>
        <div class="flex items-center gap-1.5">
          <a href="<?= base_url('admin/brands/edit/' . $b['id']) ?>" class="px-3 py-1.5 rounded-lg bg-amber-500/15 ring-1 ring-amber-400/30 text-amber-300 text-[11px] hover:bg-amber-500/25 transition font-semibold">Edit</a>
          <form method="post" action="<?= base_url('admin/brands/delete/' . $b['id']) ?>" data-confirm="Delete this brand? Products will keep referring to it by slug." class="inline">
            <?= csrf_field() ?>
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-500/15 ring-1 ring-red-400/30 text-red-300 text-[11px] hover:bg-red-500/25 transition font-semibold">Delete</button>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php';
