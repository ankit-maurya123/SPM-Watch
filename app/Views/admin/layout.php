<?php
$pageTitle = $pageTitle ?? 'Admin Panel';
$active    = $active    ?? 'dashboard';
helper('site');
$siteName  = site_setting('site_name', config('App')->siteName ?? 'SPM Watch');

$nav = [
    ['key' => 'dashboard',  'label' => 'Dashboard',   'url' => base_url('admin/dashboard'),  'icon' => 'home'],
    ['key' => 'products',   'label' => 'Products',    'url' => base_url('admin/products'),   'icon' => 'box'],
    ['key' => 'orders',     'label' => 'Orders',      'url' => base_url('admin/orders'),     'icon' => 'inbox'],
    ['key' => 'brands',     'label' => 'Brands',      'url' => base_url('admin/brands'),     'icon' => 'tag'],
    ['key' => 'customers',  'label' => 'Customers',   'url' => base_url('admin/customers'),  'icon' => 'users'],
    ['key' => 'settings',   'label' => 'Settings',    'url' => base_url('admin/settings'),   'icon' => 'cog'],
];

$icons = [
    'home'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10"/>',
    'box'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
    'users' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M16 3.13a4 4 0 010 7.75M9 11a4 4 0 100-8 4 4 0 000 8z"/>',
    'tag'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.59 13.41L13.41 20.59a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><circle cx="7" cy="7" r="1.5"/>',
    'inbox' => '<path stroke-linecap="round" stroke-linejoin="round" d="M22 12h-6l-2 3h-4l-2-3H2M5.45 5.11L2 12v6a2 2 0 002 2h16a2 2 0 002-2v-6l-3.45-6.89A2 2 0 0016.76 4H7.24a2 2 0 00-1.79 1.11z"/>',
    'cog'   => '<circle cx="12" cy="12" r="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09A1.65 1.65 0 008 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H2a2 2 0 110-4h.09A1.65 1.65 0 003.6 8a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H8a1.65 1.65 0 001-1.51V2a2 2 0 114 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V8a1.65 1.65 0 001.51 1H22a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z"/>',
];

