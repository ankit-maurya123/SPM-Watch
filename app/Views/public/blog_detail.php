<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$catTone = [
  'Concierge Guide' => 'red',
  'Hotels'          => 'amber',
  'Verification'    => 'emerald',
  'Etiquette'       => 'rose',
  'Guide'           => 'orange',
];
$tone = $catTone[$post['category'] ?? ''] ?? 'red';

// Drop-cap: pull the first character from the rendered content body
$bodyHtml  = $post['content'] ?: '';
$plainBody = trim(strip_tags($bodyHtml));
$firstLetter = mb_substr($plainBody, 0, 1) ?: 'A';
?>

<!-- Reading progress bar -->
<div id="readBar" class="fixed top-0 left-0 right-0 h-[3px] bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 z-[60] origin-left scale-x-0 transition-transform" style="transform-origin: left center;"></div>

<!-- Breadcrumb -->
<nav class="relative z-10 max-w-3xl mx-auto px-5 md:px-8 -mt-[60px] md:-mt-[88px] pt-[80px] md:pt-[110px] text-[11px] md:text-xs text-white/45 tracking-wider">
  <ol class="flex items-center gap-1.5 flex-wrap">
    <li><a href="<?= base_url('/') ?>" class="hover:text-white transition">Home</a></li>
    <li class="text-white/25">/</li>
    <li><a href="<?= base_url('blog') ?>" class="hover:text-white transition">Journal</a></li>
    <li class="text-white/25">/</li>
    <li class="text-white truncate"><?= esc($post['title']) ?></li>
  </ol>
</nav>

<!-- ===== Article header (no image, type-only) ===== -->
<article id="article" class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-14 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-20 -right-32 w-96 h-96 rounded-full bg-<?= $tone ?>-500/10 blur-3xl"></div>
    <div class="absolute bottom-1/3 -left-32 w-96 h-96 rounded-full bg-amber-500/8 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-3xl px-5 md:px-8">

    <!-- Masthead row -->
    <div class="flex items-center justify-between gap-3 mb-5 md:mb-7 pb-4 md:pb-5 border-b border-white/10 text-[10px] md:text-[11px] tracking-[0.3em] uppercase font-mono">
      <div class="flex items-center gap-3">
        <span class="font-bold text-amber-300">Vol. 01 · No. <?= str_pad((string) $post['id'], 3, '0', STR_PAD_LEFT) ?></span>
        <?php if (!empty($post['category'])): ?>
          <span class="text-white/30">·</span>
          <span class="text-<?= $tone ?>-300 font-bold"><?= esc($post['category']) ?></span>
        <?php endif; ?>
      </div>
      <span class="text-white/45"><?= (int) $post['mins_read'] ?> min read</span>
    </div>

    <!-- Massive editorial title -->
    <h1 class="font-display font-bold text-4xl sm:text-5xl md:text-6xl lg:text-7xl text-white leading-[1.02] tracking-tight">
      <?= esc($post['title']) ?>
    </h1>

    <?php if (!empty($post['excerpt'])): ?>
      <p class="mt-4 md:mt-5 font-display italic text-lg md:text-xl lg:text-2xl text-white/65 leading-snug max-w-2xl">
        <?= esc($post['excerpt']) ?>
      </p>
    <?php endif; ?>

    <!-- Byline + date -->
    <div class="mt-5 md:mt-7 flex items-center gap-3">
      <div class="w-9 h-9 rounded-full bg-gradient-to-br from-red-500 to-amber-400 flex items-center justify-center text-white font-bold text-sm">
        E
      </div>
      <div>
        <div class="text-sm font-semibold text-white">The Editorial Desk</div>
        <div class="text-[11px] tracking-wider text-white/45 font-mono">
          <?= esc(date('F j, Y', strtotime($post['published_at'] ?: $post['created_at']))) ?>
        </div>
      </div>
      <button type="button" onclick="copyShareLink(this)" class="ml-auto inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/5 ring-1 ring-white/10 text-[10px] md:text-[11px] tracking-wider font-bold uppercase text-white/70 hover:bg-white/10 hover:text-white transition">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
        Share
      </button>
    </div>

    <!-- Decorative rule -->
    <div class="my-7 md:my-10 flex items-center gap-3" aria-hidden="true">
      <span class="h-px flex-1 bg-gradient-to-r from-transparent via-white/15 to-transparent"></span>
      <span class="font-display text-xl text-<?= $tone ?>-300">◆ &nbsp; ◇ &nbsp; ◆</span>
      <span class="h-px flex-1 bg-gradient-to-r from-transparent via-white/15 to-transparent"></span>
    </div>

    <!-- Body with drop-cap -->
    <div class="prose prose-invert max-w-none text-[15px] md:text-lg text-white/80 leading-[1.85]">
      <span class="float-left font-display font-bold leading-[0.82] mr-3 mt-1.5 bg-gradient-to-br from-<?= $tone ?>-300 via-amber-300 to-<?= $tone ?>-500 bg-clip-text text-transparent text-7xl md:text-8xl select-none"><?= esc($firstLetter) ?></span>
      <?= $bodyHtml ?>
    </div>

    <!-- Closing colophon -->
    <div class="mt-10 md:mt-12 pt-5 md:pt-6 border-t border-white/10 flex items-center justify-between gap-3 text-[10px] md:text-[11px] tracking-[0.3em] uppercase font-mono text-white/45">
      <span>Editor · <span class="text-white/75">Bangalore<span class="text-red-400">Web</span></span></span>
      <span class="hidden sm:block">— end —</span>
      <span><?= esc(date('M Y', strtotime($post['published_at'] ?: $post['created_at']))) ?></span>
    </div>
  </div>
