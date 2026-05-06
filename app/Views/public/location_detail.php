<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$zoneToneMap = [
  'north'   => ['tone'=>'red',     'label'=>'North'],
  'south'   => ['tone'=>'amber',   'label'=>'South'],
  'east'    => ['tone'=>'rose',    'label'=>'East'],
  'west'    => ['tone'=>'orange',  'label'=>'West'],
  'central' => ['tone'=>'emerald', 'label'=>'Central'],
];
$zone = $zoneToneMap[$location['zone']] ?? ['tone'=>'red', 'label'=>'Bangalore'];
$tone = $zone['tone'];

$toneFor = function (string $t): array {
  return match ($t) {
    'amber'  => ['accent'=>'bg-amber-500', 'text'=>'text-amber-300','heart'=>'bg-gradient-to-br from-amber-400 to-amber-600',  'glow'=>'shadow-amber-500/40'],
    'rose'   => ['accent'=>'bg-rose-500',  'text'=>'text-rose-300', 'heart'=>'bg-gradient-to-br from-rose-500 to-rose-600',    'glow'=>'shadow-rose-600/40'],
    'orange' => ['accent'=>'bg-orange-500','text'=>'text-orange-300','heart'=>'bg-gradient-to-br from-orange-500 to-red-500',  'glow'=>'shadow-orange-600/40'],
    default  => ['accent'=>'bg-red-500',   'text'=>'text-red-400',  'heart'=>'bg-gradient-to-br from-red-500 to-red-600',      'glow'=>'shadow-red-600/40'],
  };
};

// Photo collage thumbnails for hero (up to 6)
$collage = array_slice(array_filter(array_column($profiles, 'image')), 0, 6);
?>

<!-- ===== Breadcrumb ===== -->
<nav class="relative z-10 max-w-7xl mx-auto px-5 md:px-8 -mt-[60px] md:-mt-[88px] pt-[80px] md:pt-[110px] text-[11px] md:text-xs text-white/45 tracking-wider">
  <ol class="flex items-center gap-1.5 flex-wrap">
    <li><a href="<?= base_url('/') ?>" class="hover:text-white transition">Home</a></li>
    <li class="text-white/25">/</li>
    <li><a href="<?= base_url('location') ?>" class="hover:text-white transition">Location</a></li>
    <li class="text-white/25">/</li>
    <li class="text-white truncate"><?= esc($location['name']) ?></li>
  </ol>
</nav>

<!-- ===== HERO ===== -->
<section class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-14 overflow-hidden">

  <!-- Brand orbs only (clean header, no photo backdrop) -->
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[600px] h-[400px] rounded-full bg-<?= $tone ?>-500/15 blur-3xl"></div>
    <div class="absolute bottom-0 -right-20 w-72 h-72 rounded-full bg-amber-500/10 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <!-- Zone label -->
    <div class="inline-flex items-center gap-2.5 mb-4 md:mb-5">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-<?= $tone ?>-400"></span>
      <span class="text-[10px] md:text-xs tracking-[0.4em] text-<?= $tone ?>-300 uppercase font-bold">
        <?= esc($zone['label']) ?> Bangalore · Verified Area
      </span>
    </div>

    <!-- Massive area name -->
    <h1 class="font-display font-bold text-5xl sm:text-6xl md:text-7xl lg:text-8xl leading-[0.95] tracking-tight">
      <?= esc($location['name']) ?>.
    </h1>
    <p class="mt-4 md:mt-5 text-sm md:text-base text-white/65 leading-relaxed max-w-2xl">
      <?= count($profiles) ?>+ verified companions available in <?= esc($location['name']) ?> — incall, outcall, 24/7. Real photos, no surprises.
    </p>

    <!-- Stat passport -->
    <div class="mt-6 md:mt-8 grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 max-w-3xl">
      <?php
      $stats = [
        ['Profiles',     count($profiles) . '+',                                 $tone],
        ['Avg rating',   $avgRating ?: '—',                                      'amber'],
        ['Avg rate',     $avgRate    ?: '—',                                     'rose'],
        ['Reach time',   '30 min',                                               'emerald'],
      ];
      foreach ($stats as $s):
        [$label, $val, $sTone] = $s;
      ?>
        <div class="rounded-xl bg-white/[0.04] backdrop-blur ring-1 ring-white/10 px-3 py-3 md:px-4 md:py-4">
          <div class="text-[8.5px] md:text-[9px] tracking-[0.3em] font-bold text-<?= $sTone ?>-300 uppercase"><?= esc($label) ?></div>
          <div class="mt-1 font-display font-bold text-xl md:text-2xl text-white leading-none"><?= esc($val) ?></div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- CTAs -->
    <div class="mt-6 md:mt-8 flex flex-wrap items-center gap-3">
      <a href="<?= esc(site_whatsapp_link("Hi, I'd like an escort in " . $location['name'] . " tonight.")) ?>" target="_blank" rel="noopener"
         class="group inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-emerald-600 to-emerald-500 text-white text-xs md:text-sm font-bold tracking-[0.18em] uppercase shadow-lg shadow-emerald-600/40 hover:-translate-y-0.5 transition">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
        WhatsApp <?= esc($location['name']) ?>
      </a>
      <a href="#profiles" data-smooth-scroll
         class="inline-flex items-center gap-2 text-xs md:text-sm font-semibold tracking-[0.18em] uppercase text-white/65 hover:text-white transition">
        Browse profiles ↓
      </a>
    </div>
  </div>
