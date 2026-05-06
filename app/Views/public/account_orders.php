<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="relative pt-28 md:pt-36 pb-10 md:pb-16">
  <div class="mx-auto max-w-5xl px-5 md:px-8">
    <div class="mb-8">
      <a href="<?= base_url('account') ?>" class="text-xs text-white/55 hover:text-amber-300 transition inline-flex items-center gap-1.5 mb-3">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 18l-6-6 6-6"/></svg>
        Back to Account
      </a>
      <h1 class="font-display text-3xl md:text-5xl font-bold tracking-tight text-white">My Orders</h1>
    </div>

    <?php if (empty($orders)): ?>
      <div class="rounded-2xl bg-white/[0.04] ring-1 ring-white/10 p-10 text-center">
        <p class="text-white/55">You haven't placed any orders yet.</p>
        <a href="<?= base_url('store') ?>" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-red-600 text-white text-xs font-bold tracking-[0.2em] uppercase">Shop Now</a>
      </div>
    <?php else: ?>
      <ul class="space-y-3">
        <?php foreach ($orders as $o): ?>
          <li>
            <a href="<?= base_url('account/orders/' . $o['id']) ?>" class="grid sm:grid-cols-4 gap-3 p-5 rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 hover:ring-amber-400/30 transition">
              <div>
                <div class="text-[10px] tracking-[0.3em] uppercase text-amber-300 font-bold">Order</div>
                <div class="mt-1 font-display text-base font-bold text-white">#<?= esc($o['order_number']) ?></div>
              </div>
              <div>
                <div class="text-[10px] tracking-[0.3em] uppercase text-white/45 font-bold">Date</div>
                <div class="mt-1 text-sm text-white/85"><?= esc(date('d M Y', strtotime($o['created_at']))) ?></div>
              </div>
              <div>
                <div class="text-[10px] tracking-[0.3em] uppercase text-white/45 font-bold">Total</div>
                <div class="mt-1 text-sm font-bold text-amber-300">₹<?= number_format($o['total']) ?></div>
              </div>
              <div class="text-right">
                <div class="text-[10px] tracking-[0.3em] uppercase text-white/45 font-bold">Status</div>
                <div class="mt-1 inline-flex items-center px-2.5 py-1 rounded-full text-[10px] tracking-wider uppercase font-bold
                  <?= match($o['status']) {
                    'pending'   => 'bg-amber-500/20 text-amber-300',
                    'confirmed' => 'bg-sky-500/20 text-sky-300',
                    'shipped'   => 'bg-indigo-500/20 text-indigo-300',
                    'delivered' => 'bg-emerald-500/20 text-emerald-300',
                    'cancelled' => 'bg-red-500/20 text-red-300',
                    default     => 'bg-white/10 text-white/70',
                  } ?>"><?= esc($o['status']) ?></div>
              </div>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