</article>

<!-- ===== Related posts (text-cover style) ===== -->
<?php if (!empty($related)): ?>
<section class="relative bg-black text-white pt-6 pb-8 md:pt-10 md:pb-12 overflow-hidden">
  <div class="relative mx-auto max-w-7xl px-5 md:px-8">
    <div class="text-center max-w-2xl mx-auto mb-6 md:mb-8">
      <p class="text-[9px] md:text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Read next</p>
      <h2 class="mt-1 font-display font-bold text-2xl md:text-4xl text-white leading-tight tracking-tight">
        Three more <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">essays.</span>
      </h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 md:gap-5">
      <?php foreach ($related as $idx => $r): $rTone = $catTone[$r['category'] ?? ''] ?? 'red'; ?>
        <a href="<?= base_url('blog/' . $r['slug']) ?>"
           class="group relative block aspect-[4/5] rounded-xl md:rounded-2xl overflow-hidden ring-1 ring-white/10 hover:ring-<?= $rTone ?>-400/40 hover:-translate-y-1 transition-all
                  bg-gradient-to-br from-<?= $rTone ?>-900/30 via-neutral-950 to-black p-5 md:p-6 flex flex-col">
          <div class="pointer-events-none absolute inset-0 opacity-[0.05]" aria-hidden="true" style="background-image: radial-gradient(circle, white 0.5px, transparent 1px); background-size: 18px 18px;"></div>
          <div class="pointer-events-none absolute -top-20 -right-20 w-56 h-56 rounded-full bg-<?= $rTone ?>-500/20 blur-3xl"></div>

          <div class="relative flex items-start justify-between gap-2 mb-auto">
            <div>
              <div class="text-[9px] tracking-[0.4em] font-mono uppercase font-bold text-amber-300">Vol. 01 · No. <?= str_pad((string) ($idx + 2), 3, '0', STR_PAD_LEFT) ?></div>
              <?php if (!empty($r['category'])): ?>
                <div class="mt-1.5 text-[9px] tracking-[0.4em] uppercase font-bold text-<?= $rTone ?>-300"><?= esc($r['category']) ?></div>
              <?php endif; ?>
            </div>
            <span class="text-[9px] tracking-[0.3em] font-mono text-white/40 uppercase"><?= (int) $r['mins_read'] ?> min</span>
          </div>

          <div class="relative my-4 flex items-center gap-2">
            <span class="h-px flex-1 bg-gradient-to-r from-transparent via-white/15 to-transparent"></span>
            <span class="font-display text-<?= $rTone ?>-300 text-base">◆</span>
            <span class="h-px flex-1 bg-gradient-to-r from-transparent via-white/15 to-transparent"></span>
          </div>

          <h3 class="relative font-display font-bold text-xl sm:text-2xl md:text-[1.5rem] text-white leading-[1.05] tracking-tight"><?= esc($r['title']) ?></h3>

          <div class="relative mt-auto pt-4 flex items-end justify-between gap-2">
            <span class="text-[9px] tracking-[0.3em] font-mono text-white/45 uppercase"><?= esc(date('M d, Y', strtotime($r['published_at'] ?: $r['created_at']))) ?></span>
            <span class="inline-flex w-8 h-8 items-center justify-center rounded-full bg-white/8 ring-1 ring-white/15 text-white/85 group-hover:bg-<?= $rTone ?>-500 group-hover:ring-<?= $rTone ?>-300/50 group-hover:text-white transition-all">
              <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<script>
// Reading progress
(function () {
  var bar = document.getElementById('readBar');
  var article = document.getElementById('article');
  if (!bar || !article) return;
  function update() {
    var rect = article.getBoundingClientRect();
    var total = article.offsetHeight - window.innerHeight;
    var scrolled = -rect.top;
    var pct = Math.max(0, Math.min(1, scrolled / Math.max(1, total)));
    bar.style.transform = 'scaleX(' + pct + ')';
  }
  document.addEventListener('scroll', update, { passive: true });
  update();
})();
function copyShareLink(btn) {
  var url = window.location.href;
  if (navigator.share) navigator.share({ title: document.title, url: url }).catch(function(){});
  else if (navigator.clipboard) navigator.clipboard.writeText(url).then(function () {
    var orig = btn.innerHTML;
    btn.innerHTML = '<span class="text-emerald-300">✓ Copied</span>';
    setTimeout(function () { btn.innerHTML = orig; }, 1800);
  });
}
</script>

<?= $this->endSection() ?>
