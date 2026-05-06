<?php
$pageTitle = 'View Review';
$active    = 'reviews';
ob_start();
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

  <div class="lg:col-span-2 rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-6">
    <!-- Profile + reviewer header -->
    <div class="flex items-center gap-3 mb-4 pb-4 border-b border-white/10">
      <?php if (!empty($row['profile_image'])): ?>
        <img src="<?= base_url($row['profile_image']) ?>" alt="" class="w-12 h-12 rounded-xl object-cover ring-1 ring-white/10">
      <?php else: ?>
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-500/30 to-amber-400/20 ring-1 ring-white/10 flex items-center justify-center text-white font-bold">
          <?= esc(strtoupper(substr($row['profile_name'] ?? '?', 0, 1))) ?>
        </div>
      <?php endif; ?>
      <div class="flex-1 min-w-0">
        <div class="text-[10px] tracking-[0.3em] text-amber-300 uppercase font-bold">Review for</div>
        <h1 class="font-display font-bold text-xl text-white"><?= esc($row['profile_name'] ?? '— deleted profile —') ?></h1>
      </div>
      <?php $sc = ['pending'=>'amber','approved'=>'emerald','spam'=>'red'][$row['status']] ?? 'white'; ?>
      <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-<?= $sc ?>-500/15 ring-1 ring-<?= $sc ?>-400/30 text-[9px] tracking-[0.25em] font-bold text-<?= $sc ?>-300 uppercase"><?= esc($row['status']) ?></span>
    </div>

    <!-- Rating + reviewer -->
    <div class="flex items-center gap-3 mb-4">
      <div class="flex items-center gap-0.5">
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <svg class="w-5 h-5 <?= $i <= $row['rating'] ? 'text-amber-400' : 'text-white/15' ?>" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.6 7.6H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.5 2.4-7.4L2 9.6h7.4z"/></svg>
        <?php endfor; ?>
      </div>
      <span class="text-sm font-semibold text-white"><?= $row['rating'] ?>/5</span>
      <span class="text-white/30">·</span>
      <span class="text-sm text-white/75"><?= esc($row['reviewer']) ?></span>
      <?php if ($row['is_top']): ?>
        <span class="ml-auto inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-500/15 ring-1 ring-amber-400/30 text-[9px] tracking-[0.25em] font-bold text-amber-300 uppercase">★ Top</span>
      <?php endif; ?>
    </div>

    <?php if ($row['title']): ?>
      <h2 class="font-display font-bold text-2xl md:text-3xl text-white mb-3 leading-tight"><?= esc($row['title']) ?></h2>
    <?php endif; ?>
    <p class="text-white/85 leading-relaxed whitespace-pre-line"><?= esc($row['message']) ?></p>

    <div class="mt-6 pt-4 border-t border-white/10 text-[11px] tracking-wider text-white/45 font-mono flex flex-wrap gap-3">
      <span>Created: <?= esc(date('M d, Y · H:i', strtotime($row['created_at']))) ?></span>
      <?php if ($row['updated_at'] && $row['updated_at'] !== $row['created_at']): ?>
        <span class="text-white/25">·</span>
        <span>Updated: <?= esc(date('M d, Y · H:i', strtotime($row['updated_at']))) ?></span>
      <?php endif; ?>
    </div>
  </div>

  <div class="space-y-3">

    <!-- Quick status change -->
    <form method="post" action="<?= base_url('admin/reviews/status/' . $row['id']) ?>" class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 space-y-3">
      <?= csrf_field() ?>
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">Update status</h3>
      <select name="status" class="w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
        <?php foreach (['pending','approved','spam'] as $s): ?>
          <option value="<?= $s ?>" <?= $row['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.18em] uppercase shadow-md shadow-red-600/40 hover:-translate-y-0.5 transition">Save</button>
    </form>

    <!-- Toggle top -->
    <form method="post" action="<?= base_url('admin/reviews/toggle-top/' . $row['id']) ?>">
      <?= csrf_field() ?>
      <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full <?= $row['is_top'] ? 'bg-amber-500/20 ring-1 ring-amber-400/40 text-amber-200' : 'bg-amber-500/10 ring-1 ring-amber-400/25 text-amber-300' ?> text-xs font-bold tracking-[0.18em] uppercase hover:bg-amber-500/25 transition">
        <?= $row['is_top'] ? '★ Unmark top' : '☆ Mark as top review' ?>
      </button>
    </form>

    <a href="<?= base_url('admin/reviews/edit/' . $row['id']) ?>" class="block text-center w-full px-5 py-2.5 rounded-full bg-white/5 ring-1 ring-white/10 text-white/85 text-xs font-bold tracking-[0.18em] uppercase hover:bg-white/10 hover:text-white transition">
      Edit review
    </a>

    <?php if (!empty($row['profile_slug'])): ?>
      <a href="<?= base_url('profile/' . $row['profile_slug']) ?>#reviews" target="_blank" class="block text-center w-full px-5 py-2.5 rounded-full bg-white/5 ring-1 ring-white/10 text-white/85 text-xs font-bold tracking-[0.18em] uppercase hover:bg-white/10 hover:text-white transition">
        View on site
      </a>
    <?php endif; ?>

    <form method="post" action="<?= base_url('admin/reviews/delete/' . $row['id']) ?>" data-confirm="Delete this review permanently?">
      <?= csrf_field() ?>
      <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-red-500/10 ring-1 ring-red-400/25 text-red-300 text-xs font-bold tracking-[0.18em] uppercase hover:bg-red-500/20 transition">
        Delete review
      </button>
    </form>

    <a href="<?= base_url('admin/reviews') ?>" class="block text-center text-[11px] tracking-[0.25em] uppercase font-bold text-white/55 hover:text-white transition">← Back to all reviews</a>
  </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
