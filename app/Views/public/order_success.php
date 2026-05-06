<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="relative pt-28 md:pt-36 pb-14 md:pb-20">
  <div class="mx-auto max-w-3xl px-5 md:px-8 text-center">
    <div class="inline-flex w-20 h-20 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 text-white shadow-2xl shadow-emerald-500/40 mb-6">
      <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    </div>
    <div class="inline-flex items-center gap-2.5 mb-3">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
      <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Order Placed</span>
    </div>
    <h1 class="font-display text-4xl md:text-6xl font-bold tracking-tight text-white">
      Thanks, <?= esc(explode(' ', $order['customer_name'])[0]) ?>!
    </h1>
    <p class="mt-4 text-white/70 text-base md:text-lg">
      Your order <span class="text-amber-300 font-bold tracking-wider">#<?= esc($order['order_number']) ?></span> has been received. We'll WhatsApp you on <?= esc($order['customer_phone']) ?> with shipping updates.
    </p>

    <div class="mt-8 rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-6 md:p-7 text-left">
      <h2 class="font-display text-lg font-bold text-white mb-4">Order Details</h2>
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
      <hr class="my-4 border-white/10">
      <div class="space-y-1.5 text-sm">
        <div class="flex justify-between"><span class="text-white/65">Subtotal</span><span class="text-white font-semibold">₹<?= number_format($order['subtotal']) ?></span></div>
        <div class="flex justify-between"><span class="text-white/65">Shipping</span><span class="text-white font-semibold"><?= $order['shipping_fee'] == 0 ? '<span class="text-emerald-300">Free</span>' : '₹' . number_format($order['shipping_fee']) ?></span></div>
        <div class="flex justify-between pt-2 border-t border-white/10 mt-2"><span class="font-bold text-white tracking-wider uppercase text-xs">Total</span><span class="text-amber-300 font-display font-bold text-xl">₹<?= number_format($order['total']) ?></span></div>
      </div>
      <div class="mt-4 text-xs text-white/45">Payment: <span class="text-white/75 font-semibold uppercase tracking-wider">Cash on Delivery</span></div>
    </div>

    <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
      <?php if (session()->get('shopper')): ?>
        <a href="<?= base_url('account/orders') ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-red-600 to-amber-500 text-white text-xs font-bold tracking-[0.22em] uppercase shadow-xl">My Orders</a>
      <?php endif; ?>
      <a href="<?= base_url('store') ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white/10 ring-1 ring-white/15 text-white text-xs font-bold tracking-[0.22em] uppercase">Continue Shopping</a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