</section>

<!-- ===== CATEGORIES IN THIS AREA ===== -->
<?php if (!empty($categoriesInArea)): ?>
<section class="relative bg-black text-white pt-6 pb-6 md:pt-8 md:pb-8 overflow-hidden">
  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-center gap-2.5 mb-4 md:mb-5">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
      <span class="text-[9px] md:text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Available types in <?= esc($location['name']) ?></span>
    </div>
    <div class="flex flex-wrap gap-2 md:gap-3">
      <?php foreach ($categoriesInArea as $cat):
        $color = $cat['color'] ?? 'red';
      ?>
        <a href="<?= base_url('category') ?>" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/[0.04] ring-1 ring-white/10 hover:ring-<?= $color ?>-400/40 hover:bg-white/[0.08] text-white/85 hover:text-white transition group">
          <span class="w-1.5 h-1.5 rounded-full bg-<?= $color ?>-500"></span>
          <span class="text-[12px] md:text-sm font-semibold tracking-tight"><?= esc($cat['name']) ?></span>
          <span class="text-[10px] font-mono text-white/45 group-hover:text-white/65"><?= $cat['total'] ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===== PROFILES IN THIS AREA · gallery card design ===== -->
<section id="profiles" class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-12 overflow-hidden scroll-mt-24">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute top-0 -right-32 w-[420px] h-[420px] rounded-full bg-red-600/10 blur-3xl"></div>
    <div class="absolute bottom-0 -left-32 w-[420px] h-[420px] rounded-full bg-amber-500/8 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-end justify-between gap-3 mb-5 md:mb-7">
      <div>
        <p class="text-[9px] md:text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Verified · Live now</p>
        <h2 class="font-display font-bold text-2xl md:text-4xl text-white leading-tight tracking-tight">
          <?= count($profiles) ?> companions, <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">in <?= esc($location['name']) ?></span>
        </h2>
      </div>
    </div>

    <?php if (empty($profiles)): ?>
      <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 px-5 py-12 text-center">
        <h3 class="font-display text-xl font-bold text-white">No profiles in this area yet</h3>
        <p class="mt-2 text-sm text-white/55">WhatsApp us and we'll find a match in a nearby area within minutes.</p>
        <a href="<?= esc(site_whatsapp_link("Looking for a companion in " . $location['name'] . " — please send options.")) ?>" target="_blank" rel="noopener"
           class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-emerald-600 to-emerald-500 text-white text-xs font-bold tracking-[0.18em] uppercase shadow-md shadow-emerald-600/40 hover:-translate-y-0.5 transition">
          WhatsApp us
        </a>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5 lg:gap-6">
        <?php foreach ($profiles as $i => $p): $tn = $toneFor($p['tone'] ?? 'red'); $badge = ($p['badge'] && $p['badge'] !== 'none') ? $p['badge'] : null; ?>
          <a href="<?= base_url('profile/' . $p['slug']) ?>"
             class="group relative aspect-[3/4] rounded-xl md:rounded-2xl overflow-hidden bg-black ring-1 ring-white/10 shadow-2xl shadow-black/60 transition-all duration-500 hover:-translate-y-1.5 hover:ring-white/30 hover:<?= $tn['glow'] ?>">
            <?php if ($p['image']): ?>
              <img src="<?= base_url($p['image']) ?>" alt="<?= esc($p['name']) ?>" loading="lazy" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <?php endif; ?>
            <div class="absolute inset-x-0 top-0 h-1/4 bg-gradient-to-b from-black/70 via-black/30 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 h-[60%] md:h-[65%] bg-gradient-to-t from-black via-black/85 via-30% to-transparent"></div>
            <div class="absolute -bottom-16 -left-12 w-48 h-48 rounded-full <?= $tn['accent'] ?> opacity-25 blur-3xl pointer-events-none"></div>
            <div class="hidden md:block absolute -top-5 -right-3 font-display font-bold leading-none select-none pointer-events-none text-[110px]"
                 style="-webkit-text-stroke: 1.5px rgba(255,255,255,0.13); color: transparent;">0<?= $i + 1 ?></div>

            <?php if ($badge): ?>
              <div class="absolute top-2 left-2 md:top-3.5 md:left-3.5 inline-flex items-center gap-1 bg-gradient-to-r from-red-600 to-red-500 ring-1 ring-amber-400/30 rounded-full px-2 md:px-2.5 py-0.5 shadow-lg shadow-red-600/40">
                <span class="w-1 h-1 md:w-1.5 md:h-1.5 rounded-full bg-amber-300 animate-pulse"></span>
                <span class="text-[7px] md:text-[9px] tracking-[0.25em] font-bold text-white"><?= esc($badge) ?></span>
              </div>
            <?php else: ?>
              <div class="absolute top-2 left-2 md:top-3.5 md:left-3.5 inline-flex items-center gap-1 bg-white/10 backdrop-blur-md ring-1 ring-white/20 rounded-full pl-1.5 pr-2.5 py-0.5">
                <span class="<?= $tn['accent'] ?> w-1 h-1 md:w-1.5 md:h-1.5 rounded-full"></span>
                <span class="text-[7px] md:text-[9px] tracking-[0.25em] font-bold text-white">Nº 0<?= $i + 1 ?></span>
              </div>
            <?php endif; ?>

            <?php if (!empty($p['is_verified'])): ?>
              <div class="hidden md:flex absolute top-1/2 -translate-y-1/2 right-0 <?= $tn['heart'] ?> py-2.5 px-1.5 rounded-l-md shadow-lg <?= $tn['glow'] ?> flex-col items-center gap-1">
                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                <span class="text-[8px] tracking-[0.3em] font-bold text-white" style="writing-mode: vertical-rl;">VERIFIED</span>
              </div>
            <?php endif; ?>

            <div class="absolute inset-x-2.5 md:inset-x-4 bottom-2.5 md:bottom-4">
              <span class="inline-flex items-center gap-1 px-1.5 md:px-2 py-0.5 rounded-full bg-white/10 backdrop-blur-md ring-1 ring-white/15 text-[8px] md:text-[9.5px] tracking-[0.18em] font-bold uppercase whitespace-nowrap <?= $tn['text'] ?>">
                <span class="<?= $tn['accent'] ?> w-1 h-1 rounded-full"></span>
                <?= esc($p['category_name'] ?? 'Verified') ?>
              </span>
              <h3 class="mt-1.5 md:mt-2.5 font-display font-bold leading-[0.95] tracking-tight text-white drop-shadow-2xl text-lg md:text-2xl lg:text-[1.7rem]"><?= esc($p['name']) ?></h3>
              <div class="mt-1.5 md:mt-2.5 flex items-center gap-1.5 md:gap-2">
                <span class="<?= $tn['accent'] ?> h-0.5 w-3 md:w-8 rounded-full flex-shrink-0"></span>
                <span class="text-[8.5px] md:text-[10px] font-mono font-bold <?= $tn['text'] ?>"><?= esc($p['age'] ?? '—') ?></span>
                <span class="text-white/30 text-[8.5px] md:text-[10px]">·</span>
                <span class="text-[8.5px] md:text-[10px] font-mono text-white/70 truncate"><?= esc($location['name']) ?></span>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ===== EDITORIAL ABOUT THE AREA ===== -->
