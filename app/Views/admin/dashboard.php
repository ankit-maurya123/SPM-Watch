<?php ob_start(); ?>

<!-- ===== STATS ===== -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-5">
  <?php foreach ([
    ['label' => 'Revenue (this month)', 'value' => '₹' . number_format($stats['revenueMonth']), 'icon' => '<path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>', 'color' => 'emerald'],
    ['label' => 'Total Orders',         'value' => number_format($stats['orders']),               'sub' => $stats['ordersPending'] . ' pending', 'icon' => '<path d="M22 12h-6l-2 3h-4l-2-3H2M5.45 5.11L2 12v6a2 2 0 002 2h16a2 2 0 002-2v-6l-3.45-6.89A2 2 0 0016.76 4H7.24a2 2 0 00-1.79 1.11z"/>', 'color' => 'amber'],
    ['label' => 'Products',             'value' => number_format($stats['products']),             'sub' => $stats['productsActive'] . ' active', 'icon' => '<path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>', 'color' => 'red'],
    ['label' => 'Customers',            'value' => number_format($stats['customers']),            'sub' => $stats['brands'] . ' brands', 'icon' => '<path d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M16 3.13a4 4 0 010 7.75M9 11a4 4 0 100-8 4 4 0 000 8z"/>', 'color' => 'rose'],
  ] as $s): ?>
    <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-4 md:p-5">
      <div class="flex items-start justify-between">
        <span class="inline-flex w-9 h-9 items-center justify-center rounded-xl bg-<?= $s['color'] ?>-500/15 ring-1 ring-<?= $s['color'] ?>-400/30 text-<?= $s['color'] ?>-300">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><?= $s['icon'] ?></svg>
        </span>
      </div>
      <div class="mt-3 font-display text-2xl md:text-3xl font-bold text-white"><?= esc($s['value']) ?></div>
      <div class="mt-0.5 text-[10px] md:text-xs tracking-[0.2em] uppercase font-bold text-white/55"><?= esc($s['label']) ?></div>
      <?php if (!empty($s['sub'])): ?>
        <div class="mt-1 text-[11px] text-<?= $s['color'] ?>-300"><?= esc($s['sub']) ?></div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>

<div class="mt-6 grid lg:grid-cols-3 gap-5 md:gap-6">

  <!-- Recent Orders -->
  <div class="lg:col-span-2 rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 overflow-hidden">
    <div class="flex items-center justify-between px-5 py-4 border-b border-white/10">
      <h3 class="font-display text-lg font-bold text-white">Recent Orders</h3>
      <a href="<?= base_url('admin/orders') ?>" class="text-[11px] tracking-[0.2em] uppercase font-bold text-amber-300 hover:text-amber-200">View all →</a>
    </div>
    <?php if (empty($recentOrders)): ?>
      <div class="p-10 text-center text-white/55 text-sm">No orders yet.</div>
    <?php else: ?>
      <div class="divide-y divide-white/5">
        <?php foreach ($recentOrders as $o): ?>
          <a href="<?= base_url('admin/orders/show/' . $o['id']) ?>" class="grid grid-cols-12 gap-3 px-5 py-3.5 hover:bg-white/[0.03] transition">
            <div class="col-span-5 min-w-0">
              <div class="text-sm font-bold text-white truncate">#<?= esc($o['order_number']) ?></div>
              <div class="text-xs text-white/50 truncate"><?= esc($o['customer_name']) ?></div>
            </div>
            <div class="col-span-3 text-xs text-white/55"><?= esc(date('d M, h:i A', strtotime($o['created_at']))) ?></div>
            <div class="col-span-2 text-sm font-bold text-amber-300">₹<?= number_format($o['total']) ?></div>
            <div class="col-span-2 text-right">
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] tracking-wider uppercase font-bold
                <?= match($o['status']) {
                  'pending' => 'bg-amber-500/20 text-amber-300',
                  'confirmed' => 'bg-sky-500/20 text-sky-300',
                  'shipped' => 'bg-indigo-500/20 text-indigo-300',
                  'delivered' => 'bg-emerald-500/20 text-emerald-300',
                  'cancelled' => 'bg-red-500/20 text-red-300',
                  default => 'bg-white/10 text-white/70',
                } ?>"><?= esc($o['status']) ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Low stock alert -->
  <div class="rounded-2xl bg-gradient-to-br from-amber-950/30 via-neutral-950 to-black ring-1 ring-amber-500/20 overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between">
      <h3 class="font-display text-lg font-bold text-white">Low Stock</h3>
      <span class="text-[10px] tracking-[0.2em] uppercase font-bold text-amber-300 bg-amber-500/15 ring-1 ring-amber-400/30 px-2 py-0.5 rounded-full"><?= $stats['lowStock'] ?> items</span>
    </div>
    <?php if (empty($lowStockProducts)): ?>
      <div class="p-8 text-center text-white/55 text-sm">All stocked up. Nice.</div>
    <?php else: ?>
      <ul class="divide-y divide-white/5">
        <?php foreach ($lowStockProducts as $p): ?>
          <li>
            <a href="<?= base_url('admin/products/edit/' . $p['id']) ?>" class="flex items-center gap-3 px-4 py-3 hover:bg-white/[0.03] transition">
              <img src="<?= esc($p['image']) ?>" alt="" class="w-10 h-10 rounded-lg object-cover ring-1 ring-white/10 flex-shrink-0">
              <div class="flex-1 min-w-0">
                <div class="text-sm font-semibold text-white line-clamp-1"><?= esc($p['name']) ?></div>
                <div class="text-[11px] text-white/50">SKU: <?= esc($p['sku'] ?? '—') ?></div>
              </div>
              <div class="text-right flex-shrink-0">
                <div class="text-base font-bold text-amber-300"><?= (int) $p['stock'] ?></div>
                <div class="text-[9px] tracking-wider uppercase text-white/45">left</div>
              </div>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/layout.php';
