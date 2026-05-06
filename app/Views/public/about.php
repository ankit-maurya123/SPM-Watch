<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- ============ HERO ============ -->
<section class="relative overflow-hidden">
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute -top-40 left-1/4 w-[600px] h-[600px] rounded-full bg-red-600/15 blur-3xl"></div>
    <div class="absolute -bottom-20 right-1/4 w-[400px] h-[400px] rounded-full bg-amber-500/10 blur-3xl"></div>
  </div>
  <div class="relative mx-auto max-w-5xl px-5 md:px-8 pt-28 md:pt-36 pb-12 md:pb-16 text-center">
    <div class="inline-flex items-center gap-2.5 mb-3">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
      <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">About SPM Watch</span>
      <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-red-400"></span>
    </div>
    <h1 class="font-display font-bold text-5xl md:text-7xl leading-[0.95] tracking-tight text-white">
      Twelve years.
      <span class="block bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">One obsession.</span>
    </h1>
    <p class="mt-6 max-w-2xl mx-auto text-base md:text-lg text-white/65 leading-relaxed">
      We started SPM Watch in a small workshop on MG Road with one belief — a great watch is more than a tool, it's a quiet promise of craftsmanship that lasts a lifetime. Today we're an authorized dealer for some of the world's finest brands, and we still treat every sale like it's a piece of someone's story.
    </p>
  </div>
</section>

<!-- ============ STATS ============ -->
<section class="relative pb-12 md:pb-16">
  <div class="mx-auto max-w-5xl px-5 md:px-8">
    <div class="grid grid-cols-3 gap-3 md:gap-6">
      <?php foreach ([
        ['n' => number_format($stats['products']) . '+', 'l' => 'Curated Watches'],
        ['n' => $stats['brands'],                        'l' => 'World-Class Brands'],
        ['n' => number_format($stats['happy']) . '+',    'l' => 'Happy Owners'],
      ] as $s): ?>
        <div class="text-center p-5 md:p-8 rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10">
          <div class="font-display text-3xl md:text-5xl font-bold bg-gradient-to-r from-red-400 to-amber-400 bg-clip-text text-transparent"><?= $s['n'] ?></div>
          <div class="mt-2 text-[10px] md:text-xs tracking-[0.3em] uppercase font-bold text-white/55"><?= esc($s['l']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ STORY ============ -->
<section class="relative py-14 md:py-20">
  <div class="mx-auto max-w-7xl px-5 md:px-8 grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
    <div>
      <img src="https://images.unsplash.com/photo-1542496658-e33a6d0d50f6?w=900&q=80" alt="Our boutique"
           class="w-full rounded-3xl ring-1 ring-white/10 shadow-2xl shadow-red-900/40 aspect-[4/3] object-cover">
    </div>
    <div>
      <div class="inline-flex items-center gap-2.5 mb-3">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-red-500 to-amber-400"></span>
        <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">The Story</span>
      </div>
      <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-bold text-white tracking-tight leading-[1.1]">
        From a single bench to a <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">trusted name.</span>
      </h2>
      <p class="mt-5 text-white/65 leading-relaxed">
        SPM Watch began with a simple workbench, a loupe, and one watchmaker who refused to compromise. We sourced our first dozen Seiko and Casio pieces direct from authorized distributors and built our reputation on something simple — every watch we sell is exactly what we say it is.
      </p>
      <p class="mt-3 text-white/65 leading-relaxed">
        Today our boutique on MG Road and our online store carry timepieces from Rolex, Omega, TAG Heuer, Casio, Seiko, and Apple. The team has grown but the rule hasn't changed — only watches we'd be happy to wear ourselves.
      </p>
    </div>
  </div>
</section>

<!-- ============ VALUES ============ -->
<section class="relative py-14 md:py-20">
  <div class="mx-auto max-w-7xl px-5 md:px-8">
    <div class="text-center mb-10 md:mb-14">
      <div class="inline-flex items-center gap-2.5 mb-3">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
        <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">What we stand for</span>
      </div>
      <h2 class="font-display text-3xl md:text-5xl font-bold text-white tracking-tight">
        Three rules. <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">No exceptions.</span>
      </h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-6">
      <?php foreach ([
        ['I',   'Authenticity above all',  'Every watch ships with original papers, serial verification, and a warranty card. If the paperwork looks off, we don\'t sell it. Full stop.'],
        ['II',  'Real prices, fair pricing','We don\'t play games with MRP markups or fake discounts. The price you see is the best price we can offer — backed by an authorized-dealer relationship.'],
        ['III', 'Service that lasts',      'Bought a watch from us five years ago and need a service? Bring it in. We honour every piece we\'ve ever sold and run an in-house service network across India.'],
      ] as $v): ?>
        <div class="relative p-6 md:p-8 rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 hover:ring-amber-400/30 transition">
          <div class="font-display italic text-amber-300 text-3xl md:text-4xl mb-3"><?= esc($v[0]) ?>.</div>
          <h3 class="font-display text-xl font-bold text-white"><?= esc($v[1]) ?></h3>
          <p class="mt-3 text-white/65 text-[15px] leading-relaxed"><?= esc($v[2]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ CTA ============ -->
<section class="relative py-12 md:py-16">
  <div class="mx-auto max-w-3xl px-5 md:px-8 text-center">
    <h2 class="font-display text-2xl md:text-4xl font-bold text-white">Visit us, or shop online.</h2>
    <p class="mt-4 text-white/65">Either way, we'd love to help you find the right piece.</p>
    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
      <a href="<?= base_url('store') ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-red-600 to-amber-500 text-white text-xs font-bold tracking-[0.22em] uppercase shadow-xl">Browse Store</a>
      <a href="<?= base_url('contact') ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white/10 ring-1 ring-white/15 text-white text-xs font-bold tracking-[0.22em] uppercase">Visit Boutique</a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
