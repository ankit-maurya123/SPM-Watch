<?php
$pageTitle = $row ? 'Edit Profile' : 'New Profile';
$active    = 'profiles';
$action    = $row ? base_url('admin/profiles/edit/' . $row['id']) : base_url('admin/profiles/create');
$v = function ($k, $d = '') use ($row) { return esc(old($k, $row[$k] ?? $d)); };
ob_start();
?>

<form method="post" action="<?= $action ?>" enctype="multipart/form-data" class="space-y-5">
  <?= csrf_field() ?>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    <!-- ===== Main column ===== -->
    <div class="lg:col-span-2 space-y-5">

      <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5">
        <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-4">Basic info</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <label class="block">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Name *</span>
            <input id="profileName" data-slug-source="#profileSlug" type="text" name="name" required value="<?= $v('name') ?>"
                   class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          </label>
          <label class="block">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Slug *</span>
            <input id="profileSlug" type="text" name="slug" required value="<?= $v('slug') ?>"
                   class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white font-mono text-sm focus:ring-red-500/40 outline-none transition">
          </label>
          <label class="block">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Age</span>
            <input type="number" name="age" min="18" max="80" value="<?= $v('age') ?>"
                   class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          </label>
          <label class="block">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Height</span>
            <input type="text" name="height" value="<?= $v('height') ?>" placeholder="5'7&quot;"
                   class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          </label>
          <label class="block">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Ethnicity</span>
            <input type="text" name="ethnicity" value="<?= $v('ethnicity') ?>" placeholder="Indian / Russian / Other"
                   class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          </label>
          <label class="block">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Rate</span>
            <input type="text" name="rate" value="<?= $v('rate') ?>" placeholder="₹15,000 / hour"
                   class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          </label>
        </div>

        <label class="block mt-4">
          <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Description</span>
          <textarea name="description" rows="5"
                    class="mt-2 w-full px-4 py-3 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition leading-relaxed"><?= $v('description') ?></textarea>
        </label>
      </div>

      <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5">
        <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-4">Contact</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <label class="block">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Phone</span>
            <input type="text" name="phone" value="<?= $v('phone') ?>" placeholder="+91 99999 99999"
                   class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          </label>
          <label class="block">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">WhatsApp</span>
            <input type="text" name="whatsapp" value="<?= $v('whatsapp') ?>" placeholder="919999999999"
                   class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          </label>
        </div>
      </div>

      <?php
        $gallery = [];
        if ($row && !empty($row['gallery'])) {
            $decoded = json_decode($row['gallery'], true);
            if (is_array($decoded)) $gallery = array_values($decoded);
        }
        $cover = $row['image'] ?? '';
      ?>

      <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5">
        <div class="flex items-center justify-between gap-3 mb-4">
          <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">Photo gallery <?= $gallery ? '· '.count($gallery).' images' : '' ?></h3>
          <span class="text-[10px] text-white/40">Click an image to set as cover · trash icon to delete</span>
        </div>

        <?php if (!empty($gallery)): ?>
          <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-2.5 mb-5">
            <?php foreach ($gallery as $idx => $imgPath): $isCover = $imgPath === $cover; ?>
              <label class="group relative aspect-[3/4] rounded-xl overflow-hidden ring-1 <?= $isCover ? 'ring-2 ring-amber-400 shadow-lg shadow-amber-500/30' : 'ring-white/10' ?> bg-neutral-900 cursor-pointer block transition-all hover:ring-white/30">
                <input type="radio" name="cover_image" value="<?= esc($imgPath) ?>" <?= $isCover ? 'checked' : '' ?> class="hidden">
                <img src="<?= base_url($imgPath) ?>" alt="" class="absolute inset-0 w-full h-full object-cover transition-transform group-hover:scale-105">

                <!-- Cover badge -->
                <?php if ($isCover): ?>
                  <span class="absolute top-1.5 left-1.5 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-gradient-to-r from-amber-400 to-amber-500 text-amber-950 text-[8px] font-bold tracking-[0.2em] uppercase shadow">
                    ★ Cover
                  </span>
                <?php endif; ?>

                <!-- Hover overlay with click-to-set + delete -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute inset-x-1.5 bottom-1.5 flex items-center justify-between gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                  <span class="text-[9px] font-bold tracking-wider text-white uppercase pointer-events-none">
                    <?= $isCover ? 'Active' : 'Set cover' ?>
                  </span>
                  <button type="button" onclick="event.preventDefault();event.stopPropagation();markRemove(this,'<?= esc($imgPath) ?>')"
                          class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-red-600 ring-1 ring-red-400/40 text-white hover:bg-red-700 transition shadow-md shadow-red-700/40" title="Mark for deletion">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 01-2 2H9a2 2 0 01-2-2L5 6"/></svg>
                  </button>
                </div>
              </label>
            <?php endforeach; ?>
          </div>
          <div id="removeQueue" class="mb-4"></div>
        <?php else: ?>
          <div class="rounded-xl bg-white/[0.02] ring-1 ring-dashed ring-white/15 px-4 py-8 text-center mb-5">
            <svg class="w-8 h-8 text-white/35 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            <p class="text-sm text-white/55">No images yet</p>
          </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <label class="block">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Cover image (single)</span>
            <input type="file" name="image" accept="image/*"
                   class="mt-2 w-full text-sm text-white/70 file:mr-3 file:px-4 file:py-2 file:rounded-full file:border-0 file:bg-gradient-to-r file:from-red-600 file:to-red-500 file:text-white file:text-[11px] file:font-bold file:tracking-wider file:cursor-pointer">
          </label>
          <label class="block">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Add gallery images (multiple)</span>
            <input type="file" name="gallery_files[]" accept="image/*" multiple
                   class="mt-2 w-full text-sm text-white/70 file:mr-3 file:px-4 file:py-2 file:rounded-full file:border-0 file:bg-gradient-to-r file:from-amber-600 file:to-amber-500 file:text-white file:text-[11px] file:font-bold file:tracking-wider file:cursor-pointer">
          </label>
        </div>
      </div>

      <script>
        function markRemove(btn, path) {
          var queue = document.getElementById('removeQueue');
          if (!queue) return;
          var card = btn.closest('label');
          if (card) card.style.opacity = card.style.opacity === '0.35' ? '1' : '0.35';
          var existing = queue.querySelector('input[value="'+path+'"]');
          if (existing) {
            existing.remove();
          } else {
            var hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'remove_images[]';
            hidden.value = path;
            queue.appendChild(hidden);
          }
        }
      </script>
    </div>

    <!-- ===== Sidebar column ===== -->
    <div class="space-y-5">

      <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5">
        <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-4">Publish</h3>
        <label class="block mb-3">
          <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Status</span>
          <select name="status" class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
            <?php foreach (['active'=>'Active','inactive'=>'Inactive','draft'=>'Draft'] as $k => $lab): ?>
              <option value="<?= $k ?>" <?= ($row['status'] ?? 'active') === $k ? 'selected' : '' ?>><?= $lab ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="block mb-3">
          <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Badge</span>
          <select name="badge" class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
            <?php foreach (['none'=>'None','NEW'=>'NEW','TOP'=>'TOP','VIP'=>'VIP'] as $k => $lab): ?>
              <option value="<?= $k ?>" <?= ($row['badge'] ?? 'none') === $k ? 'selected' : '' ?>><?= $lab ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="block mb-3">
          <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Theme color</span>
          <select name="tone" class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
            <?php foreach (['red'=>'Red','amber'=>'Amber','rose'=>'Rose','orange'=>'Orange'] as $k => $lab): ?>
              <option value="<?= $k ?>" <?= ($row['tone'] ?? 'red') === $k ? 'selected' : '' ?>><?= $lab ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="block mb-3">
          <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Sort order</span>
          <input type="number" name="sort_order" value="<?= esc(old('sort_order', $row['sort_order'] ?? 0)) ?>"
                 class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
        </label>
        <div class="space-y-2">
          <label class="flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" <?= !empty($row['is_featured']) ? 'checked' : '' ?> class="w-4 h-4 rounded accent-red-500">
            <span class="text-sm text-white/85">Featured profile</span>
          </label>
          <label class="flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="is_verified" value="1" <?= !isset($row['is_verified']) || $row['is_verified'] ? 'checked' : '' ?> class="w-4 h-4 rounded accent-red-500">
            <span class="text-sm text-white/85">Verified</span>
          </label>
        </div>
      </div>

      <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5">
        <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-4">Categorize</h3>
        <label class="block mb-3">
          <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Category</span>
          <select name="category_id" class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
            <option value="">— None —</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= (int)($row['category_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="block">
          <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Location</span>
          <select name="location_id" class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
            <option value="">— None —</option>
            <?php foreach ($locations as $loc): ?>
              <option value="<?= $loc['id'] ?>" <?= (int)($row['location_id'] ?? 0) === (int)$loc['id'] ? 'selected' : '' ?>><?= esc($loc['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
      </div>

      <div class="flex flex-col gap-2">
        <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.18em] uppercase shadow-lg shadow-red-600/40 hover:-translate-y-0.5 transition">
          <?= $row ? 'Update profile' : 'Create profile' ?>
        </button>
        <a href="<?= base_url('admin/profiles') ?>" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-white/5 ring-1 ring-white/10 text-white/70 text-xs font-bold tracking-[0.18em] uppercase hover:bg-white/10 hover:text-white transition">
          Cancel
        </a>
      </div>
    </div>
  </div>
</form>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
