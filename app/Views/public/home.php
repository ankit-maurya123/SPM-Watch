<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- ================== HERO ================== -->
<?php
  // Use real product images so the hero never breaks
  $heroMain = $heroProducts[0] ?? null;
  $heroAlt1 = $heroProducts[1] ?? null;
  $heroAlt2 = $heroProducts[2] ?? null;
?>
<section class="relative overflow-hidden">

  <!-- Ambient background -->
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute -top-40 -left-20 w-[700px] h-[700px] rounded-full bg-red-600/25 blur-3xl"></div>
    <div class="absolute -bottom-40 -right-20 w-[600px] h-[600px] rounded-full bg-amber-500/20 blur-3xl"></div>
    <div class="absolute top-1/3 right-1/4 w-96 h-96 rounded-full bg-rose-500/15 blur-3xl"></div>
  </div>
  <!-- Grid texture -->
  <div class="pointer-events-none absolute inset-0 opacity-[0.04]" aria-hidden="true"
       style="background-image: linear-gradient(white 1px, transparent 1px), linear-gradient(90deg, white 1px, transparent 1px); background-size: 80px 80px;"></div>
  <!-- Big watermark "TIME" -->
  <div class="pointer-events-none absolute inset-x-0 top-24 md:top-28 flex justify-center select-none" aria-hidden="true">
    <span class="font-display font-bold leading-none text-[110px] sm:text-[180px] md:text-[260px] lg:text-[340px] xl:text-[420px]"
          style="-webkit-text-stroke: 2px rgba(255,255,255,0.04); color: transparent;">
      TIME
    </span>
  </div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8 pt-28 md:pt-32 lg:pt-40 pb-16 md:pb-24 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">

    <!-- =========== LEFT · COPY =========== -->
    <div class="lg:col-span-6 text-center lg:text-left relative z-10">

      <div class="inline-flex items-center gap-2.5 mb-4">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
        <span class="text-[10px] md:text-xs tracking-[0.4em] text-amber-300 uppercase font-bold">SPM Watch · Est. Bangalore</span>
        <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-red-400"></span>
      </div>

      <h1 class="font-display font-bold text-[2.75rem] sm:text-6xl md:text-7xl lg:text-[5rem] xl:text-[6rem] leading-[0.95] tracking-tight text-white break-words">
        Timeless
        <span class="block bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">craftsmanship.</span>
      </h1>

      <p class="mt-6 max-w-xl mx-auto lg:mx-0 text-base md:text-lg text-white/70 leading-relaxed">
        Curated luxury, sport, smart and classic watches from the world's finest names. Authentic, warranted, delivered with care across India.
      </p>

      <div class="mt-8 flex flex-wrap items-center justify-center lg:justify-start gap-3">
        <a href="<?= base_url('store') ?>"
           class="group inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-gradient-to-r from-red-600 via-red-500 to-amber-500 text-white text-xs md:text-sm font-bold tracking-[0.22em] uppercase shadow-2xl shadow-red-600/40 hover:-translate-y-0.5 hover:shadow-red-500/60 transition">
          Shop the Collection
          <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a href="<?= base_url('about') ?>"
           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/10 ring-1 ring-white/15 text-white text-xs md:text-sm font-semibold tracking-[0.18em] uppercase hover:bg-white/15 hover:ring-white/30 transition backdrop-blur-md">
          Our Story
        </a>
      </div>

      <!-- Live stat strip -->
      <div class="mt-10 inline-flex items-stretch divide-x divide-white/10 rounded-2xl bg-white/[0.04] ring-1 ring-white/10 backdrop-blur-md overflow-hidden">
        <div class="px-4 md:px-5 py-3">
          <div class="font-display text-2xl md:text-3xl font-bold bg-gradient-to-br from-amber-300 to-red-400 bg-clip-text text-transparent">22+</div>
          <div class="text-[9px] md:text-[10px] tracking-[0.25em] uppercase font-bold text-white/50 mt-0.5">Watches</div>
        </div>
        <div class="px-4 md:px-5 py-3">
          <div class="font-display text-2xl md:text-3xl font-bold bg-gradient-to-br from-amber-300 to-red-400 bg-clip-text text-transparent">6</div>
          <div class="text-[9px] md:text-[10px] tracking-[0.25em] uppercase font-bold text-white/50 mt-0.5">Brands</div>
        </div>
        <div class="px-4 md:px-5 py-3">
          <div class="font-display text-2xl md:text-3xl font-bold bg-gradient-to-br from-amber-300 to-red-400 bg-clip-text text-transparent">12.5K</div>
          <div class="text-[9px] md:text-[10px] tracking-[0.25em] uppercase font-bold text-white/50 mt-0.5">Owners</div>
        </div>
      </div>

      <!-- Trust badges -->
      <div class="mt-6 flex flex-wrap items-center justify-center lg:justify-start gap-x-5 gap-y-2 text-[10px] md:text-[11px] tracking-[0.2em] uppercase font-mono text-white/45">
        <span class="inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>100% Authentic</span>
        <span class="inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>2–5 Yr Warranty</span>
        <span class="inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>Free Insured Ship</span>
      </div>
    </div>

    <!-- =========== RIGHT · GLASS SHOWCASE WITH THUMB SWITCHER =========== -->
    <div class="lg:col-span-6 relative">
      <div class="relative mx-auto w-full max-w-md lg:max-w-lg">

        <!-- Ambient backdrop glow -->
        <div class="absolute -inset-12 bg-gradient-to-br from-red-600/35 via-amber-500/25 to-transparent rounded-full blur-3xl pointer-events-none"></div>

        <!-- Decorative orbital rings (desktop only) -->
        <div class="hidden lg:block absolute inset-0 -m-6 rounded-full ring-1 ring-white/[0.06] pointer-events-none"></div>
        <div class="hidden lg:block absolute inset-0 -m-14 rounded-full ring-1 ring-white/[0.04] pointer-events-none"></div>

        <!-- ============ GLASS SHOWCASE CARD ============ -->
        <div class="relative rounded-[2rem] bg-gradient-to-br from-white/[0.08] via-white/[0.04] to-white/[0.02] backdrop-blur-2xl ring-1 ring-white/15 shadow-2xl shadow-black/60 p-3 md:p-4 overflow-hidden">

          <!-- Inner glow gradient -->
          <div class="pointer-events-none absolute inset-0 rounded-[2rem]" aria-hidden="true">
            <div class="absolute -top-1/2 -right-1/4 w-2/3 h-2/3 rounded-full bg-amber-400/15 blur-3xl"></div>
            <div class="absolute -bottom-1/2 -left-1/4 w-2/3 h-2/3 rounded-full bg-red-500/15 blur-3xl"></div>
          </div>

          <!-- Top status bar -->
          <div class="relative flex items-center justify-between mb-3 md:mb-4 px-1">
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/40 backdrop-blur-md ring-1 ring-amber-400/30">
              <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
              <span class="text-[9px] md:text-[10px] tracking-[0.25em] uppercase font-bold text-amber-200">Featured Pick</span>
            </div>
            <?php if ($heroMain && $heroMain['rating']): ?>
              <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-black/40 backdrop-blur-md ring-1 ring-white/15">
                <span class="text-amber-400 text-xs">★</span>
                <span class="text-[10px] md:text-[11px] font-bold text-white"><?= number_format((float) $heroMain['rating'], 1) ?></span>
                <span class="text-[9px] text-white/45 hidden sm:inline">· <?= number_format((int) $heroMain['review_count']) ?></span>
              </div>
            <?php endif; ?>
          </div>

          <!-- Main product image -->
          <?php if ($heroMain): ?>
            <a id="heroProductLink" href="<?= base_url('product/' . $heroMain['slug']) ?>" class="group relative block aspect-square rounded-3xl overflow-hidden bg-gradient-to-br from-neutral-800 via-neutral-900 to-black ring-1 ring-white/10">
              <img id="heroMainImage" src="<?= esc($heroMain['image']) ?>" alt="<?= esc($heroMain['name']) ?>" loading="eager"
                   class="absolute inset-0 w-full h-full object-cover transition-all duration-500">
              <!-- Bottom gradient for legibility -->
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
              <!-- Quick view glass button (appears on hover) -->
              <div class="absolute bottom-4 right-4 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 backdrop-blur-xl ring-1 ring-white/30 text-white text-[10px] tracking-[0.2em] uppercase font-bold opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                Quick View
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
              </div>
            </a>
          <?php else: ?>
            <div class="relative aspect-square rounded-3xl bg-gradient-to-br from-neutral-900 to-black ring-1 ring-white/10"></div>
          <?php endif; ?>

          <!-- Product info glass panel -->
          <?php if ($heroMain): ?>
            <div class="relative mt-3 md:mt-4 px-3 py-3 md:px-4 md:py-3.5 rounded-2xl bg-black/40 backdrop-blur-xl ring-1 ring-white/10">
              <div class="flex items-center justify-between gap-3">
                <div class="min-w-0 flex-1">
                  <div id="heroProductBrand" class="text-[9px] md:text-[10px] tracking-[0.3em] uppercase font-bold text-amber-300/85 truncate"><?= esc(ucfirst($heroMain['brand_slug'] ?? 'Premium')) ?></div>
                  <div id="heroProductName" class="font-display text-sm md:text-base lg:text-lg font-bold text-white truncate mt-0.5"><?= esc($heroMain['name']) ?></div>
                </div>
                <div class="text-right flex-shrink-0">
                  <div id="heroProductPrice" class="font-display text-base md:text-lg lg:text-xl font-bold bg-gradient-to-br from-amber-300 to-red-400 bg-clip-text text-transparent">₹<?= number_format($heroMain['sale_price'] ?: $heroMain['price']) ?></div>
                  <div class="text-[9px] tracking-[0.25em] uppercase font-bold text-white/40 mt-0.5">From</div>
                </div>
              </div>
            </div>
          <?php endif; ?>

          <!-- ============ THUMB SWITCHER ============ -->
          <?php if (count($heroProducts) > 1): ?>
            <div class="relative mt-3 md:mt-4 grid grid-cols-4 gap-2 md:gap-3">
              <?php foreach ($heroProducts as $i => $hp):
                $isActive = $i === 0;
              ?>
                <button type="button"
                        data-hero-thumb
                        data-image="<?= esc($hp['image'], 'attr') ?>"
                        data-name="<?= esc($hp['name'], 'attr') ?>"
                        data-brand="<?= esc(ucfirst($hp['brand_slug'] ?? ''), 'attr') ?>"
                        data-price="₹<?= number_format($hp['sale_price'] ?: $hp['price']) ?>"
                        data-link="<?= esc(base_url('product/' . $hp['slug']), 'attr') ?>"
                        class="group relative aspect-square rounded-xl overflow-hidden bg-gradient-to-br from-neutral-900 to-black ring-1 transition-all duration-300 <?= $isActive ? 'ring-2 ring-amber-400 shadow-lg shadow-amber-500/30 scale-105' : 'ring-white/10 hover:ring-amber-400/60 hover:scale-105' ?>"
                        aria-label="View <?= esc($hp['name']) ?>">
                  <img src="<?= esc($hp['image']) ?>" alt="" loading="lazy"
                       class="w-full h-full object-cover transition group-hover:scale-110">
                  <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                  <?php if ($isActive): ?>
                    <span class="absolute bottom-1 right-1 inline-block w-1.5 h-1.5 rounded-full bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.8)]" data-hero-active-dot></span>
                  <?php endif; ?>
                </button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <!-- Footer mini-stats inside the glass card -->
          <div class="relative mt-3 md:mt-4 flex items-center justify-between text-[9px] md:text-[10px] tracking-[0.2em] uppercase font-mono text-white/45 px-1">
            <span class="inline-flex items-center gap-1.5"><svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Authentic</span>
            <span class="inline-flex items-center gap-1.5"><svg class="w-3 h-3 text-amber-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Warranty</span>
            <span class="inline-flex items-center gap-1.5 hidden sm:inline-flex"><svg class="w-3 h-3 text-red-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 3h5v5M4 20L21 3M21 16v5h-5"/></svg>Free Ship</span>
          </div>
        </div>

        <!-- Decorative gold dots (desktop only) -->
        <div class="hidden lg:block absolute -top-3 -right-3 w-2 h-2 rounded-full bg-amber-400 shadow-[0_0_12px_rgba(251,191,36,0.9)]"></div>
        <div class="hidden lg:block absolute -bottom-2 left-1/3 w-1.5 h-1.5 rounded-full bg-red-400 shadow-[0_0_8px_rgba(239,68,68,0.9)]"></div>
        <div class="hidden lg:block absolute top-1/2 -left-4 w-1 h-1 rounded-full bg-rose-400 shadow-[0_0_6px_rgba(251,113,133,0.9)]"></div>
      </div>
    </div>
  </div>
