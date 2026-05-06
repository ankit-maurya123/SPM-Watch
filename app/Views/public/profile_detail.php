<?php
$flashSuccess = session()->getFlashdata('success');
$flashError   = session()->getFlashdata('error');

// JSON-LD structured data for SEO
$schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Person',
    'name'        => $profile['name'],
    'image'       => $profile['image'] ? base_url($profile['image']) : null,
    'description' => $profile['description'] ?? '',
    'address'     => [
        '@type'           => 'PostalAddress',
        'addressLocality' => $profile['location_name'] ?? 'Bangalore',
        'addressRegion'   => 'Karnataka',
        'addressCountry'  => 'IN',
    ],
];
if ($review['total'] > 0) {
    $schema['aggregateRating'] = [
        '@type'       => 'AggregateRating',
        'ratingValue' => (string) $review['avg'],
        'reviewCount' => (string) $review['total'],
        'bestRating'  => '5',
    ];
}
$seo['schema']  = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
$seo['og_type'] = 'profile';

// WhatsApp number — profile-specific overrides global setting
helper('site');
$whatsapp = $profile['whatsapp'] ?: site_setting('whatsapp', '919999999999');
$waLink   = 'https://wa.me/' . preg_replace('/\D/', '', (string) $whatsapp) . '?text=' . urlencode("Hi, I'm interested in " . $profile['name'] . "'s profile on " . site_setting('site_name', 'BangaloreWeb') . ".");

$tone     = $profile['tone'] ?? 'red';
$toneText = ['amber'=>'text-amber-300','rose'=>'text-rose-300','orange'=>'text-orange-300'][$tone] ?? 'text-red-300';
$toneAcc  = ['amber'=>'bg-amber-500','rose'=>'bg-rose-500','orange'=>'bg-orange-500'][$tone] ?? 'bg-red-500';

// Reusable theme palette · same map as gallery/home cards
$toneFor = function (string $t): array {
  return match ($t) {
    'amber'  => ['accent'=>'bg-amber-500', 'text'=>'text-amber-300','heart'=>'bg-gradient-to-br from-amber-400 to-amber-600',  'glow'=>'shadow-amber-500/40'],
    'rose'   => ['accent'=>'bg-rose-500',  'text'=>'text-rose-300', 'heart'=>'bg-gradient-to-br from-rose-500 to-rose-600',    'glow'=>'shadow-rose-600/40'],
    'orange' => ['accent'=>'bg-orange-500','text'=>'text-orange-300','heart'=>'bg-gradient-to-br from-orange-500 to-red-500',  'glow'=>'shadow-orange-600/40'],
    default  => ['accent'=>'bg-red-500',   'text'=>'text-red-400',  'heart'=>'bg-gradient-to-br from-red-500 to-red-600',      'glow'=>'shadow-red-600/40'],
  };
};
?>
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- ============================================================
     PROFILE DETAIL · Hero + Gallery + Info + Reviews + Top 5
     ============================================================ -->

<!-- ===== Breadcrumb ===== -->
<nav class="relative z-10 max-w-7xl mx-auto px-5 md:px-8 -mt-[60px] md:-mt-[88px] pt-[80px] md:pt-[110px] text-[11px] md:text-xs text-white/45 tracking-wider">
  <ol class="flex items-center gap-1.5 flex-wrap">
    <li><a href="<?= base_url('/') ?>" class="hover:text-white transition">Home</a></li>
    <li class="text-white/25">/</li>
    <li><a href="<?= base_url('gallery') ?>" class="hover:text-white transition">Gallery</a></li>
    <?php if (!empty($profile['category_slug'])): ?>
      <li class="text-white/25">/</li>
      <li><a href="<?= base_url('category/' . $profile['category_slug']) ?>" class="hover:text-white transition"><?= esc($profile['category_name']) ?></a></li>
    <?php endif; ?>
    <li class="text-white/25">/</li>
    <li class="text-white truncate"><?= esc($profile['name']) ?></li>
  </ol>
</nav>

