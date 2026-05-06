<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$colorStroke = [
  'red'=>'rgba(239,68,68,0.5)','amber'=>'rgba(251,191,36,0.5)',
  'rose'=>'rgba(251,113,133,0.5)','orange'=>'rgba(251,146,60,0.5)',
  'emerald'=>'rgba(52,211,153,0.5)','sky'=>'rgba(56,189,248,0.5)',
];
?>

<!-- ============================================================
     CATEGORY LIST · editorial type directory
     ============================================================ -->

<!-- ===== HERO ===== -->
<section class="relative bg-black text-white -mt-[60px] md:-mt-[88px] pt-[80px] md:pt-[140px] pb-6 md:pb-10 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[600px] h-[400px] rounded-full bg-red-600/15 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-72 h-72 rounded-full bg-amber-500/10 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 rounded-full bg-rose-500/10 blur-3xl"></div>
  </div>
  <div class="pointer-events-none absolute inset-0 opacity-[0.04]" aria-hidden="true"
       style="background-image: linear-gradient(135deg, white 1px, transparent 1px); background-size: 80px 80px;"></div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-center justify-between mb-4 md:mb-6">
      <div class="inline-flex items-center gap-2.5">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-red-500 to-amber-400"></span>
        <span class="text-[10px] md:text-xs tracking-[0.4em] text-white/65 font-light uppercase">Type Directory</span>
      </div>
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 ring-1 ring-emerald-400/30 text-[9px] md:text-[10px] tracking-[0.2em] font-bold text-emerald-300 uppercase">
        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
        <?= $totalCategories ?> Live Types
      </span>
    </div>

    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5 md:gap-8">
      <div class="max-w-2xl">
        <h1 class="font-display font-bold text-3xl sm:text-4xl md:text-5xl lg:text-6xl leading-[1.05] tracking-tight">
          Pick your <span class="bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">type.</span>
        </h1>
        <p class="mt-3 md:mt-4 text-sm md:text-base text-white/60 leading-relaxed max-w-xl">
          <?= $totalCategories ?> verified categories — VIP, Russian, Housewife, Air Hostess, Model, and many more. Tap any type to see who's available right now.
        </p>
      </div>
      <div class="flex items-end gap-5 md:gap-8 lg:gap-10 pl-0 lg:pl-6 lg:border-l lg:border-white/10">
        <div>
          <div class="font-display font-bold text-2xl md:text-3xl lg:text-4xl bg-gradient-to-br from-red-500 to-amber-400 bg-clip-text text-transparent leading-none"><?= $totalCategories ?></div>
          <div class="mt-1.5 text-[8px] md:text-[9px] tracking-[0.25em] text-white/55 uppercase font-bold">Types</div>
        </div>
        <div>
          <div class="font-display font-bold text-2xl md:text-3xl lg:text-4xl bg-gradient-to-br from-red-500 to-amber-400 bg-clip-text text-transparent leading-none"><?= $totalProfiles ?><span class="text-lg md:text-xl">+</span></div>
          <div class="mt-1.5 text-[8px] md:text-[9px] tracking-[0.25em] text-white/55 uppercase font-bold">Profiles</div>
        </div>
        <div>
          <div class="font-display font-bold text-2xl md:text-3xl lg:text-4xl bg-gradient-to-br from-red-500 to-amber-400 bg-clip-text text-transparent leading-none">100<span class="text-lg md:text-xl">%</span></div>
          <div class="mt-1.5 text-[8px] md:text-[9px] tracking-[0.25em] text-white/55 uppercase font-bold">Verified</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== FEATURED · TOP 3 CATEGORIES (image-overlay style) ===== -->
<?php if (!empty($featured)): ?>
<section class="relative bg-black text-white pt-6 pb-8 md:pt-8 md:pb-10 overflow-hidden">
  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-end justify-between gap-3 mb-5 md:mb-7">
      <div>
        <p class="text-[9px] md:text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Most viewed</p>
        <h2 class="font-display font-bold text-2xl md:text-3xl lg:text-4xl text-white leading-tight tracking-tight">
          Top three <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">tonight.</span>
        </h2>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 md:gap-5">
      <?php foreach ($featured as $i => $f): $color = $f['color'] ?? 'red'; ?>
        <a href="<?= base_url('category/' . $f['slug']) ?>"
           class="group relative aspect-[16/10] md:aspect-[3/4] rounded-2xl overflow-hidden ring-1 ring-white/10 hover:ring-<?= $color ?>-400/40 hover:-translate-y-1 transition-all shadow-2xl shadow-black/60 bg-gradient-to-br from-<?= $color ?>-900/40 to-black">

          <!-- Stack of profile photos as backdrop -->
          <?php if (!empty($f['samples'])): ?>
            <?php $img = $f['samples'][0]; ?>
            <img src="<?= base_url($img) ?>" alt="" loading="lazy"
                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
          <?php endif; ?>

          <!-- Heavy gradient -->
          <div class="absolute inset-0 bg-gradient-to-t from-black via-black/70 to-black/20"></div>
          <div class="absolute inset-0 bg-gradient-to-br from-<?= $color ?>-900/40 via-transparent to-transparent"></div>

          <!-- Big number watermark -->
          <span class="absolute top-4 right-4 font-display font-bold leading-none text-[100px] md:text-[140px] select-none pointer-events-none"
                style="-webkit-text-stroke: 1.5px <?= $colorStroke[$color] ?? 'rgba(239,68,68,0.4)' ?>; color: transparent;">0<?= $i + 1 ?></span>

          <!-- Bottom content -->
          <div class="absolute inset-x-4 bottom-4 md:inset-x-6 md:bottom-6">
            <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-<?= $color ?>-500/25 backdrop-blur ring-1 ring-<?= $color ?>-400/30 text-[9px] md:text-[10px] tracking-[0.25em] font-bold text-<?= $color ?>-200 uppercase mb-2">
              <span class="w-1.5 h-1.5 rounded-full bg-<?= $color ?>-400"></span>
              <?= $f['total'] ?> profiles
            </div>
            <h3 class="font-display font-bold text-2xl md:text-3xl lg:text-4xl text-white leading-tight tracking-tight"><?= esc($f['name']) ?></h3>
            <?php if (!empty($f['description'])): ?>
              <p class="mt-1.5 text-[12px] md:text-sm text-white/70 line-clamp-2 max-w-md"><?= esc($f['description']) ?></p>
            <?php endif; ?>

            <div class="mt-3 inline-flex items-center gap-2 text-[10px] md:text-xs tracking-[0.25em] uppercase font-bold text-white">
              Browse
              <span class="inline-flex w-7 h-7 md:w-8 md:h-8 items-center justify-center rounded-full bg-white/15 backdrop-blur ring-1 ring-white/25 group-hover:bg-<?= $color ?>-500 group-hover:ring-<?= $color ?>-300/50 transition-all group-hover:translate-x-0.5">
                <svg class="w-3 h-3 md:w-3.5 md:h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
              </span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===== ALL CATEGORIES · numbered editorial grid ===== -->