</section>

<!-- Thumb-switcher JS for hero -->
<script>
(function() {
  var thumbs = document.querySelectorAll('[data-hero-thumb]');
  var mainImg = document.getElementById('heroMainImage');
  var nameEl = document.getElementById('heroProductName');
  var brandEl = document.getElementById('heroProductBrand');
  var priceEl = document.getElementById('heroProductPrice');
  var linkEl = document.getElementById('heroProductLink');
  if (!thumbs.length || !mainImg) return;

  thumbs.forEach(function(btn) {
    btn.addEventListener('click', function() {
      // Swap content
      mainImg.style.opacity = '0';
      setTimeout(function() {
        mainImg.src = btn.dataset.image;
        if (nameEl)  nameEl.textContent = btn.dataset.name;
        if (brandEl) brandEl.textContent = btn.dataset.brand;
        if (priceEl) priceEl.textContent = btn.dataset.price;
        if (linkEl)  linkEl.setAttribute('href', btn.dataset.link);
        mainImg.style.opacity = '1';
      }, 200);

      // Update active thumb styling
      thumbs.forEach(function(b) {
        b.classList.remove('ring-2', 'ring-amber-400', 'shadow-lg', 'shadow-amber-500/30', 'scale-105');
        b.classList.add('ring-1', 'ring-white/10');
        var dot = b.querySelector('[data-hero-active-dot]');
        if (dot) dot.remove();
      });
      btn.classList.remove('ring-1', 'ring-white/10');
      btn.classList.add('ring-2', 'ring-amber-400', 'shadow-lg', 'shadow-amber-500/30', 'scale-105');
      var newDot = document.createElement('span');
      newDot.className = 'absolute bottom-1 right-1 inline-block w-1.5 h-1.5 rounded-full bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.8)]';
      newDot.setAttribute('data-hero-active-dot', '');
      btn.appendChild(newDot);
    });
  });
})();
</script>

