<?php
$pageTitle = $row ? 'Edit Blog Post' : 'New Blog Post';
$active    = 'blogs';
$action    = $row ? base_url('admin/blogs/edit/' . $row['id']) : base_url('admin/blogs/create');
$v = function ($k, $d = '') use ($row) { return esc(old($k, $row[$k] ?? $d)); };
ob_start();
?>

<form method="post" action="<?= $action ?>" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-5">
  <?= csrf_field() ?>

  <div class="lg:col-span-2 space-y-5">
    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 space-y-4">
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Title *</span>
        <input data-slug-source="#blogSlug" type="text" name="title" required value="<?= $v('title') ?>"
               class="mt-2 w-full px-4 py-3 rounded-xl bg-white/5 ring-1 ring-white/10 text-white text-lg font-semibold focus:ring-red-500/40 outline-none transition">
      </label>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Slug *</span>
        <input id="blogSlug" type="text" name="slug" required value="<?= $v('slug') ?>"
               class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white font-mono text-sm focus:ring-red-500/40 outline-none transition">
      </label>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Excerpt</span>
        <textarea name="excerpt" rows="2" class="mt-2 w-full px-4 py-3 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition"><?= $v('excerpt') ?></textarea>
      </label>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Content (HTML allowed)</span>
        <textarea name="content" rows="14" class="mt-2 w-full px-4 py-3 rounded-xl bg-white/5 ring-1 ring-white/10 text-white font-mono text-sm leading-relaxed focus:ring-red-500/40 outline-none transition"><?= $v('content') ?></textarea>
      </label>
    </div>
  </div>

  <div class="space-y-5">
    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 space-y-4">
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">Publish</h3>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Status</span>
        <select name="status" class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          <option value="draft"     <?= ($row['status'] ?? 'draft') === 'draft'     ? 'selected' : '' ?>>Draft</option>
          <option value="published" <?= ($row['status'] ?? '')      === 'published' ? 'selected' : '' ?>>Published</option>
        </select>
      </label>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Category</span>
        <input type="text" name="category" value="<?= $v('category') ?>" placeholder="Concierge Guide / Hotels / …"
               class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
      </label>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Read time (mins)</span>
        <input type="number" name="mins_read" value="<?= $v('mins_read', 3) ?>" min="1" max="60"
               class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
      </label>
      <label class="flex items-center gap-2.5 cursor-pointer">
        <input type="checkbox" name="is_featured" value="1" <?= !empty($row['is_featured']) ? 'checked' : '' ?> class="w-4 h-4 rounded accent-red-500">
        <span class="text-sm text-white/85">Featured post</span>
      </label>
    </div>

    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5">
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-4">Cover image</h3>
      <?php if (!empty($row['image'])): ?>
        <img src="<?= base_url($row['image']) ?>" alt="" class="w-full aspect-video object-cover rounded-xl ring-1 ring-white/10 mb-3">
      <?php endif; ?>
      <input type="file" name="image" accept="image/*" class="w-full text-sm text-white/70 file:mr-3 file:px-4 file:py-2 file:rounded-full file:border-0 file:bg-gradient-to-r file:from-red-600 file:to-red-500 file:text-white file:text-[11px] file:font-bold file:tracking-wider file:cursor-pointer">
    </div>

    <div class="flex flex-col gap-2">
      <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.18em] uppercase shadow-lg shadow-red-600/40 hover:-translate-y-0.5 transition">
        <?= $row ? 'Update' : 'Create' ?> post
      </button>
      <a href="<?= base_url('admin/blogs') ?>" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-white/5 ring-1 ring-white/10 text-white/70 text-xs font-bold tracking-[0.18em] uppercase hover:bg-white/10 hover:text-white transition">Cancel</a>
    </div>
  </div>
</form>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
