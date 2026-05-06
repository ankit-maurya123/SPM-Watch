<?php
$pageTitle = 'View Meta Tag';
$active    = 'metatags';
ob_start();
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

  <div class="lg:col-span-2 space-y-5">
    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-6">
      <div class="flex items-center gap-2 mb-2">
        <span class="text-[10px] tracking-[0.3em] font-bold text-amber-300 uppercase font-mono"><?= esc($row['page_key']) ?></span>
        <?php $sc = $row['status'] === 'active' ? 'emerald' : 'rose'; ?>
        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-<?= $sc ?>-500/15 ring-1 ring-<?= $sc ?>-400/30 text-[9px] tracking-[0.25em] font-bold text-<?= $sc ?>-300 uppercase"><?= esc($row['status']) ?></span>
      </div>
      <h1 class="font-display font-bold text-2xl md:text-3xl text-white tracking-tight"><?= esc($row['page_title']) ?></h1>
      <div class="mt-2 text-sm text-red-300 font-mono break-all"><?= esc($row['page_url']) ?></div>
    </div>

    <!-- Search-result preview -->
    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-6">
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-4">Google Search Preview</h3>
      <div class="bg-white rounded-xl p-5 max-w-2xl">
        <div class="text-xs text-emerald-700 truncate"><?= esc(rtrim((string) (config('App')->baseURL ?: 'http://localhost'), '/') . $row['page_url']) ?></div>
        <div class="font-medium text-blue-700 text-xl mt-1 leading-snug truncate"><?= esc($row['meta_title']) ?></div>
        <div class="text-sm text-gray-700 mt-1 line-clamp-2"><?= esc($row['meta_description']) ?></div>
      </div>
    </div>

    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-6 space-y-3">
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">All meta values</h3>
      <?php
      $kvs = [
        'Meta title'       => $row['meta_title'],
        'Meta description' => $row['meta_description'],
        'Meta keywords'    => $row['meta_keywords'],
        'Canonical URL'    => $row['canonical_url'],
        'Robots'           => $row['robots'],
        'OG image'         => $row['og_image'],
      ];
      foreach ($kvs as $label => $val): ?>
        <div class="flex flex-col sm:flex-row gap-1 sm:gap-3 py-2 border-b border-white/5 last:border-0">
          <span class="text-[10px] tracking-[0.3em] font-bold text-white/45 uppercase sm:w-44 flex-shrink-0"><?= esc($label) ?></span>
          <span class="text-sm text-white/85 break-all"><?= $val ? esc($val) : '<span class="text-white/30">— not set —</span>' ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="space-y-3">
    <?php if (!empty($row['og_image'])): ?>
      <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5">
        <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-3">OG image</h3>
        <img src="<?= base_url($row['og_image']) ?>" alt="" class="w-full aspect-video object-cover rounded-xl ring-1 ring-white/10">
      </div>
    <?php endif; ?>

    <a href="<?= base_url('admin/metatags/edit/' . $row['id']) ?>" class="block text-center w-full px-5 py-3 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.18em] uppercase shadow-md shadow-red-600/40 hover:-translate-y-0.5 transition">
      Edit
    </a>
    <a href="<?= base_url('admin/metatags') ?>" class="block text-center w-full px-5 py-3 rounded-full bg-white/5 ring-1 ring-white/10 text-white/70 text-xs font-bold tracking-[0.18em] uppercase hover:bg-white/10 hover:text-white transition">
      Back to list
    </a>
  </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
