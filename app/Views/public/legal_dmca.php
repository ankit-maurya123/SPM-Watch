<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
helper('site');
$lastUpdated = 'April 30, 2026';
$dmcaEmail   = site_setting('email', 'dmca@bangaloreweb.local');
?>

<nav class="relative z-10 max-w-3xl mx-auto px-5 md:px-8 -mt-[60px] md:-mt-[88px] pt-[80px] md:pt-[110px] text-[11px] md:text-xs text-white/45 tracking-wider">
  <ol class="flex items-center gap-1.5 flex-wrap">
    <li><a href="<?= base_url('/') ?>" class="hover:text-white transition">Home</a></li>
    <li class="text-white/25">/</li>
    <li class="text-white">DMCA Takedown Policy</li>
  </ol>
</nav>

<section class="relative bg-black text-white pt-6 pb-6 md:pt-10 md:pb-10 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[600px] h-[400px] rounded-full bg-rose-500/15 blur-3xl"></div>
    <div class="absolute bottom-0 -right-20 w-72 h-72 rounded-full bg-amber-500/10 blur-3xl"></div>
  </div>
  <div class="relative mx-auto max-w-3xl px-5 md:px-8">
    <div class="inline-flex items-center gap-2.5 mb-3 md:mb-4">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-rose-400"></span>
      <span class="text-[10px] md:text-xs tracking-[0.4em] text-rose-300 uppercase font-bold">Legal · Last updated <?= esc($lastUpdated) ?></span>
    </div>
    <h1 class="font-display font-bold text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight">
      DMCA &amp; <span class="bg-gradient-to-r from-rose-400 via-red-400 to-amber-400 bg-clip-text text-transparent italic font-medium">takedown.</span>
    </h1>
    <p class="mt-4 md:mt-5 text-sm md:text-base text-white/65 leading-relaxed max-w-2xl">
      How to report copyright infringement — we remove flagged content within 24 hours and reach out to the original poster.
    </p>
  </div>
</section>

