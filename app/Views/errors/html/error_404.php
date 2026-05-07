<?php
helper('site');
$siteName = site_setting('site_name', config('App')->siteName ?? 'BangaloreWeb');
$wa       = preg_replace('/\D/', '', (string) site_setting('whatsapp', '919999999999'));
$cssPath  = is_file(FCPATH . 'assets/css/app.css') ? base_url('assets/css/app.css') . '?v=' . filemtime(FCPATH . 'assets/css/app.css') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>404 · Page not found · <?= esc($siteName) ?></title>
<meta name="robots" content="noindex, follow">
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
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;0,900;1,400;1,500;1,700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<?php if ($cssPath): ?>
<link rel="stylesheet" href="<?= esc($cssPath) ?>">
<?php endif; ?>
<style>body{font-family:Inter,system-ui,sans-serif} .font-display{font-family:'Playfair Display',Georgia,serif}</style>
</head>
<body class="bg-black text-white antialiased relative overflow-x-hidden min-h-screen flex items-center justify-center">

<div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
  <div class="absolute -top-40 left-1/4 w-[500px] h-[500px] rounded-full bg-red-600/20 blur-3xl"></div>
  <div class="absolute -bottom-40 right-1/4 w-[500px] h-[500px] rounded-full bg-amber-500/15 blur-3xl"></div>
  <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-72 h-72 rounded-full bg-rose-500/10 blur-3xl"></div>
</div>
<div class="pointer-events-none absolute inset-0 opacity-[0.04]" aria-hidden="true"
     style="background-image: linear-gradient(135deg, white 1px, transparent 1px); background-size: 80px 80px;"></div>

<main class="relative z-10 w-full max-w-3xl mx-auto px-5 md:px-8 py-16 text-center">

  <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-2.5 mb-7 md:mb-10 group">
    <span class="relative inline-flex h-9 w-9 items-center justify-center">
      <span class="absolute inset-0 rounded-full bg-gradient-to-br from-red-600 via-red-500 to-amber-400 shadow-lg shadow-red-600/40"></span>
      <span class="relative h-3.5 w-3.5 rounded-full bg-black"></span>
    </span>
    <span class="font-display text-base md:text-lg font-bold text-white group-hover:text-red-300 transition"><?= esc($siteName) ?></span>
  </a>

  <div class="relative inline-block mb-7 md:mb-9">
    <span class="font-display font-bold leading-none select-none text-[160px] sm:text-[200px] md:text-[260px] lg:text-[320px]"
          style="-webkit-text-stroke: 3px rgba(239,68,68,0.5); color: transparent; line-height: 0.85;">
      404
    </span>
  </div>

  <div class="inline-flex items-center gap-2.5 mb-3 md:mb-4">
    <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-red-500"></span>
    <span class="text-[10px] md:text-xs tracking-[0.4em] text-red-300 uppercase font-bold">Page not found</span>
    <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-amber-400"></span>
  </div>

  <h1 class="font-display font-bold text-3xl sm:text-4xl md:text-5xl lg:text-6xl leading-[1.05] tracking-tight">
    Lost in <span class="bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">Bangalore.</span>
  </h1>

  <p class="mt-4 md:mt-5 text-sm md:text-base text-white/70 leading-relaxed max-w-md mx-auto">
    The page you're looking for has either moved, never existed, or was quietly retired. Pick a direction below.
  </p>

  <div class="mt-7 md:mt-9 grid grid-cols-2 sm:grid-cols-4 gap-3 max-w-2xl mx-auto">
    <?php foreach ([
      ['Home',      '/',          'red'],
      ['Gallery',   'gallery',    'amber'],
      ['Locations', 'location',   'rose'],
      ['Contact',   'contact',    'emerald'],
    ] as $l): ?>
      <a href="<?= base_url($l[1] === '/' ? '/' : $l[1]) ?>"
         class="group rounded-xl bg-white/[0.04] ring-1 ring-white/10 hover:ring-<?= $l[2] ?>-400/40 hover:bg-white/[0.08] hover:-translate-y-0.5 transition-all px-4 py-3.5 text-left">
        <div class="flex items-center justify-between">
          <span class="font-display font-bold text-base md:text-lg text-white"><?= esc($l[0]) ?></span>
          <svg class="w-3.5 h-3.5 text-white/40 group-hover:text-<?= $l[2] ?>-300 transition" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </div>
        <div class="text-[10px] tracking-[0.2em] text-<?= $l[2] ?>-300 uppercase font-bold mt-0.5">Visit</div>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="mt-7 md:mt-9 flex flex-col sm:flex-row items-center justify-center gap-3">
    <a href="<?= base_url('/') ?>"
       class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs md:text-sm font-bold tracking-[0.18em] uppercase shadow-lg shadow-red-600/40 hover:-translate-y-0.5 transition">
      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Take me home
    </a>
    <a href="https://wa.me/<?= esc($wa) ?>?text=<?= urlencode("Hi, the link seems broken.") ?>" target="_blank" rel="noopener"
       class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-emerald-500/15 ring-1 ring-emerald-400/30 text-emerald-300 hover:bg-emerald-500 hover:text-white text-xs md:text-sm font-bold tracking-[0.18em] uppercase transition">
      Report this on WhatsApp
    </a>
  </div>

  <p class="mt-7 text-[11px] tracking-wider text-white/35">
    <a href="<?= base_url('terms') ?>" class="hover:text-white/65 transition">Terms</a>
    <span class="mx-2 text-white/15">·</span>
    <a href="<?= base_url('privacy') ?>" class="hover:text-white/65 transition">Privacy</a>
    <span class="mx-2 text-white/15">·</span>
    <a href="<?= base_url('disclaimer') ?>" class="hover:text-white/65 transition">Disclaimer</a>
  </p>
</main>

</body>
</html>