<section class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-12 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute top-1/3 -left-24 w-72 h-72 rounded-full bg-<?= $tone ?>-500/8 blur-3xl"></div>
  </div>
  <div class="relative mx-auto max-w-3xl px-5 md:px-8">
    <div class="flex items-center gap-2.5 mb-3 md:mb-4">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-<?= $tone ?>-500 to-amber-400"></span>
      <span class="text-[9px] md:text-[10px] tracking-[0.4em] text-white/65 uppercase font-bold">A note about the area</span>
    </div>
    <h2 class="font-display font-bold text-2xl md:text-4xl text-white leading-[1.1] tracking-tight">
      Why <span class="bg-gradient-to-r from-<?= $tone ?>-500 to-amber-400 bg-clip-text text-transparent italic font-medium"><?= esc($location['name']) ?></span> works for an evening.
    </h2>
    <div class="mt-4 md:mt-5 space-y-3 text-[14px] md:text-base text-white/70 leading-[1.75]">
      <p>
        <?= esc($location['name']) ?> is one of <?= esc($zone['label']) ?> Bangalore's most-requested areas for discreet evenings. Hotels here have been processing late-night check-ins for years — staff don't blink, paperwork is minimal, and most lobbies have side entrances that keep things quiet.
      </p>
      <p>
        Reach time from <?= esc($location['name']) ?> to most other parts of the city is around 30–45 minutes outside of peak hours, which makes both incall and outcall easy. <?= count($profiles) ?> verified companions are currently listed for this area, with rates starting <?= $avgRate ? 'around ' . esc($avgRate) : 'on the lower end of the city average' ?>.
      </p>
    </div>
  </div>
