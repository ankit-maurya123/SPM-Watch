<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
// ============ Profile data · pulled live from database ============
// Re-shape DB rows into the structure used by the existing template loops.
$profiles = [];
foreach (($dbProfiles ?? []) as $r) {
  $profiles[] = [
    'id'       => (int) $r['id'],
    'n'        => $r['name'],
    'slug'     => $r['slug'],
    'a'        => (int) $r['age'],
    'role'     => $r['category_name'] ?: 'Verified',
    'cat_slug' => $r['category_slug'] ?: '',
    'loc'      => $r['location_name'] ?: 'Bangalore',
    'img_path' => $r['image'] ?: 'uploads/showcase/01.webp',
    'tone'     => $r['tone'] ?: 'red',
    'badge'    => ($r['badge'] && $r['badge'] !== 'none') ? $r['badge'] : null,
  ];
}

// Featured · independent top 4 from controller
$featured = [];
foreach (($featuredProfiles ?? []) as $r) {
  $featured[] = [
    'id'       => (int) $r['id'],
    'n'        => $r['name'],
    'slug'     => $r['slug'],
    'a'        => (int) $r['age'],
    'role'     => $r['category_name'] ?: 'Verified',
    'cat_slug' => $r['category_slug'] ?: '',
    'loc'      => $r['location_name'] ?: 'Bangalore',
    'img_path' => $r['image'] ?: 'uploads/showcase/01.webp',
    'tone'     => $r['tone'] ?: 'red',
    'badge'    => ($r['badge'] && $r['badge'] !== 'none') ? $r['badge'] : null,
  ];
}

// Theme palette helper
$toneFor = function (string $tone): array {
  return match ($tone) {
    'amber'  => ['accent'=>'bg-amber-500', 'text'=>'text-amber-300','heart'=>'bg-gradient-to-br from-amber-400 to-amber-600', 'glow'=>'shadow-amber-500/40','ring'=>'ring-amber-400/30'],
    'rose'   => ['accent'=>'bg-rose-500',  'text'=>'text-rose-300', 'heart'=>'bg-gradient-to-br from-rose-500 to-rose-600',   'glow'=>'shadow-rose-600/40','ring'=>'ring-rose-400/30'],
    'orange' => ['accent'=>'bg-orange-500','text'=>'text-orange-300','heart'=>'bg-gradient-to-br from-orange-500 to-red-500', 'glow'=>'shadow-orange-600/40','ring'=>'ring-orange-400/30'],
    default  => ['accent'=>'bg-red-500',   'text'=>'text-red-400',  'heart'=>'bg-gradient-to-br from-red-500 to-red-600',     'glow'=>'shadow-red-600/40','ring'=>'ring-red-400/30'],
  };
};

// Filter pills · counts live from DB ($catCounts)
$categoryFilters = [
  ['label'=>'All', 'slug'=>'all', 'count'=>(string) count($profiles)],
];
$pillSpec = [
  'vip-escorts'      => 'VIP',
  'russian-escorts'  => 'Russian',
  'housewife-bhabhi' => 'Housewife',
  'air-hostess'      => 'Air Hostess',
  'model-escorts'    => 'Model',
  'genuine-verified' => 'Verified',
];
foreach ($pillSpec as $slug => $label) {
  $count = isset($catCounts[$slug]) ? (string) $catCounts[$slug]['total'] : '0';
  $categoryFilters[] = ['label'=>$label, 'slug'=>$slug, 'count'=>$count];
}

// Role → category slug · no longer needed (we use $c['cat_slug'] from DB), kept for back-compat
$roleToSlug = [];
?>

<!-- ============================================================
     SECTION · GALLERY HERO (compact header with live counter)
     ============================================================ -->
