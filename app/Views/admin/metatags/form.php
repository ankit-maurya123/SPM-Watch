<?php
$pageTitle = $row ? 'Edit Meta Tag' : 'New Meta Tag';
$active    = 'metatags';
$action    = $row ? base_url('admin/metatags/edit/' . $row['id']) : base_url('admin/metatags/create');
$v = function ($k, $d = '') use ($row) { return esc(old($k, $row[$k] ?? $d)); };
ob_start();
?>

<form method="post" action="<?= $action ?>" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-5">
  <?= csrf_field() ?>

  <div class="lg:col-span-2 space-y-5">

    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 space-y-4">
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">Page</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <label class="block">
          <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Page key *</span>
          <input type="text" name="page_key" required value="<?= $v('page_key') ?>" placeholder="home, gallery, location…"
                 class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white font-mono text-sm focus:ring-red-500/40 outline-none transition">
        </label>
        <label class="block">
          <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Page title *</span>
          <input type="text" name="page_title" required value="<?= $v('page_title') ?>" placeholder="Home / Gallery…"
                 class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
        </label>
      </div>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Page URL *</span>
        <input type="text" name="page_url" required value="<?= $v('page_url') ?>" placeholder="/, /gallery, /category/vip-escorts…"
               class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-red-300 font-mono text-sm focus:ring-red-500/40 outline-none transition">
      </label>
    </div>

    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 space-y-4">
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">SEO Meta</h3>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Meta title *</span>
        <input type="text" name="meta_title" required value="<?= $v('meta_title') ?>" maxlength="200"
               class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
        <span class="text-[10px] text-white/35 mt-1 block">~60 chars optimal</span>
      </label>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Meta description</span>
        <textarea name="meta_description" rows="3" maxlength="300" class="mt-2 w-full px-4 py-3 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition leading-relaxed"><?= $v('meta_description') ?></textarea>
        <span class="text-[10px] text-white/35 mt-1 block">~160 chars optimal</span>
      </label>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Meta keywords</span>
        <input type="text" name="meta_keywords" value="<?= $v('meta_keywords') ?>" placeholder="bangalore, escorts, vip"
               class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
      </label>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Canonical URL</span>
        <input type="url" name="canonical_url" value="<?= $v('canonical_url') ?>" placeholder="https://bangaloreweb.local/gallery"
               class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white font-mono text-sm focus:ring-red-500/40 outline-none transition">
      </label>
    </div>

    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5">
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-4">Open Graph image</h3>
      <?php if (!empty($row['og_image'])): ?>
        <img src="<?= base_url($row['og_image']) ?>" alt="" class="w-full max-w-md aspect-video object-cover rounded-xl ring-1 ring-white/10 mb-3">
      <?php endif; ?>
      <input type="text" name="og_image" value="<?= $v('og_image') ?>" placeholder="uploads/meta/og-home.jpg"
             class="w-full mb-2 px-3 py-2 rounded-xl bg-white/5 ring-1 ring-white/10 text-white font-mono text-xs focus:ring-red-500/40 outline-none transition">
      <input type="file" name="og_image_file" accept="image/*"
             class="w-full text-sm text-white/70 file:mr-3 file:px-4 file:py-2 file:rounded-full file:border-0 file:bg-gradient-to-r file:from-red-600 file:to-red-500 file:text-white file:text-[11px] file:font-bold file:tracking-wider file:cursor-pointer">
    </div>
  </div>

  <div class="space-y-5">
    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 space-y-4">
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">Publish</h3>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Status</span>
        <select name="status" class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          <option value="active"   <?= ($row['status'] ?? 'active') === 'active'   ? 'selected' : '' ?>>Active</option>
          <option value="inactive" <?= ($row['status'] ?? '')       === 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select>
      </label>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Robots directive</span>
        <select name="robots" class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          <?php foreach (['index, follow','noindex, follow','index, nofollow','noindex, nofollow'] as $r): ?>
            <option value="<?= $r ?>" <?= ($row['robots'] ?? 'index, follow') === $r ? 'selected' : '' ?>><?= $r ?></option>
          <?php endforeach; ?>
        </select>
      </label>
    </div>

    <div class="flex flex-col gap-2">
      <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.18em] uppercase shadow-lg shadow-red-600/40 hover:-translate-y-0.5 transition">
        <?= $row ? 'Update' : 'Create' ?> meta tag
      </button>
      <a href="<?= base_url('admin/metatags') ?>" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-white/5 ring-1 ring-white/10 text-white/70 text-xs font-bold tracking-[0.18em] uppercase hover:bg-white/10 hover:text-white transition">Cancel</a>
    </div>
  </div>
</form>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