<!-- ================== FEATURED PRODUCTS ================== -->
<?php if (!empty($featured)): ?>
<section class="relative py-14 md:py-20">
  <div class="mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-end justify-between gap-4 mb-8 md:mb-12">
      <div>
        <div class="inline-flex items-center gap-2.5 mb-3">
          <span class="inline-block h-px w-7 bg-gradient-to-r from-red-500 to-amber-400"></span>
          <span class="text-[10px] md:text-xs tracking-[0.4em] text-amber-300 uppercase font-bold">Featured</span>
        </div>
        <h2 class="font-display font-bold text-3xl md:text-5xl text-white tracking-tight">
          Our most-loved
          <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">timepieces</span>
        </h2>
      </div>
      <a href="<?= base_url('store') ?>" class="hidden md:inline-flex items-center gap-2 text-xs font-semibold tracking-[0.2em] uppercase text-white/60 hover:text-amber-300 transition">
        View all
        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5 lg:gap-6">
      <?php foreach ($featured as $p):
        $price = $p['sale_price'] ?: $p['price'];
        $hasOff = $p['sale_price'] && $p['sale_price'] < $p['price'];
      ?>
      <a href="<?= base_url('product/' . $p['slug']) ?>"
         class="group relative flex flex-col rounded-2xl bg-gradient-to-br from-white/[0.07] via-white/[0.03] to-white/[0.01] backdrop-blur-md ring-1 ring-white/10 overflow-hidden hover:ring-amber-400/40 hover:-translate-y-1 hover:shadow-2xl hover:shadow-red-900/30 transition-all duration-300">
        <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-neutral-900 to-black">
          <img src="<?= esc($p['image']) ?>" alt="<?= esc($p['name']) ?>" loading="lazy"
               class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
          <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-50 group-hover:opacity-30 transition-opacity"></div>
          <?php if ($hasOff): ?>
            <span class="absolute top-2 left-2 md:top-3 md:left-3 inline-flex items-center px-2 py-0.5 md:px-2.5 md:py-1 rounded-full bg-red-600 text-white text-[9px] md:text-[10px] font-bold tracking-wider uppercase shadow-lg shadow-red-600/40">
              -<?= round((1 - $p['sale_price'] / $p['price']) * 100) ?>%
            </span>
          <?php elseif ($p['is_new']): ?>
            <span class="absolute top-2 left-2 md:top-3 md:left-3 inline-flex items-center px-2 py-0.5 md:px-2.5 md:py-1 rounded-full bg-amber-400 text-black text-[9px] md:text-[10px] font-bold tracking-wider uppercase shadow-lg shadow-amber-500/40">New</span>
          <?php endif; ?>
          <div class="absolute bottom-2 right-2 md:bottom-3 md:right-3 inline-flex h-8 w-8 md:h-9 md:w-9 items-center justify-center rounded-full bg-white/15 backdrop-blur-md ring-1 ring-white/30 text-white opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300">
            <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </div>
        </div>
        <div class="flex-1 flex flex-col p-3 md:p-4">
          <div class="text-[9px] md:text-[10px] tracking-[0.25em] text-amber-300/80 uppercase font-bold mb-1 truncate"><?= esc(ucfirst($p['brand_slug'] ?? '')) ?></div>
          <div class="font-display text-[13px] md:text-base font-bold text-white leading-snug line-clamp-2 group-hover:text-amber-200 transition min-h-[2.4em]"><?= esc($p['name']) ?></div>
          <div class="mt-auto pt-2 md:pt-3 flex items-baseline gap-1.5 md:gap-2 flex-wrap">
            <span class="text-sm md:text-lg font-bold text-white">₹<?= number_format($price) ?></span>
            <?php if ($hasOff): ?>
              <span class="text-[10px] md:text-xs text-white/40 line-through">₹<?= number_format($p['price']) ?></span>
            <?php endif; ?>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>

    <div class="mt-8 md:hidden flex justify-center">
      <a href="<?= base_url('store') ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white/10 ring-1 ring-white/15 text-white text-xs font-semibold tracking-[0.2em] uppercase">
        View all
        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ================== BRAND STRIP ================== -->
