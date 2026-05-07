<?php
/** @var array $seo */
helper('site');
$seo         = $seo ?? [];
$siteName    = site_setting('site_name', config('App')->siteName ?? 'SPM Watch');
$siteTagline = site_setting('tagline',   '');
$siteEmail   = site_setting('email');
$sitePhone   = site_setting('phone');
$siteAddress = site_setting('address');
$siteWA      = preg_replace('/\D/', '', (string) site_setting('whatsapp', '919999999999'));
$siteFB      = site_setting('facebook', '');
$siteIG      = site_setting('instagram', '');
$siteTW      = site_setting('twitter', '');
$siteTG      = site_setting('telegram', '');
$title       = $seo['title']       ?? ($siteName . ($siteTagline ? ' · ' . $siteTagline : ''));
$description = $seo['description'] ?? site_setting('seo_description', 'Premium watches — luxury, sport, smart and classic timepieces.');
$canonical   = $seo['canonical']   ?? current_url();
$active      = $active ?? '';

// Cart count from session
$cartCount = 0;
$cart = session()->get('cart') ?? [];
foreach ($cart as $item) { $cartCount += (int) ($item['qty'] ?? 0); }

// Logged-in shopper (set by Auth controller)
$shopperUser = session()->get('shopper');

$navItems = [
    ['key' => 'home',     'label' => 'Home',     'url' => base_url('/')],
    ['key' => 'about',    'label' => 'About',    'url' => base_url('about')],
    ['key' => 'services', 'label' => 'Service',  'url' => base_url('services')],
    ['key' => 'store',    'label' => 'Store',    'url' => base_url('store')],
    ['key' => 'contact',  'label' => 'Contact',  'url' => base_url('contact')],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($title) ?></title>
<meta name="description" content="<?= esc($description) ?>">
<?php if (!empty($seo['keywords'])): ?>
<meta name="keywords"    content="<?= esc($seo['keywords']) ?>">
<?php endif; ?>
<meta name="robots"      content="index, follow">
<link rel="canonical" href="<?= esc($canonical) ?>">

<!-- Open Graph / Twitter -->
<meta property="og:type"        content="<?= esc($seo['og_type'] ?? 'website') ?>">
<meta property="og:title"       content="<?= esc($title) ?>">
<meta property="og:description" content="<?= esc($description) ?>">
<meta property="og:url"         content="<?= esc($canonical) ?>">
<?php if (!empty($seo['image'])): ?>
<meta property="og:image"       content="<?= esc($seo['image']) ?>">
<meta name="twitter:card"       content="summary_large_image">
<meta name="twitter:image"      content="<?= esc($seo['image']) ?>">
<?php endif; ?>
<meta name="twitter:title"       content="<?= esc($title) ?>">
<meta name="twitter:description" content="<?= esc($description) ?>">
<?php if (!empty($seo['schema'])): ?>
<script type="application/ld+json"><?= $seo['schema'] ?></script>
<?php endif; ?>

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
<link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/app.css') ?>">
<style>
  html, body { max-width: 100%; overflow-x: clip; }
  @supports not (overflow-x: clip) { html, body { overflow-x: hidden; } }
</style>
</head>
<body class="bg-black overflow-x-hidden">

<header class="fixed top-0 inset-x-0 z-50 bg-gradient-to-b from-black/95 via-black/75 to-transparent backdrop-blur-md">
  <div class="relative mx-auto max-w-7xl px-3 sm:px-5 md:px-8 py-3 md:py-4 flex items-center justify-between gap-2 sm:gap-3">

    <?= view('partials/logo', ['size' => 'md']) ?>

    <nav class="hidden lg:block">
      <ul class="relative flex items-center gap-1 p-1.5 rounded-full bg-gradient-to-r from-white/[0.06] via-white/[0.03] to-white/[0.06] ring-1 ring-white/10 backdrop-blur-xl shadow-lg shadow-black/50">
        <?php foreach ($navItems as $item): $isActive = $active === $item['key']; ?>
          <li>
            <a href="<?= esc($item['url']) ?>"
               class="relative inline-flex items-center px-4 py-2 rounded-full text-[11.5px] font-semibold uppercase tracking-[0.18em] transition-all duration-300
                      <?= $isActive
                          ? 'bg-gradient-to-r from-red-600 to-red-500 text-white shadow-md shadow-red-600/40 ring-1 ring-red-400/30'
                          : 'text-white/75 hover:text-white hover:bg-white/10' ?>">
              <?php if ($isActive): ?>
                <span class="mr-1.5 inline-block w-1.5 h-1.5 rounded-full bg-amber-300 shadow-[0_0_8px_rgba(251,191,36,0.8)]"></span>
              <?php endif; ?>
              <?= esc($item['label']) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="flex items-center gap-1.5 sm:gap-2">

      <!-- CART icon -->
      <a href="<?= base_url('cart') ?>"
         class="relative inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15 text-white hover:bg-amber-500/20 hover:ring-amber-400/40 transition <?= $active === 'cart' ? 'bg-amber-500/20 ring-amber-400/40' : '' ?>"
         aria-label="Cart">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
          <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>
        <?php if ($cartCount > 0): ?>
          <span class="absolute -top-1 -right-1 inline-flex min-w-[18px] h-[18px] px-1 items-center justify-center rounded-full bg-red-600 text-white text-[10px] font-bold ring-2 ring-black"><?= $cartCount ?></span>
        <?php endif; ?>
      </a>

      <!-- LOGIN / ACCOUNT icon (matches cart style — same round 40x40 button) -->
      <?php if ($shopperUser): ?>
        <a href="<?= base_url('account') ?>"
           class="relative inline-flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-amber-400 to-red-500 text-white font-bold text-sm ring-1 ring-amber-300/40 hover:ring-amber-300/80 transition <?= $active === 'account' ? 'ring-amber-300/80 shadow-lg shadow-amber-500/30' : '' ?>"
           aria-label="My Account · <?= esc($shopperUser['name']) ?>" title="My Account">
          <?= esc(strtoupper(substr($shopperUser['name'] ?? 'U', 0, 1))) ?>
        </a>
      <?php else: ?>
        <a href="<?= base_url('login') ?>"
           class="relative inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15 text-white hover:bg-amber-500/20 hover:ring-amber-400/40 transition <?= $active === 'login' ? 'bg-amber-500/20 ring-amber-400/40' : '' ?>"
           aria-label="Login" title="Login">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
          </svg>
        </a>
      <?php endif; ?>

      <!-- Mobile hamburger -->
      <button id="navToggle" type="button" aria-label="Toggle menu" aria-expanded="false"
              class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 border border-white/20 text-white relative z-10"
              onclick="toggleMobileMenu()">
        <svg id="navIconOpen" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        <svg id="navIconClose" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hidden"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
  </div>

  <div id="mobileMenu" class="lg:hidden"
       style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; width:100%; height:100vh; height:100dvh; z-index:80;">

    <aside id="mobileMenuPanel"
           style="position:absolute; top:0; left:0; right:0; bottom:0; width:100%; height:100%; background:#000; opacity:0; transform:translateX(100%); transition: opacity .3s ease-out, transform .4s ease-out; overflow-y:auto; -webkit-overflow-scrolling:touch;"
           class="bg-gradient-to-br from-black via-neutral-950 to-black">

      <!-- Ambient brand orbs (purely decorative, behind content) -->
      <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-red-600/15 blur-3xl"></div>
        <div class="absolute bottom-0 -left-10 w-72 h-72 rounded-full bg-amber-500/8 blur-3xl"></div>
      </div>

      <!-- Subtle dot pattern overlay -->
      <div class="absolute inset-0 opacity-[0.06] pointer-events-none"
           style="background-image: radial-gradient(circle, white 0.5px, transparent 1px); background-size: 16px 16px;"></div>

      <div class="relative z-10 flex flex-col min-h-full">

        <!-- Top bar: Brand + Cart + Account + Close -->
        <div class="flex items-center justify-between px-5 pt-5 pb-2 gap-3">
          <?= view('partials/logo', ['size' => 'sm']) ?>
          <div class="flex items-center gap-2 flex-shrink-0">
            <a href="<?= base_url('cart') ?>"
               class="relative inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/20 text-white"
               aria-label="Cart">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
              <?php if ($cartCount > 0): ?><span class="absolute -top-1 -right-1 inline-flex min-w-[16px] h-[16px] px-1 items-center justify-center rounded-full bg-red-600 text-white text-[9px] font-bold"><?= $cartCount ?></span><?php endif; ?>
            </a>
            <button type="button" onclick="toggleMobileMenu()" aria-label="Close menu"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/20 backdrop-blur-md text-white hover:bg-white/15 active:scale-95 transition">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
          </div>
        </div>

        <!-- Editorial heading -->
        <div class="px-6 pt-6 pb-6">
          <div class="flex items-center gap-2.5 mb-3">
            <span class="inline-block h-px w-7 bg-gradient-to-r from-red-500 to-amber-400"></span>
            <span class="text-[9px] tracking-[0.4em] text-white/55 font-light uppercase">Navigation</span>
          </div>
          <h2 class="font-display font-bold text-4xl leading-[0.95] tracking-tight text-white">
            Where to
            <span class="block bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">next?</span>
          </h2>
        </div>

        <!-- Numbered editorial nav -->
        <nav class="px-6">
          <ul class="space-y-0.5">
            <?php foreach ($navItems as $i => $item): $isActive = $active === $item['key']; ?>
              <li>
                <a href="<?= esc($item['url']) ?>"
                   class="group flex items-center gap-4 px-3 py-3 rounded-xl border border-transparent transition-all active:scale-[0.98] <?= $isActive ? 'bg-gradient-to-r from-red-600/25 to-transparent border-red-500/25' : 'hover:border-white/10 hover:bg-white/[0.04]' ?>">
                  <span class="font-mono text-[10px] tracking-wider font-bold w-6 transition <?= $isActive ? 'text-red-400' : 'text-white/35 group-hover:text-red-400' ?>">
                    0<?= $i + 1 ?>
                  </span>
                  <span class="font-display text-2xl font-bold tracking-tight transition <?= $isActive ? 'text-white' : 'text-white/85 group-hover:text-white' ?>">
                    <?= esc($item['label']) ?>
                  </span>
                  <span class="ml-auto inline-flex w-7 h-7 items-center justify-center rounded-full ring-1 transition-all <?= $isActive ? 'bg-red-500/20 ring-red-400/30' : 'bg-white/0 ring-transparent group-hover:bg-red-500/15 group-hover:ring-red-500/25' ?>">
                    <svg class="w-3 h-3 transition-all <?= $isActive ? 'text-red-300' : 'text-white/40 -translate-x-1 group-hover:text-red-300 group-hover:translate-x-0' ?>" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                  </span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </nav>

        <!-- Featured Luxury card -->
        <div class="px-6 pt-5">
          <a href="<?= base_url('store?category=luxury') ?>"
             class="group relative block rounded-2xl bg-gradient-to-br from-red-600 via-red-700 to-red-900 ring-1 ring-amber-400/20 shadow-xl shadow-red-600/30 overflow-hidden p-4 active:scale-[0.98] transition-transform">
            <div class="absolute -bottom-10 -right-10 w-40 h-40 rounded-full bg-amber-400/30 blur-3xl pointer-events-none"></div>
            <div class="absolute inset-0 opacity-[0.08] pointer-events-none"
                 style="background-image: radial-gradient(circle at 80% 20%, white 1px, transparent 1px); background-size: 24px 24px;"></div>
            <div class="relative flex items-center gap-3.5">
              <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur ring-1 ring-white/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-amber-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="9"/>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                </svg>
              </div>
              <div class="flex-1 min-w-0">
                <div class="text-[9px] tracking-[0.3em] font-bold text-amber-300 uppercase mb-0.5">Elite Collection</div>
                <div class="font-display text-base font-bold text-white">Luxury Watches</div>
              </div>
              <svg class="w-4 h-4 text-white/60 group-hover:text-white group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/>
              </svg>
            </div>
          </a>
        </div>

        <!-- Bottom: Account + Socials -->
        <div class="px-6 pt-5 pb-6 mt-auto">
          <?php if ($shopperUser): ?>
            <a href="<?= base_url('account') ?>"
               class="flex items-center justify-center gap-2 w-full px-5 py-3.5 rounded-full bg-gradient-to-r from-amber-500 to-red-500 text-white text-xs font-semibold tracking-[0.2em] uppercase shadow-lg shadow-red-600/40 active:scale-[0.98] transition">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              My Account
            </a>
          <?php else: ?>
            <a href="<?= base_url('login') ?>"
               class="flex items-center justify-center gap-2 w-full px-5 py-3.5 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-semibold tracking-[0.2em] uppercase shadow-lg shadow-red-600/40 active:scale-[0.98] transition">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              Login / Register
            </a>
          <?php endif; ?>

          <div class="flex items-center justify-center gap-3 mt-5">
            <a href="https://wa.me/<?= esc($siteWA) ?>" aria-label="WhatsApp" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 hover:bg-emerald-600 hover:ring-emerald-400/40 text-white/70 hover:text-white transition">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/></svg>
            </a>
            <a href="<?= esc($siteIG ?: '#') ?>" aria-label="Instagram" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 hover:bg-rose-600 hover:ring-rose-400/40 text-white/70 hover:text-white transition">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
              </svg>
            </a>
            <a href="<?= esc($siteFB ?: '#') ?>" aria-label="Facebook" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 hover:bg-sky-600 hover:ring-sky-400/40 text-white/70 hover:text-white transition">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
            </a>
            <a href="<?= esc($siteTW ?: '#') ?>" aria-label="Twitter" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 hover:bg-white hover:ring-white/40 text-white/70 hover:text-black transition">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
          </div>
        </div>
      </div>
    </aside>
  </div>
</header>

<main class="relative">
<?= $this->renderSection('content') ?>
</main>

<?php
  $footerCollections = [
    ['label' => 'Luxury Watches',   'url' => base_url('store?category=luxury')],
    ['label' => 'Sport Watches',    'url' => base_url('store?category=sport')],
    ['label' => 'Smart Watches',    'url' => base_url('store?category=smart')],
    ['label' => 'Classic Watches',  'url' => base_url('store?category=classic')],
    ['label' => 'Limited Edition',  'url' => base_url('store?category=limited')],
    ['label' => "Women's Watches",  'url' => base_url('store?category=womens')],
  ];
  $footerBrands = [
    ['label' => 'Rolex',     'url' => base_url('store?brand=rolex')],
    ['label' => 'Omega',     'url' => base_url('store?brand=omega')],
    ['label' => 'Tag Heuer', 'url' => base_url('store?brand=tag-heuer')],
    ['label' => 'Casio',     'url' => base_url('store?brand=casio')],
    ['label' => 'Seiko',     'url' => base_url('store?brand=seiko')],
    ['label' => 'Apple',     'url' => base_url('store?brand=apple')],
  ];
  $footerPages = [
    ['label' => 'About Us',  'url' => base_url('about')],
    ['label' => 'Service',   'url' => base_url('services')],
    ['label' => 'Store',     'url' => base_url('store')],
    ['label' => 'My Cart',   'url' => base_url('cart')],
    ['label' => 'Contact',   'url' => base_url('contact')],
  ];
?>
<footer class="relative mt-16 md:mt-20 bg-gradient-to-b from-black via-neutral-950 to-black text-white overflow-hidden">

  <!-- Brand orbs -->
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-32 left-1/4 w-[480px] h-[480px] rounded-full bg-red-600/10 blur-3xl"></div>
    <div class="absolute bottom-0 -right-20 w-80 h-80 rounded-full bg-amber-500/8 blur-3xl"></div>
    <div class="absolute bottom-0 -left-20 w-72 h-72 rounded-full bg-rose-500/8 blur-3xl"></div>
  </div>

  <!-- Faint grid -->
  <div class="pointer-events-none absolute inset-0 opacity-[0.03]" aria-hidden="true"
       style="background-image: linear-gradient(white 1px, transparent 1px), linear-gradient(90deg, white 1px, transparent 1px); background-size: 60px 60px;"></div>

  <!-- ============ MAIN COLUMNS ============ -->
  <div class="relative mx-auto max-w-7xl px-5 md:px-8 py-10 md:py-12">
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-12 gap-x-6 gap-y-10">

      <!-- Brand · spans 2 cols mobile, full row tablet, 4/12 desktop -->
      <div class="col-span-2 lg:col-span-4">
        <?= view('partials/logo', ['size' => 'lg']) ?>
        <p class="mt-4 max-w-sm text-sm text-white/60 leading-relaxed">
          Premium watch boutique — luxury, sport, smart and classic timepieces from the world's finest brands. Authentic, warranted, delivered with care.
        </p>

        <!-- Social row -->
        <div class="mt-5 flex items-center gap-2">
          <a href="https://wa.me/<?= esc($siteWA) ?>" aria-label="WhatsApp"
             class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 hover:bg-emerald-600 hover:ring-emerald-400/40 text-white/70 hover:text-white transition">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/></svg>
          </a>
          <a href="<?= esc($siteIG ?: '#') ?>" aria-label="Instagram" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 hover:bg-rose-600 hover:ring-rose-400/40 text-white/70 hover:text-white transition">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
          <a href="<?= esc($siteFB ?: '#') ?>" aria-label="Facebook" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 hover:bg-sky-600 hover:ring-sky-400/40 text-white/70 hover:text-white transition">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
          </a>
          <a href="<?= !empty($sitePhone) ? 'tel:' . esc($sitePhone) : '#' ?>" aria-label="Phone" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 hover:bg-red-600 hover:ring-red-400/40 text-white/70 hover:text-white transition">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
          </a>
        </div>
      </div>

      <!-- Collections -->
      <div class="lg:col-span-2">
        <h4 class="text-[10px] md:text-xs font-bold uppercase tracking-[0.3em] text-amber-300 mb-4 md:mb-5">Collections</h4>
        <ul class="space-y-2.5 text-sm">
          <?php foreach ($footerCollections as $c): ?>
            <li>
              <a href="<?= esc($c['url']) ?>"
                 class="group inline-flex items-center gap-2 text-white/70 hover:text-white transition">
                <span class="w-1 h-1 rounded-full bg-white/30 group-hover:bg-red-400 transition"></span>
                <?= esc($c['label']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Brands -->
      <div class="lg:col-span-2">
        <h4 class="text-[10px] md:text-xs font-bold uppercase tracking-[0.3em] text-amber-300 mb-4 md:mb-5">Brands</h4>
        <ul class="space-y-2.5 text-sm">
          <?php foreach ($footerBrands as $b): ?>
            <li>
              <a href="<?= esc($b['url']) ?>" class="group inline-flex items-center gap-2 text-white/70 hover:text-white transition">
                <span class="w-1 h-1 rounded-full bg-white/30 group-hover:bg-amber-400 transition"></span>
                <?= esc($b['label']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Site / Pages -->
      <div class="lg:col-span-2">
        <h4 class="text-[10px] md:text-xs font-bold uppercase tracking-[0.3em] text-amber-300 mb-4 md:mb-5">Quick Links</h4>
        <ul class="space-y-2.5 text-sm">
          <?php foreach ($footerPages as $p): ?>
            <li>
              <a href="<?= esc($p['url']) ?>" class="group inline-flex items-center gap-2 text-white/70 hover:text-white transition">
                <span class="w-1 h-1 rounded-full bg-white/30 group-hover:bg-rose-400 transition"></span>
                <?= esc($p['label']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Get in Touch -->
      <div class="lg:col-span-2">
        <h4 class="text-[10px] md:text-xs font-bold uppercase tracking-[0.3em] text-amber-300 mb-4 md:mb-5">Get in Touch</h4>
        <ul class="space-y-3 text-sm">
          <?php if (!empty($sitePhone)): ?>
            <li>
              <a href="tel:<?= esc($sitePhone) ?>" class="group flex items-start gap-3 text-white/70 hover:text-white transition">
                <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-red-500/15 ring-1 ring-red-400/25 text-red-300 flex-shrink-0 group-hover:bg-red-500 group-hover:text-white transition">
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
                </span>
                <span><?= esc($sitePhone) ?></span>
              </a>
            </li>
          <?php endif; ?>
          <li>
            <a href="https://wa.me/<?= esc($siteWA) ?>" target="_blank" rel="noopener" class="group flex items-start gap-3 text-white/70 hover:text-white transition">
              <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-emerald-500/15 ring-1 ring-emerald-400/25 text-emerald-300 flex-shrink-0 group-hover:bg-emerald-500 group-hover:text-white transition">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/></svg>
              </span>
              <span>WhatsApp anytime</span>
            </a>
          </li>
          <?php if (!empty($siteEmail)): ?>
            <li>
              <a href="mailto:<?= esc($siteEmail) ?>" class="group flex items-start gap-3 text-white/70 hover:text-white transition">
                <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-amber-500/15 ring-1 ring-amber-400/25 text-amber-300 flex-shrink-0 group-hover:bg-amber-500 group-hover:text-white transition">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </span>
                <span class="break-all"><?= esc($siteEmail) ?></span>
              </a>
            </li>
          <?php endif; ?>
          <?php if (!empty($siteAddress)): ?>
            <li class="flex items-start gap-3 text-white/55 text-[13px]">
              <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-rose-500/15 ring-1 ring-rose-400/25 text-rose-300 flex-shrink-0">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
              </span>
              <span><?= esc($siteAddress) ?></span>
            </li>
          <?php endif; ?>
        </ul>
      </div>

    </div>
  </div>

  <!-- ============ BOTTOM BAR ============ -->
  <div class="relative border-t border-white/10">
    <div class="mx-auto max-w-7xl px-5 md:px-8 py-5 md:py-6 flex flex-col md:flex-row items-center justify-between gap-3 md:gap-4">
      <div class="text-[10px] md:text-xs text-white/45 tracking-wider text-center md:text-left">
        &copy; <?= date('Y') ?> <span class="text-white/70 font-medium"><?= esc($siteName) ?></span>. All rights reserved.
      </div>
      <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-[10px] md:text-xs text-white/50">
        <a href="<?= base_url('privacy') ?>" class="hover:text-white transition tracking-[0.15em] uppercase font-semibold">Privacy</a>
        <span class="text-white/20">·</span>
        <a href="<?= base_url('terms') ?>" class="hover:text-white transition tracking-[0.15em] uppercase font-semibold">Terms</a>
        <span class="text-white/20">·</span>
        <a href="<?= base_url('return-policy') ?>" class="hover:text-white transition tracking-[0.15em] uppercase font-semibold">Returns &amp; Warranty</a>
      </div>
    </div>
  </div>
</footer>

<!-- ========== Floating Back-to-Top button (every page) ========== -->
<button id="backToTop" type="button"
        class="fixed bottom-5 right-5 md:bottom-7 md:right-7 z-50 w-12 h-12 md:w-14 md:h-14 rounded-full bg-gradient-to-br from-red-500 via-red-600 to-red-700 text-white shadow-xl shadow-red-600/50 ring-2 ring-white/15 flex items-center justify-center opacity-0 translate-y-4 pointer-events-none transition-all duration-300 hover:shadow-red-600/70 hover:-translate-y-1 hover:scale-105 active:scale-95 group"
        aria-label="Back to top">
  <span class="absolute inset-0 rounded-full bg-red-500/40 animate-ping opacity-0 group-hover:opacity-100"></span>
  <svg class="relative w-5 h-5 md:w-6 md:h-6 transition-transform group-hover:-translate-y-0.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
    <line x1="12" y1="19" x2="12" y2="5"/>
    <polyline points="5 12 12 5 19 12"/>
  </svg>
</button>

<script>
(function () {
  function setHeaderHeightVar() {
    var h = document.querySelector('header');
    if (h) document.documentElement.style.setProperty('--header-h', h.offsetHeight + 'px');
  }
  setHeaderHeightVar();
  window.addEventListener('resize', setHeaderHeightVar);

  // Global smooth-scroll for any [data-smooth-scroll] anchor
  document.querySelectorAll('[data-smooth-scroll]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var href = a.getAttribute('href') || '';
      if (href.charAt(0) !== '#') return;
      var target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // Back-to-top: show after scrolling past 300px, click → smooth scroll to top
  var btn = document.getElementById('backToTop');
  if (btn) {
    var shown = false;
    function update() {
      var should = window.scrollY > 300;
      if (should === shown) return;
      shown = should;
      btn.classList.toggle('opacity-0', !should);
      btn.classList.toggle('translate-y-4', !should);
      btn.classList.toggle('pointer-events-none', !should);
    }
    window.addEventListener('scroll', update, { passive: true });
    update();
    btn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
})();

function toggleMobileMenu() {
  var menu   = document.getElementById('mobileMenu');
  var panel  = document.getElementById('mobileMenuPanel');
  var btn    = document.getElementById('navToggle');
  var iOpen  = document.getElementById('navIconOpen');
  var iClose = document.getElementById('navIconClose');
  if (!menu || !panel) return;

  var isOpen = menu.style.display === 'block';

  if (!isOpen) {
    // OPEN
    menu.style.display = 'block';
    document.body.style.overflow = 'hidden';
    if (btn)    btn.setAttribute('aria-expanded', 'true');
    if (iOpen)  iOpen.classList.add('hidden');
    if (iClose) iClose.classList.remove('hidden');
    // Force reflow so the transition can play from the initial state
    void panel.offsetWidth;
    panel.style.opacity = '1';
    panel.style.transform = 'translateX(0)';
  } else {
    // CLOSE
    panel.style.opacity = '0';
    panel.style.transform = 'translateX(100%)';
    document.body.style.overflow = '';
    if (btn)    btn.setAttribute('aria-expanded', 'false');
    if (iOpen)  iOpen.classList.remove('hidden');
    if (iClose) iClose.classList.add('hidden');
    setTimeout(function () { menu.style.display = 'none'; }, 400);
  }
}

// Auto-close on resize to desktop
window.addEventListener('resize', function () {
  if (window.innerWidth >= 1024) {
    var menu = document.getElementById('mobileMenu');
    if (menu && menu.style.display === 'block') toggleMobileMenu();
  }
});

// Close on Escape key
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    var menu = document.getElementById('mobileMenu');
    if (menu && menu.style.display === 'block') toggleMobileMenu();
  }
});
</script>

<!-- ============ FLASH MESSAGE POPUP (success / error) ============ -->
<?php
  $flashSuccess = session()->getFlashdata('success');
  $flashError   = session()->getFlashdata('error');
  $flashMsg     = $flashSuccess ?: $flashError;
  $flashKind    = $flashSuccess ? 'success' : 'error';
?>
<?php if ($flashMsg): ?>
<div id="bwFlashPopup"
     class="fixed inset-0 z-[120] flex items-center justify-center px-4"
     role="alertdialog" aria-modal="true">
  <div class="absolute inset-0 bg-black/75 backdrop-blur-sm" data-popup-close></div>
  <div class="relative w-full max-w-md rounded-2xl bg-gradient-to-br from-neutral-950 <?= $flashKind === 'success' ? 'via-emerald-950/40' : 'via-red-950/40' ?> to-black ring-1 <?= $flashKind === 'success' ? 'ring-emerald-400/30 shadow-emerald-600/30' : 'ring-red-400/30 shadow-red-600/30' ?> shadow-2xl p-6 md:p-7">
    <div class="absolute -top-12 -right-12 w-40 h-40 rounded-full <?= $flashKind === 'success' ? 'bg-emerald-500/30' : 'bg-red-500/30' ?> blur-3xl pointer-events-none"></div>
    <div class="relative flex items-start gap-4">
      <span class="inline-flex w-11 h-11 items-center justify-center rounded-full <?= $flashKind === 'success' ? 'bg-emerald-500/20 ring-emerald-400/40 text-emerald-300' : 'bg-red-500/20 ring-red-400/40 text-red-300' ?> ring-1 flex-shrink-0">
        <?php if ($flashKind === 'success'): ?>
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <?php else: ?>
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4M12 17h.01M10.29 3.86L1.82 18a2 2 0 002 1.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        <?php endif; ?>
      </span>
      <div class="flex-1 min-w-0">
        <div class="text-[10px] tracking-[0.35em] font-bold <?= $flashKind === 'success' ? 'text-emerald-300' : 'text-red-300' ?> uppercase mb-1"><?= $flashKind === 'success' ? 'Success' : 'Notice' ?></div>
        <p class="text-sm md:text-base text-white/85 leading-relaxed"><?= esc($flashMsg) ?></p>
      </div>
    </div>
    <div class="relative mt-6 flex items-center justify-end">
      <button type="button" data-popup-close
              class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full <?= $flashKind === 'success' ? 'bg-gradient-to-r from-emerald-600 to-emerald-500' : 'bg-gradient-to-r from-red-600 to-red-500' ?> text-white text-[11px] font-bold tracking-[0.18em] uppercase shadow-lg <?= $flashKind === 'success' ? 'shadow-emerald-600/40' : 'shadow-red-600/40' ?> hover:-translate-y-0.5 transition">
        OK, got it
      </button>
    </div>
  </div>
</div>
<script>
(function(){
  var p = document.getElementById('bwFlashPopup');
  if (!p) return;
  function close(){ p.remove(); }
  p.querySelectorAll('[data-popup-close]').forEach(function(el){ el.addEventListener('click', close); });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape') close(); });
})();
</script>
<?php endif; ?>

</body>
</html>