<section class="relative bg-black text-white -mt-[60px] md:-mt-[88px] pt-[80px] md:pt-[140px] pb-6 md:pb-10 overflow-hidden">

  <!-- Brand orbs -->
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[600px] h-[400px] rounded-full bg-red-600/15 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-72 h-72 rounded-full bg-amber-500/10 blur-3xl"></div>
  </div>

  <!-- Faint diagonal pattern -->
  <div class="pointer-events-none absolute inset-0 opacity-[0.04]" aria-hidden="true"
       style="background-image: linear-gradient(135deg, white 1px, transparent 1px); background-size: 80px 80px;"></div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">

    <!-- Top eyebrow + live counter -->
    <div class="flex items-center justify-between mb-4 md:mb-6">
      <div class="inline-flex items-center gap-2.5">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-red-500 to-amber-400"></span>
        <span class="text-[10px] md:text-xs tracking-[0.4em] text-white/65 font-light uppercase">The Gallery</span>
      </div>
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 ring-1 ring-emerald-400/30 text-[9px] md:text-[10px] tracking-[0.2em] font-bold text-emerald-300 uppercase">
        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
        <span class="hidden sm:inline">240 Online Now</span>
        <span class="sm:hidden">Live</span>
      </span>
    </div>

    <!-- Heading + inline stats -->
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5 md:gap-8">
      <div class="max-w-2xl">
        <h1 class="font-display font-bold text-3xl sm:text-4xl md:text-5xl lg:text-6xl leading-[1.05] tracking-tight">
          Browse the gallery, <span class="bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">meet tonight.</span>
        </h1>
        <p class="mt-3 md:mt-4 text-sm md:text-base text-white/60 leading-relaxed max-w-xl">
          240+ verified profiles across 24+ Bangalore areas. Fresh photos, real availability, WhatsApp anytime.
        </p>
      </div>

      <!-- Inline stat trio -->
      <div class="flex items-end gap-5 md:gap-8 lg:gap-10 pl-0 lg:pl-6 lg:border-l lg:border-white/10">
        <div>
          <div class="font-display font-bold text-2xl md:text-3xl lg:text-4xl bg-gradient-to-br from-red-500 to-amber-400 bg-clip-text text-transparent leading-none">240<span class="text-lg md:text-xl">+</span></div>
          <div class="mt-1.5 text-[8px] md:text-[9px] tracking-[0.25em] text-white/55 uppercase font-bold">Profiles</div>
        </div>
        <div>
          <div class="font-display font-bold text-2xl md:text-3xl lg:text-4xl bg-gradient-to-br from-red-500 to-amber-400 bg-clip-text text-transparent leading-none">24<span class="text-lg md:text-xl">+</span></div>
          <div class="mt-1.5 text-[8px] md:text-[9px] tracking-[0.25em] text-white/55 uppercase font-bold">Areas</div>
        </div>
        <div>
          <div class="font-display font-bold text-2xl md:text-3xl lg:text-4xl bg-gradient-to-br from-red-500 to-amber-400 bg-clip-text text-transparent leading-none">100<span class="text-lg md:text-xl">%</span></div>
          <div class="mt-1.5 text-[8px] md:text-[9px] tracking-[0.25em] text-white/55 uppercase font-bold">Verified</div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ============================================================
     SECTION · STICKY FILTER BAR (category chips · horizontal scroll on mobile)
     ============================================================ -->
<section class="sticky top-[var(--header-h,60px)] z-30 bg-black/85 backdrop-blur-xl border-y border-white/10">
  <div class="mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-center justify-between gap-3 py-3 md:py-4">

      <!-- Filter chips · horizontal scroll on mobile -->
      <div class="flex-1 min-w-0 overflow-x-auto no-scrollbar">
        <ul class="flex items-center gap-1.5 md:gap-2 whitespace-nowrap">
          <?php foreach ($categoryFilters as $i => $f): $isActive = ($i === 0); ?>
            <li>
              <a href="#all" data-filter="<?= esc($f['slug']) ?>" data-smooth-scroll
                 class="filter-chip group inline-flex items-center gap-2 px-3.5 md:px-4 py-1.5 md:py-2 rounded-full text-[11px] md:text-xs font-semibold tracking-[0.12em] uppercase transition-all duration-300
                        <?= $isActive
                            ? 'bg-gradient-to-r from-red-600 to-red-500 text-white shadow-md shadow-red-600/40 ring-1 ring-red-400/30 is-active'
                            : 'text-white/70 hover:text-white bg-white/5 ring-1 ring-white/10 hover:bg-white/10 hover:ring-white/25' ?>">
                <?= esc($f['label']) ?>
                <span data-count class="text-[8px] md:text-[9px] font-mono <?= $isActive ? 'text-amber-200' : 'text-white/40 group-hover:text-white/60' ?>">
                  <?= esc($f['count']) ?>
                </span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Sort dropdown · functional menu -->
      <div class="hidden md:flex items-center gap-2 flex-shrink-0 relative" id="sortWrap">
        <span class="text-[10px] tracking-[0.25em] text-white/45 uppercase font-bold">Sort</span>
        <button type="button" id="sortBtn" aria-haspopup="listbox" aria-expanded="false"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/5 ring-1 ring-white/10 text-[11px] font-semibold tracking-wider text-white/85 hover:bg-white/10 transition">
          <span id="sortLabel">Newest</span>
          <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" id="sortChevron" class="transition-transform"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <ul id="sortMenu" role="listbox"
            class="hidden absolute top-full right-0 mt-2 min-w-[160px] py-1 rounded-xl bg-neutral-900 ring-1 ring-white/15 shadow-xl shadow-black/60 z-40">
          <?php foreach ([['v'=>'newest','l'=>'Newest'],['v'=>'popular','l'=>'Popular'],['v'=>'name','l'=>'Name (A–Z)'],['v'=>'age-young','l'=>'Age (Young first)'],['v'=>'age-old','l'=>'Age (Older first)']] as $s): ?>
            <li>
              <button type="button" data-sort="<?= esc($s['v']) ?>"
                      class="sort-option w-full text-left px-3 py-2 text-[11px] font-semibold tracking-wider text-white/80 hover:bg-white/10 hover:text-white transition">
                <?= esc($s['l']) ?>
              </button>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>


<!-- ============================================================
     SECTION · FEATURED STRIP ("Hot this week" · 4 highlighted profiles)
     ============================================================ -->