<?php if (!empty($brands)):
  $brandTaglines = [
    'rolex'     => 'Swiss · Since 1905',
    'omega'     => 'Worn on the Moon',
    'tag-heuer' => 'Avant-garde Sport',
    'casio'     => 'Tough · Reliable',
    'seiko'     => 'Japanese Heritage',
    'apple'     => 'Smart · Connected',
  ];
?>
<section class="relative py-14 md:py-20 border-y border-white/5 overflow-hidden">
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute -top-32 left-1/3 w-[400px] h-[400px] rounded-full bg-amber-500/8 blur-3xl"></div>
    <div class="absolute -bottom-32 right-1/3 w-[400px] h-[400px] rounded-full bg-red-600/8 blur-3xl"></div>
  </div>
  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="text-center mb-10 md:mb-14">
      <div class="inline-flex items-center gap-2.5 mb-3">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
        <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Authorized Dealer</span>
        <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-red-400"></span>
      </div>
      <h3 class="font-display text-3xl md:text-5xl font-bold text-white tracking-tight">
        Brands we <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">carry.</span>
      </h3>
      <p class="mt-3 text-sm md:text-base text-white/55 max-w-xl mx-auto">Six world-class names — handpicked, authenticated, and serviced in-house.</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 md:gap-5">
      <?php foreach ($brands as $b):
        $tagline = $brandTaglines[$b['slug']] ?? '';
        $initial = strtoupper(substr($b['name'], 0, 1));
      ?>
        <a href="<?= base_url('store?brand=' . $b['slug']) ?>"
           class="group relative flex flex-col items-center justify-center text-center p-5 md:p-6 rounded-2xl bg-gradient-to-br from-white/[0.06] via-white/[0.03] to-white/[0.01] backdrop-blur-md ring-1 ring-white/10 hover:ring-amber-400/40 hover:-translate-y-1 hover:shadow-2xl hover:shadow-amber-500/10 transition-all duration-300 overflow-hidden">

          <!-- Hover glow -->
          <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"
               aria-hidden="true">
            <div class="absolute -top-10 -right-10 w-32 h-32 rounded-full bg-amber-400/15 blur-2xl"></div>
            <div class="absolute -bottom-10 -left-10 w-32 h-32 rounded-full bg-red-500/15 blur-2xl"></div>
          </div>

          <!-- Monogram circle -->
          <div class="relative">
            <div class="absolute inset-0 rounded-full bg-gradient-to-br from-red-600/30 to-amber-500/30 blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            <div class="relative w-12 h-12 md:w-14 md:h-14 rounded-full bg-gradient-to-br from-neutral-800 via-neutral-900 to-black ring-1 ring-white/15 group-hover:ring-amber-400/60 flex items-center justify-center transition">
              <span class="font-display text-xl md:text-2xl font-bold bg-gradient-to-br from-amber-300 to-red-400 bg-clip-text text-transparent"><?= esc($initial) ?></span>
            </div>
          </div>

          <!-- Brand name -->
          <div class="relative mt-3 md:mt-4 font-display text-base md:text-lg font-bold text-white group-hover:text-amber-200 transition tracking-tight"><?= esc($b['name']) ?></div>

          <!-- Tagline -->
          <?php if ($tagline): ?>
            <div class="relative mt-1 text-[9px] md:text-[10px] tracking-[0.2em] uppercase font-mono font-bold text-white/40 group-hover:text-amber-300/80 transition"><?= esc($tagline) ?></div>
          <?php endif; ?>

          <!-- Hover arrow -->
          <div class="relative mt-3 inline-flex items-center gap-1 text-[10px] tracking-[0.2em] uppercase font-bold text-white/40 group-hover:text-amber-300 transition">
            <span>Shop</span>
            <svg class="w-3 h-3 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ================== NEW ARRIVALS ================== -->
