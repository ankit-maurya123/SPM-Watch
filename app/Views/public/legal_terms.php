<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $lastUpdated = 'April 30, 2026'; ?>

<nav class="relative z-10 max-w-3xl mx-auto px-5 md:px-8 -mt-[60px] md:-mt-[88px] pt-[80px] md:pt-[110px] text-[11px] md:text-xs text-white/45 tracking-wider">
  <ol class="flex items-center gap-1.5 flex-wrap">
    <li><a href="<?= base_url('/') ?>" class="hover:text-white transition">Home</a></li>
    <li class="text-white/25">/</li>
    <li class="text-white">Terms of Service</li>
  </ol>
</nav>

<section class="relative bg-black text-white pt-6 pb-6 md:pt-10 md:pb-10 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[600px] h-[400px] rounded-full bg-amber-500/15 blur-3xl"></div>
    <div class="absolute bottom-0 -right-20 w-72 h-72 rounded-full bg-red-500/10 blur-3xl"></div>
  </div>
  <div class="relative mx-auto max-w-3xl px-5 md:px-8">
    <div class="inline-flex items-center gap-2.5 mb-3 md:mb-4">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-amber-400"></span>
      <span class="text-[10px] md:text-xs tracking-[0.4em] text-amber-300 uppercase font-bold">Legal · Last updated <?= esc($lastUpdated) ?></span>
    </div>
    <h1 class="font-display font-bold text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight">
      The fine print, <span class="bg-gradient-to-r from-amber-400 via-rose-400 to-red-500 bg-clip-text text-transparent italic font-medium">in plain English.</span>
    </h1>
    <p class="mt-4 md:mt-5 text-sm md:text-base text-white/65 leading-relaxed max-w-2xl">
      Eligibility, acceptable use, pricing, cancellation, liability — the rules that keep this directory honest.
    </p>
  </div>
</section>

<section class="relative bg-black text-white pt-2 pb-12 md:pb-16 overflow-hidden">
  <div class="relative mx-auto max-w-3xl px-5 md:px-8">

    <?php
    $sections = [
      ['I',   'Eligibility',
        'You must be 18 years of age or older to use this site. By accessing any page beyond the home page, you confirm you are an adult under the laws of your country of residence and that adult content is legal where you are located.'],
      ['II',  'Acceptable use',
        'This site is a directory of independent adult companions. It is not a marketplace, a payment platform, or an agency. We do not employ the people listed and we are not a party to any meeting that may take place between you and a companion. You agree not to use the site for solicitation of illegal services, harassment, scraping, automated access, or any activity that violates Indian law.'],
      ['III', 'Service description',
        'We provide listings, reviews, photos, and contact details (typically WhatsApp). All bookings, scheduling, payment, and conduct happen directly between you and the companion. We do not handle money for any meeting and we cannot guarantee specific outcomes from any introduction.'],
      ['IV',  'Verification',
        'Profiles are reviewed by us before being listed (ID, phone, recent photos). Verification is a best-effort process and not a guarantee. We update photos regularly but you should always confirm what you are getting on WhatsApp before booking.'],
      ['V',   'Pricing',
        'Rates shown on a profile are indicative starting prices. The number quoted to you on WhatsApp is the binding price for that booking. We do not collect or hold money on behalf of any companion. We do not charge any fee from clients.'],
      ['VI',  'Cancellation',
        'Cancellations more than 30 minutes before the booked slot are free. Cancellations within the 30-minute window may incur a holding fee paid directly to the companion — this protects her time and keeps the directory fair for everyone.'],
      ['VII', 'Reviews',
        'Reviews submitted on profiles are owned by their authors. We moderate for spam and abuse but otherwise do not edit content. We may remove reviews that violate Indian law, our policies, or the dignity of the people listed.'],
      ['VIII','Limitation of liability',
        'To the fullest extent permitted by law, the operators of this site are not liable for any conduct, loss, injury, or dispute arising out of any meeting, transaction, or interaction between a user and a companion. Use of this site is at your own risk.'],
      ['IX',  'Intellectual property',
        'Site content (typography, layout, code, written copy) is owned by the operators. Photos belong to the companions or their licensed representatives. You may not copy, scrape, or republish this content without written permission.'],
      ['X',   'Indemnification',
        'You agree to indemnify and hold harmless the operators of this site from any claim or demand arising out of your misuse of the directory, violation of these terms, or violation of any law during a booking.'],
      ['XI',  'Governing law',
        'These terms are governed by the laws of India. Any dispute is subject to the exclusive jurisdiction of the courts at Bangalore, Karnataka.'],
      ['XII', 'Changes',
        'We can update these terms at any time. Material changes are announced on the home page for 14 days before taking effect. Continued use after that period constitutes acceptance.'],
    ];
    ?>

    <?php foreach ($sections as $idx => $s): [$roman, $title, $body] = $s; ?>
      <article class="py-6 md:py-8 border-b border-white/10 last:border-b-0">
        <div class="flex items-baseline gap-3 mb-3">
          <span class="font-display italic text-2xl md:text-3xl text-amber-300 leading-none"><?= esc($roman) ?>.</span>
          <span class="text-[9px] md:text-[10px] tracking-[0.4em] font-bold text-white/55 uppercase">Section <?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
        </div>
        <h2 class="font-display font-bold text-2xl md:text-3xl text-white leading-tight tracking-tight"><?= esc($title) ?></h2>
        <p class="mt-3 text-[14px] md:text-base text-white/70 leading-[1.75]"><?= esc($body) ?></p>
      </article>
    <?php endforeach; ?>

    <!-- Acknowledgment -->
    <div class="mt-8 rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 md:p-6">
      <div class="text-[9px] md:text-[10px] tracking-[0.4em] font-bold text-amber-300 uppercase mb-2">Acknowledgement</div>
      <p class="text-[13px] md:text-sm text-white/75 leading-relaxed">By browsing or messaging anyone via this directory, you confirm you have read these terms, are 18 years or older, and accept the rules above. If you don't, please leave the site now.</p>
    </div>

    <div class="mt-7 flex flex-wrap items-center justify-center gap-3 text-[11px] tracking-[0.25em] uppercase font-bold">
      <a href="<?= base_url('privacy') ?>"    class="text-white/60 hover:text-white transition">Privacy</a>
      <span class="text-white/20">·</span>
      <a href="<?= base_url('dmca') ?>" class="text-white/60 hover:text-white transition">DMCA</a>
      <span class="text-white/20">·</span>
      <a href="<?= base_url('contact') ?>"    class="text-white/60 hover:text-white transition">Contact</a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
