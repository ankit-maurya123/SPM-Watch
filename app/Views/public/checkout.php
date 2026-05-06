<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="relative pt-28 md:pt-36 pb-10 md:pb-16">
  <div class="mx-auto max-w-6xl px-5 md:px-8">
    <div class="text-center mb-8">
      <div class="inline-flex items-center gap-2.5 mb-3">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
        <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Checkout</span>
      </div>
      <h1 class="font-display text-3xl md:text-5xl font-bold tracking-tight text-white">Almost there.</h1>
    </div>

    <form method="post" action="<?= base_url('checkout') ?>" class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
      <?= csrf_field() ?>

      <!-- Shipping form -->
      <div class="lg:col-span-7 space-y-5">
        <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-6 md:p-8">
          <h2 class="font-display text-xl font-bold text-white">Shipping Details</h2>

          <div class="mt-5 grid sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Full Name *</label>
              <input type="text" name="customer_name" required value="<?= esc(old('customer_name', $shopper['name'] ?? '')) ?>"
                     class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
            <div>
              <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Phone *</label>
              <input type="text" name="customer_phone" required value="<?= esc(old('customer_phone')) ?>"
                     class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
          </div>
          <div class="mt-4">
            <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Email *</label>
            <input type="email" name="customer_email" required value="<?= esc(old('customer_email', $shopper['email'] ?? '')) ?>"
                   class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
          </div>
          <div class="mt-4">
            <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Shipping Address *</label>
            <textarea name="shipping_address" rows="3" required
                      class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400"><?= esc(old('shipping_address')) ?></textarea>
          </div>
          <div class="mt-4 grid sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">City</label>
              <input type="text" name="shipping_city" value="<?= esc(old('shipping_city')) ?>"
                     class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
            <div>
              <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Pincode</label>
              <input type="text" name="shipping_pincode" value="<?= esc(old('shipping_pincode')) ?>"
                     class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
          </div>
          <div class="mt-4">
            <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Notes (optional)</label>
            <textarea name="notes" rows="2" placeholder="Delivery preferences, gift wrap, etc."
                      class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400"><?= esc(old('notes')) ?></textarea>
          </div>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-emerald-950/30 to-black ring-1 ring-emerald-500/20 p-5 md:p-6">
          <div class="flex items-start gap-3">
            <span class="inline-flex w-9 h-9 items-center justify-center rounded-full bg-emerald-500/20 ring-1 ring-emerald-400/30 text-emerald-300 flex-shrink-0">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/></svg>
            </span>
            <div>
              <div class="text-[10px] tracking-[0.3em] text-emerald-300 uppercase font-bold">Payment Method</div>
              <div class="mt-1 font-display text-base font-bold text-white">Cash on Delivery</div>
              <p class="mt-1 text-sm text-white/55">Pay in cash when your watch arrives. No advance payment required.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Summary -->
      <div class="lg:col-span-5">
        <div class="sticky top-24 rounded-3xl bg-gradient-to-br from-red-950/40 via-neutral-950 to-black ring-1 ring-white/10 p-6 md:p-7">
          <h3 class="font-display text-xl font-bold text-white">Order Summary</h3>

          <ul class="mt-4 space-y-3 max-h-72 overflow-y-auto">
            <?php foreach ($cart as $row): ?>
              <li class="flex items-center gap-3">
                <img src="<?= esc($row['image']) ?>" alt="" class="w-12 h-12 rounded-lg object-cover ring-1 ring-white/10 flex-shrink-0">
                <div class="flex-1 min-w-0">
                  <div class="text-sm font-semibold text-white line-clamp-2"><?= esc($row['name']) ?></div>
                  <div class="text-xs text-white/50">Qty: <?= (int) $row['qty'] ?></div>
                </div>
                <div class="text-sm font-bold text-white">₹<?= number_format($row['price'] * $row['qty']) ?></div>
              </li>
            <?php endforeach; ?>
          </ul>

          <hr class="my-5 border-white/10">

          <dl class="space-y-2.5 text-sm">
            <div class="flex items-center justify-between">
              <dt class="text-white/65">Subtotal</dt>
              <dd class="text-white font-semibold">₹<?= number_format($subtotal) ?></dd>
            </div>
            <div class="flex items-center justify-between">
              <dt class="text-white/65">Shipping</dt>
              <dd class="text-white font-semibold">
                <?php if ($shippingFee == 0): ?><span class="text-emerald-300">Free</span>
                <?php else: ?>₹<?= number_format($shippingFee) ?><?php endif; ?>
              </dd>
            </div>
          </dl>

          <hr class="my-5 border-white/10">

          <div class="flex items-baseline justify-between">
            <span class="text-sm tracking-[0.2em] uppercase font-bold text-white/55">Total</span>
            <span class="font-display text-3xl font-bold text-white">₹<?= number_format($subtotal + $shippingFee) ?></span>
          </div>

          <button type="submit"
                  class="mt-6 w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-full bg-gradient-to-r from-red-600 via-red-500 to-amber-500 text-white text-xs md:text-sm font-bold tracking-[0.22em] uppercase shadow-2xl shadow-red-600/40 hover:-translate-y-0.5 transition">
            Place Order
          </button>
        </div>
      </div>
    </form>
  </div>
</section>

<?= $this->endSection() ?>