<section class="relative bg-black text-white pt-8 pb-6 md:pt-12 md:pb-8 overflow-hidden">

  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-20 -left-20 w-72 h-72 rounded-full bg-rose-500/10 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">

    <!-- Header -->
    <div class="flex items-end justify-between gap-4 mb-5 md:mb-7">
      <div>
        <div class="inline-flex items-center gap-2 mb-2">
          <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-red-500/15 ring-1 ring-red-400/25 text-[9px] md:text-[10px] tracking-[0.25em] font-bold text-red-300 uppercase">
            <span class="w-1 h-1 rounded-full bg-red-400 animate-pulse"></span>
            Featured
          </span>
          <span class="text-[9px] md:text-[10px] tracking-[0.25em] text-white/45 uppercase font-bold">This Week</span>
        </div>
        <h2 class="font-display font-bold text-2xl md:text-3xl lg:text-4xl text-white leading-tight tracking-tight">
          Most viewed <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">tonight.</span>
        </h2>
      </div>
      <a href="#all" data-smooth-scroll class="hidden sm:inline-flex items-center gap-2 text-[10px] md:text-xs tracking-[0.25em] uppercase font-bold text-white/65 hover:text-white transition group">
        See all
        <span class="inline-flex w-7 h-7 md:w-8 md:h-8 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 group-hover:bg-red-600 group-hover:ring-red-400/30 transition">
          <svg class="w-3 h-3 md:w-3.5 md:h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
        </span>
      </a>
    </div>

    <!-- Featured grid · 2 cols mobile, 4 cols desktop -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-5">
      <?php foreach ($featured as $i => $c): $t = $toneFor($c['tone']); ?>
        <a href="<?= base_url('profile/' . esc($c['slug'])) ?>"
           class="group relative aspect-[3/4] rounded-xl md:rounded-2xl overflow-hidden bg-black ring-1 ring-white/10 shadow-2xl shadow-black/60 transition-all duration-500 hover:-translate-y-1.5 hover:ring-white/30 hover:<?= $t['glow'] ?>">

          <img src="<?= base_url($c['img_path']) ?>"
               alt="<?= esc($c['n']) ?>"
               class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
               loading="lazy">

          <!-- Top fade -->
          <div class="absolute inset-x-0 top-0 h-1/4 bg-gradient-to-b from-black/70 via-black/30 to-transparent"></div>
          <!-- Bottom fade -->
          <div class="absolute inset-x-0 bottom-0 h-[60%] md:h-[65%] bg-gradient-to-t from-black via-black/85 via-30% to-transparent"></div>
          <!-- Glow blob -->
          <div class="absolute -bottom-16 -left-12 w-48 h-48 rounded-full <?= $t['accent'] ?> opacity-25 blur-3xl pointer-events-none"></div>

          <!-- Watermark № -->
          <div class="hidden md:block absolute -top-5 -right-3 font-display font-bold leading-none select-none pointer-events-none text-[110px]"
               style="-webkit-text-stroke: 1.5px rgba(255,255,255,0.13); color: transparent;">
            0<?= $i + 1 ?>
          </div>

          <!-- Top-left badge (NEW / TOP / VIP) -->
          <?php if (!empty($c['badge'])): ?>
            <div class="absolute top-2 left-2 md:top-3.5 md:left-3.5 inline-flex items-center gap-1 bg-gradient-to-r from-red-600 to-red-500 ring-1 ring-amber-400/30 rounded-full px-2 md:px-2.5 py-0.5 shadow-lg shadow-red-600/40">
              <span class="w-1 h-1 md:w-1.5 md:h-1.5 rounded-full bg-amber-300 animate-pulse"></span>
              <span class="text-[7px] md:text-[9px] tracking-[0.25em] font-bold text-white"><?= esc($c['badge']) ?></span>
            </div>
          <?php endif; ?>

          <!-- Heart -->
          <button type="button" data-save
                  class="absolute top-2 right-2 md:top-3.5 md:right-3.5 w-6 h-6 md:w-9 md:h-9 rounded-full bg-white/10 backdrop-blur-md ring-1 ring-white/20 flex items-center justify-center transition-all hover:bg-white/20 hover:scale-110"
                  aria-label="Save profile" aria-pressed="false">
            <svg class="w-2.5 h-2.5 md:w-4 md:h-4 text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21s-7-4.35-9.5-8.5C.84 9.62 2.39 5.5 6.34 5.5c2.06 0 3.66 1.21 4.66 2.81 1-1.6 2.6-2.81 4.66-2.81 3.95 0 5.5 4.12 4.84 7-2.5 4.15-9.5 8.5-9.5 8.5z"/></svg>
          </button>

          <!-- Vertical VERIFIED ribbon -->
          <div class="hidden md:flex absolute top-1/2 -translate-y-1/2 right-0 <?= $t['heart'] ?> py-2.5 px-1.5 rounded-l-md shadow-lg <?= $t['glow'] ?> flex-col items-center gap-1">
            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span class="text-[8px] tracking-[0.3em] font-bold text-white" style="writing-mode: vertical-rl;">VERIFIED</span>
          </div>

          <!-- Bottom content -->
          <div class="absolute inset-x-2.5 md:inset-x-4 bottom-2.5 md:bottom-4">
            <span class="inline-flex items-center gap-1 px-1.5 md:px-2 py-0.5 rounded-full bg-white/10 backdrop-blur-md ring-1 ring-white/15 text-[8px] md:text-[9.5px] tracking-[0.15em] md:tracking-[0.18em] font-bold uppercase whitespace-nowrap <?= $t['text'] ?>">
              <span class="<?= $t['accent'] ?> w-1 h-1 rounded-full"></span>
              <?= esc($c['role']) ?>
            </span>
            <h3 class="mt-1.5 md:mt-2.5 font-display font-bold leading-[0.95] tracking-tight text-white drop-shadow-2xl text-lg md:text-2xl lg:text-[1.7rem]">
              <?= esc($c['n']) ?>
            </h3>
            <div class="mt-1.5 md:mt-2.5 flex items-center gap-1.5 md:gap-2">
              <span class="<?= $t['accent'] ?> h-0.5 w-3 md:w-8 rounded-full flex-shrink-0"></span>
              <span class="text-[8.5px] md:text-[10px] font-mono font-bold <?= $t['text'] ?> flex-shrink-0"><?= $c['a'] ?></span>
              <span class="text-white/30 text-[8.5px] md:text-[10px] flex-shrink-0">·</span>
              <span class="text-[8.5px] md:text-[10px] font-mono text-white/70 truncate"><?= esc($c['loc']) ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ============================================================
     SECTION · MAIN PROFILE GRID (all profiles · 16 cards)
     ============================================================ -->
