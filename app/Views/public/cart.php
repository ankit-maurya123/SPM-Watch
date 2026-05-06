<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="relative pt-28 md:pt-36 pb-10 md:pb-16">
  <div class="mx-auto max-w-6xl px-5 md:px-8">
    <div class="text-center mb-8 md:mb-12">
      <div class="inline-flex items-center gap-2.5 mb-3">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
        <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Your Cart</span>
        <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-red-400"></span>
      </div>
      <h1 class="font-display text-4xl md:text-6xl font-bold tracking-tight text-white">
        Almost <span class="bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">yours.</span>
      </h1>
    </div>

    <?php if (empty($cart)): ?>
      <div class="rounded-3xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-10 md:p-16 text-center">
        <div class="inline-flex w-16 h-16 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15 mb-5">
          <svg class="w-7 h-7 text-white/60" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        </div>
        <h2 class="font-display text-2xl md:text-3xl font-bold text-white">Your cart is empty.</h2>
        <p class="mt-3 text-white/55 max-w-md mx-auto">Browse our curated collection and add a watch to get started.</p>
        <a href="<?= base_url('store') ?>" class="mt-6 inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-red-600 to-amber-500 text-white text-xs font-bold tracking-[0.22em] uppercase shadow-xl">
          Shop the Collection
        </a>
      </div>

    <?php else: ?>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">

        <!-- Items list -->
        <div class="lg:col-span-8 space-y-4">
          <?php foreach ($cart as $row): $line = $row['price'] * $row['qty']; ?>
            <div class="flex items-start gap-4 p-4 md:p-5 rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10">
              <a href="<?= base_url('product/' . $row['slug']) ?>" class="block w-20 h-20 md:w-28 md:h-28 rounded-xl overflow-hidden bg-neutral-950 ring-1 ring-white/10 flex-shrink-0">
                <img src="<?= esc($row['image']) ?>" alt="<?= esc($row['name']) ?>" class="w-full h-full object-cover">
              </a>
              <div class="flex-1 min-w-0">
                <a href="<?= base_url('product/' . $row['slug']) ?>" class="font-display text-base md:text-lg font-bold text-white hover:text-amber-200 transition line-clamp-2"><?= esc($row['name']) ?></a>
                <div class="mt-1 text-sm text-white/55">₹<?= number_format($row['price']) ?> each</div>

                <div class="mt-3 flex items-center gap-3 flex-wrap">
                  <form method="post" action="<?= base_url('cart/update') ?>" class="flex items-center bg-white/10 ring-1 ring-white/15 rounded-full overflow-hidden">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $row['product_id'] ?>">
                    <button type="submit" name="qty" value="<?= max(0, $row['qty'] - 1) ?>" class="px-3 py-1.5 text-white text-base hover:bg-white/10">−</button>
                    <span class="px-3 py-1.5 text-white font-bold text-sm min-w-[2rem] text-center"><?= (int) $row['qty'] ?></span>
                    <button type="submit" name="qty" value="<?= min((int) ($row['stock'] ?? 999), $row['qty'] + 1) ?>" class="px-3 py-1.5 text-white text-base hover:bg-white/10">+</button>
                  </form>
                  <form method="post" action="<?= base_url('cart/remove') ?>" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $row['product_id'] ?>">
                    <button type="submit" class="text-[11px] tracking-[0.2em] uppercase font-semibold text-red-400 hover:text-red-300">Remove</button>
                  </form>
                </div>
              </div>
              <div class="text-right">
                <div class="font-display text-lg md:text-xl font-bold text-white">₹<?= number_format($line) ?></div>
              </div>
            </div>
          <?php endforeach; ?>

          <div class="flex items-center justify-between pt-4">
            <a href="<?= base_url('store') ?>" class="text-sm text-white/60 hover:text-amber-300 transition inline-flex items-center gap-1.5">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 18l-6-6 6-6"/></svg>
              Continue shopping
            </a>
            <form method="post" action="<?= base_url('cart/clear') ?>">
              <?= csrf_field() ?>
              <button type="submit" class="text-[11px] tracking-[0.2em] uppercase font-semibold text-white/45 hover:text-red-400">Clear cart</button>
            </form>
          </div>
        </div>

        <!-- Summary -->
        <div class="lg:col-span-4">
          <div class="sticky top-24 rounded-3xl bg-gradient-to-br from-red-950/40 via-neutral-950 to-black ring-1 ring-white/10 p-6 md:p-7">
            <h3 class="font-display text-xl font-bold text-white">Order Summary</h3>

            <dl class="mt-5 space-y-3 text-sm">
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
              <?php if ($shippingFee > 0): ?>
                <p class="text-[11px] text-amber-300/80">Add ₹<?= number_format(5000 - $subtotal) ?> more for free shipping</p>
              <?php endif; ?>
            </dl>

            <hr class="my-5 border-white/10">

            <div class="flex items-baseline justify-between">
              <span class="text-sm tracking-[0.2em] uppercase font-bold text-white/55">Total</span>
              <span class="font-display text-3xl font-bold text-white">₹<?= number_format($subtotal + $shippingFee) ?></span>
            </div>

            <a href="<?= base_url('checkout') ?>"
               class="mt-6 w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-full bg-gradient-to-r from-red-600 via-red-500 to-amber-500 text-white text-xs md:text-sm font-bold tracking-[0.22em] uppercase shadow-2xl shadow-red-600/40 hover:-translate-y-0.5 transition">
              Proceed to Checkout
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>

            <div class="mt-4 flex items-center justify-center gap-2 text-[10px] tracking-[0.2em] uppercase font-mono text-white/40">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
              Secure checkout · Cash on Delivery
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
