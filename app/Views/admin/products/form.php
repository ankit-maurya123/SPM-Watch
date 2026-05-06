<?php
ob_start();
$isEdit = !empty($product);
$action = $isEdit ? base_url('admin/products/edit/' . $product['id']) : base_url('admin/products/create');
$galleryText = implode("\n", $gallery);
$specsText = '';
foreach ($specs as $k => $v) $specsText .= "$k: $v\n";
?>

<form method="post" action="<?= esc($action) ?>" class="grid lg:grid-cols-12 gap-5 md:gap-6">
  <?= csrf_field() ?>

  <!-- Main col -->
  <div class="lg:col-span-8 space-y-5">
    <!-- Basic info -->
    <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5 md:p-6">
      <h3 class="font-display text-lg font-bold text-white mb-4">Basic Info</h3>
      <div class="space-y-4">
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Product Name *</label>
          <input type="text" name="name" required value="<?= esc(old('name', $product['name'] ?? '')) ?>" data-slug-source="#slug"
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">URL Slug</label>
          <input id="slug" type="text" name="slug" value="<?= esc(old('slug', $product['slug'] ?? '')) ?>" placeholder="auto-generated from name"
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white font-mono text-sm px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Short Description (1–2 lines for cards)</label>
          <textarea name="short_description" rows="2"
                    class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400"><?= esc(old('short_description', $product['short_description'] ?? '')) ?></textarea>
        </div>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Full Description</label>
          <textarea name="description" rows="6"
                    class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400"><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
        </div>
      </div>
    </div>

    <!-- Images -->
    <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5 md:p-6">
      <h3 class="font-display text-lg font-bold text-white">Images</h3>
      <p class="text-[12px] text-white/50 mb-4">Paste image URLs — first one is the main thumbnail. One URL per line. Add Unsplash, Pexels, or your own CDN links.</p>
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Gallery URLs (one per line)</label>
        <textarea id="galleryInput" name="gallery" rows="6" placeholder="https://images.unsplash.com/photo-XXXX?w=1200&q=80"
                  class="w-full bg-white/10 ring-1 ring-white/15 text-white font-mono text-xs px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400"
                  oninput="updateGalleryPreview()"><?= esc(old('gallery', $galleryText)) ?></textarea>
      </div>
      <div id="galleryPreview" class="mt-4 grid grid-cols-3 sm:grid-cols-5 gap-2"></div>
      <input type="hidden" name="image" value="<?= esc($product['image'] ?? '') ?>">
    </div>

    <!-- Specs -->
    <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5 md:p-6">
      <h3 class="font-display text-lg font-bold text-white">Specifications</h3>
      <p class="text-[12px] text-white/50 mb-4">One per line. Format: <code class="text-amber-300">Key: Value</code></p>
      <textarea name="specs" rows="6" placeholder="Movement: Automatic Calibre 3235&#10;Case: 41mm Oystersteel&#10;Water Resistance: 300m&#10;Warranty: 5 years"
                class="w-full bg-white/10 ring-1 ring-white/15 text-white font-mono text-xs px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400"><?= esc(old('specs', $specsText)) ?></textarea>
    </div>
  </div>

  <!-- Sidebar -->
  <div class="lg:col-span-4 space-y-5">
    <!-- Status / publish -->
    <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5">
      <h3 class="font-display text-lg font-bold text-white mb-4">Publish</h3>
      <div class="space-y-3">
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Status</label>
          <select name="status" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
            <option value="active"   <?= ($product['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active (visible)</option>
            <option value="inactive" <?= ($product['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive (hidden)</option>
          </select>
        </div>
        <label class="flex items-center gap-2 text-sm text-white/80">
          <input type="checkbox" name="is_featured" value="1" <?= !empty($product['is_featured']) ? 'checked' : '' ?> class="w-4 h-4 accent-amber-500">
          Featured on home page
        </label>
        <label class="flex items-center gap-2 text-sm text-white/80">
          <input type="checkbox" name="is_new" value="1" <?= !empty($product['is_new']) ? 'checked' : '' ?> class="w-4 h-4 accent-amber-500">
          Mark as New Arrival
        </label>
      </div>
      <button type="submit" class="mt-5 w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-red-600 to-amber-500 text-white text-xs font-bold tracking-[0.22em] uppercase shadow-lg shadow-red-600/40">
        <?= $isEdit ? 'Update Product' : 'Create Product' ?>
      </button>
      <a href="<?= base_url('admin/products') ?>" class="mt-2 block text-center text-xs tracking-[0.2em] uppercase font-semibold text-white/55 hover:text-white">Cancel</a>
    </div>

    <!-- Pricing -->
    <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5">
      <h3 class="font-display text-lg font-bold text-white mb-4">Pricing</h3>
      <div class="space-y-3">
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Regular Price (₹) *</label>
          <input type="number" name="price" required min="0" step="0.01" value="<?= esc(old('price', $product['price'] ?? '')) ?>"
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Sale Price (₹) — optional</label>
          <input type="number" name="sale_price" min="0" step="0.01" value="<?= esc(old('sale_price', $product['sale_price'] ?? '')) ?>"
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Stock Quantity</label>
          <input type="number" name="stock" min="0" value="<?= esc(old('stock', $product['stock'] ?? 0)) ?>"
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">SKU</label>
          <input type="text" name="sku" value="<?= esc(old('sku', $product['sku'] ?? '')) ?>"
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white font-mono text-sm px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
      </div>
    </div>

    <!-- Organize -->
    <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5">
      <h3 class="font-display text-lg font-bold text-white mb-4">Organize</h3>
      <div class="space-y-3">
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Brand</label>
          <select name="brand_slug" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
            <option value="">— None —</option>
            <?php foreach ($brands as $b): ?>
              <option value="<?= esc($b['slug']) ?>" <?= ($product['brand_slug'] ?? '') === $b['slug'] ? 'selected' : '' ?>><?= esc($b['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Category</label>
          <select name="category_slug" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
            <option value="">— None —</option>
            <?php foreach ($categories as $slug => $label): ?>
              <option value="<?= esc($slug) ?>" <?= ($product['category_slug'] ?? '') === $slug ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>
  </div>
</form>

<script>
function updateGalleryPreview() {
  var t = document.getElementById('galleryInput').value;
  var lines = t.split(/\r?\n/).map(function(s){return s.trim()}).filter(Boolean);
  var preview = document.getElementById('galleryPreview');
  preview.innerHTML = lines.slice(0, 10).map(function(url, i) {
    return '<div class="relative aspect-square rounded-lg overflow-hidden bg-neutral-900 ring-1 ring-white/10">' +
      '<img src="' + url + '" alt="" loading="lazy" class="w-full h-full object-cover" onerror="this.style.opacity=0.2">' +
      (i === 0 ? '<span class="absolute top-1 left-1 px-1.5 py-0.5 rounded bg-amber-400 text-black text-[8px] font-bold tracking-wider uppercase">Main</span>' : '') +
      '</div>';
  }).join('');
}
updateGalleryPreview();
</script>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php';