</section>

<!-- ===== NEARBY AREAS ===== -->
<?php if (!empty($nearby)): ?>
<section class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-12 overflow-hidden">
  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-end justify-between gap-3 mb-5 md:mb-7">
      <div>
        <p class="text-[9px] md:text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Same zone</p>
        <h2 class="font-display font-bold text-2xl md:text-3xl lg:text-4xl text-white leading-tight tracking-tight">
          Nearby in <span class="bg-gradient-to-r from-<?= $tone ?>-500 to-amber-400 bg-clip-text text-transparent italic font-medium"><?= esc($zone['label']) ?> Bangalore</span>
        </h2>
      </div>
      <a href="<?= base_url('location') ?>" class="hidden sm:inline-flex items-center gap-2 text-[10px] md:text-xs tracking-[0.25em] uppercase font-bold text-white/65 hover:text-white transition">
        See all areas
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 md:gap-4">
      <?php foreach ($nearby as $n): ?>
        <a href="<?= base_url('location/' . $n['slug']) ?>"
           class="group relative rounded-xl bg-white/[0.03] ring-1 ring-white/10 hover:ring-<?= $tone ?>-400/40 hover:bg-white/[0.06] hover:-translate-y-0.5 transition-all p-3 md:p-4 text-center">
          <span class="font-display font-bold leading-none select-none text-4xl md:text-5xl block mb-1.5"
                style="-webkit-text-stroke: 1.5px rgba(255,255,255,0.18); color: transparent;">
            <?= esc(strtoupper(substr($n['name'], 0, 1))) ?>
          </span>
          <h3 class="font-display font-bold text-sm md:text-base text-white tracking-tight truncate"><?= esc($n['name']) ?></h3>
          <div class="mt-0.5 text-[9px] md:text-[10px] tracking-[0.2em] text-<?= $tone ?>-300 uppercase font-bold"><?= (int) ($n['total'] ?? 0) ?> profiles</div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?= $this->endSection() ?>