<!-- ===== HERO ===== -->
<section class="relative bg-black text-white pt-8 pb-6 md:pt-14 md:pb-12 overflow-hidden">
  <!-- Blurred backdrop from main image -->
  <?php if ($profile['image']): ?>
    <div class="pointer-events-none absolute inset-0 opacity-25" aria-hidden="true">
      <img src="<?= base_url($profile['image']) ?>" alt="" class="w-full h-full object-cover blur-3xl scale-110">
      <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/85 to-black"></div>
    </div>
  <?php endif; ?>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 md:gap-8">

      <!-- Photo column · CIRCULAR ORBIT (main circle + thumbs in a ring) -->
      <div class="lg:col-span-5 xl:col-span-5">
        <?php
          // Up to 8 thumbnails orbiting around the main circle
          $thumbs = array_slice($gallery, 0, min(8, count($gallery)));
          $N      = count($thumbs);
        ?>
        <div class="relative aspect-square max-w-[480px] mx-auto select-none">

          <!-- Decorative orbits (concentric dashed + soft halo) -->
          <div class="pointer-events-none absolute inset-[1%] rounded-full border border-dashed border-white/10" aria-hidden="true"></div>
          <div class="pointer-events-none absolute inset-[10%] rounded-full bg-gradient-to-br from-red-500/15 via-amber-400/10 to-transparent blur-md" aria-hidden="true"></div>
          <div class="pointer-events-none absolute inset-[14%] rounded-full border border-white/[0.07]" aria-hidden="true"></div>

          <!-- Main center circle -->
          <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[62%] aspect-square rounded-full overflow-hidden ring-2 ring-amber-400/40 shadow-[0_0_60px_-10px_rgba(239,68,68,0.6)] shadow-red-600/40 bg-neutral-900 z-10">
            <?php if ($profile['image']): ?>
              <img id="heroImage" src="<?= base_url($profile['image']) ?>" alt="<?= esc($profile['name']) ?>" loading="eager"
                   class="absolute inset-0 w-full h-full object-cover cursor-zoom-in transition-transform duration-500 hover:scale-105"
                   onclick="openLightbox(this.src)">
            <?php else: ?>
              <div class="absolute inset-0 bg-gradient-to-br from-red-500/30 to-amber-400/20 flex items-center justify-center">
                <span class="font-display text-7xl text-white/40 font-bold"><?= esc(strtoupper(substr($profile['name'], 0, 1))) ?></span>
              </div>
            <?php endif; ?>

            <!-- Bottom glass strip with rating + views inside the main circle -->
            <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-black/85 via-black/40 to-transparent pointer-events-none"></div>
            <div class="absolute inset-x-3 bottom-3 flex items-center justify-between gap-1.5">
              <div class="flex items-center gap-1 bg-black/45 backdrop-blur ring-1 ring-white/20 rounded-full px-2 py-0.5">
                <svg class="w-3 h-3 text-amber-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.6 7.6H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.5 2.4-7.4L2 9.6h7.4z"/></svg>
                <span class="text-[10px] tracking-wider font-semibold text-white"><?= $review['avg'] ?: '—' ?></span>
              </div>
              <div class="flex items-center gap-1 bg-black/45 backdrop-blur ring-1 ring-white/20 rounded-full px-2 py-0.5">
                <svg class="w-3 h-3 text-white/85" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                <span class="text-[10px] tracking-wider font-semibold text-white"><?= number_format((int) $profile['views']) ?></span>
              </div>
            </div>
          </div>

          <!-- Floating badges anchored to corners of the container -->
          <?php if ($profile['badge'] && $profile['badge'] !== 'none'): ?>
            <span class="absolute top-1 left-1 z-20 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-gradient-to-r from-red-600 to-red-500 ring-1 ring-amber-400/40 text-white text-[10px] tracking-[0.25em] font-bold shadow-lg shadow-red-600/40">
              <span class="w-1.5 h-1.5 rounded-full bg-amber-300 animate-pulse"></span>
              <?= esc($profile['badge']) ?>
            </span>
          <?php endif; ?>
          <?php if ($profile['is_verified']): ?>
            <span class="absolute top-1 right-1 z-20 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-500/95 backdrop-blur ring-1 ring-emerald-300/50 text-emerald-950 text-[10px] tracking-[0.2em] font-bold shadow">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
              VERIFIED
            </span>
          <?php endif; ?>

          <!-- Orbiting thumbnail circles · positioned by trigonometry -->
          <?php if ($N > 1): foreach ($thumbs as $i => $imgPath):
            $angle = -90 + ($i * 360 / $N);   // start at top of circle
            $rad   = deg2rad($angle);
            $x     = 50 + 46 * cos($rad);
            $y     = 50 + 46 * sin($rad);
          ?>
            <button type="button"
                    onclick="setHero('<?= esc(base_url($imgPath), 'js') ?>')"
                    class="absolute -translate-x-1/2 -translate-y-1/2 group w-[18%] aspect-square rounded-full overflow-hidden ring-2 ring-white/25 hover:ring-amber-400/80 hover:scale-110 transition-all duration-300 shadow-lg shadow-black/70 z-20 bg-neutral-900"
                    style="top: <?= $y ?>%; left: <?= $x ?>%;"
                    aria-label="Photo <?= $i + 1 ?>">
              <img src="<?= base_url($imgPath) ?>" alt=""
                   class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                   loading="lazy">
              <span class="absolute inset-0 ring-1 ring-inset ring-white/15 rounded-full pointer-events-none"></span>
            </button>
          <?php endforeach; endif; ?>
        </div>

        <!-- Caption under orbit -->
        <p class="mt-4 text-center text-[10px] md:text-[11px] tracking-[0.3em] uppercase font-bold text-white/45">
          <?php if ($N > 1): ?>
            <?= $N ?> photos · tap any thumbnail to swap
          <?php else: ?>
            Click main image to enlarge
          <?php endif; ?>
        </p>
      </div>

      <!-- Info column -->
      <div class="lg:col-span-7 xl:col-span-7">
        <div class="flex items-center gap-2 flex-wrap mb-3">
          <?php if ($profile['category_name']): ?>
            <a href="<?= base_url('category/' . $profile['category_slug']) ?>"
               class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/10 backdrop-blur ring-1 ring-white/20 text-[10px] md:text-[11px] tracking-[0.25em] font-bold uppercase <?= $toneText ?> hover:bg-white/15 transition">
              <span class="<?= $toneAcc ?> w-1 h-1 rounded-full"></span>
              <?= esc($profile['category_name']) ?>
            </a>
          <?php endif; ?>
          <?php if ($profile['location_name']): ?>
            <a href="<?= base_url('location') ?>" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/5 ring-1 ring-white/10 text-[10px] md:text-[11px] tracking-wider font-semibold text-white/75 hover:text-white transition">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <?= esc($profile['location_name']) ?>
            </a>
          <?php endif; ?>
        </div>

        <h1 class="font-display font-bold text-4xl sm:text-5xl md:text-6xl text-white leading-[1.02] tracking-tight">
          <?= esc($profile['name']) ?>
          <?php if ($profile['age']): ?>
            <span class="text-amber-300 italic font-medium">, <?= (int) $profile['age'] ?></span>
          <?php endif; ?>
        </h1>

        <!-- Star rating row -->
        <div class="mt-3 md:mt-4 flex items-center gap-3 flex-wrap">
          <div class="flex items-center gap-0.5">
            <?php for ($i = 1; $i <= 5; $i++): $filled = $i <= round($review['avg']); ?>
              <svg class="w-4 h-4 md:w-5 md:h-5 <?= $filled ? 'text-amber-400' : 'text-white/15' ?>" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.6 7.6H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.5 2.4-7.4L2 9.6h7.4z"/></svg>
            <?php endfor; ?>
          </div>
          <span class="text-sm font-semibold text-white"><?= $review['avg'] ?: 'New' ?></span>
          <span class="text-white/30">·</span>
          <a href="#reviews" data-smooth-scroll class="text-xs tracking-wider text-white/65 hover:text-white transition"><?= $review['total'] ?> review<?= $review['total'] === 1 ? '' : 's' ?></a>
          <?php if ($profile['is_verified']): ?>
            <span class="text-white/30">·</span>
            <span class="inline-flex items-center gap-1 text-[11px] tracking-wider text-emerald-300 font-semibold">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6l8-4z"/><path d="M9 12l2 2 4-4"/></svg>
              ID Verified
            </span>
          <?php endif; ?>
        </div>

        <!-- Quick spec strip -->
        <div class="mt-5 md:mt-6 grid grid-cols-2 sm:grid-cols-4 gap-3">
          <?php
          $specs = [
            ['Age',       $profile['age'] ? $profile['age'] . ' yrs' : '—'],
            ['Height',    $profile['height']    ?: '—'],
            ['Ethnicity', $profile['ethnicity'] ?: '—'],
            ['Rate',      $profile['rate']      ?: '—'],
          ];
          foreach ($specs as $s): ?>
            <div class="rounded-xl bg-white/[0.03] ring-1 ring-white/10 px-3 py-2.5">
              <div class="text-[9px] tracking-[0.25em] font-bold text-white/45 uppercase"><?= esc($s[0]) ?></div>
              <div class="mt-0.5 font-display text-base md:text-lg font-bold text-white truncate"><?= esc($s[1]) ?></div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Description -->
        <?php if (!empty($profile['description'])): ?>
          <p class="mt-5 md:mt-6 text-[14px] md:text-base text-white/75 leading-relaxed max-w-2xl">
            <?= nl2br(esc($profile['description'])) ?>
          </p>
        <?php endif; ?>

        <!-- Action buttons -->
        <div class="mt-6 md:mt-7 flex flex-wrap gap-3">
          <a href="<?= esc($waLink) ?>" target="_blank" rel="noopener"
             class="group inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-gradient-to-r from-emerald-600 via-emerald-500 to-emerald-600 text-white text-xs md:text-sm font-bold tracking-[0.18em] uppercase shadow-lg shadow-emerald-600/40 hover:-translate-y-0.5 transition-all">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/></svg>
            WhatsApp Now
          </a>
          <?php if ($profile['phone']): ?>
            <a href="tel:<?= esc(preg_replace('/\s/','',$profile['phone'])) ?>"
               class="group inline-flex items-center gap-2 px-5 py-3 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs md:text-sm font-bold tracking-[0.18em] uppercase shadow-lg shadow-red-600/40 hover:-translate-y-0.5 transition-all">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
              Call
            </a>
          <?php endif; ?>
          <button type="button" onclick="copyShareLink(this)" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white/5 ring-1 ring-white/15 text-white/85 text-xs md:text-sm font-bold tracking-[0.18em] uppercase hover:bg-white/10 hover:text-white transition">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
            Share
          </button>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ===== REVIEWS ===== -->
