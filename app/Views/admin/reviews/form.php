<?php
$pageTitle = $row ? 'Edit Review' : 'New Review';
$active    = 'reviews';
$action    = $row ? base_url('admin/reviews/edit/' . $row['id']) : base_url('admin/reviews/create');
$v = function ($k, $d = '') use ($row) { return esc(old($k, $row[$k] ?? $d)); };
$currentRating = (int) old('rating', $row['rating'] ?? 5);
ob_start();
?>

<form method="post" action="<?= $action ?>" class="grid grid-cols-1 lg:grid-cols-3 gap-5">
  <?= csrf_field() ?>

  <div class="lg:col-span-2 space-y-5">

    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 space-y-4">
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">Review</h3>

      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Profile *</span>
        <select name="profile_id" required class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          <option value="">— select profile —</option>
          <?php foreach ($profiles as $p): ?>
            <option value="<?= $p['id'] ?>" <?= (int) old('profile_id', $row['profile_id'] ?? 0) === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <label class="block">
          <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Reviewer name *</span>
          <input type="text" name="reviewer" required maxlength="120" value="<?= $v('reviewer') ?>"
                 class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
        </label>
        <label class="block">
          <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Title</span>
          <input type="text" name="title" maxlength="200" value="<?= $v('title') ?>" placeholder="In a few words…"
                 class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
        </label>
      </div>

      <!-- Star rating -->
      <div>
        <label class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Rating</label>
        <div class="mt-2 flex items-center gap-1" id="ratingStars">
          <input type="hidden" name="rating" value="<?= $currentRating ?>" id="ratingInput">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <button type="button" data-star="<?= $i ?>" class="rstar p-0.5 transition" aria-label="<?= $i ?> star">
              <svg class="w-7 h-7 <?= $i <= $currentRating ? 'text-amber-400' : 'text-white/15' ?> transition" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.6 7.6H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.5 2.4-7.4L2 9.6h7.4z"/></svg>
            </button>
          <?php endfor; ?>
          <span class="ml-3 text-sm text-white/65" id="ratingLabel"><?= $currentRating ?>★</span>
        </div>
      </div>

      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Message *</span>
        <textarea name="message" required rows="6"
                  class="mt-2 w-full px-4 py-3 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition leading-relaxed"><?= $v('message') ?></textarea>
      </label>
    </div>

  </div>

  <div class="space-y-5">

    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 space-y-4">
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">Publish</h3>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Status</span>
        <select name="status" class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          <?php foreach (['pending'=>'Pending','approved'=>'Approved','spam'=>'Spam'] as $k => $lab): ?>
            <option value="<?= $k ?>" <?= ($row['status'] ?? 'approved') === $k ? 'selected' : '' ?>><?= $lab ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="flex items-center gap-2.5 cursor-pointer">
        <input type="checkbox" name="is_top" value="1" <?= !empty($row['is_top']) ? 'checked' : '' ?> class="w-4 h-4 rounded accent-amber-500">
        <span class="text-sm text-white/85">Mark as top review</span>
      </label>
    </div>

    <?php if ($row): ?>
      <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5">
        <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-3">Meta</h3>
        <div class="space-y-2 text-sm text-white/65">
          <div class="flex justify-between"><span class="text-white/45">Created</span><span class="font-mono"><?= esc(date('M d, Y · H:i', strtotime($row['created_at']))) ?></span></div>
          <div class="flex justify-between"><span class="text-white/45">Updated</span><span class="font-mono"><?= esc(date('M d, Y · H:i', strtotime($row['updated_at']))) ?></span></div>
          <?php if (!empty($row['profile_slug'])): ?>
            <div class="pt-2 border-t border-white/10">
              <a href="<?= base_url('profile/' . $row['profile_slug']) ?>#reviews" target="_blank" class="text-red-300 hover:text-red-200 text-[12px] tracking-wider uppercase font-bold">View on site →</a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="flex flex-col gap-2">
      <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.18em] uppercase shadow-lg shadow-red-600/40 hover:-translate-y-0.5 transition">
        <?= $row ? 'Update' : 'Create' ?> review
      </button>
      <a href="<?= base_url('admin/reviews') ?>" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-white/5 ring-1 ring-white/10 text-white/70 text-xs font-bold tracking-[0.18em] uppercase hover:bg-white/10 hover:text-white transition">Cancel</a>
    </div>
  </div>
</form>

<script>
(function () {
  var stars = document.querySelectorAll('#ratingStars .rstar');
  var input = document.getElementById('ratingInput');
  var label = document.getElementById('ratingLabel');
  function paint(n) {
    stars.forEach(function (s, idx) {
      var svg = s.querySelector('svg');
      if (!svg) return;
      svg.classList.toggle('text-amber-400', idx < n);
      svg.classList.toggle('text-white/15',  idx >= n);
    });
    if (label) label.textContent = n + '★';
  }
  stars.forEach(function (s) {
    s.addEventListener('click', function () {
      var n = parseInt(s.dataset.star, 10);
      if (input) input.value = n;
      paint(n);
    });
    s.addEventListener('mouseenter', function () { paint(parseInt(s.dataset.star, 10)); });
  });
  var wrap = document.getElementById('ratingStars');
  if (wrap && input) wrap.addEventListener('mouseleave', function () { paint(parseInt(input.value, 10) || 5); });
})();
</script>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
