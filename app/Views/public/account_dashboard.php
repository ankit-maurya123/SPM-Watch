<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="relative pt-28 md:pt-36 pb-10 md:pb-16">
  <div class="mx-auto max-w-6xl px-5 md:px-8">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
      <div>
        <div class="inline-flex items-center gap-2.5 mb-2">
          <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
          <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">My Account</span>
        </div>
        <h1 class="font-display text-3xl md:text-5xl font-bold tracking-tight text-white">
          Hello, <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium"><?= esc(explode(' ', $user['name'])[0]) ?>.</span>
        </h1>
      </div>
      <a href="<?= base_url('logout') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 ring-1 ring-white/15 text-white text-xs font-semibold tracking-[0.2em] uppercase hover:bg-red-600 transition">
        Logout
      </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

      <!-- Profile -->
      <div class="lg:col-span-5">
        <div class="rounded-2xl bg-gradient-to-br from-red-950/40 via-neutral-950 to-black ring-1 ring-white/10 p-6 md:p-7">
          <h2 class="font-display text-xl font-bold text-white mb-5">Profile</h2>
          <form method="post" action="<?= base_url('account/profile') ?>" class="space-y-4">
            <?= csrf_field() ?>
            <div>
              <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Name</label>
              <input type="text" name="name" required value="<?= esc($user['name']) ?>"
                     class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
            <div>
              <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Email</label>
              <input type="email" value="<?= esc($user['email']) ?>" disabled
                     class="w-full bg-white/5 ring-1 ring-white/10 text-white/55 px-4 py-2.5 rounded-xl">
            </div>
            <div>
              <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Phone</label>
              <input type="text" name="phone" value="<?= esc($user['phone'] ?? '') ?>"
                     class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
            <div>
              <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Address</label>
              <textarea name="address" rows="2"
                        class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400"><?= esc($user['address'] ?? '') ?></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">City</label>
                <input type="text" name="city" value="<?= esc($user['city'] ?? '') ?>"
                       class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
              </div>
              <div>
                <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Pincode</label>
                <input type="text" name="pincode" value="<?= esc($user['pincode'] ?? '') ?>"
                       class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
              </div>
            </div>
            <button type="submit"
                    class="w-full px-6 py-3 rounded-full bg-gradient-to-r from-red-600 to-amber-500 text-white text-xs font-bold tracking-[0.22em] uppercase shadow-lg">
              Save Profile
            </button>
          </form>
        </div>
      </div>

      <!-- Recent Orders -->
      <div class="lg:col-span-7">
        <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-6 md:p-7">
          <div class="flex items-center justify-between mb-5">
            <h2 class="font-display text-xl font-bold text-white">Recent Orders</h2>
            <a href="<?= base_url('account/orders') ?>" class="text-xs text-amber-300 hover:text-amber-200 font-semibold tracking-[0.2em] uppercase">View all</a>
          </div>
          <?php if (empty($recentOrders)): ?>
            <div class="text-center py-10">
              <p class="text-white/55">No orders yet.</p>
              <a href="<?= base_url('store') ?>" class="mt-3 inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-red-600 text-white text-xs font-bold tracking-[0.2em] uppercase">Shop Now</a>
            </div>
          <?php else: ?>
            <ul class="space-y-3">
              <?php foreach ($recentOrders as $o): ?>
                <li>
                  <a href="<?= base_url('account/orders/' . $o['id']) ?>" class="flex items-center justify-between gap-3 p-4 rounded-xl bg-white/5 ring-1 ring-white/10 hover:ring-amber-400/30 transition">
                    <div class="min-w-0">
                      <div class="font-display text-sm font-bold text-white">#<?= esc($o['order_number']) ?></div>
                      <div class="text-xs text-white/50 mt-0.5"><?= esc(date('d M Y', strtotime($o['created_at']))) ?></div>
                    </div>
                    <div class="text-right flex-shrink-0">
                      <div class="text-sm font-bold text-amber-300">₹<?= number_format($o['total']) ?></div>
                      <div class="mt-0.5 inline-flex items-center px-2 py-0.5 rounded-full text-[9px] tracking-wider uppercase font-bold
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
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