<section class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-12 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute top-1/3 -right-32 w-96 h-96 rounded-full bg-amber-500/8 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-end justify-between gap-3 mb-5 md:mb-7">
      <div>
        <p class="text-[9px] md:text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">All types</p>
        <h2 class="font-display font-bold text-2xl md:text-3xl lg:text-4xl text-white leading-tight tracking-tight">
          The full <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">menu.</span>
        </h2>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4">
      <?php foreach ($categories as $idx => $cat): $color = $cat['color'] ?? 'red'; ?>
        <a href="<?= base_url('category/' . $cat['slug']) ?>"
           class="group relative flex items-stretch gap-3 md:gap-4 rounded-xl bg-white/[0.03] ring-1 ring-white/10 hover:ring-<?= $color ?>-400/40 hover:bg-white/[0.06] hover:-translate-y-0.5 transition-all duration-300 p-3 md:p-4 overflow-hidden">

          <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full bg-<?= $color ?>-500/15 blur-2xl pointer-events-none"></div>

          <!-- Numbered serif index -->
          <div class="font-display font-bold text-3xl md:text-4xl text-white/30 group-hover:text-<?= $color ?>-300 leading-none transition-colors flex-shrink-0 w-10 md:w-12 pt-0.5">
            <?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?>
          </div>

          <!-- Main info -->
          <div class="flex-1 min-w-0">
            <h3 class="font-display font-bold text-lg md:text-xl text-white leading-tight tracking-tight truncate"><?= esc($cat['name']) ?></h3>
            <div class="mt-0.5 flex items-center gap-1.5 text-[10px] tracking-[0.2em] text-<?= $color ?>-300 uppercase font-bold">
              <span class="w-1 h-1 rounded-full bg-<?= $color ?>-400"></span>
              <?= (int) $cat['total'] ?> profiles
            </div>
            <?php if (!empty($cat['description'])): ?>
              <p class="mt-1 text-[11px] md:text-[12px] text-white/55 line-clamp-2 leading-snug"><?= esc($cat['description']) ?></p>
            <?php else: ?>
              <div class="mt-1 text-[10px] text-white/35 font-mono truncate">/<?= esc($cat['slug']) ?></div>
            <?php endif; ?>
          </div>

          <!-- Sample profile thumb stack -->
          <?php if (!empty($cat['samples'])): ?>
            <div class="hidden md:flex items-center -space-x-2 flex-shrink-0">
              <?php foreach (array_slice($cat['samples'], 0, 3) as $s): ?>
                <div class="w-9 h-9 rounded-full overflow-hidden ring-2 ring-black bg-neutral-800">
                  <img src="<?= base_url($s) ?>" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <!-- Arrow -->
          <div class="flex items-center flex-shrink-0">
            <span class="inline-flex w-8 h-8 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 text-white/55 group-hover:bg-<?= $color ?>-500/25 group-hover:ring-<?= $color ?>-400/40 group-hover:text-<?= $color ?>-200 transition">
              <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== CTA ===== -->
<section class="relative bg-black text-white pt-6 pb-10 md:pt-10 md:pb-16 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[400px] rounded-full bg-red-600/10 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-3xl px-5 md:px-8 text-center">
    <div class="inline-flex items-center gap-2.5 mb-3 md:mb-4">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-red-500"></span>
      <span class="text-[10px] md:text-xs tracking-[0.4em] text-white/65 font-light uppercase">Custom request</span>
      <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-amber-400"></span>
    </div>
    <h2 class="font-display font-bold text-3xl sm:text-4xl md:text-5xl leading-[1.05] tracking-tight">
      Looking for a <span class="bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">specific type?</span>
    </h2>
    <p class="mt-4 text-sm md:text-base text-white/65 leading-relaxed max-w-xl mx-auto">
      Height, build, ethnicity, age, language — tell us on WhatsApp. We'll send 3 matching profiles within 5 minutes.
    </p>
    <div class="mt-6 md:mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
      <a href="<?= esc(site_whatsapp_link("Hi, I'm looking for a specific type of companion in Bangalore.")) ?>" target="_blank" rel="noopener"
         class="group inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-gradient-to-r from-emerald-600 via-emerald-500 to-emerald-600 text-white text-xs md:text-sm font-bold tracking-[0.18em] uppercase shadow-lg shadow-emerald-600/40 hover:-translate-y-0.5 transition-all">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
        Tell us your match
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