$flashSuccess = session()->getFlashdata('success');
$flashError   = session()->getFlashdata('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($pageTitle) ?> · Admin · <?= esc($siteName) ?></title>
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
  .no-scrollbar::-webkit-scrollbar { display: none; }
  .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
</head>
<body class="bg-neutral-950 text-white antialiased min-h-screen">

<!-- ============ MOBILE BACKDROP ============ -->
<div id="adminBackdrop" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm z-40 lg:hidden" onclick="toggleAdminSidebar()"></div>

<div class="flex min-h-screen">

  <!-- ============ SIDEBAR ============ -->
  <aside id="adminSidebar"
         class="fixed lg:sticky top-0 left-0 z-50 w-72 h-screen flex-shrink-0 bg-gradient-to-b from-black via-neutral-950 to-black border-r border-white/10 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 overflow-y-auto no-scrollbar">

    <!-- Brand orbs -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
      <div class="absolute -top-20 -left-10 w-60 h-60 rounded-full bg-red-600/10 blur-3xl"></div>
      <div class="absolute bottom-0 -right-10 w-60 h-60 rounded-full bg-amber-500/8 blur-3xl"></div>
    </div>

    <div class="relative z-10 flex flex-col h-full">
      <!-- Brand -->
      <div class="px-5 py-5 border-b border-white/10 flex items-center justify-between gap-3">
        <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center gap-2.5 min-w-0">
          <span class="relative inline-flex h-9 w-9 items-center justify-center flex-shrink-0">
            <span class="absolute inset-0 rounded-full bg-gradient-to-br from-red-600 via-red-500 to-amber-400 shadow-lg shadow-red-600/40"></span>
            <span class="relative h-3.5 w-3.5 rounded-full bg-black"></span>
          </span>
          <div class="min-w-0">
            <div class="font-display text-base font-bold text-white truncate"><?= esc($siteName) ?></div>
            <div class="text-[9px] tracking-[0.3em] text-amber-300 uppercase">Admin Panel</div>
          </div>
        </a>
        <button onclick="toggleAdminSidebar()" class="lg:hidden inline-flex w-8 h-8 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15 text-white hover:bg-white/20 transition" aria-label="Close menu">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>

      <!-- Nav -->
      <nav class="flex-1 px-3 py-4">
        <p class="px-3 mb-2 text-[9px] tracking-[0.4em] text-white/35 uppercase font-bold">Manage</p>
        <ul class="space-y-1">
          <?php foreach ($nav as $item): $isActive = $active === $item['key']; ?>
            <li>
              <a href="<?= esc($item['url']) ?>"
                 class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all
                        <?= $isActive
                            ? 'bg-gradient-to-r from-red-600/30 to-red-500/10 ring-1 ring-red-500/25 text-white shadow-md shadow-red-600/20'
                            : 'text-white/65 hover:text-white hover:bg-white/[0.04] ring-1 ring-transparent hover:ring-white/10' ?>">
                <span class="inline-flex w-8 h-8 items-center justify-center rounded-lg <?= $isActive ? 'bg-red-500/25 text-red-300' : 'bg-white/5 text-white/55 group-hover:text-white' ?> transition">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><?= $icons[$item['icon']] ?? '' ?></svg>
                </span>
                <span class="text-sm font-semibold tracking-wide"><?= esc($item['label']) ?></span>
                <?php if ($isActive): ?>
                  <span class="ml-auto inline-block w-1.5 h-1.5 rounded-full bg-amber-300 shadow-[0_0_8px_rgba(251,191,36,0.8)]"></span>
                <?php endif; ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <!-- Bottom card -->
      <div class="px-4 pb-5">
        <div class="rounded-xl bg-gradient-to-br from-red-600/20 to-amber-500/10 ring-1 ring-red-500/20 p-4">
          <div class="text-[9px] tracking-[0.3em] font-bold text-amber-300 uppercase mb-1">Quick action</div>
          <a href="<?= base_url('admin/products/create') ?>" class="font-display text-base font-bold text-white leading-tight block hover:text-amber-200 transition">
            + Add a new product
          </a>
          <p class="mt-1.5 text-[11px] text-white/55 leading-snug">Add a watch to the store with photos and specs.</p>
        </div>
      </div>

      <!-- User -->
      <div class="px-4 py-4 border-t border-white/10 flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-red-500 to-amber-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
          <?= esc(strtoupper(substr(session('admin_user_name') ?? 'A', 0, 1))) ?>
        </div>
        <div class="flex-1 min-w-0">
          <div class="text-sm font-semibold text-white truncate"><?= esc(session('admin_user_name') ?? 'Admin') ?></div>
          <div class="text-[10px] text-white/50 tracking-wider truncate"><?= esc(session('admin_user_role') ?? '') ?></div>
        </div>
        <a href="<?= base_url('admin/logout') ?>" class="inline-flex w-8 h-8 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 text-white/55 hover:bg-red-600 hover:text-white hover:ring-red-400/30 transition" aria-label="Sign out">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </a>
      </div>
    </div>
  </aside>

  <!-- ============ MAIN ============ -->
  <main class="flex-1 min-w-0">
    <!-- Topbar -->
    <header class="sticky top-0 z-30 bg-neutral-950/85 backdrop-blur-xl border-b border-white/10">
      <div class="px-4 md:px-6 py-3.5 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
          <button onclick="toggleAdminSidebar()" class="lg:hidden inline-flex w-9 h-9 items-center justify-center rounded-xl bg-white/5 ring-1 ring-white/10 text-white hover:bg-white/10 transition" aria-label="Open menu">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
          </button>
          <h1 class="font-display text-lg md:text-2xl font-bold text-white tracking-tight truncate"><?= esc($pageTitle) ?></h1>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
          <a href="<?= base_url('/') ?>" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/5 ring-1 ring-white/10 text-[11px] font-semibold tracking-wider text-white/75 hover:bg-white/10 hover:text-white transition">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            View Site
          </a>
          <a href="<?= base_url('admin/products/create') ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 md:px-4 md:py-2 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-[11px] md:text-xs font-bold tracking-wider shadow-md shadow-red-600/40 hover:-translate-y-0.5 transition">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            New Product
          </a>
        </div>
      </div>
    </header>

    <!-- Flash messages -->
    <?php if ($flashSuccess || $flashError): ?>
      <div class="px-4 md:px-6 pt-4">
        <?php if ($flashSuccess): ?>
          <div class="rounded-xl bg-emerald-500/10 ring-1 ring-emerald-500/30 px-4 py-3 text-sm text-emerald-200 flex items-start gap-2.5">
            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span><?= esc($flashSuccess) ?></span>
          </div>
        <?php endif; ?>
        <?php if ($flashError): ?>
          <div class="rounded-xl bg-red-500/10 ring-1 ring-red-500/30 px-4 py-3 text-sm text-red-200 flex items-start gap-2.5">
            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= esc($flashError) ?></span>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <!-- Page content -->
    <div class="p-4 md:p-6">
      <?= $content ?? '' ?>
    </div>
  </main>
</div>

<script>
function toggleAdminSidebar() {
  var sidebar  = document.getElementById('adminSidebar');
  var backdrop = document.getElementById('adminBackdrop');
  if (!sidebar) return;
  var open = sidebar.classList.contains('-translate-x-full');
  if (open) {
    sidebar.classList.remove('-translate-x-full');
    backdrop.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  } else {
    sidebar.classList.add('-translate-x-full');
    backdrop.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }
}

// Confirm delete forms
document.querySelectorAll('[data-confirm]').forEach(function (form) {
  form.addEventListener('submit', function (e) {
    if (!confirm(form.dataset.confirm || 'Are you sure?')) e.preventDefault();
  });
});

// Auto-slug from name input
document.querySelectorAll('[data-slug-source]').forEach(function (src) {
  var target = document.querySelector(src.dataset.slugSource);
  if (!target) return;
  src.addEventListener('input', function () {
    if (target.dataset.touched === 'true') return;
    target.value = src.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
  });
  if (target) target.addEventListener('input', function () { target.dataset.touched = 'true'; });
});
</script>

</body>
</html>