<section id="reviews" class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-12 overflow-hidden scroll-mt-24">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-20 -left-20 w-80 h-80 rounded-full bg-amber-500/12 blur-3xl"></div>
    <div class="absolute -bottom-20 -right-20 w-80 h-80 rounded-full bg-red-600/10 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">

    <div class="text-center max-w-2xl mx-auto mb-7 md:mb-10">
      <div class="inline-flex items-center gap-2.5 mb-3">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-red-500"></span>
        <span class="text-[10px] tracking-[0.4em] text-white/65 font-light uppercase">Reviews & ratings</span>
        <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-amber-400"></span>
      </div>
      <h2 class="font-display font-bold text-3xl md:text-4xl lg:text-5xl leading-[1.05] tracking-tight">
        What clients <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">are saying.</span>
      </h2>
    </div>

    <!-- Rating overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-6 mb-8 md:mb-10">

      <!-- Big avg score -->
      <div class="rounded-2xl bg-gradient-to-br from-amber-500/20 to-red-500/10 ring-1 ring-amber-400/25 p-6 text-center">
        <div class="font-display font-bold text-6xl md:text-7xl bg-gradient-to-br from-amber-300 to-red-400 bg-clip-text text-transparent leading-none">
          <?= $review['avg'] ?: '—' ?>
        </div>
        <div class="mt-3 flex items-center justify-center gap-0.5">
          <?php for ($i = 1; $i <= 5; $i++): $filled = $i <= round($review['avg']); ?>
            <svg class="w-5 h-5 <?= $filled ? 'text-amber-400' : 'text-white/15' ?>" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.6 7.6H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.5 2.4-7.4L2 9.6h7.4z"/></svg>
          <?php endfor; ?>
        </div>
        <div class="mt-2 text-[10px] tracking-[0.3em] text-white/60 uppercase font-bold">Based on <?= $review['total'] ?> review<?= $review['total'] === 1 ? '' : 's' ?></div>
      </div>

      <!-- Distribution bars -->
      <div class="md:col-span-2 rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 md:p-6">
        <div class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-3">Star breakdown</div>
        <ul class="space-y-2">
          <?php for ($s = 5; $s >= 1; $s--): $cnt = $review['dist'][$s] ?? 0; $pct = $review['total'] ? round($cnt / $review['total'] * 100) : 0; ?>
            <li class="flex items-center gap-3">
              <span class="text-[11px] font-bold text-white/85 w-6"><?= $s ?> ★</span>
              <div class="relative flex-1 h-2 rounded-full bg-white/5 overflow-hidden">
                <div class="absolute inset-y-0 left-0 bg-gradient-to-r from-amber-400 to-red-500 rounded-full" style="width: <?= $pct ?>%"></div>
              </div>
              <span class="text-[11px] text-white/55 font-mono w-10 text-right"><?= $cnt ?></span>
            </li>
          <?php endfor; ?>
        </ul>
      </div>
    </div>

    <!-- Top reviews + reviews list -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 md:gap-6">

      <!-- Reviews list (2 cols) -->
      <div class="lg:col-span-2 space-y-3 md:space-y-4">
        <h3 class="text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Latest reviews</h3>

        <?php if ($flashSuccess): ?>
          <div class="rounded-xl bg-emerald-500/10 ring-1 ring-emerald-500/30 px-4 py-3 text-sm text-emerald-200">
            <?= esc($flashSuccess) ?>
          </div>
        <?php endif; ?>

        <?php if (empty($review['rows'])): ?>
          <div class="rounded-xl bg-white/[0.03] ring-1 ring-white/10 px-5 py-10 text-center">
            <p class="text-white/55 text-sm">No reviews yet. Be the first to leave one below.</p>
          </div>
        <?php else: ?>
          <?php foreach ($review['rows'] as $r): ?>
            <article class="rounded-xl bg-white/[0.03] ring-1 ring-white/10 p-4 md:p-5 hover:bg-white/[0.05] transition">
              <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-red-500/30 to-amber-400/20 ring-1 ring-white/10 flex items-center justify-center text-white/80 text-sm font-bold flex-shrink-0">
                  <?= esc(strtoupper(substr($r['reviewer'], 0, 1))) ?>
                </div>
                <div class="flex-1 min-w-0">
                  <div class="flex items-center justify-between gap-2 flex-wrap">
                    <div class="flex items-center gap-2">
                      <span class="font-semibold text-white text-sm md:text-base"><?= esc($r['reviewer']) ?></span>
                      <?php if ($r['is_top']): ?>
                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-amber-500/15 ring-1 ring-amber-400/30 text-[8px] tracking-[0.2em] font-bold text-amber-300 uppercase">★ Top</span>
                      <?php endif; ?>
                    </div>
                    <div class="flex items-center gap-0.5">
                      <?php for ($i = 1; $i <= 5; $i++): ?>
                        <svg class="w-3.5 h-3.5 <?= $i <= $r['rating'] ? 'text-amber-400' : 'text-white/15' ?>" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.6 7.6H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.5 2.4-7.4L2 9.6h7.4z"/></svg>
                      <?php endfor; ?>
                    </div>
                  </div>
                  <?php if ($r['title']): ?>
                    <h4 class="font-display font-bold text-white mt-1 leading-tight"><?= esc($r['title']) ?></h4>
                  <?php endif; ?>
                  <p class="mt-1 text-sm text-white/70 leading-relaxed"><?= nl2br(esc($r['message'])) ?></p>
                  <div class="mt-2 text-[10px] tracking-wider text-white/35 font-mono"><?= esc(date('M d, Y', strtotime($r['created_at']))) ?></div>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- Review form (1 col, sticky on desktop) -->
      <div class="lg:col-span-1">
        <form method="post" action="<?= base_url('profile/' . esc($profile['slug']) . '/review') ?>"
              data-no-html
              class="rounded-2xl bg-gradient-to-br from-red-600/10 to-amber-500/5 ring-1 ring-red-500/20 p-5 md:p-6 lg:sticky lg:top-24">
          <?= csrf_field() ?>
          <div class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-2">Leave a review</div>
          <h3 class="font-display font-bold text-2xl text-white leading-tight">Share your <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic">experience.</span></h3>
          <p class="mt-1.5 text-[12px] text-white/55">Honest reviews help other clients pick the right companion.</p>

          <?php if ($flashError): ?>
            <div class="mt-3 rounded-xl bg-red-500/10 ring-1 ring-red-500/30 px-3 py-2 text-[12px] text-red-200">
              <?= esc($flashError) ?>
            </div>
          <?php endif; ?>

          <!-- Rating stars (interactive) -->
          <div class="mt-5">
            <label class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Your rating</label>
            <div class="mt-2 flex items-center gap-1" id="ratingStars">
              <input type="hidden" name="rating" value="5" id="ratingInput">
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <button type="button" data-star="<?= $i ?>" class="rstar p-0.5 transition" aria-label="<?= $i ?> star">
                  <svg class="w-7 h-7 <?= $i <= 5 ? 'text-amber-400' : 'text-white/15' ?> transition" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.6 7.6H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.5 2.4-7.4L2 9.6h7.4z"/></svg>
                </button>
              <?php endfor; ?>
            </div>
          </div>

          <label class="block mt-4">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Your name *</span>
            <input type="text" name="reviewer" required maxlength="120" value="<?= esc(old('reviewer')) ?>"
                   class="mt-1.5 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white placeholder:text-white/35 focus:ring-red-500/40 outline-none transition text-sm">
          </label>
          <label class="block mt-3">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Title</span>
            <input type="text" name="title" maxlength="200" value="<?= esc(old('title')) ?>" placeholder="In a few words…"
                   class="mt-1.5 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white placeholder:text-white/35 focus:ring-red-500/40 outline-none transition text-sm">
          </label>
          <label class="block mt-3">
            <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Review *</span>
            <textarea name="message" required rows="4"
                      class="mt-1.5 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white placeholder:text-white/35 focus:ring-red-500/40 outline-none transition text-sm leading-relaxed"
                      placeholder="What was your evening like?"><?= esc(old('message')) ?></textarea>
          </label>

          <button type="submit" class="mt-4 w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.18em] uppercase shadow-lg shadow-red-600/40 hover:-translate-y-0.5 transition">
            Submit review
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- ===== TOP 5 IN CATEGORY ===== -->
<?php if (!empty($topInCategory)): ?>
<section class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-12 overflow-hidden">
  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-end justify-between mb-5 md:mb-7">
      <div>
        <p class="text-[9px] md:text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Top 5</p>
        <h2 class="font-display font-bold text-2xl md:text-4xl text-white leading-tight tracking-tight">
          In <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium"><?= esc($profile['category_name']) ?></span>
        </h2>
      </div>
      <a href="<?= base_url('category/' . $profile['category_slug']) ?>" class="hidden sm:inline-flex items-center gap-2 text-[10px] md:text-xs tracking-[0.25em] uppercase font-bold text-white/65 hover:text-white transition">
        View all
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 md:gap-4">
      <?php foreach ($topInCategory as $i => $p): $tn = $toneFor($p['tone'] ?? 'red'); ?>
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

          <!-- Top-left: rank pill (gold) -->
          <span class="absolute top-2 left-2 md:top-3.5 md:left-3.5 inline-flex items-center justify-center w-7 h-7 md:w-8 md:h-8 rounded-full bg-gradient-to-br from-amber-400 to-amber-500 text-amber-950 text-xs md:text-sm font-bold shadow-lg shadow-amber-500/30 ring-2 ring-amber-300/40">
            <?= $i + 1 ?>
          </span>

          <!-- Vertical VERIFIED ribbon -->
          <?php if (!empty($p['is_verified'])): ?>
            <div class="hidden md:flex absolute top-1/2 -translate-y-1/2 right-0 <?= $tn['heart'] ?> py-2.5 px-1.5 rounded-l-md shadow-lg <?= $tn['glow'] ?> flex-col items-center gap-1">
              <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
              <span class="text-[8px] tracking-[0.3em] font-bold text-white" style="writing-mode: vertical-rl;">VERIFIED</span>
            </div>
          <?php endif; ?>

          <div class="absolute inset-x-2.5 md:inset-x-4 bottom-2.5 md:bottom-4">
            <span class="inline-flex items-center gap-1 px-1.5 md:px-2 py-0.5 rounded-full bg-white/10 backdrop-blur-md ring-1 ring-white/15 text-[8px] md:text-[9.5px] tracking-[0.18em] font-bold uppercase whitespace-nowrap <?= $tn['text'] ?>">
              <span class="<?= $tn['accent'] ?> w-1 h-1 rounded-full"></span>
              <?= esc($profile['category_name']) ?>
            </span>
            <h3 class="mt-1.5 md:mt-2.5 font-display font-bold leading-[0.95] tracking-tight text-white drop-shadow-2xl text-base md:text-xl lg:text-2xl"><?= esc($p['name']) ?></h3>
            <div class="mt-1.5 md:mt-2.5 flex items-center gap-1.5 md:gap-2">
              <span class="<?= $tn['accent'] ?> h-0.5 w-3 md:w-6 rounded-full flex-shrink-0"></span>
              <span class="text-[8.5px] md:text-[10px] font-mono font-bold <?= $tn['text'] ?>"><?= esc($p['age'] ?? '—') ?></span>
              <span class="text-white/30 text-[8.5px] md:text-[10px]">·</span>
              <span class="text-[8.5px] md:text-[10px] font-mono text-white/70 truncate"><?= esc($profile['location_name'] ?? '') ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===== TOP 5 IN LOCATION ===== -->
