<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$services = [
  [
    'title' => 'Watch Repair & Restoration',
    'desc'  => 'In-house movement servicing, dial restoration, crystal replacement and full overhauls by certified watchmakers. Most repairs completed within 7–14 days.',
    'icon'  => 'M12 8v4l2.5 2.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    'color' => 'amber',
  ],
  [
    'title' => 'Battery & Strap Replacement',
    'desc'  => 'Genuine battery replacement, leather strap, metal bracelet sizing, and pin-buckle installation while you wait. Typically under 30 minutes.',
    'icon'  => 'M6 7h12a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2V9a2 2 0 012-2zM18 11v2',
    'color' => 'red',
  ],
  [
    'title' => 'Authenticity Verification',
    'desc'  => 'Bringing a pre-owned piece to a deal? Get it inspected by our master watchmakers — movement, serial, and case all verified before you pay.',
    'icon'  => 'M9 12l2 2 4-4M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z',
    'color' => 'emerald',
  ],
  [
    'title' => 'Custom Engraving',
    'desc'  => 'Personal monograms, dates, anniversaries — laser-engraved on the caseback by hand. The perfect finishing touch for a milestone gift.',
    'icon'  => 'M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z',
    'color' => 'rose',
  ],
  [
    'title' => 'Insured Doorstep Delivery',
    'desc'  => 'Free, fully-insured shipping anywhere in India via Sequel Logistics. Same-day dispatch on orders placed before 2 PM. Signature on delivery.',
    'icon'  => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
    'color' => 'sky',
  ],
  [
    'title' => 'Trade-In & Buy-Back',
    'desc'  => 'Looking to upgrade? Trade in your existing luxury watch for fair market value against your next purchase from us. Transparent valuation, no haggling.',
    'icon'  => 'M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4',
    'color' => 'amber',
  ],
];
?>

<!-- ============ HERO ============ -->
<section class="relative overflow-hidden">
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute -top-40 left-1/4 w-[600px] h-[600px] rounded-full bg-red-600/15 blur-3xl"></div>
    <div class="absolute -bottom-20 right-1/4 w-[400px] h-[400px] rounded-full bg-amber-500/10 blur-3xl"></div>
  </div>
  <div class="relative mx-auto max-w-5xl px-5 md:px-8 pt-28 md:pt-36 pb-10 md:pb-14 text-center">
    <div class="inline-flex items-center gap-2.5 mb-3">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
      <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Service</span>
      <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-red-400"></span>
    </div>
    <h1 class="font-display font-bold text-5xl md:text-7xl leading-[0.95] tracking-tight text-white">
      We sell watches.
      <span class="block bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">We also keep them ticking.</span>
    </h1>
    <p class="mt-6 max-w-2xl mx-auto text-base md:text-lg text-white/65 leading-relaxed">
      A watch is a long-term relationship. Our service centre handles everything from a quick battery swap to a full mechanical overhaul — for any brand, whether you bought it from us or not.
    </p>
  </div>
</section>

<!-- ============ SERVICES GRID ============ -->
<section class="relative py-10 md:py-16">
  <div class="mx-auto max-w-7xl px-5 md:px-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">
      <?php foreach ($services as $s): ?>
        <div class="relative p-6 md:p-7 rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 hover:ring-amber-400/30 hover:-translate-y-1 transition-all duration-300">
          <div class="inline-flex w-11 h-11 items-center justify-center rounded-xl bg-gradient-to-br from-red-500 to-amber-500 text-white shadow-lg shadow-red-500/30">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="<?= $s['icon'] ?>"/></svg>
          </div>
          <h3 class="mt-4 font-display text-xl font-bold text-white"><?= esc($s['title']) ?></h3>
          <p class="mt-2 text-[15px] text-white/65 leading-relaxed"><?= esc($s['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ HOW IT WORKS ============ -->
<section class="relative py-14 md:py-20">
  <div class="mx-auto max-w-5xl px-5 md:px-8">
    <div class="text-center mb-10 md:mb-14">
      <div class="inline-flex items-center gap-2.5 mb-3">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
        <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Service Process</span>
      </div>
      <h2 class="font-display text-3xl md:text-5xl font-bold text-white tracking-tight">
        Three simple <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">steps.</span>
      </h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-6">
      <?php foreach ([
        ['01', 'Drop off or ship', 'Bring your watch to our boutique, or ship it to us with our prepaid insured pouch.'],
        ['02', 'Free assessment',  'Within 48 hours, our watchmakers assess and quote you a transparent fixed price. No surprises.'],
        ['03', 'Serviced & returned', 'Approve the quote and we get to work. Most repairs back on your wrist in 7–14 days, fully tested.'],
      ] as $step): ?>
        <div class="relative p-6 md:p-7 rounded-2xl bg-gradient-to-br from-red-950/30 via-neutral-950 to-black ring-1 ring-white/10">
          <div class="font-display text-5xl md:text-6xl font-bold bg-gradient-to-br from-red-500 to-amber-400 bg-clip-text text-transparent leading-none mb-3"><?= esc($step[0]) ?></div>
          <h3 class="font-display text-lg font-bold text-white"><?= esc($step[1]) ?></h3>
          <p class="mt-2 text-sm text-white/60 leading-relaxed"><?= esc($step[2]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ CTA ============ -->
<section class="relative py-12 md:py-16">
  <div class="mx-auto max-w-3xl px-5 md:px-8 text-center">
    <h2 class="font-display text-2xl md:text-4xl font-bold text-white">Need a service estimate?</h2>
    <p class="mt-4 text-white/65">WhatsApp us a photo of your watch and we'll send you a ballpark within the hour.</p>
    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
      <a href="https://wa.me/<?= esc(preg_replace('/\D/', '', (string) site_setting('whatsapp', '919999999999'))) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-emerald-500 text-white text-xs font-bold tracking-[0.22em] uppercase shadow-xl">
        Chat on WhatsApp
      </a>
      <a href="<?= base_url('contact') ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white/10 ring-1 ring-white/15 text-white text-xs font-bold tracking-[0.22em] uppercase">Contact Form</a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
