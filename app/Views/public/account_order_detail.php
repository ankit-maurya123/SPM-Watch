<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="relative pt-28 md:pt-36 pb-10 md:pb-16">
  <div class="mx-auto max-w-4xl px-5 md:px-8">
    <a href="<?= base_url('account/orders') ?>" class="text-xs text-white/55 hover:text-amber-300 transition inline-flex items-center gap-1.5 mb-4">
      <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 18l-6-6 6-6"/></svg>
      All Orders
    </a>

    <div class="flex flex-wrap items-end justify-between gap-3 mb-7">
      <div>
        <div class="text-[10px] tracking-[0.3em] uppercase text-amber-300 font-bold">Order</div>
        <h1 class="mt-1 font-display text-3xl md:text-4xl font-bold text-white">#<?= esc($order['order_number']) ?></h1>
        <div class="mt-1 text-sm text-white/55"><?= esc(date('d M Y, h:i A', strtotime($order['created_at']))) ?></div>
      </div>
      <div class="inline-flex items-center px-3 py-1.5 rounded-full text-[10px] tracking-wider uppercase font-bold
        <?= match($order['status']) {
          'pending'   => 'bg-amber-500/20 text-amber-300',
          'confirmed' => 'bg-sky-500/20 text-sky-300',
          'shipped'   => 'bg-indigo-500/20 text-indigo-300',
          'delivered' => 'bg-emerald-500/20 text-emerald-300',
          'cancelled' => 'bg-red-500/20 text-red-300',
          default     => 'bg-white/10 text-white/70',
        } ?>"><?= esc($order['status']) ?></div>
    </div>

    <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-6 md:p-8">
      <h2 class="font-display text-lg font-bold text-white mb-4">Items</h2>
      <ul class="space-y-3">
        <?php foreach ($items as $i): ?>
          <li class="flex items-center gap-3">
            <img src="<?= esc($i['product_image']) ?>" alt="" class="w-14 h-14 rounded-lg object-cover ring-1 ring-white/10">
            <div class="flex-1 min-w-0">
              <div class="text-sm font-semibold text-white line-clamp-1"><?= esc($i['product_name']) ?></div>
              <div class="text-xs text-white/50">₹<?= number_format($i['unit_price']) ?> × <?= (int) $i['qty'] ?></div>
            </div>
            <div class="text-sm font-bold text-white">₹<?= number_format($i['line_total']) ?></div>
          </li>
        <?php endforeach; ?>
      </ul>

      <hr class="my-5 border-white/10">

      <div class="grid md:grid-cols-2 gap-6">
        <div>
          <h3 class="text-[10px] tracking-[0.3em] uppercase text-amber-300 font-bold mb-2">Shipping to</h3>
          <p class="text-sm text-white/85"><?= esc($order['customer_name']) ?></p>
          <p class="text-sm text-white/65 leading-relaxed mt-1"><?= nl2br(esc($order['shipping_address'])) ?><?= $order['shipping_city'] ? '<br>' . esc($order['shipping_city']) : '' ?> <?= esc($order['shipping_pincode'] ?? '') ?></p>
          <p class="text-sm text-white/55 mt-1"><?= esc($order['customer_phone']) ?> · <?= esc($order['customer_email']) ?></p>
        </div>
        <div>
          <h3 class="text-[10px] tracking-[0.3em] uppercase text-amber-300 font-bold mb-2">Payment</h3>
          <dl class="space-y-1.5 text-sm">
            <div class="flex justify-between"><dt class="text-white/65">Subtotal</dt><dd class="text-white">₹<?= number_format($order['subtotal']) ?></dd></div>
            <div class="flex justify-between"><dt class="text-white/65">Shipping</dt><dd class="text-white"><?= $order['shipping_fee'] == 0 ? '<span class="text-emerald-300">Free</span>' : '₹' . number_format($order['shipping_fee']) ?></dd></div>
            <div class="flex justify-between pt-2 border-t border-white/10 mt-2"><dt class="font-bold text-white tracking-wider uppercase text-xs">Total</dt><dd class="text-amber-300 font-display font-bold text-lg">₹<?= number_format($order['total']) ?></dd></div>
          </dl>
          <p class="mt-3 text-[11px] tracking-wider uppercase text-white/45">Method: <span class="text-white/75 font-bold"><?= strtoupper(esc($order['payment_method'])) ?></span></p>
        </div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