<?php if (!empty($newArrivals)): ?>
<section class="relative py-14 md:py-20">
  <div class="mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-end justify-between gap-4 mb-8 md:mb-12">
      <div>
        <div class="inline-flex items-center gap-2.5 mb-3">
          <span class="inline-block h-px w-7 bg-gradient-to-r from-amber-400 to-red-500"></span>
          <span class="text-[10px] md:text-xs tracking-[0.4em] text-red-400 uppercase font-bold">Just Landed</span>
        </div>
        <h2 class="font-display font-bold text-3xl md:text-5xl text-white tracking-tight">
          New <span class="bg-gradient-to-r from-amber-400 to-red-500 bg-clip-text text-transparent italic font-medium">arrivals</span>
        </h2>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6">
      <?php foreach ($newArrivals as $p):
        $price = $p['sale_price'] ?: $p['price'];
        $hasOff = $p['sale_price'] && $p['sale_price'] < $p['price'];
      ?>
      <a href="<?= base_url('product/' . $p['slug']) ?>"
         class="group relative block rounded-2xl bg-gradient-to-br from-red-950/40 via-neutral-950 to-black ring-1 ring-white/10 overflow-hidden hover:ring-red-500/40 hover:-translate-y-1 transition-all duration-300">
        <div class="relative aspect-[4/5] overflow-hidden">
          <img src="<?= esc($p['image']) ?>" alt="<?= esc($p['name']) ?>" loading="lazy"
               class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
          <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/95 via-black/70 to-transparent">
            <div class="text-[10px] tracking-[0.25em] text-amber-300 uppercase font-bold mb-1"><?= esc(ucfirst($p['brand_slug'] ?? '')) ?></div>
            <div class="font-display text-base font-bold text-white leading-tight line-clamp-2 mb-2"><?= esc($p['name']) ?></div>
            <div class="flex items-baseline gap-2">
              <span class="text-base font-bold text-amber-300">₹<?= number_format($price) ?></span>
              <?php if ($hasOff): ?><span class="text-[11px] text-white/40 line-through">₹<?= number_format($p['price']) ?></span><?php endif; ?>
            </div>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ================== TRUST / WHY US ================== -->
