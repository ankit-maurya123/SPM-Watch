<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
  $price = $product['sale_price'] ?: $product['price'];
  $hasOff = $product['sale_price'] && $product['sale_price'] < $product['price'];
  $inStock = (int) $product['stock'] > 0;
?>

<section class="relative pt-28 md:pt-36 pb-10 md:pb-14">
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute -top-32 left-1/3 w-[500px] h-[500px] rounded-full bg-red-600/10 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <!-- Breadcrumb -->
    <nav class="text-[11px] tracking-[0.2em] uppercase font-mono text-white/45 mb-6 flex items-center gap-2 flex-wrap">
      <a href="<?= base_url('/') ?>" class="hover:text-amber-300">Home</a>
      <span>/</span>
      <a href="<?= base_url('store') ?>" class="hover:text-amber-300">Store</a>
      <?php if (!empty($product['brand_slug'])): ?>
        <span>/</span>
        <a href="<?= base_url('store?brand=' . $product['brand_slug']) ?>" class="hover:text-amber-300"><?= esc(ucfirst($product['brand_slug'])) ?></a>
      <?php endif; ?>
      <span>/</span>
      <span class="text-white/70 line-clamp-1"><?= esc($product['name']) ?></span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
      <!-- =========== GALLERY (vertical thumbs on desktop, horizontal on mobile) =========== -->
      <div class="lg:col-span-7 min-w-0">
        <div class="flex flex-col-reverse lg:flex-row gap-4">

          <!-- Thumbnails -->
          <?php if (count($gallery) > 1): ?>
            <div class="flex lg:flex-col gap-3 overflow-x-auto lg:overflow-visible lg:w-20 lg:flex-shrink-0 pb-2 lg:pb-0">
              <?php foreach ($gallery as $i => $img): ?>
                <button type="button" onclick="document.getElementById('mainImage').src='<?= esc($img, 'attr') ?>'; document.querySelectorAll('[data-thumb]').forEach(b=>b.classList.remove('ring-amber-400','ring-2')); document.querySelectorAll('[data-thumb]').forEach(b=>b.classList.add('ring-white/10')); this.classList.remove('ring-white/10'); this.classList.add('ring-amber-400','ring-2');"
                        data-thumb
                        class="relative aspect-square w-16 lg:w-full flex-shrink-0 rounded-xl overflow-hidden bg-neutral-950 ring-1 hover:ring-amber-400/60 transition <?= $i === 0 ? 'ring-amber-400 ring-2' : 'ring-white/10' ?>">
                  <img src="<?= esc($img) ?>" alt="thumb <?= $i + 1 ?>" loading="lazy"
                       class="w-full h-full object-cover">
                </button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <!-- Main image -->
          <div class="flex-1 relative aspect-square rounded-3xl overflow-hidden bg-gradient-to-br from-neutral-900 to-black ring-1 ring-white/10 shadow-2xl shadow-black/60">
            <img id="mainImage" src="<?= esc($gallery[0] ?? $product['image']) ?>" alt="<?= esc($product['name']) ?>"
                 class="w-full h-full object-cover transition-opacity duration-300">
            <?php if ($hasOff): ?>
              <span class="absolute top-4 left-4 inline-flex items-center px-3 py-1.5 rounded-full bg-red-600 text-white text-xs font-bold tracking-wider uppercase shadow-lg">
                Save ₹<?= number_format($product['price'] - $product['sale_price']) ?>
              </span>
            <?php endif; ?>
            <?php if ($product['is_new']): ?>
              <span class="absolute top-4 right-4 inline-flex items-center px-3 py-1.5 rounded-full bg-amber-400 text-black text-xs font-bold tracking-wider uppercase shadow-lg">New</span>
            <?php endif; ?>
            <?php if (count($gallery) > 1): ?>
              <div class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-black/60 backdrop-blur ring-1 ring-white/15 text-white/80 text-[10px] font-bold tracking-wider uppercase">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                <?= count($gallery) ?> photos
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- =========== DETAILS =========== -->
      <div class="lg:col-span-5 min-w-0">
        <div class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold mb-2"><?= esc(ucfirst($product['brand_slug'] ?? '')) ?></div>
        <h1 class="font-display text-2xl sm:text-3xl md:text-4xl lg:text-[2.75rem] font-bold leading-[1.1] tracking-tight text-white break-words"><?= esc($product['name']) ?></h1>

        <?php if ($product['rating']): ?>
          <div class="mt-3 flex items-center gap-3 text-sm">
            <div class="flex items-center gap-1 text-amber-400">
              <?php $r = round((float) $product['rating']); for ($i = 1; $i <= 5; $i++): ?>
                <span class="<?= $i <= $r ? 'text-amber-400' : 'text-white/20' ?>">★</span>
              <?php endfor; ?>
            </div>
            <span class="font-semibold text-white"><?= number_format((float) $product['rating'], 2) ?></span>
            <span class="text-white/50">· <?= number_format((int) $product['review_count']) ?> reviews</span>
          </div>
        <?php endif; ?>

        <p class="mt-5 text-white/70 leading-relaxed text-[15px]"><?= esc($product['short_description']) ?></p>

        <!-- Price -->
        <div class="mt-6 flex items-baseline gap-3 flex-wrap">
          <span class="font-display text-4xl md:text-5xl font-bold text-white">₹<?= number_format($price) ?></span>
          <?php if ($hasOff): ?>
            <span class="text-base text-white/40 line-through">₹<?= number_format($product['price']) ?></span>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-red-600/20 text-red-300 text-[10px] font-bold tracking-wider uppercase ring-1 ring-red-500/30">
              -<?= round((1 - $product['sale_price'] / $product['price']) * 100) ?>% OFF
            </span>
          <?php endif; ?>
        </div>
        <p class="mt-1 text-[11px] text-white/45 tracking-wide">Inclusive of all taxes · Free insured shipping</p>

        <!-- Stock indicator -->
        <div class="mt-5 flex items-center gap-2 text-sm">
          <?php if ($inStock): ?>
            <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.6)]"></span>
            <span class="text-emerald-300 font-semibold">In stock</span>
            <span class="text-white/45">· <?= (int) $product['stock'] ?> available</span>
          <?php else: ?>
            <span class="w-2 h-2 rounded-full bg-red-500"></span>
            <span class="text-red-300 font-semibold">Sold Out</span>
          <?php endif; ?>
        </div>

        <!-- Add to cart -->
        <?php if ($inStock): ?>
          <form method="post" action="<?= base_url('cart/add') ?>" class="mt-6 flex flex-col sm:flex-row sm:items-stretch gap-3">
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <div class="flex items-center justify-between sm:justify-start w-full sm:w-auto bg-white/10 ring-1 ring-white/15 rounded-full overflow-hidden">
              <button type="button" onclick="var i=this.nextElementSibling; if(+i.value>1) i.value=+i.value-1;" class="px-5 sm:px-4 py-3 text-white text-lg hover:bg-white/10 transition">−</button>
              <input type="number" name="qty" value="1" min="1" max="<?= (int) $product['stock'] ?>" class="flex-1 sm:flex-none w-full sm:w-14 text-center bg-transparent text-white font-bold focus:outline-none">
              <button type="button" onclick="var i=this.previousElementSibling; var m=+i.max; if(+i.value<m) i.value=+i.value+1;" class="px-5 sm:px-4 py-3 text-white text-lg hover:bg-white/10 transition">+</button>
            </div>
            <button type="submit"
                    class="w-full sm:w-auto sm:flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-gradient-to-r from-red-600 via-red-500 to-amber-500 text-white text-xs md:text-sm font-bold tracking-[0.15em] sm:tracking-[0.2em] uppercase whitespace-nowrap shadow-2xl shadow-red-600/40 hover:-translate-y-0.5 transition">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
              Add to Cart
            </button>
          </form>
        <?php else: ?>
          <a href="<?= base_url('contact') ?>"
             class="mt-6 w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-white/10 ring-1 ring-white/15 text-white text-xs md:text-sm font-bold tracking-[0.2em] uppercase">
            Notify When Available
          </a>
        <?php endif; ?>

        <!-- Trust badges -->
        <div class="mt-6 grid grid-cols-3 gap-2 text-center">
          <?php foreach ([
            ['Authentic',  'M5 13l4 4L19 7'],
            ['Warranty',   'M9 12l2 2 4-4M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z'],
            ['Free Ship',  'M16 3h5v5M4 20L21 3M21 16v5h-5'],
          ] as $b): ?>
            <div class="rounded-xl bg-white/[0.04] ring-1 ring-white/10 p-3">
              <svg class="w-4 h-4 mx-auto text-amber-300" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="<?= $b[1] ?>"/></svg>
              <div class="mt-1.5 text-[10px] tracking-[0.1em] sm:tracking-[0.2em] uppercase font-bold text-white/65 whitespace-nowrap"><?= $b[0] ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- =========== DESCRIPTION + SPECS =========== -->
    <div class="mt-14 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
      <div class="lg:col-span-7">
        <div class="inline-flex items-center gap-2.5 mb-3">
          <span class="inline-block h-px w-7 bg-gradient-to-r from-red-500 to-amber-400"></span>
          <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">About this watch</span>
        </div>
        <h2 class="font-display text-2xl md:text-3xl font-bold text-white tracking-tight">Crafted for those who notice the details</h2>
        <p class="mt-4 text-white/70 leading-relaxed text-[15px]"><?= nl2br(esc($product['description'])) ?></p>
      </div>

      <?php if (!empty($specs)): ?>
      <div class="lg:col-span-5">
        <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-6">
          <div class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold mb-4">Specifications</div>
          <dl class="divide-y divide-white/5 text-sm">
            <?php foreach ($specs as $k => $v): ?>
              <div class="flex items-start justify-between gap-4 py-2.5">
                <dt class="text-white/55"><?= esc($k) ?></dt>
                <dd class="text-white text-right font-medium"><?= esc($v) ?></dd>
              </div>
            <?php endforeach; ?>
          </dl>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- =========== RELATED =========== -->
    <?php if (!empty($related)): ?>
    <div class="mt-16 md:mt-20">
      <div class="mb-8">
        <div class="inline-flex items-center gap-2.5 mb-3">
          <span class="inline-block h-px w-7 bg-gradient-to-r from-amber-400 to-red-500"></span>
          <span class="text-[10px] tracking-[0.4em] text-red-400 uppercase font-bold">You might also like</span>
        </div>
        <h2 class="font-display text-2xl md:text-4xl font-bold text-white tracking-tight">Similar timepieces</h2>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
        <?php foreach ($related as $r):
          $rPrice = $r['sale_price'] ?: $r['price'];
        ?>
        <a href="<?= base_url('product/' . $r['slug']) ?>"
           class="group relative block rounded-2xl bg-gradient-to-b from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 overflow-hidden hover:ring-amber-400/40 hover:-translate-y-1 transition-all duration-300">
          <div class="relative aspect-square overflow-hidden bg-neutral-950">
            <img src="<?= esc($r['image']) ?>" alt="<?= esc($r['name']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
          </div>
          <div class="p-4">
            <div class="text-[10px] tracking-[0.25em] text-amber-300/80 uppercase font-bold mb-1"><?= esc(ucfirst($r['brand_slug'] ?? '')) ?></div>
            <div class="font-display text-base font-bold text-white leading-tight line-clamp-2"><?= esc($r['name']) ?></div>
            <div class="mt-2 text-base font-bold text-white">₹<?= number_format($rPrice) ?></div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
