<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
// Map category → tone (each blog category gets its own color theme on the text-cover)
$catTone = [
  'Concierge Guide' => 'red',
  'Hotels'          => 'amber',
  'Verification'    => 'emerald',
  'Etiquette'       => 'rose',
  'Guide'           => 'orange',
];
$toneFor = function (string $cat) use ($catTone): string { return $catTone[$cat] ?? 'red'; };

$totalPosts = (int) (count($posts) + ($featured ? 1 : 0));
?>

<!-- ===== HERO ===== -->
<section class="relative bg-black text-white -mt-[60px] md:-mt-[88px] pt-[80px] md:pt-[140px] pb-6 md:pb-10 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[600px] h-[400px] rounded-full bg-red-600/15 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-72 h-72 rounded-full bg-amber-500/10 blur-3xl"></div>
  </div>
  <div class="pointer-events-none absolute inset-0 opacity-[0.04]" aria-hidden="true"
       style="background-image: linear-gradient(white 1px, transparent 1px); background-size: 100% 28px;"></div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="flex items-center justify-between mb-4 md:mb-6">
      <div class="inline-flex items-center gap-2.5">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-red-500 to-amber-400"></span>
        <span class="text-[10px] md:text-xs tracking-[0.4em] text-white/65 font-light uppercase">The Journal</span>
      </div>
      <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/15 ring-1 ring-amber-400/30 text-[9px] md:text-[10px] tracking-[0.2em] font-bold text-amber-300 uppercase">
        Vol. 01 · <?= $totalPosts ?> Issues
      </span>
    </div>

    <h1 class="font-display font-bold text-3xl sm:text-5xl md:text-6xl lg:text-7xl leading-[1.02] tracking-tight">
      Stories &amp; <span class="bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">guides.</span>
    </h1>
    <p class="mt-4 md:mt-5 text-sm md:text-base text-white/65 leading-relaxed max-w-2xl">
      Hotels, etiquette, verification, neighbourhoods — short, honest pieces from the concierges and editors at <?= esc(site_setting('site_name', 'BangaloreWeb')) ?>.
    </p>
  </div>
</section>

<?php if ($featured): $tone = $toneFor($featured['category'] ?? ''); ?>
<!-- ===== FEATURED · MAGAZINE COVER (text-only, no image) ===== -->
<section class="relative bg-black text-white pt-2 pb-6 md:pt-4 md:pb-10 overflow-hidden">
  <div class="relative mx-auto max-w-7xl px-5 md:px-8">

    <a href="<?= base_url('blog/' . $featured['slug']) ?>"
       class="group relative block rounded-2xl md:rounded-3xl overflow-hidden ring-1 ring-white/10 hover:ring-<?= $tone ?>-400/40 transition-all hover:-translate-y-0.5 shadow-2xl shadow-black/60
              bg-gradient-to-br from-<?= $tone ?>-900/40 via-neutral-950 to-black">

      <!-- Inner cover area · no image, just type -->
      <div class="relative aspect-[3/4] sm:aspect-[16/10] md:aspect-[21/9] lg:aspect-[5/2] overflow-hidden p-6 md:p-10 lg:p-14 flex flex-col">

        <!-- Faint pattern -->
        <div class="pointer-events-none absolute inset-0 opacity-[0.05]" aria-hidden="true"
             style="background-image: radial-gradient(circle, white 1px, transparent 1.5px); background-size: 22px 22px;"></div>
        <!-- Tone halos -->
        <div class="pointer-events-none absolute -top-32 -right-20 w-[420px] h-[420px] rounded-full bg-<?= $tone ?>-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-20 w-[420px] h-[420px] rounded-full bg-amber-500/15 blur-3xl"></div>

        <!-- Top masthead row -->
        <div class="relative flex items-start justify-between gap-3 mb-auto">
          <div>
            <div class="text-[10px] md:text-xs tracking-[0.4em] font-mono uppercase font-bold text-amber-300 mb-1.5">Vol. 01 · No. 001</div>
            <div class="text-[10px] md:text-xs tracking-[0.4em] uppercase font-bold <?= 'text-' . $tone . '-300' ?>">
              <?= esc($featured['category'] ?? 'Editorial') ?>
            </div>
          </div>
          <div class="text-right">
            <div class="text-[10px] md:text-xs tracking-[0.4em] font-mono text-white/55 uppercase"><?= esc(date('M Y', strtotime($featured['published_at'] ?: $featured['created_at']))) ?></div>
            <div class="text-[9px] tracking-[0.35em] font-mono text-white/40 mt-1"><?= (int) $featured['mins_read'] ?> min read</div>
          </div>
        </div>

        <!-- Decorative rule -->
        <div class="relative my-4 md:my-6 flex items-center gap-3" aria-hidden="true">
          <span class="h-px flex-1 bg-gradient-to-r from-transparent via-white/20 to-transparent"></span>
          <span class="font-display text-lg md:text-xl <?= 'text-' . $tone . '-300' ?>">◆</span>
          <span class="h-px flex-1 bg-gradient-to-r from-transparent via-white/20 to-transparent"></span>
        </div>

        <!-- Headline -->
        <h2 class="relative font-display font-bold text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-white leading-[1.02] tracking-tight max-w-4xl mb-auto">
          <?= esc($featured['title']) ?>
        </h2>

        <!-- Bottom line -->
        <div class="relative mt-auto pt-6 md:pt-8 flex items-end justify-between gap-3">
          <p class="font-display italic text-sm md:text-base lg:text-lg <?= 'text-' . $tone . '-300/85' ?> max-w-md leading-snug">
            <?= esc(mb_substr($featured['excerpt'] ?? '', 0, 140)) ?>
          </p>
          <span class="hidden sm:inline-flex items-center gap-2 text-[10px] md:text-xs tracking-[0.3em] uppercase font-bold text-white whitespace-nowrap">
            Read essay
            <span class="inline-flex w-9 h-9 md:w-10 md:h-10 items-center justify-center rounded-full bg-white/10 backdrop-blur ring-1 ring-white/20 group-hover:bg-<?= $tone ?>-500 group-hover:ring-<?= $tone ?>-300/50 transition-all">
              <svg class="w-3.5 h-3.5 md:w-4 md:h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
          </span>
        </div>
      </div>
    </a>
  </div>
