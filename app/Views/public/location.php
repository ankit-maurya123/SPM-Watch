<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$zoneMeta = [
  'north'   => ['label' => 'North',   'tone' => 'red',     'sub' => 'Hebbal · Yelahanka · Sahakar'],
  'south'   => ['label' => 'South',   'tone' => 'amber',   'sub' => 'JP Nagar · Jayanagar · BTM'],
  'east'    => ['label' => 'East',    'tone' => 'rose',    'sub' => 'Whitefield · HSR · Marathahalli'],
  'west'    => ['label' => 'West',    'tone' => 'orange',  'sub' => 'Rajajinagar · Malleshwaram'],
  'central' => ['label' => 'Central', 'tone' => 'emerald', 'sub' => 'MG Road · Indiranagar · UB City'],
];
$toneStroke = [
  'red'=>'rgba(239,68,68,0.5)','amber'=>'rgba(251,191,36,0.5)',
  'rose'=>'rgba(251,113,133,0.5)','orange'=>'rgba(251,146,60,0.5)','emerald'=>'rgba(52,211,153,0.5)',
];
?>

<!-- ============================================================
     LOCATION LIST · Compass-zoned editorial directory
     ============================================================ -->

<!-- ===== HERO ===== -->
<section class="relative bg-black text-white -mt-[60px] md:-mt-[88px] pt-[80px] md:pt-[140px] pb-6 md:pb-10 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[600px] h-[400px] rounded-full bg-red-600/15 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-72 h-72 rounded-full bg-amber-500/10 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 rounded-full bg-rose-500/10 blur-3xl"></div>
  </div>
  <div class="pointer-events-none absolute inset-0 opacity-[0.04]" aria-hidden="true"
       style="background-image: linear-gradient(white 1px, transparent 1px), linear-gradient(90deg, white 1px, transparent 1px); background-size: 80px 80px;"></div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-center justify-between mb-4 md:mb-6">
      <div class="inline-flex items-center gap-2.5">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-red-500 to-amber-400"></span>
        <span class="text-[10px] md:text-xs tracking-[0.4em] text-white/65 font-light uppercase">Location Directory</span>
      </div>
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 ring-1 ring-emerald-400/30 text-[9px] md:text-[10px] tracking-[0.2em] font-bold text-emerald-300 uppercase">
        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
        Live · 24/7
      </span>
    </div>

    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5 md:gap-8">
      <div class="max-w-2xl">
        <h1 class="font-display font-bold text-3xl sm:text-4xl md:text-5xl lg:text-6xl leading-[1.05] tracking-tight">
          From Whitefield <span class="bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">to MG Road.</span>
        </h1>
        <p class="mt-3 md:mt-4 text-sm md:text-base text-white/60 leading-relaxed max-w-xl">
          <?= $totalLocations ?>+ Bangalore areas, mapped by compass zone. Tap any neighbourhood for verified companions in that area.
        </p>
      </div>
      <div class="flex items-end gap-5 md:gap-8 lg:gap-10 pl-0 lg:pl-6 lg:border-l lg:border-white/10">
        <div>
          <div class="font-display font-bold text-2xl md:text-3xl lg:text-4xl bg-gradient-to-br from-red-500 to-amber-400 bg-clip-text text-transparent leading-none"><?= $totalLocations ?><span class="text-lg md:text-xl">+</span></div>
          <div class="mt-1.5 text-[8px] md:text-[9px] tracking-[0.25em] text-white/55 uppercase font-bold">Areas</div>
        </div>
        <div>
          <div class="font-display font-bold text-2xl md:text-3xl lg:text-4xl bg-gradient-to-br from-red-500 to-amber-400 bg-clip-text text-transparent leading-none"><?= $totalProfiles ?><span class="text-lg md:text-xl">+</span></div>
          <div class="mt-1.5 text-[8px] md:text-[9px] tracking-[0.25em] text-white/55 uppercase font-bold">Profiles</div>
        </div>
        <div>
          <div class="font-display font-bold text-2xl md:text-3xl lg:text-4xl bg-gradient-to-br from-red-500 to-amber-400 bg-clip-text text-transparent leading-none">30<span class="text-lg md:text-xl">m</span></div>
          <div class="mt-1.5 text-[8px] md:text-[9px] tracking-[0.25em] text-white/55 uppercase font-bold">Reach time</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== ZONE SECTIONS ===== -->
<?php foreach ($zoneMeta as $zoneKey => $meta):
  $zoneLocs = $zones[$zoneKey] ?? [];
  if (empty($zoneLocs)) continue;
  $tone = $meta['tone'];
