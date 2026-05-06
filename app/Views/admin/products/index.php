<?php ob_start(); ?>

<!-- ===== Filter bar ===== -->
<form method="get" class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-4 md:p-5 flex flex-wrap items-end gap-3 mb-5">
  <div class="flex-1 min-w-[200px]">
    <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Search</label>
    <input type="text" name="q" value="<?= esc($q) ?>" placeholder="Name, SKU, slug…"
           class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
  </div>
  <div>
    <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Brand</label>
    <select name="brand" class="bg-white/10 ring-1 ring-white/15 text-white px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      <option value="">All</option>
      <?php foreach ($brands as $b): ?>
        <option value="<?= esc($b['slug']) ?>" <?= $brand === $b['slug'] ? 'selected' : '' ?>><?= esc($b['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Status</label>
    <select name="status" class="bg-white/10 ring-1 ring-white/15 text-white px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      <option value="">All</option>
      <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
      <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
    </select>
  </div>
  <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.2em] uppercase shadow-md">Filter</button>
  <?php if ($q || $brand || $status): ?>
    <a href="<?= base_url('admin/products') ?>" class="px-4 py-2.5 rounded-xl bg-white/10 ring-1 ring-white/15 text-white text-xs font-semibold tracking-wider hover:bg-white/15">Clear</a>
  <?php endif; ?>
</form>

<!-- ===== Products table ===== -->
<div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 overflow-hidden">
  <?php if (empty($products)): ?>
    <div class="p-10 text-center">
      <p class="text-white/55">No products found.</p>
      <a href="<?= base_url('admin/products/create') ?>" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-red-600 text-white text-xs font-bold tracking-[0.2em] uppercase">+ Add Product</a>
    </div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-white/5 border-b border-white/10 text-[10px] tracking-[0.2em] uppercase text-white/55 font-bold">
          <tr>
            <th class="px-4 py-3 text-left">Product</th>
            <th class="px-4 py-3 text-left">Brand / Cat</th>
            <th class="px-4 py-3 text-left">Price</th>
            <th class="px-4 py-3 text-left">Stock</th>
            <th class="px-4 py-3 text-left">Status</th>
            <th class="px-4 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
          <?php foreach ($products as $p): ?>
            <tr class="hover:bg-white/[0.03] transition">
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <img src="<?= esc($p['image']) ?>" alt="" class="w-12 h-12 rounded-lg object-cover ring-1 ring-white/10 flex-shrink-0">
                  <div class="min-w-0">
                    <a href="<?= base_url('admin/products/edit/' . $p['id']) ?>" class="font-semibold text-white hover:text-amber-300 transition line-clamp-1"><?= esc($p['name']) ?></a>
                    <div class="text-[11px] text-white/45">SKU: <?= esc($p['sku'] ?? '—') ?></div>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3">
                <div class="text-amber-300 font-semibold text-xs uppercase tracking-wider"><?= esc($p['brand_slug'] ?? '—') ?></div>
                <div class="text-[11px] text-white/55"><?= esc($p['category_slug'] ?? '—') ?></div>
              </td>
              <td class="px-4 py-3">
                <?php if ($p['sale_price']): ?>
                  <div class="font-bold text-white">₹<?= number_format($p['sale_price']) ?></div>
                  <div class="text-[11px] text-white/40 line-through">₹<?= number_format($p['price']) ?></div>
                <?php else: ?>
                  <div class="font-bold text-white">₹<?= number_format($p['price']) ?></div>
                <?php endif; ?>
              </td>
              <td class="px-4 py-3">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold
                  <?= $p['stock'] <= 0 ? 'bg-red-500/20 text-red-300' : ($p['stock'] <= 5 ? 'bg-amber-500/20 text-amber-300' : 'bg-emerald-500/20 text-emerald-300') ?>">
                  <?= (int) $p['stock'] ?>
                </span>
              </td>
              <td class="px-4 py-3">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] tracking-wider uppercase font-bold
                  <?= $p['status'] === 'active' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-white/10 text-white/55' ?>">
                  <?= esc($p['status']) ?>
                </span>
                <?php if ($p['is_featured']): ?>
                  <span class="inline-flex items-center ml-1 px-2 py-0.5 rounded-full text-[10px] tracking-wider uppercase font-bold bg-amber-400/20 text-amber-300">★</span>
                <?php endif; ?>
              </td>
              <td class="px-4 py-3 text-right whitespace-nowrap">
                <a href="<?= base_url('product/' . $p['slug']) ?>" target="_blank" class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-white/5 ring-1 ring-white/10 text-white/70 text-[11px] hover:text-white hover:bg-white/10 transition" title="View on site">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </a>
                <a href="<?= base_url('admin/products/edit/' . $p['id']) ?>" class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-amber-500/15 ring-1 ring-amber-400/30 text-amber-300 text-[11px] hover:bg-amber-500/25 transition" title="Edit">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                </a>
                <form method="post" action="<?= base_url('admin/products/delete/' . $p['id']) ?>" data-confirm="Delete this product permanently?" class="inline">
                  <?= csrf_field() ?>
                  <button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-red-500/15 ring-1 ring-red-400/30 text-red-300 text-[11px] hover:bg-red-500/25 transition" title="Delete">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 01-2 2H9a2 2 0 01-2-2L5 6"/></svg>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php';
