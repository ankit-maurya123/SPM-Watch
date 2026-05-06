<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- ================== HEADER ================== -->
<section class="relative pt-28 md:pt-36 pb-12 md:pb-16 overflow-hidden">
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute -top-32 left-1/4 w-[500px] h-[500px] rounded-full bg-red-600/15 blur-3xl"></div>
    <div class="absolute -bottom-20 right-1/4 w-[400px] h-[400px] rounded-full bg-amber-500/10 blur-3xl"></div>
  </div>
  <div class="relative mx-auto max-w-7xl px-5 md:px-8 text-center">
    <div class="inline-flex items-center gap-2.5 mb-3">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
      <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Store</span>
      <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-red-400"></span>
    </div>
    <h1 class="font-display text-4xl md:text-6xl font-bold tracking-tight text-white">
      The full <span class="bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">collection.</span>
    </h1>
    <p class="mt-4 max-w-xl mx-auto text-sm md:text-base text-white/65"><?= number_format($totalRows) ?> watches across <?= count($brands) ?> world-class brands. Filter by brand, category, and price.</p>
  </div>
</section>

<!-- ================== MOBILE / TABLET FILTER PILLS (visible <lg) ================== -->
<section class="relative pb-4 lg:hidden">
  <div class="mx-auto max-w-7xl px-4">
    <div class="rounded-2xl bg-gradient-to-br from-white/[0.06] via-white/[0.03] to-white/[0.01] backdrop-blur-md ring-1 ring-white/10 p-3 space-y-2.5">

      <!-- Brand pills (horizontally scrollable) -->
      <div class="flex items-center gap-2 overflow-x-auto pb-1 store-no-scrollbar">
        <span class="text-[9px] tracking-[0.3em] text-amber-300/80 uppercase font-bold flex-shrink-0 pl-1 pr-2">Brand</span>
        <a href="<?= base_url('store') . ($currentCategory ? '?category=' . urlencode($currentCategory) : '') ?>"
           class="flex-shrink-0 inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider transition <?= !$currentBrand ? 'bg-gradient-to-r from-red-600 to-red-500 text-white shadow-md shadow-red-600/30' : 'bg-white/5 ring-1 ring-white/10 text-white/65' ?>">All</a>
        <?php foreach ($brands as $b): $isActive = $currentBrand === $b['slug']; ?>
          <a href="<?= base_url('store?brand=' . $b['slug']) . ($currentCategory ? '&category=' . urlencode($currentCategory) : '') ?>"
             class="flex-shrink-0 inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider transition <?= $isActive ? 'bg-gradient-to-r from-red-600 to-red-500 text-white shadow-md shadow-red-600/30' : 'bg-white/5 ring-1 ring-white/10 text-white/65' ?>"><?= esc($b['name']) ?></a>
        <?php endforeach; ?>
      </div>

      <!-- Category pills (horizontally scrollable) -->
      <div class="flex items-center gap-2 overflow-x-auto pb-1 store-no-scrollbar">
        <span class="text-[9px] tracking-[0.3em] text-amber-300/80 uppercase font-bold flex-shrink-0 pl-1 pr-2">Type</span>
        <a href="<?= base_url('store') . ($currentBrand ? '?brand=' . urlencode($currentBrand) : '') ?>"
           class="flex-shrink-0 inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider transition <?= !$currentCategory ? 'bg-amber-500/20 ring-1 ring-amber-400/40 text-amber-200' : 'bg-white/5 ring-1 ring-white/10 text-white/65' ?>">All</a>
        <?php foreach ($categories as $slug => $label): $isActive = $currentCategory === $slug; ?>
          <a href="<?= base_url('store?category=' . $slug) . ($currentBrand ? '&brand=' . urlencode($currentBrand) : '') ?>"
             class="flex-shrink-0 inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider transition <?= $isActive ? 'bg-amber-500/20 ring-1 ring-amber-400/40 text-amber-200' : 'bg-white/5 ring-1 ring-white/10 text-white/65' ?>"><?= esc($label) ?></a>
        <?php endforeach; ?>
      </div>

      <?php if ($currentBrand || $currentCategory): ?>
        <div class="pt-1 flex justify-end">
          <a href="<?= base_url('store') ?>" class="inline-flex items-center gap-1 text-[10px] tracking-[0.25em] uppercase font-bold text-amber-300 hover:text-amber-200">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            Clear filters
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ================== FILTER + GRID ================== -->
<section class="relative pb-16 md:pb-24">
  <div class="mx-auto max-w-7xl px-4 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">

    <!-- Filters sidebar (DESKTOP ONLY ≥lg) -->
    <aside class="hidden lg:block lg:col-span-3">
      <div class="lg:sticky lg:top-24 space-y-5">

        <!-- Brand filter -->
        <div class="rounded-2xl bg-white/[0.04] ring-1 ring-white/10 p-5">
          <h3 class="text-[10px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-3">Brand</h3>
          <ul class="space-y-1.5 text-sm">
            <li>
              <a href="<?= base_url('store') . ($currentCategory ? '?category=' . urlencode($currentCategory) : '') ?>"
                 class="flex items-center justify-between px-3 py-2 rounded-lg <?= !$currentBrand ? 'bg-red-600/20 text-amber-200' : 'text-white/70 hover:bg-white/5 hover:text-white' ?> transition">
                <span class="font-medium">All Brands</span>
              </a>
            </li>
            <?php foreach ($brands as $b): $isActive = $currentBrand === $b['slug']; ?>
              <li>
                <a href="<?= base_url('store?brand=' . $b['slug']) . ($currentCategory ? '&category=' . urlencode($currentCategory) : '') ?>"
                   class="flex items-center justify-between px-3 py-2 rounded-lg <?= $isActive ? 'bg-red-600/20 text-amber-200' : 'text-white/70 hover:bg-white/5 hover:text-white' ?> transition">
                  <span class="font-medium"><?= esc($b['name']) ?></span>
                  <?php if ($isActive): ?><span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span><?php endif; ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Category filter -->
        <div class="rounded-2xl bg-white/[0.04] ring-1 ring-white/10 p-5">
          <h3 class="text-[10px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-3">Category</h3>
          <ul class="space-y-1.5 text-sm">
            <li>
              <a href="<?= base_url('store') . ($currentBrand ? '?brand=' . urlencode($currentBrand) : '') ?>"
                 class="flex items-center justify-between px-3 py-2 rounded-lg <?= !$currentCategory ? 'bg-red-600/20 text-amber-200' : 'text-white/70 hover:bg-white/5 hover:text-white' ?> transition">
                <span class="font-medium">All Categories</span>
              </a>
            </li>
            <?php foreach ($categories as $slug => $label): $isActive = $currentCategory === $slug; ?>
              <li>
                <a href="<?= base_url('store?category=' . $slug) . ($currentBrand ? '&brand=' . urlencode($currentBrand) : '') ?>"
                   class="flex items-center justify-between px-3 py-2 rounded-lg <?= $isActive ? 'bg-red-600/20 text-amber-200' : 'text-white/70 hover:bg-white/5 hover:text-white' ?> transition">
                  <span class="font-medium"><?= esc($label) ?></span>
                  <?php if ($isActive): ?><span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span><?php endif; ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <?php if ($currentBrand || $currentCategory): ?>
        <a href="<?= base_url('store') ?>" class="block text-center px-4 py-2.5 rounded-full bg-white/5 ring-1 ring-white/15 text-white/70 hover:bg-white/10 hover:text-white text-xs tracking-[0.2em] uppercase font-semibold transition">Clear filters</a>
        <?php endif; ?>
      </div>
    </aside>

    <!-- Product grid -->
    <div class="lg:col-span-9 min-w-0">

      <!-- Toolbar -->
      <div class="flex items-center justify-between gap-3 mb-5 flex-wrap">
        <div class="text-sm text-white/55 whitespace-nowrap">
          <span class="font-semibold text-white"><?= number_format($totalRows) ?></span> watches
        </div>
        <form method="get" class="flex items-center gap-2 flex-shrink-0">
          <?php if ($currentBrand): ?><input type="hidden" name="brand" value="<?= esc($currentBrand) ?>"><?php endif; ?>
          <?php if ($currentCategory): ?><input type="hidden" name="category" value="<?= esc($currentCategory) ?>"><?php endif; ?>
          <label class="text-[10px] tracking-[0.3em] text-white/45 uppercase font-bold hidden sm:inline">Sort</label>
          <select name="sort" onchange="this.form.submit()"
                  class="bg-white/10 ring-1 ring-white/15 text-white text-sm px-3 py-2 rounded-full focus:outline-none focus:ring-amber-400 cursor-pointer">
            <option value="" <?= $currentSort === '' ? 'selected' : '' ?>>Featured</option>
            <option value="newest" <?= $currentSort === 'newest' ? 'selected' : '' ?>>Newest</option>
            <option value="rating" <?= $currentSort === 'rating' ? 'selected' : '' ?>>Top Rated</option>
            <option value="price_asc" <?= $currentSort === 'price_asc' ? 'selected' : '' ?>>Price: Low → High</option>
            <option value="price_desc" <?= $currentSort === 'price_desc' ? 'selected' : '' ?>>Price: High → Low</option>
          </select>
        </form>
      </div>

      <?php if (empty($products)): ?>
        <div class="rounded-2xl bg-white/[0.04] ring-1 ring-white/10 p-10 text-center">
          <h3 class="font-display text-2xl text-white">No watches match these filters.</h3>
          <p class="mt-2 text-white/60 text-sm">Try a different brand or category.</p>
          <a href="<?= base_url('store') ?>" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-red-600 text-white text-xs tracking-[0.2em] uppercase font-bold">Clear filters</a>
        </div>
      <?php else: ?>
        <!-- 2 cards mobile · 3 tablet · 4 desktop -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-4 lg:gap-5">
          <?php foreach ($products as $p):
            $price = $p['sale_price'] ?: $p['price'];
            $hasOff = $p['sale_price'] && $p['sale_price'] < $p['price'];
          ?>
          <a href="<?= base_url('product/' . $p['slug']) ?>"
             class="group relative flex flex-col rounded-2xl bg-gradient-to-br from-white/[0.07] via-white/[0.03] to-white/[0.01] backdrop-blur-md ring-1 ring-white/10 overflow-hidden hover:ring-amber-400/40 hover:-translate-y-1 hover:shadow-2xl hover:shadow-red-900/30 transition-all duration-300">

            <!-- IMAGE -->
            <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-neutral-900 to-black">
              <img src="<?= esc($p['image']) ?>" alt="<?= esc($p['name']) ?>" loading="lazy"
                   class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
              <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-50 group-hover:opacity-30 transition-opacity"></div>

              <!-- Badges -->
              <?php if ($hasOff): ?>
                <span class="absolute top-2 left-2 inline-flex items-center px-2 py-0.5 rounded-full bg-red-600 text-white text-[9px] md:text-[10px] font-bold tracking-wider uppercase shadow-lg shadow-red-600/40">
                  -<?= round((1 - $p['sale_price'] / $p['price']) * 100) ?>%
                </span>
              <?php elseif ($p['is_new']): ?>
                <span class="absolute top-2 left-2 inline-flex items-center px-2 py-0.5 rounded-full bg-amber-400 text-black text-[9px] md:text-[10px] font-bold tracking-wider uppercase shadow-lg shadow-amber-500/40">New</span>
              <?php endif; ?>
              <?php if ($p['stock'] <= 0): ?>
                <span class="absolute top-2 right-2 inline-flex items-center px-2 py-0.5 rounded-full bg-black/80 backdrop-blur text-white text-[9px] md:text-[10px] font-bold tracking-wider uppercase ring-1 ring-white/30">Sold Out</span>
              <?php endif; ?>

              <!-- Hover quick action -->
              <div class="absolute bottom-2 right-2 inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/15 backdrop-blur-md ring-1 ring-white/30 text-white opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                  <path d="M5 12h14M13 6l6 6-6 6"/>
                </svg>
              </div>
            </div>

            <!-- BODY -->
            <div class="flex-1 flex flex-col p-3 md:p-4">
              <div class="text-[9px] md:text-[10px] tracking-[0.25em] text-amber-300/80 uppercase font-bold mb-1 truncate"><?= esc(ucfirst($p['brand_slug'] ?? '')) ?></div>
              <div class="font-display text-[13px] md:text-base font-bold text-white leading-snug line-clamp-2 group-hover:text-amber-200 transition min-h-[2.4em]"><?= esc($p['name']) ?></div>

              <?php if ($p['rating']): ?>
                <div class="mt-1.5 flex items-center gap-1 text-[10px] md:text-[11px] text-white/55">
                  <span class="text-amber-400">★</span>
                  <span class="font-semibold text-white/80"><?= number_format((float) $p['rating'], 1) ?></span>
                  <span class="hidden sm:inline">· <?= number_format((int) $p['review_count']) ?></span>
                </div>
              <?php endif; ?>

              <div class="mt-auto pt-2 md:pt-3 flex items-baseline gap-1.5 flex-wrap">
                <span class="text-sm md:text-base lg:text-lg font-bold text-white">₹<?= number_format($price) ?></span>
                <?php if ($hasOff): ?>
                  <span class="text-[10px] md:text-xs text-white/40 line-through">₹<?= number_format($p['price']) ?></span>
                <?php endif; ?>
              </div>
            </div>
          </a>
          <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
          <div class="mt-10 flex items-center justify-center gap-2 flex-wrap">
            <?php
              $qs = function($p) use ($currentBrand, $currentCategory, $currentSort) {
                $params = ['page' => $p];
                if ($currentBrand) $params['brand'] = $currentBrand;
                if ($currentCategory) $params['category'] = $currentCategory;
                if ($currentSort) $params['sort'] = $currentSort;
                return base_url('store') . '?' . http_build_query($params);
              };
            ?>
            <?php if ($currentPage > 1): ?>
              <a href="<?= $qs($currentPage - 1) ?>" class="px-4 py-2 rounded-full bg-white/10 ring-1 ring-white/15 text-white text-sm hover:bg-white/15 transition">← Prev</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <a href="<?= $qs($i) ?>" class="<?= $i === $currentPage ? 'bg-gradient-to-r from-red-600 to-red-500 text-white shadow-md shadow-red-600/40' : 'bg-white/10 text-white/70 hover:bg-white/15' ?> ring-1 ring-white/15 min-w-[38px] px-3 py-2 rounded-full text-sm font-semibold text-center transition"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($currentPage < $totalPages): ?>
              <a href="<?= $qs($currentPage + 1) ?>" class="px-4 py-2 rounded-full bg-white/10 ring-1 ring-white/15 text-white text-sm hover:bg-white/15 transition">Next →</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ================================================================
     SECTION 1 · NUMBERED PROMISE (horizontal, no cards, dividers only)
     ================================================================ -->