<?php if (!empty($topInLocation)): ?>
<section class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-12 overflow-hidden">
  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-end justify-between mb-5 md:mb-7">
      <div>
        <p class="text-[9px] md:text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Nearby</p>
        <h2 class="font-display font-bold text-2xl md:text-4xl text-white leading-tight tracking-tight">
          In <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium"><?= esc($profile['location_name']) ?></span>
        </h2>
      </div>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 md:gap-4">
      <?php foreach ($topInLocation as $i => $p): $tn = $toneFor($p['tone'] ?? 'red'); ?>
        <a href="<?= base_url('profile/' . $p['slug']) ?>"
           class="group relative aspect-[3/4] rounded-xl md:rounded-2xl overflow-hidden bg-black ring-1 ring-white/10 shadow-2xl shadow-black/60 transition-all duration-500 hover:-translate-y-1.5 hover:ring-white/30 hover:<?= $tn['glow'] ?>">
          <?php if ($p['image']): ?>
            <img src="<?= base_url($p['image']) ?>" alt="<?= esc($p['name']) ?>" loading="lazy" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
          <?php endif; ?>
          <div class="absolute inset-x-0 top-0 h-1/4 bg-gradient-to-b from-black/70 via-black/30 to-transparent"></div>
          <div class="absolute inset-x-0 bottom-0 h-[60%] md:h-[65%] bg-gradient-to-t from-black via-black/85 via-30% to-transparent"></div>
          <div class="absolute -bottom-16 -left-12 w-48 h-48 rounded-full <?= $tn['accent'] ?> opacity-25 blur-3xl pointer-events-none"></div>

          <!-- Top-left: rank pill (rose) -->
          <span class="absolute top-2 left-2 md:top-3.5 md:left-3.5 inline-flex items-center justify-center w-7 h-7 md:w-8 md:h-8 rounded-full bg-gradient-to-br from-rose-400 to-red-500 text-white text-xs md:text-sm font-bold shadow-lg shadow-rose-500/30 ring-2 ring-rose-300/40">
            <?= $i + 1 ?>
          </span>

          <?php if (!empty($p['is_verified'])): ?>
            <div class="hidden md:flex absolute top-1/2 -translate-y-1/2 right-0 <?= $tn['heart'] ?> py-2.5 px-1.5 rounded-l-md shadow-lg <?= $tn['glow'] ?> flex-col items-center gap-1">
              <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
              <span class="text-[8px] tracking-[0.3em] font-bold text-white" style="writing-mode: vertical-rl;">VERIFIED</span>
            </div>
          <?php endif; ?>

          <div class="absolute inset-x-2.5 md:inset-x-4 bottom-2.5 md:bottom-4">
            <span class="inline-flex items-center gap-1 px-1.5 md:px-2 py-0.5 rounded-full bg-white/10 backdrop-blur-md ring-1 ring-white/15 text-[8px] md:text-[9.5px] tracking-[0.18em] font-bold uppercase whitespace-nowrap <?= $tn['text'] ?>">
              <span class="<?= $tn['accent'] ?> w-1 h-1 rounded-full"></span>
              <?= esc($profile['location_name']) ?>
            </span>
            <h3 class="mt-1.5 md:mt-2.5 font-display font-bold leading-[0.95] tracking-tight text-white drop-shadow-2xl text-base md:text-xl lg:text-2xl"><?= esc($p['name']) ?></h3>
            <div class="mt-1.5 md:mt-2.5 flex items-center gap-1.5 md:gap-2">
              <span class="<?= $tn['accent'] ?> h-0.5 w-3 md:w-6 rounded-full flex-shrink-0"></span>
              <span class="text-[8.5px] md:text-[10px] font-mono font-bold <?= $tn['text'] ?>"><?= esc($p['age'] ?? '—') ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===== SIMILAR PROFILES ===== -->
