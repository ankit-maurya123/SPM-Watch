<?php ob_start(); ?>

<form method="get" class="mb-5 flex items-end gap-3">
  <div class="flex-1">
    <input type="text" name="q" value="<?= esc($q) ?>" placeholder="Search by name, email, phone…"
           class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
  </div>
  <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.2em] uppercase shadow-md">Search</button>
</form>

<div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 overflow-hidden">
  <?php if (empty($customers)): ?>
    <div class="p-10 text-center text-white/55">No customers yet.</div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-white/5 border-b border-white/10 text-[10px] tracking-[0.2em] uppercase text-white/55 font-bold">
          <tr>
            <th class="px-4 py-3 text-left">Customer</th>
            <th class="px-4 py-3 text-left">Contact</th>
            <th class="px-4 py-3 text-left">Joined</th>
            <th class="px-4 py-3 text-left">Orders</th>
            <th class="px-4 py-3 text-left">Spent</th>
            <th class="px-4 py-3 text-left">Status</th>
            <th class="px-4 py-3 text-right">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
          <?php foreach ($customers as $c): ?>
            <tr class="hover:bg-white/[0.03] transition">
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full bg-gradient-to-br from-amber-400 to-red-500 flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                    <?= esc(strtoupper(substr($c['name'] ?? 'U', 0, 1))) ?>
                  </div>
                  <div>
                    <div class="font-semibold text-white"><?= esc($c['name']) ?></div>
                    <div class="text-[11px] text-white/50">ID #<?= (int) $c['id'] ?></div>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3">
                <div class="text-white/80"><?= esc($c['email']) ?></div>
                <div class="text-[11px] text-white/55"><?= esc($c['phone'] ?? '—') ?></div>
              </td>
              <td class="px-4 py-3 text-white/65 text-[12px]"><?= esc(date('d M Y', strtotime($c['created_at']))) ?></td>
              <td class="px-4 py-3"><span class="font-bold text-white"><?= (int) $c['order_count'] ?></span></td>
              <td class="px-4 py-3 font-bold text-amber-300">₹<?= number_format($c['total_spent']) ?></td>
              <td class="px-4 py-3">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] tracking-wider uppercase font-bold
                  <?= $c['status'] === 'active' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-red-500/20 text-red-300' ?>">
                  <?= esc($c['status']) ?>
                </span>
              </td>
              <td class="px-4 py-3 text-right">
                <form method="post" action="<?= base_url('admin/customers/status/' . $c['id']) ?>" class="inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="status" value="<?= $c['status'] === 'active' ? 'blocked' : 'active' ?>">
                  <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg <?= $c['status'] === 'active' ? 'bg-red-500/15 ring-red-400/30 text-red-300 hover:bg-red-500/25' : 'bg-emerald-500/15 ring-emerald-400/30 text-emerald-300 hover:bg-emerald-500/25' ?> ring-1 text-[11px] transition font-semibold">
                    <?= $c['status'] === 'active' ? 'Block' : 'Unblock' ?>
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