<section class="relative py-14 md:py-20">
  <div class="mx-auto max-w-7xl px-5 md:px-8">
    <div class="text-center mb-10 md:mb-14">
      <div class="inline-flex items-center gap-2.5 mb-3">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
        <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Why SPM Watch</span>
      </div>
      <h2 class="font-display text-3xl md:text-5xl font-bold text-white tracking-tight">
        Built on <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">trust.</span>
      </h2>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6">
      <?php foreach ([
        ['title' => '100% Authentic', 'body' => 'Sourced direct from authorized distributors. Every watch ships with original papers and serial verification.', 'color' => 'emerald'],
        ['title' => '2–5 Year Warranty', 'body' => 'International manufacturer warranty plus our in-house service network across India.', 'color' => 'amber'],
        ['title' => 'Insured Shipping', 'body' => 'Free fully-insured doorstep delivery anywhere in India. Same-day dispatch on orders before 2 PM.', 'color' => 'red'],
        ['title' => '7-Day Easy Returns', 'body' => 'Not the right fit? Return any unworn watch within 7 days for a full refund — no questions asked.', 'color' => 'rose'],
      ] as $item): ?>
      <div class="relative p-6 md:p-7 rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 hover:ring-white/30 transition">
        <div class="absolute -top-3 left-6 inline-flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-red-500 to-amber-500 text-white shadow-lg shadow-red-500/40">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h3 class="mt-2 font-display text-lg font-bold text-white"><?= esc($item['title']) ?></h3>
        <p class="mt-2 text-sm text-white/60 leading-relaxed"><?= esc($item['body']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================== CTA STRIP ================== -->
<section class="relative py-14 md:py-20">
  <div class="mx-auto max-w-5xl px-5 md:px-8">
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-red-700 via-red-800 to-red-950 ring-1 ring-amber-400/20 shadow-2xl shadow-red-700/40 p-8 md:p-12 text-center">
      <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-amber-400/30 blur-3xl"></div>
      <div class="absolute -bottom-20 -left-20 w-72 h-72 rounded-full bg-rose-500/30 blur-3xl"></div>
      <div class="relative">
        <div class="inline-flex items-center gap-2.5 mb-4">
          <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-300"></span>
          <span class="text-[10px] tracking-[0.4em] text-amber-200 uppercase font-bold">Ready to find yours?</span>
        </div>
        <h3 class="font-display text-3xl md:text-5xl font-bold text-white tracking-tight">
          The right watch is
          <span class="bg-gradient-to-r from-amber-300 to-rose-300 bg-clip-text text-transparent italic font-medium">waiting.</span>
        </h3>
        <p class="mt-4 max-w-xl mx-auto text-sm md:text-base text-white/80">
          Browse our full curated collection, talk to a watch specialist, or visit our boutique on MG Road.
        </p>
        <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
          <a href="<?= base_url('store') ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white text-black text-xs font-bold tracking-[0.22em] uppercase shadow-xl hover:-translate-y-0.5 transition">
            Shop the Collection
          </a>
          <a href="<?= base_url('contact') ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-black/30 ring-1 ring-white/20 text-white text-xs font-bold tracking-[0.22em] uppercase hover:bg-black/50 transition">
            Talk to a Specialist
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