<?php if (!empty($similar)): ?>
<section class="relative bg-black text-white pt-6 pb-10 md:pt-10 md:pb-16 overflow-hidden">
  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="text-center max-w-2xl mx-auto mb-6 md:mb-8">
      <p class="text-[9px] md:text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">More like this</p>
      <h2 class="mt-1 font-display font-bold text-2xl md:text-4xl text-white leading-tight tracking-tight">
        You may also <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">like.</span>
      </h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5 lg:gap-6">
      <?php foreach ($similar as $i => $p): $tn = $toneFor($p['tone'] ?? 'red'); $badge = ($p['badge'] && $p['badge'] !== 'none') ? $p['badge'] : null; ?>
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

          <!-- Top-left badge OR Nº pill -->
          <?php if ($badge): ?>
            <div class="absolute top-2 left-2 md:top-3.5 md:left-3.5 inline-flex items-center gap-1 bg-gradient-to-r from-red-600 to-red-500 ring-1 ring-amber-400/30 rounded-full px-2 md:px-2.5 py-0.5 shadow-lg shadow-red-600/40">
              <span class="w-1 h-1 md:w-1.5 md:h-1.5 rounded-full bg-amber-300 animate-pulse"></span>
              <span class="text-[7px] md:text-[9px] tracking-[0.25em] font-bold text-white"><?= esc($badge) ?></span>
            </div>
          <?php else: ?>
            <div class="absolute top-2 left-2 md:top-3.5 md:left-3.5 inline-flex items-center gap-1 bg-white/10 backdrop-blur-md ring-1 ring-white/20 rounded-full pl-1.5 pr-1.5 md:pr-2.5 py-0.5">
              <span class="<?= $tn['accent'] ?> w-1 h-1 md:w-1.5 md:h-1.5 rounded-full"></span>
              <span class="text-[7px] md:text-[9px] tracking-[0.25em] font-bold text-white">Nº 0<?= $i + 1 ?></span>
            </div>
          <?php endif; ?>

          <!-- Vertical VERIFIED ribbon -->
          <?php if (!empty($p['is_verified'])): ?>
            <div class="hidden md:flex absolute top-1/2 -translate-y-1/2 right-0 <?= $tn['heart'] ?> py-2.5 px-1.5 rounded-l-md shadow-lg <?= $tn['glow'] ?> flex-col items-center gap-1">
              <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
              <span class="text-[8px] tracking-[0.3em] font-bold text-white" style="writing-mode: vertical-rl;">VERIFIED</span>
            </div>
          <?php endif; ?>

          <div class="absolute inset-x-2.5 md:inset-x-4 bottom-2.5 md:bottom-4">
            <span class="inline-flex items-center gap-1 px-1.5 md:px-2 py-0.5 rounded-full bg-white/10 backdrop-blur-md ring-1 ring-white/15 text-[8px] md:text-[9.5px] tracking-[0.15em] md:tracking-[0.18em] font-bold uppercase whitespace-nowrap <?= $tn['text'] ?>">
              <span class="<?= $tn['accent'] ?> w-1 h-1 rounded-full"></span>
              <?= esc($p['category_name'] ?? 'Verified') ?>
            </span>
            <h3 class="mt-1.5 md:mt-2.5 font-display font-bold leading-[0.95] tracking-tight text-white drop-shadow-2xl text-lg md:text-2xl lg:text-[1.7rem]"><?= esc($p['name']) ?></h3>
            <div class="mt-1.5 md:mt-2.5 flex items-center gap-1.5 md:gap-2">
              <span class="<?= $tn['accent'] ?> h-0.5 w-3 md:w-8 rounded-full flex-shrink-0"></span>
              <span class="text-[8.5px] md:text-[10px] font-mono font-bold <?= $tn['text'] ?> flex-shrink-0"><?= esc($p['age'] ?? '—') ?></span>
              <span class="text-white/30 text-[8.5px] md:text-[10px] flex-shrink-0">·</span>
              <span class="text-[8.5px] md:text-[10px] font-mono text-white/70 truncate"><?= esc($p['location_name'] ?? '') ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===== Lightbox ===== -->