<section class="relative py-14 md:py-20 border-t border-white/10 overflow-hidden">
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[700px] h-[400px] rounded-full bg-amber-500/8 blur-3xl"></div>
  </div>
  <div class="relative mx-auto max-w-7xl px-5 md:px-8">

    <div class="text-center mb-10 md:mb-14">
      <div class="inline-flex items-center gap-2.5 mb-3">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
        <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">The SPM Promise</span>
        <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-red-400"></span>
      </div>
      <h2 class="font-display text-3xl md:text-5xl font-bold text-white tracking-tight leading-[1.1]">
        Four reasons to <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">buy with us.</span>
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-white/10">
      <?php foreach ([
        ['I',   'Authenticated by hand',     'Every watch is inspected, opened, and verified by our master watchmakers before it ships.'],
        ['II',  'Direct from authorized',    'Sourced direct from manufacturer-approved distributors. No grey market. Original papers always.'],
        ['III', 'Service for life',          'Complimentary in-house servicing for any watch you buy from us, for as long as you own it.'],
        ['IV',  'Honest, single price',      'No fake discounts. No haggling. The price you see is the best we can offer — and we stand by it.'],
      ] as $i => $p): ?>
        <div class="px-2 md:px-6 py-6 md:py-2 text-center md:text-left">
          <div class="font-display italic text-3xl md:text-5xl font-medium bg-gradient-to-br from-amber-300 to-red-400 bg-clip-text text-transparent leading-none mb-3 md:mb-4"><?= esc($p[0]) ?>.</div>
          <h3 class="font-display text-lg md:text-xl font-bold text-white leading-snug mb-2"><?= esc($p[1]) ?></h3>
          <p class="text-sm text-white/55 leading-relaxed"><?= esc($p[2]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================================================================
     SECTION 2 · LIFESTYLE BANNER (split image + big editorial type)
     ================================================================ -->
<section class="relative overflow-hidden">
  <div class="mx-auto max-w-7xl px-5 md:px-8 py-14 md:py-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">

      <!-- Image side · full bleed-feel image -->
      <div class="lg:col-span-6 relative order-2 lg:order-1">
        <div class="absolute -inset-8 rounded-full bg-gradient-to-br from-red-600/25 via-amber-500/15 to-transparent blur-3xl"></div>
        <div class="relative aspect-[4/5] md:aspect-[5/6] lg:aspect-[4/5] rounded-3xl overflow-hidden ring-1 ring-white/10 shadow-2xl shadow-black/60">
          <img src="<?= esc($products[0]['image'] ?? 'https://images.unsplash.com/photo-1547996160-81dfa63595aa?w=1200&q=80') ?>" alt="A watch in detail"
               class="absolute inset-0 w-full h-full object-cover">
          <div class="absolute inset-0 bg-gradient-to-tr from-black/70 via-black/10 to-transparent"></div>

          <!-- Decorative corner mark -->
          <div class="absolute top-5 left-5 inline-flex items-center gap-2 text-[10px] tracking-[0.3em] uppercase font-bold text-amber-300/85">
            <span class="inline-block w-5 h-px bg-amber-400"></span>
            Editorial No. 01
          </div>
        </div>
        <!-- Decorative dot accents -->
        <div class="absolute -top-2 right-4 w-2 h-2 rounded-full bg-amber-400 shadow-[0_0_12px_rgba(251,191,36,0.8)] hidden md:block"></div>
        <div class="absolute -bottom-1 left-8 w-1.5 h-1.5 rounded-full bg-red-400 shadow-[0_0_8px_rgba(239,68,68,0.8)] hidden md:block"></div>
      </div>

      <!-- Text side -->
      <div class="lg:col-span-6 relative order-1 lg:order-2">
        <div class="inline-flex items-center gap-2.5 mb-4">
          <span class="inline-block h-px w-7 bg-gradient-to-r from-red-500 to-amber-400"></span>
          <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">The Craft</span>
        </div>
        <h2 class="font-display font-bold text-4xl sm:text-5xl md:text-6xl leading-[1] tracking-tight text-white">
          Built by hand.
          <span class="block bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">Sold by people.</span>
        </h2>
        <p class="mt-6 text-base md:text-lg text-white/65 leading-relaxed max-w-xl">
          Every watch in the SPM collection passes through three pairs of hands before yours — the brand's own watchmaker, our authentication specialist on MG Road, and the courier who carries it to your door. Nothing automated. Nothing skipped.
        </p>

        <!-- Pull-quote -->
        <blockquote class="mt-8 pl-6 border-l-2 border-amber-400/50">
          <p class="font-display italic text-lg md:text-xl text-white/85 leading-relaxed">
            "A great timepiece is a quiet inheritance — something you choose carefully and pass on someday. We sell every watch with that in mind."
          </p>
          <footer class="mt-4 text-[10px] tracking-[0.35em] uppercase font-bold text-amber-300/80">— Saurabh, Master Watchmaker</footer>
        </blockquote>

        <a href="<?= base_url('about') ?>" class="mt-8 inline-flex items-center gap-2 text-sm tracking-[0.2em] uppercase font-bold text-white hover:text-amber-300 transition group">
          Read our story
          <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- ================================================================
     SECTION 3 · VISIT THE BOUTIQUE (centered editorial · no cards)
     ================================================================ -->
<section class="relative py-14 md:py-24 border-t border-white/10 overflow-hidden">
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute -top-40 left-1/4 w-[500px] h-[500px] rounded-full bg-red-600/12 blur-3xl"></div>
    <div class="absolute -bottom-40 right-1/4 w-[500px] h-[500px] rounded-full bg-amber-500/12 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-4xl px-5 md:px-8 text-center">
    <div class="inline-flex items-center gap-2.5 mb-3">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
      <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Visit Us</span>
      <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-red-400"></span>
    </div>

    <h2 class="font-display font-bold text-4xl sm:text-5xl md:text-6xl leading-[1] tracking-tight text-white">
      Try before you buy.
      <span class="block bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">Visit our boutique.</span>
    </h2>
    <p class="mt-5 max-w-2xl mx-auto text-base md:text-lg text-white/65 leading-relaxed">
      Walk in, sit down, hold the watch. Our specialists will help you compare references, explain movements, and find the right piece for your wrist — no pressure, no commission games.
    </p>

    <!-- Inline location info row -->
    <div class="mt-10 flex flex-col md:flex-row items-center justify-center gap-y-6 gap-x-10 text-center divide-y md:divide-y-0 md:divide-x divide-white/10">

      <div class="px-2 md:px-8 pb-6 md:pb-0">
        <div class="text-[9px] tracking-[0.4em] uppercase font-bold text-amber-300/80 mb-2">Address</div>
        <div class="font-display text-base md:text-lg font-bold text-white leading-snug">SPM Watch Boutique<br>MG Road, Bangalore 560001</div>
      </div>

      <div class="px-2 md:px-8 py-6 md:py-0">
        <div class="text-[9px] tracking-[0.4em] uppercase font-bold text-amber-300/80 mb-2">Hours</div>
        <div class="font-display text-base md:text-lg font-bold text-white leading-snug">Mon — Sat<br>10 AM — 9 PM IST</div>
      </div>

      <div class="px-2 md:px-8 pt-6 md:pt-0">
        <div class="text-[9px] tracking-[0.4em] uppercase font-bold text-amber-300/80 mb-2">Reach out</div>
        <div class="font-display text-base md:text-lg font-bold text-white leading-snug"><?= esc(site_setting('phone', '+91 90000 00000')) ?></div>
      </div>
    </div>

    <!-- CTA row -->
    <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
      <a href="https://wa.me/<?= esc(preg_replace('/\D/', '', (string) site_setting('whatsapp', '919999999999'))) ?>" target="_blank" rel="noopener"
         class="group inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-emerald-600 to-emerald-500 text-white text-xs md:text-sm font-bold tracking-[0.22em] uppercase shadow-2xl shadow-emerald-600/40 hover:-translate-y-0.5 transition">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
        Chat on WhatsApp
      </a>
      <a href="<?= base_url('contact') ?>"
         class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white/10 ring-1 ring-white/15 text-white text-xs md:text-sm font-semibold tracking-[0.22em] uppercase hover:bg-white/15 transition backdrop-blur-md">
        Contact Form
      </a>
    </div>

    <!-- Bottom mark -->
    <div class="mt-12 inline-flex items-center gap-3">
      <span class="inline-block h-px w-12 bg-gradient-to-r from-transparent to-white/20"></span>
      <span class="font-display italic text-white/45">Since 2014 · Bangalore</span>
      <span class="inline-block h-px w-12 bg-gradient-to-l from-transparent to-white/20"></span>
    </div>
  </div>
</section>

<style>
  .store-no-scrollbar::-webkit-scrollbar { display: none; }
  .store-no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<?= $this->endSection() ?>
