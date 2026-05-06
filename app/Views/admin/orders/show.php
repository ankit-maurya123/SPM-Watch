<?php ob_start(); ?>

<div class="grid lg:grid-cols-12 gap-5 md:gap-6">

  <!-- Items + customer -->
  <div class="lg:col-span-8 space-y-5">
    <!-- Items -->
    <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5 md:p-6">
      <div class="flex items-center justify-between mb-4">
        <h3 class="font-display text-lg font-bold text-white">Items (<?= count($items) ?>)</h3>
        <div class="text-[11px] text-white/55"><?= esc(date('d M Y, h:i A', strtotime($order['created_at']))) ?></div>
      </div>
      <ul class="divide-y divide-white/5">
        <?php foreach ($items as $i): ?>
          <li class="flex items-center gap-3 py-3">
            <img src="<?= esc($i['product_image']) ?>" alt="" class="w-14 h-14 rounded-lg object-cover ring-1 ring-white/10">
            <div class="flex-1 min-w-0">
              <div class="font-semibold text-white line-clamp-1"><?= esc($i['product_name']) ?></div>
              <div class="text-[11px] text-white/55">₹<?= number_format($i['unit_price']) ?> × <?= (int) $i['qty'] ?></div>
            </div>
            <div class="text-base font-bold text-white">₹<?= number_format($i['line_total']) ?></div>
          </li>
        <?php endforeach; ?>
      </ul>
      <hr class="my-4 border-white/10">
      <dl class="space-y-1.5 text-sm">
        <div class="flex justify-between"><dt class="text-white/65">Subtotal</dt><dd class="text-white">₹<?= number_format($order['subtotal']) ?></dd></div>
        <div class="flex justify-between"><dt class="text-white/65">Shipping</dt><dd class="text-white"><?= $order['shipping_fee'] == 0 ? '<span class="text-emerald-300">Free</span>' : '₹' . number_format($order['shipping_fee']) ?></dd></div>
        <div class="flex justify-between pt-2 border-t border-white/10 mt-2"><dt class="font-bold text-white tracking-wider uppercase text-xs">Total</dt><dd class="text-amber-300 font-display font-bold text-xl">₹<?= number_format($order['total']) ?></dd></div>
      </dl>
    </div>

    <!-- Customer -->
    <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5 md:p-6">
      <h3 class="font-display text-lg font-bold text-white mb-4">Customer & Shipping</h3>
      <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
        <div><dt class="text-[10px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-1">Name</dt><dd class="text-white font-semibold"><?= esc($order['customer_name']) ?></dd></div>
        <div><dt class="text-[10px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-1">Phone</dt><dd class="text-white font-semibold"><?= esc($order['customer_phone']) ?></dd></div>
        <div class="sm:col-span-2"><dt class="text-[10px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-1">Email</dt><dd class="text-white"><?= esc($order['customer_email']) ?></dd></div>
        <div class="sm:col-span-2"><dt class="text-[10px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-1">Shipping Address</dt><dd class="text-white/85 leading-relaxed"><?= nl2br(esc($order['shipping_address'])) ?><?php if ($order['shipping_city']): ?><br><?= esc($order['shipping_city']) ?> <?= esc($order['shipping_pincode']) ?><?php endif; ?></dd></div>
        <?php if (!empty($order['notes'])): ?>
          <div class="sm:col-span-2"><dt class="text-[10px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-1">Customer Notes</dt><dd class="text-white/75 italic"><?= esc($order['notes']) ?></dd></div>
        <?php endif; ?>
      </dl>
    </div>
  </div>

  <!-- Status sidebar -->
  <div class="lg:col-span-4 space-y-5">
    <!-- Update status -->
    <div class="rounded-2xl bg-gradient-to-br from-red-950/30 via-neutral-950 to-black ring-1 ring-red-500/20 p-5">
      <h3 class="font-display text-lg font-bold text-white mb-4">Update Status</h3>
      <div class="mb-4 inline-flex items-center px-3 py-1.5 rounded-full text-[11px] tracking-wider uppercase font-bold
        <?= match($order['status']) {
          'pending' => 'bg-amber-500/20 text-amber-300',
          'confirmed' => 'bg-sky-500/20 text-sky-300',
          'shipped' => 'bg-indigo-500/20 text-indigo-300',
          'delivered' => 'bg-emerald-500/20 text-emerald-300',
          'cancelled' => 'bg-red-500/20 text-red-300',
          default => 'bg-white/10 text-white/70',
        } ?>">Currently: <?= esc($order['status']) ?></div>

      <form method="post" action="<?= base_url('admin/orders/status/' . $order['id']) ?>" class="space-y-2">
        <?= csrf_field() ?>
        <select name="status" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
          <?php foreach (['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'] as $s): ?>
            <option value="<?= esc($s) ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= esc(ucfirst($s)) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-red-600 to-amber-500 text-white text-xs font-bold tracking-[0.22em] uppercase shadow-md">
          Save Status
        </button>
      </form>
    </div>

    <!-- Payment info -->
    <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5">
      <h3 class="font-display text-lg font-bold text-white mb-3">Payment</h3>
      <div class="text-sm">
        <div class="flex justify-between py-1"><span class="text-white/55">Method</span><span class="text-white font-bold uppercase tracking-wider"><?= esc($order['payment_method']) ?></span></div>
        <div class="flex justify-between py-1"><span class="text-white/55">Total</span><span class="text-amber-300 font-bold">₹<?= number_format($order['total']) ?></span></div>
      </div>
    </div>

    <!-- Danger zone -->
    <div class="rounded-2xl bg-red-950/20 ring-1 ring-red-500/20 p-5">
      <h3 class="font-display text-base font-bold text-red-300 mb-2">Danger Zone</h3>
      <form method="post" action="<?= base_url('admin/orders/delete/' . $order['id']) ?>" data-confirm="Permanently delete this order? This cannot be undone.">
        <?= csrf_field() ?>
        <button type="submit" class="w-full px-4 py-2.5 rounded-full bg-red-600/20 ring-1 ring-red-500/30 text-red-300 text-xs font-bold tracking-[0.2em] uppercase hover:bg-red-600 hover:text-white transition">Delete Order</button>
      </form>
    </div>

    <a href="<?= base_url('admin/orders') ?>" class="block text-center text-xs tracking-[0.2em] uppercase text-white/55 hover:text-white">← Back to all orders</a>
  </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php';