<div id="lightbox" class="fixed inset-0 z-[60] bg-black/95 backdrop-blur-md hidden items-center justify-center p-5" onclick="closeLightbox()">
  <button type="button" onclick="event.stopPropagation();closeLightbox()"
          class="absolute top-5 right-5 inline-flex w-10 h-10 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/20 text-white hover:bg-white/20 transition" aria-label="Close">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
  </button>
  <img id="lightboxImg" src="" alt="" class="max-w-full max-h-[90vh] object-contain rounded-xl shadow-2xl">
</div>

<script>
function setHero(src) {
  var hero = document.getElementById('heroImage');
  if (hero) hero.src = src;
}
function openLightbox(src) {
  var box = document.getElementById('lightbox');
  var img = document.getElementById('lightboxImg');
  if (box && img) { img.src = src; box.classList.remove('hidden'); box.classList.add('flex'); document.body.classList.add('overflow-hidden'); }
}
function closeLightbox() {
  var box = document.getElementById('lightbox');
  if (box) { box.classList.add('hidden'); box.classList.remove('flex'); document.body.classList.remove('overflow-hidden'); }
}
document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeLightbox(); });

// Interactive star rating in form
(function () {
  var stars = document.querySelectorAll('#ratingStars .rstar');
  var input = document.getElementById('ratingInput');
  function paint(n) {
    stars.forEach(function (s, idx) {
      var svg = s.querySelector('svg');
      if (!svg) return;
      svg.classList.toggle('text-amber-400', idx < n);
      svg.classList.toggle('text-white/15',  idx >= n);
    });
  }
  stars.forEach(function (s) {
    s.addEventListener('click', function () {
      var n = parseInt(s.dataset.star, 10);
      if (input) input.value = n;
      paint(n);
    });
    s.addEventListener('mouseenter', function () { paint(parseInt(s.dataset.star, 10)); });
  });
  var wrap = document.getElementById('ratingStars');
  if (wrap && input) wrap.addEventListener('mouseleave', function () { paint(parseInt(input.value, 10) || 5); });
})();

// Share button
function copyShareLink(btn) {
  var url = window.location.href;
  if (navigator.share) {
    navigator.share({ title: document.title, url: url }).catch(function(){});
  } else if (navigator.clipboard) {
    navigator.clipboard.writeText(url).then(function () {
      var orig = btn.innerHTML;
      btn.innerHTML = '<span class="text-emerald-300">✓ Copied</span>';
      setTimeout(function () { btn.innerHTML = orig; }, 1800);
    });
  }
}
</script>

<?= $this->endSection() ?>