<section id="all" class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-12 overflow-hidden scroll-mt-32">

  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute top-0 -right-32 w-[480px] h-[480px] rounded-full bg-red-600/10 blur-3xl"></div>
    <div class="absolute bottom-0 -left-32 w-[480px] h-[480px] rounded-full bg-amber-500/8 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">

    <!-- Grid header -->
    <div class="flex items-end justify-between gap-4 mb-5 md:mb-7">
      <div>
        <div class="inline-flex items-center gap-2.5 mb-2">
          <span class="inline-block h-px w-7 bg-gradient-to-r from-red-500 to-amber-400"></span>
          <span class="text-[10px] md:text-xs tracking-[0.4em] text-white/65 font-light uppercase">All Profiles</span>
        </div>
        <h2 class="font-display font-bold text-2xl md:text-3xl lg:text-4xl text-white leading-tight tracking-tight">
          Sixteen handpicked, <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">live now.</span>
        </h2>
      </div>
      <div class="hidden md:flex items-center gap-2 text-[10px] tracking-[0.25em] text-white/45 uppercase font-bold">
        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
        Updated <?= date('h:i A') ?>
      </div>
    </div>

    <!-- Profile grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5 lg:gap-6" id="profileGrid">
      <?php foreach ($profiles as $i => $c): $t = $toneFor($c['tone']); $catSlug = $c['cat_slug'] ?? ''; ?>
        <a href="<?= base_url('profile/' . esc($c['slug'])) ?>"
           data-card
           data-category="<?= esc($catSlug) ?>"
           data-name="<?= esc($c['n']) ?>"
           data-age="<?= (int)$c['a'] ?>"
           data-index="<?= $i ?>"
           data-verified="true"
           data-popularity="<?= ($c['badge'] === 'TOP' ? 3 : ($c['badge'] === 'VIP' ? 2 : ($c['badge'] === 'NEW' ? 1 : 0))) ?>"
           class="group relative aspect-[3/4] rounded-xl md:rounded-2xl overflow-hidden bg-black ring-1 ring-white/10 shadow-2xl shadow-black/60 transition-all duration-500 hover:-translate-y-1.5 hover:ring-white/30 hover:<?= $t['glow'] ?>">

          <img src="<?= base_url($c['img_path']) ?>"
               alt="<?= esc($c['n']) ?>"
               class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
               loading="lazy">

          <!-- Fades + glow blob -->
          <div class="absolute inset-x-0 top-0 h-1/4 bg-gradient-to-b from-black/70 via-black/30 to-transparent"></div>
          <div class="absolute inset-x-0 bottom-0 h-[60%] md:h-[65%] bg-gradient-to-t from-black via-black/85 via-30% to-transparent"></div>
          <div class="absolute -bottom-16 -left-12 w-48 h-48 rounded-full <?= $t['accent'] ?> opacity-25 blur-3xl pointer-events-none"></div>

          <!-- Watermark № -->
          <div class="hidden md:block absolute -top-5 -right-3 font-display font-bold leading-none select-none pointer-events-none text-[110px]"
               style="-webkit-text-stroke: 1.5px rgba(255,255,255,0.13); color: transparent;">
            <?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?>
          </div>

          <!-- Top-left: Nº pill OR badge if present -->
          <?php if (!empty($c['badge'])): ?>
            <div class="absolute top-2 left-2 md:top-3.5 md:left-3.5 inline-flex items-center gap-1 bg-gradient-to-r from-red-600 to-red-500 ring-1 ring-amber-400/30 rounded-full px-2 md:px-2.5 py-0.5 shadow-lg shadow-red-600/40">
              <span class="w-1 h-1 md:w-1.5 md:h-1.5 rounded-full bg-amber-300 animate-pulse"></span>
              <span class="text-[7px] md:text-[9px] tracking-[0.25em] font-bold text-white"><?= esc($c['badge']) ?></span>
            </div>
          <?php else: ?>
            <div class="absolute top-2 left-2 md:top-3.5 md:left-3.5 inline-flex items-center gap-1 bg-white/10 backdrop-blur-md ring-1 ring-white/20 rounded-full pl-1.5 pr-1.5 md:pr-2.5 py-0.5">
              <span class="<?= $t['accent'] ?> w-1 h-1 md:w-1.5 md:h-1.5 rounded-full"></span>
              <span class="text-[7px] md:text-[9px] tracking-[0.25em] font-bold text-white">Nº <?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            </div>
          <?php endif; ?>

          <!-- Heart -->
          <button type="button" data-save
                  class="absolute top-2 right-2 md:top-3.5 md:right-3.5 w-6 h-6 md:w-9 md:h-9 rounded-full bg-white/10 backdrop-blur-md ring-1 ring-white/20 flex items-center justify-center transition-all hover:bg-white/20 hover:scale-110"
                  aria-label="Save profile" aria-pressed="false">
            <svg class="w-2.5 h-2.5 md:w-4 md:h-4 text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21s-7-4.35-9.5-8.5C.84 9.62 2.39 5.5 6.34 5.5c2.06 0 3.66 1.21 4.66 2.81 1-1.6 2.6-2.81 4.66-2.81 3.95 0 5.5 4.12 4.84 7-2.5 4.15-9.5 8.5-9.5 8.5z"/></svg>
          </button>

          <!-- Verified ribbon -->
          <div class="hidden md:flex absolute top-1/2 -translate-y-1/2 right-0 <?= $t['heart'] ?> py-2.5 px-1.5 rounded-l-md shadow-lg <?= $t['glow'] ?> flex-col items-center gap-1">
            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span class="text-[8px] tracking-[0.3em] font-bold text-white" style="writing-mode: vertical-rl;">VERIFIED</span>
          </div>

          <!-- Bottom content -->
          <div class="absolute inset-x-2.5 md:inset-x-4 bottom-2.5 md:bottom-4">
            <span class="inline-flex items-center gap-1 px-1.5 md:px-2 py-0.5 rounded-full bg-white/10 backdrop-blur-md ring-1 ring-white/15 text-[8px] md:text-[9.5px] tracking-[0.15em] md:tracking-[0.18em] font-bold uppercase whitespace-nowrap <?= $t['text'] ?>">
              <span class="<?= $t['accent'] ?> w-1 h-1 rounded-full"></span>
              <?= esc($c['role']) ?>
            </span>
            <h3 class="mt-1.5 md:mt-2.5 font-display font-bold leading-[0.95] tracking-tight text-white drop-shadow-2xl text-lg md:text-2xl lg:text-[1.7rem]">
              <?= esc($c['n']) ?>
            </h3>
            <div class="mt-1.5 md:mt-2.5 flex items-center gap-1.5 md:gap-2">
              <span class="<?= $t['accent'] ?> h-0.5 w-3 md:w-8 rounded-full flex-shrink-0"></span>
              <span class="text-[8.5px] md:text-[10px] font-mono font-bold <?= $t['text'] ?> flex-shrink-0"><?= $c['a'] ?></span>
              <span class="text-white/30 text-[8.5px] md:text-[10px] flex-shrink-0">·</span>
              <span class="text-[8.5px] md:text-[10px] font-mono text-white/70 truncate"><?= esc($c['loc']) ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Pagination · DB-backed -->
    <?php
      $page  = (int) ($currentPage ?? 1);
      $total = (int) ($totalPages  ?? 1);
      $rowsTotal = (int) ($totalRows ?? 0);
      $base  = base_url('gallery') . '#all';
      $url   = function ($p) use ($base) { return base_url('gallery') . '?page=' . $p . '#all'; };
      // Build a windowed range: 1, 2, 3 ... last (and current+/-1)
      $window = [];
      $window[] = 1;
      if ($page - 1 > 2) $window[] = '…';
      for ($i = max(2, $page - 1); $i <= min($total - 1, $page + 1); $i++) $window[] = $i;
      if ($page + 1 < $total - 1) $window[] = '…';
      if ($total > 1) $window[] = $total;
      $window = array_values(array_unique($window, SORT_REGULAR));
    ?>
    <nav class="mt-8 md:mt-12 flex items-center justify-center gap-1.5 flex-wrap" aria-label="Pagination">
      <!-- Prev -->
      <?php if ($page > 1): ?>
        <a href="<?= esc($url($page - 1)) ?>" rel="prev" aria-label="Previous"
           class="inline-flex w-9 h-9 md:w-10 md:h-10 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 text-white/70 hover:bg-white/10 hover:text-white transition">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </a>
      <?php else: ?>
        <span aria-hidden="true" class="inline-flex w-9 h-9 md:w-10 md:h-10 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/5 text-white/25 cursor-not-allowed">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </span>
      <?php endif; ?>

      <!-- Numbered pages -->
      <?php foreach ($window as $entry): ?>
        <?php if ($entry === '…'): ?>
          <span class="px-1 text-white/30 text-sm">…</span>
        <?php elseif ((int) $entry === $page): ?>
          <span aria-current="page" class="inline-flex w-9 h-9 md:w-10 md:h-10 items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-500 text-white shadow-md shadow-red-600/40 ring-1 ring-red-400/30 text-xs md:text-sm font-bold"><?= (int) $entry ?></span>
        <?php else: ?>
          <a href="<?= esc($url((int) $entry)) ?>"
             class="inline-flex w-9 h-9 md:w-10 md:h-10 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 text-white/70 hover:bg-white/10 hover:text-white transition text-xs md:text-sm font-bold"><?= (int) $entry ?></a>
        <?php endif; ?>
      <?php endforeach; ?>

      <!-- Next -->
      <?php if ($page < $total): ?>
        <a href="<?= esc($url($page + 1)) ?>" rel="next" aria-label="Next"
           class="inline-flex w-9 h-9 md:w-10 md:h-10 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 text-white/70 hover:bg-white/10 hover:text-white transition">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
      <?php else: ?>
        <span aria-hidden="true" class="inline-flex w-9 h-9 md:w-10 md:h-10 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/5 text-white/25 cursor-not-allowed">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </span>
      <?php endif; ?>
    </nav>

    <!-- Page summary -->
    <p class="mt-3 text-center text-[10px] md:text-[11px] tracking-[0.25em] uppercase font-bold text-white/45">
      Page <?= $page ?> of <?= max(1, $total) ?> · <?= $rowsTotal ?> profiles total
    </p>

    <!-- Empty state · shown when no profiles match the current filter -->
    <div id="emptyState" class="hidden mt-10 text-center py-10">
      <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-white/5 ring-1 ring-white/10 mb-4">
        <svg class="w-6 h-6 text-white/50" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35"/></svg>
      </div>
      <h3 class="font-display font-bold text-xl md:text-2xl text-white">No profiles match this filter.</h3>
      <p class="mt-2 text-sm text-white/60">Try a different category, or message us on WhatsApp for a custom request.</p>
    </div>

  </div>
