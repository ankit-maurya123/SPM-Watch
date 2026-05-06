<?php
$pageTitle = 'View Profile';
$active    = 'profiles';
$gallery = [];
if (!empty($row['gallery'])) {
    $decoded = json_decode($row['gallery'], true);
    if (is_array($decoded)) $gallery = array_values($decoded);
}
ob_start();
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
  <div class="lg:col-span-1">
    <!-- Main cover image -->
    <?php if (!empty($row['image'])): ?>
      <img id="mainCover" src="<?= base_url($row['image']) ?>" alt="" class="w-full aspect-[4/5] object-cover rounded-2xl ring-1 ring-white/10 shadow-2xl shadow-black/60 cursor-zoom-in transition" onclick="openLightbox(this.src)">
    <?php else: ?>
      <div class="w-full aspect-[4/5] rounded-2xl bg-gradient-to-br from-red-500/30 to-amber-400/20 ring-1 ring-white/10 flex items-center justify-center">
        <span class="font-display text-7xl text-white/40 font-bold"><?= esc(strtoupper(substr($row['name'], 0, 1))) ?></span>
      </div>
    <?php endif; ?>

  </div>

  <div class="lg:col-span-2 space-y-5">
    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-6">
      <div class="flex items-center gap-2 mb-2">
        <span class="text-[10px] tracking-[0.3em] font-bold text-red-400 uppercase"><?= esc($row['category_name'] ?? 'Uncategorized') ?></span>
        <?php if ($row['badge'] && $row['badge'] !== 'none'): ?>
          <span class="text-[9px] tracking-[0.25em] font-bold text-amber-300 bg-amber-500/15 px-2 py-0.5 rounded-full"><?= esc($row['badge']) ?></span>
        <?php endif; ?>
      </div>
      <h1 class="font-display font-bold text-3xl md:text-4xl text-white tracking-tight"><?= esc($row['name']) ?></h1>
      <div class="mt-2 flex flex-wrap gap-3 text-sm text-white/60">
        <?php if ($row['age']): ?><span><?= esc($row['age']) ?> yrs</span><?php endif; ?>
        <?php if ($row['height']): ?><span>· <?= esc($row['height']) ?></span><?php endif; ?>
        <?php if ($row['ethnicity']): ?><span>· <?= esc($row['ethnicity']) ?></span><?php endif; ?>
        <?php if ($row['location_name']): ?><span>· <?= esc($row['location_name']) ?></span><?php endif; ?>
      </div>
      <?php if ($row['description']): ?>
        <p class="mt-5 text-white/75 leading-relaxed"><?= nl2br(esc($row['description'])) ?></p>
      <?php endif; ?>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
      <?php foreach ([
        ['Status', ucfirst($row['status'])],
        ['Featured', $row['is_featured'] ? 'Yes' : 'No'],
        ['Verified', $row['is_verified'] ? 'Yes' : 'No'],
        ['Views', $row['views']],
      ] as $stat): ?>
        <div class="rounded-xl bg-white/[0.03] ring-1 ring-white/10 p-3">
          <div class="text-[9px] tracking-[0.3em] font-bold text-white/45 uppercase"><?= esc($stat[0]) ?></div>
          <div class="mt-1 font-display font-bold text-xl text-white"><?= esc($stat[1]) ?></div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($row['phone'] || $row['whatsapp'] || $row['rate']): ?>
      <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5">
        <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-3">Contact &amp; rate</h3>
        <div class="space-y-2 text-sm">
          <?php if ($row['phone']): ?><div class="flex gap-2"><span class="text-white/45 w-20">Phone</span><span class="text-white"><?= esc($row['phone']) ?></span></div><?php endif; ?>
          <?php if ($row['whatsapp']): ?><div class="flex gap-2"><span class="text-white/45 w-20">WhatsApp</span><span class="text-white"><?= esc($row['whatsapp']) ?></span></div><?php endif; ?>
          <?php if ($row['rate']): ?><div class="flex gap-2"><span class="text-white/45 w-20">Rate</span><span class="text-amber-300 font-semibold"><?= esc($row['rate']) ?></span></div><?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="flex gap-2">
      <a href="<?= base_url('admin/profiles/edit/' . $row['id']) ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.18em] uppercase shadow-md shadow-red-600/40 hover:-translate-y-0.5 transition">
        Edit profile
      </a>
      <a href="<?= base_url('admin/profiles') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/5 ring-1 ring-white/10 text-white/70 text-xs font-bold tracking-[0.18em] uppercase hover:bg-white/10 hover:text-white transition">
        Back to list
      </a>
    </div>
  </div>
</div>

<!-- Full gallery section -->
<?php if (count($gallery) > 0): ?>
  <div class="mt-6 rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 md:p-6">
    <div class="flex items-end justify-between mb-4">
      <div>
        <p class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">Full gallery</p>
        <h3 class="font-display text-xl font-bold text-white"><?= count($gallery) ?> photos</h3>
      </div>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
      <?php foreach ($gallery as $imgPath): ?>
        <button type="button" onclick="openLightbox('<?= esc(base_url($imgPath), 'js') ?>')"
                class="group relative aspect-[3/4] rounded-xl overflow-hidden ring-1 ring-white/10 hover:ring-amber-400/50 transition shadow-lg shadow-black/40">
          <img src="<?= base_url($imgPath) ?>" alt="" class="absolute inset-0 w-full h-full object-cover transition-transform group-hover:scale-110" loading="lazy">
          <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition flex items-center justify-center">
            <svg class="w-7 h-7 text-white opacity-0 group-hover:opacity-100 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
          </div>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

<!-- Lightbox -->
<div id="lightbox" class="fixed inset-0 z-[60] bg-black/95 backdrop-blur-md hidden items-center justify-center p-5" onclick="closeLightbox()">
  <button type="button" onclick="event.stopPropagation();closeLightbox()"
          class="absolute top-5 right-5 inline-flex w-10 h-10 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/20 text-white hover:bg-white/20 transition" aria-label="Close">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
  </button>
  <img id="lightboxImg" src="" alt="" class="max-w-full max-h-[90vh] object-contain rounded-xl shadow-2xl">
</div>

<script>
function openLightbox(src) {
  var box = document.getElementById('lightbox');
  var img = document.getElementById('lightboxImg');
  if (box && img) {
    img.src = src;
    box.classList.remove('hidden');
    box.classList.add('flex');
    document.body.classList.add('overflow-hidden');
  }
}
function closeLightbox() {
  var box = document.getElementById('lightbox');
  if (box) {
    box.classList.add('hidden');
    box.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
  }
}
document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeLightbox(); });
</script>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