<section class="relative bg-black text-white pt-2 pb-12 md:pb-16 overflow-hidden">
  <div class="relative mx-auto max-w-3xl px-5 md:px-8">

    <!-- Quick contact card -->
    <div class="rounded-2xl bg-gradient-to-br from-rose-600/15 via-amber-500/10 to-transparent ring-1 ring-rose-400/25 p-5 md:p-6 mb-7">
      <div class="flex items-start gap-3">
        <span class="inline-flex w-10 h-10 items-center justify-center rounded-full bg-rose-500 text-white flex-shrink-0 shadow-md shadow-rose-600/40">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 9v4M12 17h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        </span>
        <div class="flex-1 min-w-0">
          <h3 class="font-display font-bold text-lg md:text-xl text-white leading-tight">Need a fast takedown?</h3>
          <p class="mt-1 text-[13px] md:text-sm text-white/75 leading-relaxed">Email the address below with the form details from Section II. We respond within <span class="font-semibold text-rose-200">24 hours</span> and remove valid claims within 48.</p>
          <a href="mailto:<?= esc($dmcaEmail) ?>?subject=DMCA%20Takedown%20Request" class="mt-3 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-rose-500/20 ring-1 ring-rose-400/30 text-rose-200 hover:bg-rose-500 hover:text-white text-[11px] font-bold tracking-[0.2em] uppercase transition">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <?= esc($dmcaEmail) ?>
          </a>
        </div>
      </div>
    </div>

    <?php
    $sections = [
      ['I',   'Our policy',
        'We respect the intellectual-property rights of photographers, agencies, and individuals. If you believe a photo, text excerpt, or any other content on this site infringes a copyright you own (or are authorised to act for), use the procedure below and we will remove the content quickly while we investigate.'],
      ['II',  'What to include in your notice',
        'A complete DMCA-style notice must contain: (a) your full legal name, (b) physical address, (c) email and phone, (d) the exact URL(s) of the infringing material on this site, (e) a description of the original work and where it can be seen, (f) a statement under penalty of perjury that you are the rights-holder or authorised agent, (g) your physical or electronic signature.'],
      ['III', 'Where to send it',
        'Email your notice as a single PDF or plain-text message to the address shown above. Use the subject line "DMCA Takedown Request". Postal notices are not accepted; email is the only channel that triggers our 24-hour response window.'],
      ['IV',  'What happens next',
        'Step 1: We acknowledge your email within 24 hours. Step 2: Valid notices result in the content being taken offline within 48 hours. Step 3: We notify the original poster (the model or her representative) and give them 14 days to file a counter-notice. Step 4: If no counter-notice arrives, the content stays down permanently.'],
      ['V',   'Counter-notice',
        'If you are the poster and believe the takedown was a mistake, you can file a counter-notice. It must include your contact details, identification of the removed content, a statement under penalty of perjury that the removal was an error, and your consent to the jurisdiction of Bangalore courts. We will restore the content within 10–14 business days unless the original claimant files for an injunction.'],
      ['VI',  'Repeat infringers',
        'Accounts (or models) that receive multiple verified DMCA notices are removed from the directory permanently. We keep a private record of removed content to prevent re-uploads.'],
      ['VII', 'Bad-faith claims',
        'Filing a knowingly false DMCA notice is a serious offence. You may be liable for damages — including legal fees — incurred by us, the model, or any third party harmed by your false claim. Submit only after confirming you actually own the rights you are asserting.'],
      ['VIII','Indian context',
        'In addition to the US Digital Millennium Copyright Act, we honour takedown requests under Section 79 of the Indian IT Act, 2000, and the IT (Intermediary Guidelines) 2021. The procedure above satisfies both. Bangalore courts have exclusive jurisdiction over any dispute relating to these notices.'],
    ];
    ?>

    <?php foreach ($sections as $idx => $s): [$roman, $title, $body] = $s; ?>
      <article class="py-6 md:py-8 border-b border-white/10 last:border-b-0">
        <div class="flex items-baseline gap-3 mb-3">
          <span class="font-display italic text-2xl md:text-3xl text-rose-300 leading-none"><?= esc($roman) ?>.</span>
          <span class="text-[9px] md:text-[10px] tracking-[0.4em] font-bold text-white/55 uppercase">Section <?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
        </div>
        <h2 class="font-display font-bold text-2xl md:text-3xl text-white leading-tight tracking-tight"><?= esc($title) ?></h2>
        <p class="mt-3 text-[14px] md:text-base text-white/70 leading-[1.75]"><?= esc($body) ?></p>
      </article>
    <?php endforeach; ?>

    <!-- Notice template -->
    <div class="mt-8 rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 md:p-6">
      <div class="text-[9px] md:text-[10px] tracking-[0.4em] font-bold text-amber-300 uppercase mb-3">Copy-paste template</div>
      <pre class="whitespace-pre-wrap font-mono text-[12px] md:text-[13px] text-white/75 leading-relaxed">To: <?= esc($dmcaEmail) ?>
Subject: DMCA Takedown Request

I, [your full name], am the owner / authorised agent of [original work].
The infringing material is at: [exact URL on this site]
Original work can be viewed at: [URL or description]
I have a good-faith belief that use of the material is unauthorised.
The information in this notice is accurate, and under penalty of perjury,
I am authorised to act on behalf of the owner.

Address: [your address]
Phone: [your phone]
Signature: [name]    Date: [date]
</pre>
    </div>

    <div class="mt-7 flex flex-wrap items-center justify-center gap-3 text-[11px] tracking-[0.25em] uppercase font-bold">
      <a href="<?= base_url('privacy') ?>"        class="text-white/60 hover:text-white transition">Privacy</a>
      <span class="text-white/20">·</span>
      <a href="<?= base_url('terms') ?>"          class="text-white/60 hover:text-white transition">Terms</a>
      <span class="text-white/20">·</span>
      <a href="<?= base_url('return-policy') ?>"  class="text-white/60 hover:text-white transition">Return Policy</a>
      <span class="text-white/20">·</span>
      <a href="<?= base_url('contact') ?>"        class="text-white/60 hover:text-white transition">Contact</a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