?>
<section class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-12 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute top-1/3 -left-24 w-72 h-72 rounded-full bg-<?= $tone ?>-500/10 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">

    <!-- Zone header -->
    <div class="flex items-end gap-4 mb-6 md:mb-8 pb-4 md:pb-5 border-b border-white/10">
      <span class="font-display font-bold leading-none select-none pointer-events-none text-[110px] md:text-[180px] lg:text-[220px]"
            style="-webkit-text-stroke: 2px <?= $toneStroke[$tone] ?? 'rgba(239,68,68,0.5)' ?>; color: transparent; line-height: 0.85;">
        <?= esc(strtoupper(substr($zoneKey, 0, 1))) ?>
      </span>
      <div class="pb-2 md:pb-4 flex-1 min-w-0">
        <div class="flex items-center gap-2 mb-1">
          <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-<?= $tone ?>-400"></span>
          <span class="text-[9px] md:text-[10px] tracking-[0.4em] text-<?= $tone ?>-300 uppercase font-bold">Zone · <?= count($zoneLocs) ?> areas</span>
        </div>
        <h2 class="font-display font-bold text-2xl md:text-4xl lg:text-5xl text-white leading-[1.05] tracking-tight">
          <?= esc($meta['label']) ?> <span class="bg-gradient-to-r from-<?= $tone ?>-500 to-amber-400 bg-clip-text text-transparent italic font-medium">Bangalore.</span>
        </h2>
        <p class="mt-1 md:mt-2 text-[12px] md:text-sm text-white/55"><?= esc($meta['sub']) ?></p>
      </div>
    </div>

    <!-- Numbered editorial area cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4">
      <?php foreach ($zoneLocs as $idx => $loc): ?>
        <a href="<?= base_url('location/' . $loc['slug']) ?>"
           class="group relative flex items-stretch gap-3 md:gap-4 rounded-xl bg-white/[0.03] ring-1 ring-white/10 hover:ring-<?= $tone ?>-400/40 hover:bg-white/[0.06] hover:-translate-y-0.5 transition-all duration-300 p-3 md:p-4 overflow-hidden">

          <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full bg-<?= $tone ?>-500/15 blur-2xl pointer-events-none"></div>

          <!-- Numbered serif index -->
          <div class="font-display font-bold text-3xl md:text-4xl text-white/30 group-hover:text-<?= $tone ?>-300 leading-none transition-colors flex-shrink-0 w-10 md:w-12 pt-0.5">
            <?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?>
          </div>

          <!-- Main info -->
          <div class="flex-1 min-w-0">
            <h3 class="font-display font-bold text-lg md:text-xl text-white leading-tight tracking-tight truncate"><?= esc($loc['name']) ?></h3>
            <div class="mt-0.5 flex items-center gap-1.5 text-[10px] tracking-[0.2em] text-<?= $tone ?>-300 uppercase font-bold">
              <span class="w-1 h-1 rounded-full bg-<?= $tone ?>-400"></span>
              <?= $loc['total'] ?> profiles
            </div>
            <div class="mt-1 text-[10px] text-white/35 font-mono truncate">/<?= esc($loc['slug']) ?></div>
          </div>

          <!-- Sample profile thumb stack -->
          <?php if (!empty($loc['samples'])): ?>
            <div class="hidden md:flex items-center -space-x-2 flex-shrink-0">
              <?php foreach (array_slice($loc['samples'], 0, 3) as $s): ?>
                <div class="w-9 h-9 rounded-full overflow-hidden ring-2 ring-black bg-neutral-800">
                  <img src="<?= base_url($s) ?>" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <!-- Arrow -->
          <div class="flex items-center flex-shrink-0">
            <span class="inline-flex w-8 h-8 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 text-white/55 group-hover:bg-<?= $tone ?>-500/25 group-hover:ring-<?= $tone ?>-400/40 group-hover:text-<?= $tone ?>-200 transition">
              <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

<!-- ===== TRUST + CTA ===== -->
<section class="relative bg-black text-white pt-6 pb-10 md:pt-10 md:pb-16 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[400px] rounded-full bg-red-600/10 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-3xl px-5 md:px-8 text-center">
    <div class="inline-flex items-center gap-2.5 mb-3 md:mb-4">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-red-500"></span>
      <span class="text-[10px] md:text-xs tracking-[0.4em] text-white/65 font-light uppercase">Citywide</span>
      <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-amber-400"></span>
    </div>
    <h2 class="font-display font-bold text-3xl sm:text-4xl md:text-5xl leading-[1.05] tracking-tight">
      Anywhere in <span class="bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">Bangalore.</span>
    </h2>
    <p class="mt-4 text-sm md:text-base text-white/65 leading-relaxed max-w-xl mx-auto">
      Don't see your area? WhatsApp us — we cover every neighbourhood in the city, even the ones not on this list.
    </p>
    <div class="mt-6 md:mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
      <a href="<?= esc(site_whatsapp_link("Hi, I'd like an escort in my area in Bangalore.")) ?>" target="_blank" rel="noopener"
         class="group inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-gradient-to-r from-emerald-600 via-emerald-500 to-emerald-600 text-white text-xs md:text-sm font-bold tracking-[0.18em] uppercase shadow-lg shadow-emerald-600/40 hover:-translate-y-0.5 transition-all">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
        WhatsApp my area
      </a>
      <a href="<?= base_url('gallery') ?>"
         class="inline-flex items-center gap-2 text-xs md:text-sm font-semibold tracking-[0.18em] uppercase text-white/65 hover:text-white transition">
        Browse all profiles
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
