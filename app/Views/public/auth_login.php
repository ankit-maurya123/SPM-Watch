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
        <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Welcome back</span>
      </div>
      <h1 class="font-display text-4xl md:text-5xl font-bold tracking-tight text-white">
        Login to <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">SPM Watch</span>
      </h1>
    </div>

    <div class="rounded-3xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-7 md:p-9">
      <form method="post" action="<?= base_url('login') ?>" class="space-y-4">
        <?= csrf_field() ?>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Email</label>
          <input type="email" name="email" required value="<?= esc(old('email')) ?>" autofocus
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 transition">
        </div>
        <div>
          <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Password</label>
          <input type="password" name="password" required
                 class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 transition">
        </div>
        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-gradient-to-r from-red-600 via-red-500 to-amber-500 text-white text-xs font-bold tracking-[0.22em] uppercase shadow-2xl shadow-red-600/40 hover:-translate-y-0.5 transition">
          Login
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
        </button>
      </form>

      <div class="mt-6 text-center text-sm text-white/55">
        New to SPM Watch?
        <a href="<?= base_url('register') ?>" class="text-amber-300 font-semibold hover:text-amber-200 transition">Create an account</a>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
