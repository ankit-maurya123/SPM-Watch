<?php ob_start();
$statusList = ['' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];
?>

<!-- Status filter pills -->
<div class="flex flex-wrap items-center gap-2 mb-4">
  <?php foreach ($statusList as $k => $label):
    $url = base_url('admin/orders') . ($k ? '?status=' . $k : '');
    $count = $k === '' ? array_sum($statusCounts) : ($statusCounts[$k] ?? 0);
    $isActive = $status === $k;
  ?>
    <a href="<?= esc($url) ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold tracking-wider transition
      <?= $isActive ? 'bg-gradient-to-r from-red-600 to-red-500 text-white shadow-md shadow-red-600/30' : 'bg-white/5 ring-1 ring-white/10 text-white/65 hover:bg-white/10' ?>">
      <?= esc($label) ?>
      <span class="<?= $isActive ? 'bg-white/20' : 'bg-white/10' ?> px-1.5 py-0.5 rounded text-[10px]"><?= $count ?></span>
    </a>
  <?php endforeach; ?>
</div>

<!-- Search -->
<form method="get" class="mb-5 flex items-end gap-3">
  <?php if ($status): ?><input type="hidden" name="status" value="<?= esc($status) ?>"><?php endif; ?>
  <div class="flex-1">
    <input type="text" name="q" value="<?= esc($q) ?>" placeholder="Search by order number, name, email, phone…"
           class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
  </div>
  <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.2em] uppercase shadow-md">Search</button>
</form>

<!-- Orders table -->
<div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 overflow-hidden">
  <?php if (empty($orders)): ?>
    <div class="p-10 text-center text-white/55">No orders match.</div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-white/5 border-b border-white/10 text-[10px] tracking-[0.2em] uppercase text-white/55 font-bold">
          <tr>
            <th class="px-4 py-3 text-left">Order #</th>
            <th class="px-4 py-3 text-left">Customer</th>
            <th class="px-4 py-3 text-left">Date</th>
            <th class="px-4 py-3 text-left">Total</th>
            <th class="px-4 py-3 text-left">Status</th>
            <th class="px-4 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
          <?php foreach ($orders as $o): ?>
            <tr class="hover:bg-white/[0.03] transition">
              <td class="px-4 py-3">
                <a href="<?= base_url('admin/orders/show/' . $o['id']) ?>" class="font-mono font-bold text-amber-300 hover:text-amber-200">#<?= esc($o['order_number']) ?></a>
              </td>
              <td class="px-4 py-3">
                <div class="font-semibold text-white"><?= esc($o['customer_name']) ?></div>
                <div class="text-[11px] text-white/55"><?= esc($o['customer_phone']) ?></div>
              </td>
              <td class="px-4 py-3 text-white/65 text-[12px]"><?= esc(date('d M Y, h:i A', strtotime($o['created_at']))) ?></td>
              <td class="px-4 py-3 font-bold text-white">₹<?= number_format($o['total']) ?></td>
              <td class="px-4 py-3">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] tracking-wider uppercase font-bold
                  <?= match($o['status']) {
                    'pending' => 'bg-amber-500/20 text-amber-300',
                    'confirmed' => 'bg-sky-500/20 text-sky-300',
                    'shipped' => 'bg-indigo-500/20 text-indigo-300',
                    'delivered' => 'bg-emerald-500/20 text-emerald-300',
                    'cancelled' => 'bg-red-500/20 text-red-300',
                    default => 'bg-white/10 text-white/70',
                  } ?>"><?= esc($o['status']) ?></span>
              </td>
              <td class="px-4 py-3 text-right">
                <a href="<?= base_url('admin/orders/show/' . $o['id']) ?>" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-500/15 ring-1 ring-amber-400/30 text-amber-300 text-[11px] hover:bg-amber-500/25 transition font-semibold">View</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php';