</section>


<!-- ============================================================
     SECTION · QUICK BROWSE BY CATEGORY (inline mini-cards · text-only)
     ============================================================ -->
<section class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-12 overflow-hidden">

  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 rounded-full bg-red-600/10 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">

    <div class="text-center max-w-2xl mx-auto mb-7 md:mb-10">
      <div class="inline-flex items-center gap-2.5 mb-3 md:mb-4">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-red-500"></span>
        <span class="text-[10px] md:text-xs tracking-[0.4em] text-white/65 font-light uppercase">Browse</span>
        <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-amber-400"></span>
      </div>
      <h2 class="font-display font-bold text-3xl md:text-4xl lg:text-5xl leading-[1.05] tracking-tight">
        By <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">category.</span>
      </h2>
    </div>

    <!-- Inline category buttons grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 md:gap-4">
      <?php
      $catRows = [
        ['label'=>'VIP Escorts',         'slug'=>'vip-escorts',      'count'=>'48', 'tone'=>'red'],
        ['label'=>'Russian',             'slug'=>'russian-escorts',  'count'=>'22', 'tone'=>'amber'],
        ['label'=>'Housewife',           'slug'=>'housewife-bhabhi', 'count'=>'56', 'tone'=>'rose'],
        ['label'=>'Air Hostess',         'slug'=>'air-hostess',      'count'=>'18', 'tone'=>'red'],
        ['label'=>'Model Escorts',       'slug'=>'model-escorts',    'count'=>'34', 'tone'=>'amber'],
        ['label'=>'Verified',            'slug'=>'genuine-verified', 'count'=>'62', 'tone'=>'rose'],
      ];
      foreach ($catRows as $cat):
        $tn = $toneFor($cat['tone']);
      ?>
        <a href="<?= base_url('category/' . $cat['slug']) ?>"
           class="group relative flex flex-col items-start gap-2 px-4 py-4 md:py-5 rounded-xl bg-white/[0.03] ring-1 ring-white/10 hover:ring-white/25 hover:bg-white/[0.06] transition-all hover:-translate-y-0.5">
          <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-white/5 ring-1 ring-white/10 text-[8px] md:text-[9px] tracking-[0.2em] font-bold uppercase <?= $tn['text'] ?>">
            <span class="<?= $tn['accent'] ?> w-1 h-1 rounded-full"></span>
            <?= esc($cat['count']) ?> Profiles
          </span>
          <span class="font-display font-bold text-base md:text-lg text-white tracking-tight leading-tight">
            <?= esc($cat['label']) ?>
          </span>
          <span class="mt-0.5 inline-flex items-center gap-1 text-[9px] md:text-[10px] tracking-[0.2em] text-white/55 group-hover:text-white uppercase font-bold transition">
            Browse
            <svg class="w-3 h-3 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ============================================================
     SECTION · WHY BOOK WITH US (4-pillar trust strip · NO cards)
     ============================================================ -->
