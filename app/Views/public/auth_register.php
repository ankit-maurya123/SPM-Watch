<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="relative pt-28 md:pt-36 pb-12 md:pb-20 overflow-hidden">
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute -top-40 left-1/4 w-[600px] h-[600px] rounded-full bg-red-600/15 blur-3xl"></div>
    <div class="absolute -bottom-20 right-1/4 w-[400px] h-[400px] rounded-full bg-amber-500/10 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-md px-5 md:px-8">
    <div class="text-center mb-8">
      <div class="inline-flex items-center gap-2.5 mb-3">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
        <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Join us</span>
      </div>
      <h1 class="font-display text-4xl md:text-5xl font-bold tracking-tight text-white">
        Create your <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">account</span>
      </h1>
    </div>

    <div class="rounded-3xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-7 md:p-9">
      <form method="post" action="<?= base_url('register') ?>" class="space-y-4">
        <?= csrf_field() ?>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Full Name</label>
          <input type="text" name="name" required value="<?= esc(old('name')) ?>" autofocus
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Email</label>
          <input type="email" name="email" required value="<?= esc(old('email')) ?>"
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Phone (optional)</label>
          <input type="text" name="phone" value="<?= esc(old('phone')) ?>"
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Password (min 6 chars)</label>
          <input type="password" name="password" required minlength="6"
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Confirm Password</label>
          <input type="password" name="password_confirm" required minlength="6"
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-gradient-to-r from-red-600 via-red-500 to-amber-500 text-white text-xs font-bold tracking-[0.22em] uppercase shadow-2xl shadow-red-600/40 hover:-translate-y-0.5 transition">
          Create Account
        </button>
      </form>

      <div class="mt-6 text-center text-sm text-white/55">
        Already have an account?
        <a href="<?= base_url('login') ?>" class="text-amber-300 font-semibold hover:text-amber-200 transition">Login</a>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
