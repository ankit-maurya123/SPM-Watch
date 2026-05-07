<?php
// SPM Watch logo · watch-face mark + wordmark
// Usage:  echo view('partials/logo', ['size' => 'sm'|'md'|'lg', 'showText' => true]);
$size      = $size      ?? 'md';   // sm, md, lg
$showText  = $showText  ?? true;
$textColor = $textColor ?? 'text-white';
$linkUrl   = $linkUrl   ?? base_url('/');

$mark = ['sm' => 'h-7 w-7', 'md' => 'h-9 w-9', 'lg' => 'h-12 w-12'][$size] ?? 'h-9 w-9';
$word = ['sm' => 'text-sm', 'md' => 'text-base md:text-lg', 'lg' => 'text-lg md:text-2xl'][$size] ?? 'text-base md:text-lg';
$gap  = ['sm' => 'gap-2', 'md' => 'gap-2.5', 'lg' => 'gap-3'][$size] ?? 'gap-2.5';
?>
<a href="<?= esc($linkUrl) ?>" class="inline-flex items-center <?= $gap ?> shrink-0 group" aria-label="SPM Watch home">

  <!-- ========== WATCH-FACE MARK ========== -->
  <span class="relative inline-flex <?= $mark ?> items-center justify-center">

    <!-- Outer glow on hover -->
    <span class="absolute inset-0 rounded-full bg-gradient-to-br from-red-500/40 to-amber-400/40 blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-500"></span>

    <!-- Logo SVG -->
    <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" class="relative w-full h-full" aria-hidden="true">

      <!-- Gradients -->
      <defs>
        <linearGradient id="logoBezel-<?= esc($size) ?>" x1="4" y1="4" x2="44" y2="44" gradientUnits="userSpaceOnUse">
          <stop offset="0" stop-color="#dc2626"/>
          <stop offset="0.5" stop-color="#ef4444"/>
          <stop offset="1" stop-color="#fbbf24"/>
        </linearGradient>
        <radialGradient id="logoFace-<?= esc($size) ?>" cx="0.5" cy="0.4" r="0.6">
          <stop offset="0" stop-color="#1c1917"/>
          <stop offset="1" stop-color="#000000"/>
        </radialGradient>
        <linearGradient id="logoHand-<?= esc($size) ?>" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0" stop-color="#fcd34d"/>
          <stop offset="1" stop-color="#f59e0b"/>
        </linearGradient>
      </defs>

      <!-- Outer bezel ring (the watch case) -->
      <circle cx="24" cy="24" r="22" fill="url(#logoBezel-<?= esc($size) ?>)"/>

      <!-- Inner face -->
      <circle cx="24" cy="24" r="18" fill="url(#logoFace-<?= esc($size) ?>)"/>

      <!-- 12 / 3 / 6 / 9 hour markers (gold) -->
      <rect x="23" y="8"  width="2" height="3" rx="1" fill="#fcd34d"/>
      <rect x="37" y="23" width="3" height="2" rx="1" fill="#fcd34d"/>
      <rect x="23" y="37" width="2" height="3" rx="1" fill="#fcd34d"/>
      <rect x="8"  y="23" width="3" height="2" rx="1" fill="#fcd34d"/>

      <!-- Subtle minute ticks (8 small) -->
      <g fill="#ffffff" opacity="0.35">
        <circle cx="32" cy="11" r="0.7"/>
        <circle cx="37" cy="16" r="0.7"/>
        <circle cx="37" cy="32" r="0.7"/>
        <circle cx="32" cy="37" r="0.7"/>
        <circle cx="16" cy="37" r="0.7"/>
        <circle cx="11" cy="32" r="0.7"/>
        <circle cx="11" cy="16" r="0.7"/>
        <circle cx="16" cy="11" r="0.7"/>
      </g>

      <!-- Hour hand (pointing to ~10 o'clock — at the brand-identifying angle) -->
      <line x1="24" y1="24" x2="16" y2="16" stroke="url(#logoHand-<?= esc($size) ?>)" stroke-width="2.4" stroke-linecap="round"/>

      <!-- Minute hand (pointing to ~2 o'clock) -->
      <line x1="24" y1="24" x2="32" y2="13" stroke="#ffffff" stroke-width="1.6" stroke-linecap="round" opacity="0.95"/>

      <!-- Second hand (thin red, pointing to ~8 o'clock) -->
      <line x1="24" y1="24" x2="14" y2="33" stroke="#ef4444" stroke-width="0.9" stroke-linecap="round"/>

      <!-- Center pivot -->
      <circle cx="24" cy="24" r="2" fill="#fbbf24"/>
      <circle cx="24" cy="24" r="0.9" fill="#7f1d1d"/>
    </svg>
  </span>

  <!-- ========== WORDMARK ========== -->
  <?php if ($showText): ?>
    <span class="font-display <?= $word ?> font-bold <?= $textColor ?> group-hover:text-amber-300 transition tracking-tight leading-none flex flex-col">
      <span class="flex items-baseline gap-1">
        <span>SPM</span>
        <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent italic font-medium">Watch</span>
      </span>
      <?php if ($size !== 'sm'): ?>
        <span class="hidden sm:block text-[7px] md:text-[8px] tracking-[0.35em] uppercase font-bold text-white/40 mt-1">Timeless · Bangalore</span>
      <?php endif; ?>
    </span>
  <?php endif; ?>
</a>