<section class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-12 overflow-hidden">

  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute top-0 -left-20 w-72 h-72 rounded-full bg-emerald-500/8 blur-3xl"></div>
    <div class="absolute bottom-0 -right-20 w-72 h-72 rounded-full bg-amber-500/8 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8 py-8 md:py-10 border-y border-white/10">
      <?php
      $pillars = [
        ['icon'=>'shield-check', 'tone'=>'emerald', 'title'=>'100% Verified', 'desc'=>'ID, phone & photos checked within 30 days.'],
        ['icon'=>'eye',           'tone'=>'red',     'title'=>'Real Photos',   'desc'=>'No filters, no AI re-touch, no surprises.'],
        ['icon'=>'lock',          'tone'=>'amber',   'title'=>'Discreet',      'desc'=>'No accounts, no logs, nothing saved.'],
        ['icon'=>'clock',         'tone'=>'rose',    'title'=>'24/7 Live',     'desc'=>'WhatsApp anytime — fast replies, real availability.'],
      ];
      foreach ($pillars as $p):
        $colors = [
          'emerald' => ['bg'=>'bg-emerald-500/15', 'ring'=>'ring-emerald-400/30', 'text'=>'text-emerald-300'],
          'red'     => ['bg'=>'bg-red-500/15',     'ring'=>'ring-red-400/30',     'text'=>'text-red-300'],
          'amber'   => ['bg'=>'bg-amber-500/15',   'ring'=>'ring-amber-400/30',   'text'=>'text-amber-300'],
          'rose'    => ['bg'=>'bg-rose-500/15',    'ring'=>'ring-rose-400/30',    'text'=>'text-rose-300'],
        ][$p['tone']];
      ?>
        <div class="text-center md:text-left">
          <div class="inline-flex items-center justify-center w-11 h-11 md:w-12 md:h-12 rounded-xl <?= $colors['bg'] ?> ring-1 <?= $colors['ring'] ?> <?= $colors['text'] ?> mb-3">
            <?php if ($p['icon'] === 'shield-check'): ?>
              <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6l8-4z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/></svg>
            <?php elseif ($p['icon'] === 'eye'): ?>
              <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
            <?php elseif ($p['icon'] === 'lock'): ?>
              <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 018 0v4"/></svg>
            <?php else: ?>
              <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/></svg>
            <?php endif; ?>
          </div>
          <h3 class="font-display font-bold text-lg md:text-xl text-white tracking-tight"><?= esc($p['title']) ?></h3>
          <p class="mt-1.5 text-[12px] md:text-sm text-white/55 leading-relaxed max-w-[200px] md:max-w-none mx-auto md:mx-0">
            <?= esc($p['desc']) ?>
          </p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ============================================================
     SECTION · BOTTOM CTA ("Don't see what you want?" · WhatsApp hook)
     ============================================================ -->
