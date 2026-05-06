<?php
ob_start();
$isEdit = !empty($brand);
$action = $isEdit ? base_url('admin/brands/edit/' . $brand['id']) : base_url('admin/brands/create');
?>

<form method="post" action="<?= esc($action) ?>" class="max-w-2xl mx-auto rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-6 md:p-8 space-y-4">
  <?= csrf_field() ?>

  <div>
    <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Brand Name *</label>
    <input type="text" name="name" required value="<?= esc(old('name', $brand['name'] ?? '')) ?>" data-slug-source="#slug"
           class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
  </div>
  <div>
    <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">URL Slug</label>
    <input id="slug" type="text" name="slug" value="<?= esc(old('slug', $brand['slug'] ?? '')) ?>" placeholder="auto-generated"
           class="w-full bg-white/10 ring-1 ring-white/15 text-white font-mono text-sm px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
  </div>
  <div>
    <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Description</label>
    <textarea name="description" rows="3"
              class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400"><?= esc(old('description', $brand['description'] ?? '')) ?></textarea>
  </div>
  <div>
    <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Logo URL (optional)</label>
    <input type="text" name="logo" value="<?= esc(old('logo', $brand['logo'] ?? '')) ?>" placeholder="https://…"
           class="w-full bg-white/10 ring-1 ring-white/15 text-white font-mono text-sm px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
  </div>
  <div class="grid grid-cols-2 gap-4">
    <div>
      <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Sort Order</label>
      <input type="number" name="sort_order" value="<?= esc(old('sort_order', $brand['sort_order'] ?? 0)) ?>"
             class="w-full bg-white/10 ring-1 ring-white/15 text-white px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
    </div>
    <div>
      <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Status</label>
      <select name="status" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
        <option value="active"   <?= ($brand['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="inactive" <?= ($brand['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
      </select>
    </div>
  </div>
  <div class="pt-4 flex items-center gap-3">
    <button type="submit" class="px-7 py-3 rounded-full bg-gradient-to-r from-red-600 to-amber-500 text-white text-xs font-bold tracking-[0.22em] uppercase shadow-lg">
      <?= $isEdit ? 'Update Brand' : 'Create Brand' ?>
    </button>
    <a href="<?= base_url('admin/brands') ?>" class="text-xs tracking-[0.2em] uppercase font-semibold text-white/55 hover:text-white">Cancel</a>
  </div>
</form>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php';
