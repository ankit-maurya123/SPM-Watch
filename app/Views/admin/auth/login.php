<?php
$siteName     = config('App')->siteName ?? 'BangaloreWeb';
$flashSuccess = session()->getFlashdata('success');
$flashError   = session()->getFlashdata('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in · Admin · <?= esc($siteName) ?></title>
<?php
  $favV  = @filemtime(FCPATH . 'favicon.svg') ?: 1;
  $favIV = @filemtime(FCPATH . 'favicon.ico') ?: 1;
?>
<link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>?v=<?= $favV ?>">
<link rel="icon" type="image/x-icon" sizes="32x32" href="<?= base_url('favicon.ico') ?>?v=<?= $favIV ?>">
<link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>?v=<?= $favIV ?>">
<link rel="apple-touch-icon" href="<?= base_url('favicon.svg') ?>?v=<?= $favV ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/app.css') ?>">
<style>
  body { font-family: Inter, system-ui, sans-serif; }
  .font-display { font-family: 'Playfair Display', Georgia, serif; }
</style>
</head>
<body class="min-h-screen bg-black text-white antialiased relative overflow-hidden">

<!-- Brand orbs -->
<div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
  <div class="absolute -top-40 left-1/4 w-[500px] h-[500px] rounded-full bg-red-600/20 blur-3xl"></div>
  <div class="absolute -bottom-40 right-1/4 w-[500px] h-[500px] rounded-full bg-amber-500/15 blur-3xl"></div>
  <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-72 h-72 rounded-full bg-rose-500/10 blur-3xl"></div>
</div>
<div class="pointer-events-none absolute inset-0 opacity-[0.04]" aria-hidden="true"
     style="background-image: linear-gradient(white 1px, transparent 1px), linear-gradient(90deg, white 1px, transparent 1px); background-size: 60px 60px;"></div>

<div class="relative z-10 min-h-screen flex items-center justify-center px-5 py-10">
  <div class="w-full max-w-md">

    <!-- Brand -->
    <div class="flex items-center justify-center gap-2.5 mb-7">
      <span class="relative inline-flex h-10 w-10 items-center justify-center">
        <span class="absolute inset-0 rounded-full bg-gradient-to-br from-red-600 via-red-500 to-amber-400 shadow-lg shadow-red-600/40"></span>
        <span class="relative h-4 w-4 rounded-full bg-black"></span>
      </span>
      <div>
        <div class="font-display text-xl font-bold text-white tracking-tight"><?= esc($siteName) ?></div>
        <div class="text-[9px] tracking-[0.4em] text-amber-300 uppercase">Admin Panel</div>
      </div>
    </div>

    <!-- Card -->
    <div class="rounded-2xl bg-gradient-to-br from-neutral-900/80 via-red-950/20 to-black/80 backdrop-blur-xl ring-1 ring-white/10 shadow-2xl shadow-black/60 p-7 md:p-9">

      <div class="text-center mb-6">
        <div class="inline-flex items-center gap-2.5 mb-3">
          <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-red-500"></span>
          <span class="text-[10px] tracking-[0.4em] text-white/60 font-light uppercase">Welcome Back</span>
          <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-amber-400"></span>
        </div>
        <h1 class="font-display font-bold text-3xl md:text-4xl leading-tight tracking-tight">
          Sign <span class="bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">in.</span>
        </h1>
      </div>

      <?php if ($flashError): ?>
        <div class="mb-4 rounded-xl bg-red-500/10 ring-1 ring-red-500/30 px-4 py-3 text-sm text-red-200">
          <?= esc($flashError) ?>
        </div>
      <?php endif; ?>
      <?php if ($flashSuccess): ?>
        <div class="mb-4 rounded-xl bg-emerald-500/10 ring-1 ring-emerald-500/30 px-4 py-3 text-sm text-emerald-200">
          <?= esc($flashSuccess) ?>
        </div>
      <?php endif; ?>

      <form action="<?= base_url('admin/login') ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>

        <label class="block">
          <span class="text-[10px] tracking-[0.3em] font-bold text-white/60 uppercase">Email</span>
          <input type="email" name="email" value="<?= esc(old('email')) ?>" required autofocus
                 class="mt-2 w-full px-4 py-3 rounded-xl bg-white/5 ring-1 ring-white/10 text-white placeholder:text-white/30 focus:ring-red-500/50 focus:bg-white/[0.08] outline-none transition"
                 placeholder="admin@bangaloreweb.local">
        </label>

        <label class="block">
          <span class="text-[10px] tracking-[0.3em] font-bold text-white/60 uppercase">Password</span>
          <input type="password" name="password" required
                 class="mt-2 w-full px-4 py-3 rounded-xl bg-white/5 ring-1 ring-white/10 text-white placeholder:text-white/30 focus:ring-red-500/50 focus:bg-white/[0.08] outline-none transition"
                 placeholder="••••••••">
        </label>

        <button type="submit"
                class="group w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-full bg-gradient-to-r from-red-600 via-red-500 to-red-600 text-white text-xs md:text-sm font-bold tracking-[0.18em] uppercase shadow-lg shadow-red-600/40 hover:-translate-y-0.5 hover:shadow-red-500/60 transition-all">
          Sign in
          <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
        </button>
      </form>

      <p class="mt-6 text-center text-[10px] tracking-[0.3em] text-white/35 uppercase">
        Default · admin@bangaloreweb.local · admin123
      </p>
    </div>

    <p class="mt-5 text-center text-xs text-white/35">
      <a href="<?= base_url('/') ?>" class="hover:text-white transition tracking-wider">← Back to site</a>
    </p>
  </div>
</div>

</body>
</html>