<section class="relative bg-black text-white pt-6 pb-10 md:pt-10 md:pb-16 overflow-hidden">

  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[400px] rounded-full bg-red-600/12 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-72 h-72 rounded-full bg-amber-500/10 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-3xl px-5 md:px-8 text-center">
    <div class="inline-flex items-center gap-2.5 mb-3 md:mb-4">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-red-500"></span>
      <span class="text-[10px] md:text-xs tracking-[0.4em] text-white/65 font-light uppercase">Custom request</span>
      <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-amber-400"></span>
    </div>
    <h2 class="font-display font-bold text-3xl sm:text-4xl md:text-5xl leading-[1.05] tracking-tight">
      Don't see <span class="bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">your match?</span>
    </h2>
    <p class="mt-4 text-sm md:text-base text-white/65 leading-relaxed max-w-xl mx-auto">
      Tell us what you're looking for on WhatsApp — height, ethnicity, area, budget, time slot. We'll send 3 matching profiles within 5 minutes.
    </p>
    <div class="mt-6 md:mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
      <a href="https://wa.me/<?= esc(preg_replace("/\D/","",site_setting("whatsapp","919999999999"))) ?>" target="_blank" rel="noopener"
         class="group inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-gradient-to-r from-emerald-600 via-emerald-500 to-emerald-600 text-white text-xs md:text-sm font-semibold tracking-[0.18em] uppercase shadow-lg shadow-emerald-600/40 hover:-translate-y-0.5 hover:shadow-emerald-500/60 transition-all">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/></svg>
        Tell us your match
      </a>
      <a href="<?= base_url('contact') ?>"
         class="group inline-flex items-center gap-2 text-xs md:text-sm font-semibold tracking-[0.18em] uppercase text-white/65 hover:text-white transition">
        Or call us
        <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>

    <!-- Mini reassurance row -->
    <div class="mt-7 md:mt-10 flex flex-wrap items-center justify-center gap-x-3 gap-y-2 text-[9px] md:text-[10px] tracking-[0.25em] uppercase font-bold text-white/45">
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>5-min reply</span>
      <span class="text-white/20">·</span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>No questions stored</span>
      <span class="text-white/20">·</span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>Free to ask</span>
    </div>
  </div>
</section>


<style>
  /* Hide scrollbar on filter chip strip */
  .no-scrollbar::-webkit-scrollbar { display: none; }
  .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<script>