</section>
<?php endif; ?>

<!-- ===== ALL POSTS · text-cover grid (NO images, pure typography) ===== -->
<?php if (!empty($posts)): ?>
<section class="relative bg-black text-white pt-4 pb-10 md:pt-8 md:pb-14 overflow-hidden">
  <div class="relative mx-auto max-w-7xl px-5 md:px-8">

    <div class="flex items-end justify-between gap-3 mb-5 md:mb-7">
      <div>
        <p class="text-[9px] md:text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">More issues</p>
        <h2 class="font-display font-bold text-2xl md:text-3xl lg:text-4xl text-white leading-tight tracking-tight">
          From the <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">archive.</span>
        </h2>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-5">
      <?php foreach ($posts as $idx => $p): $tone = $toneFor($p['category'] ?? ''); ?>
        <a href="<?= base_url('blog/' . $p['slug']) ?>"
           class="group relative block aspect-[4/5] rounded-xl md:rounded-2xl overflow-hidden ring-1 ring-white/10 hover:ring-<?= $tone ?>-400/40 hover:-translate-y-1 transition-all
                  bg-gradient-to-br from-<?= $tone ?>-900/30 via-neutral-950 to-black p-5 md:p-6 flex flex-col">

          <!-- Pattern + halo -->
          <div class="pointer-events-none absolute inset-0 opacity-[0.05]" aria-hidden="true"
               style="background-image: radial-gradient(circle, white 0.5px, transparent 1px); background-size: 18px 18px;"></div>
          <div class="pointer-events-none absolute -top-20 -right-20 w-56 h-56 rounded-full bg-<?= $tone ?>-500/20 blur-3xl"></div>

          <!-- Top: issue + category -->
          <div class="relative flex items-start justify-between gap-2 mb-auto">
            <div>
              <div class="text-[9px] tracking-[0.4em] font-mono uppercase font-bold text-amber-300">Vol. 01 · No. <?= str_pad((string) ($idx + 2), 3, '0', STR_PAD_LEFT) ?></div>
              <?php if (!empty($p['category'])): ?>
                <div class="mt-1.5 text-[9px] tracking-[0.4em] uppercase font-bold <?= 'text-' . $tone . '-300' ?>">
                  <?= esc($p['category']) ?>
                </div>
              <?php endif; ?>
            </div>
            <span class="text-[9px] tracking-[0.3em] font-mono text-white/40 uppercase whitespace-nowrap"><?= (int) $p['mins_read'] ?> min</span>
          </div>

          <!-- Decorative rule -->
          <div class="relative my-4 flex items-center gap-2" aria-hidden="true">
            <span class="h-px flex-1 bg-gradient-to-r from-transparent via-white/15 to-transparent"></span>
            <span class="font-display <?= 'text-' . $tone . '-300' ?> text-base">◆</span>
            <span class="h-px flex-1 bg-gradient-to-r from-transparent via-white/15 to-transparent"></span>
          </div>

          <!-- Headline -->
          <h3 class="relative font-display font-bold text-xl sm:text-2xl md:text-[1.7rem] text-white leading-[1.05] tracking-tight"><?= esc($p['title']) ?></h3>

          <!-- Bottom: date + arrow -->
          <div class="relative mt-auto pt-4 flex items-end justify-between gap-2">
            <span class="text-[9px] tracking-[0.3em] font-mono text-white/45 uppercase">
              <?= esc(date('M d, Y', strtotime($p['published_at'] ?: $p['created_at']))) ?>
            </span>
            <span class="inline-flex w-8 h-8 items-center justify-center rounded-full bg-white/8 backdrop-blur ring-1 ring-white/15 text-white/85 group-hover:bg-<?= $tone ?>-500 group-hover:ring-<?= $tone ?>-300/50 group-hover:text-white transition-all">
              <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===== Bottom CTA ===== -->
<section class="relative bg-black text-white pt-4 pb-12 md:pt-8 md:pb-16 overflow-hidden">
  <div class="relative mx-auto max-w-3xl px-5 md:px-8 text-center">
    <div class="inline-flex items-center gap-2.5 mb-3">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-red-500"></span>
      <span class="text-[10px] md:text-xs tracking-[0.4em] text-white/65 font-light uppercase">Last word</span>
      <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-amber-400"></span>
    </div>
    <h2 class="font-display font-bold text-2xl md:text-4xl leading-tight">
      Done reading? <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">Start meeting.</span>
    </h2>
    <div class="mt-5 flex flex-col sm:flex-row items-center justify-center gap-3">
      <a href="<?= base_url('gallery') ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs md:text-sm font-bold tracking-[0.18em] uppercase shadow-lg shadow-red-600/40 hover:-translate-y-0.5 transition">Browse gallery</a>
      <a href="<?= esc(site_whatsapp_link()) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-xs md:text-sm font-semibold tracking-[0.18em] uppercase text-white/65 hover:text-white transition">WhatsApp →</a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