(function () {
  'use strict';

  // ============ Filter chips ============
  const ACTIVE_CLS   = ['bg-gradient-to-r','from-red-600','to-red-500','text-white','shadow-md','shadow-red-600/40','ring-1','ring-red-400/30','is-active'];
  const INACTIVE_CLS = ['text-white/70','hover:text-white','bg-white/5','ring-1','ring-white/10','hover:bg-white/10','hover:ring-white/25'];

  const chips = document.querySelectorAll('.filter-chip');
  const grid  = document.getElementById('profileGrid');
  const cards = grid ? Array.from(grid.querySelectorAll('[data-card]')) : [];
  const empty = document.getElementById('emptyState');

  function setActiveChip(activeChip) {
    chips.forEach(function (c) {
      c.classList.remove(...ACTIVE_CLS);
      c.classList.add(...INACTIVE_CLS);
      const cnt = c.querySelector('[data-count]');
      if (cnt) {
        cnt.classList.remove('text-amber-200');
        cnt.classList.add('text-white/40','group-hover:text-white/60');
      }
    });
    activeChip.classList.remove(...INACTIVE_CLS);
    activeChip.classList.add(...ACTIVE_CLS);
    const cnt = activeChip.querySelector('[data-count]');
    if (cnt) {
      cnt.classList.remove('text-white/40','group-hover:text-white/60');
      cnt.classList.add('text-amber-200');
    }
  }

  function applyFilter(slug) {
    let visible = 0;
    cards.forEach(function (card) {
      const cat = card.dataset.category;
      let match = false;
      if (!slug || slug === 'all') match = true;
      else if (slug === 'genuine-verified') match = card.dataset.verified === 'true';
      else match = (cat === slug);

      card.style.display = match ? '' : 'none';
      if (match) visible++;
    });
    if (empty) empty.classList.toggle('hidden', visible !== 0);
  }

  chips.forEach(function (chip) {
    chip.addEventListener('click', function (e) {
      e.preventDefault();
      setActiveChip(chip);
      applyFilter(chip.dataset.filter);
      // Smooth-scroll to grid header
      const target = document.getElementById('all');
      if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // ============ Sort dropdown ============
  const sortBtn   = document.getElementById('sortBtn');
  const sortMenu  = document.getElementById('sortMenu');
  const sortLabel = document.getElementById('sortLabel');
  const sortChev  = document.getElementById('sortChevron');

  function closeSortMenu() {
    if (!sortMenu) return;
    sortMenu.classList.add('hidden');
    if (sortBtn) sortBtn.setAttribute('aria-expanded', 'false');
    if (sortChev) sortChev.style.transform = 'rotate(0deg)';
  }
  function openSortMenu() {
    if (!sortMenu) return;
    sortMenu.classList.remove('hidden');
    if (sortBtn) sortBtn.setAttribute('aria-expanded', 'true');
    if (sortChev) sortChev.style.transform = 'rotate(180deg)';
  }

  if (sortBtn && sortMenu) {
    sortBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      sortMenu.classList.contains('hidden') ? openSortMenu() : closeSortMenu();
    });
    document.addEventListener('click', function (e) {
      if (!sortMenu.contains(e.target) && e.target !== sortBtn) closeSortMenu();
    });
  }

  function sortCards(by) {
    if (!grid) return;
    const sorted = cards.slice().sort(function (a, b) {
      switch (by) {
        case 'name':       return a.dataset.name.localeCompare(b.dataset.name);
        case 'age-young':  return parseInt(a.dataset.age, 10) - parseInt(b.dataset.age, 10);
        case 'age-old':    return parseInt(b.dataset.age, 10) - parseInt(a.dataset.age, 10);
        case 'popular':    return parseInt(b.dataset.popularity, 10) - parseInt(a.dataset.popularity, 10);
        case 'newest':
        default:           return parseInt(a.dataset.index, 10) - parseInt(b.dataset.index, 10);
      }
    });
    sorted.forEach(function (c) { grid.appendChild(c); });
  }

  document.querySelectorAll('.sort-option').forEach(function (opt) {
    opt.addEventListener('click', function () {
      sortCards(opt.dataset.sort);
      if (sortLabel) sortLabel.textContent = opt.textContent.trim();
      closeSortMenu();
    });
  });

  // ============ Heart save toggle ============
  const SAVE_KEY = 'bw_saved_profiles';
  let saved = [];
  try { saved = JSON.parse(localStorage.getItem(SAVE_KEY) || '[]'); } catch (e) { saved = []; }

  function persistSaved() {
    try { localStorage.setItem(SAVE_KEY, JSON.stringify(saved)); } catch (e) {}
  }

  function profileKeyOf(btn) {
    const card = btn.closest('[data-card]') || btn.closest('a');
    return card ? (card.dataset.name || card.getAttribute('href') || '') : '';
  }

  document.querySelectorAll('[data-save]').forEach(function (btn) {
    const key = profileKeyOf(btn);
    if (key && saved.indexOf(key) !== -1) {
      btn.setAttribute('aria-pressed', 'true');
      const svg = btn.querySelector('svg');
      if (svg) { svg.classList.remove('text-white'); svg.classList.add('text-red-500'); }
    }
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      const k = profileKeyOf(btn);
      if (!k) return;
      const svg = btn.querySelector('svg');
      const idx = saved.indexOf(k);
      if (idx === -1) {
        saved.push(k);
        btn.setAttribute('aria-pressed', 'true');
        if (svg) { svg.classList.remove('text-white'); svg.classList.add('text-red-500'); }
      } else {
        saved.splice(idx, 1);
        btn.setAttribute('aria-pressed', 'false');
        if (svg) { svg.classList.add('text-white'); svg.classList.remove('text-red-500'); }
      }
      persistSaved();
    });
  });

  // Pagination is now real (server-side ?page=N) — no JS interception needed
})();
</script>

<?= $this->endSection() ?>
