<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
helper('site');
$lastUpdated = 'April 30, 2026';
?>

<nav class="relative z-10 max-w-3xl mx-auto px-5 md:px-8 -mt-[60px] md:-mt-[88px] pt-[80px] md:pt-[110px] text-[11px] md:text-xs text-white/45 tracking-wider">
  <ol class="flex items-center gap-1.5 flex-wrap">
    <li><a href="<?= base_url('/') ?>" class="hover:text-white transition">Home</a></li>
    <li class="text-white/25">/</li>
    <li class="text-white">Refund &amp; Return Policy</li>
  </ol>
</nav>

<section class="relative bg-black text-white pt-6 pb-6 md:pt-10 md:pb-10 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[600px] h-[400px] rounded-full bg-emerald-500/15 blur-3xl"></div>
    <div class="absolute bottom-0 -right-20 w-72 h-72 rounded-full bg-amber-500/10 blur-3xl"></div>
  </div>
  <div class="relative mx-auto max-w-3xl px-5 md:px-8">
    <div class="inline-flex items-center gap-2.5 mb-3 md:mb-4">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-emerald-400"></span>
      <span class="text-[10px] md:text-xs tracking-[0.4em] text-emerald-300 uppercase font-bold">Legal · Last updated <?= esc($lastUpdated) ?></span>
    </div>
    <h1 class="font-display font-bold text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight">
      Refunds, <span class="bg-gradient-to-r from-emerald-400 via-amber-400 to-red-400 bg-clip-text text-transparent italic font-medium">fairly handled.</span>
    </h1>
    <p class="mt-4 md:mt-5 text-sm md:text-base text-white/65 leading-relaxed max-w-2xl">
      Cancellations, no-shows, refunds, and complaints — what happens, how fast, and who pays. Fair to both sides.
    </p>
  </div>
</section>

<section class="relative bg-black text-white pt-2 pb-12 md:pb-16 overflow-hidden">
  <div class="relative mx-auto max-w-3xl px-5 md:px-8">

    <!-- Quick rules card -->
    <div class="rounded-2xl bg-gradient-to-br from-emerald-600/15 via-amber-500/10 to-transparent ring-1 ring-emerald-400/25 p-5 md:p-6 mb-7">
      <div class="text-[9px] md:text-[10px] tracking-[0.4em] font-bold text-emerald-300 uppercase mb-3">The short version</div>
      <ul class="space-y-2 text-[13px] md:text-sm text-white/85">
        <?php foreach ([
          ['Cancel >30 min before', 'No fee · full courtesy', 'emerald'],
          ['Cancel <30 min before', '25% holding fee', 'amber'],
          ['No-show after arrival', '50% of agreed rate',  'rose'],
          ['Companion no-show',     '100% refund + first-evening 25% off voucher', 'emerald'],
          ['Misrepresented profile','100% refund + permanent removal of listing', 'red'],
        ] as $r): ?>
          <li class="flex items-start gap-2.5">
            <span class="inline-flex w-5 h-5 rounded-full bg-<?= $r[2] ?>-500/20 ring-1 ring-<?= $r[2] ?>-400/40 text-<?= $r[2] ?>-300 flex-shrink-0 items-center justify-center mt-0.5">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
            </span>
            <span><span class="font-semibold text-white"><?= esc($r[0]) ?></span> — <?= esc($r[1]) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <?php
    $sections = [
      ['I',   'Free cancellation window',
        'You can cancel any booking up to 30 minutes before the agreed start time at no cost. Just send a single message on the same WhatsApp thread you used to book — no questions asked, no holding fee, no awkward call. Your time is yours.'],
      ['II',  'Late cancellation',
        'Cancellations within the 30-minute window incur a 25% holding fee, paid directly to the companion to cover her time, travel, and turn-down of other bookings. We don\'t collect this — it goes straight to her, and is settled inside the same WhatsApp thread.'],
      ['III', 'Client no-show',
        'If you don\'t arrive at the agreed venue within 30 minutes of the scheduled start, the booking is treated as a no-show. The companion is entitled to 50% of the agreed rate. Future bookings are paused until the no-show fee is settled.'],
      ['IV',  'Companion no-show',
        'If the companion does not show up, you receive a 100% refund of any holding fee paid to us, plus a 25%-off voucher for your next booking, valid for 60 days. We also pause her listing immediately and review the cause within 24 hours.'],
      ['V',   'Misrepresented profile',
        'If the person who arrives is materially different from the listing — different face, different age range, different ethnicity — you can decline at the door and receive a 100% refund. Send proof (photo, video) to the WhatsApp number listed in the footer. We remove the listing permanently and ban the operator from re-listing.'],
      ['VI',  'Service quality complaints',
        'For complaints about hygiene, behaviour, or service that don\'t meet our minimum standard, file a complaint within 12 hours via WhatsApp. We investigate within 48 hours, mediate refunds where appropriate, and may issue a partial refund (typically 30–50%) directly from our editor\'s account, recovered later from the companion.'],
      ['VII', 'Refund timing',
        'Where a refund is owed by us, it lands in the same payment method you used (UPI, card, bank) within 3 business days. Refunds owed by a companion are handled directly between you and her — we mediate but do not hold the funds.'],
      ['VIII','What is not refundable',
        'Travel time and travel expense incurred for outcall bookings, additional hours added during a session, paid extras requested mid-evening, and bookings completed in full are not refundable. We do not refund "buyer\'s remorse" — once an evening is delivered as described, it is delivered.'],
      ['IX',  'Disputes',
        'If we cannot mediate a refund within 7 days, you may escalate to a written complaint addressed to the editorial desk via the email in the footer. We respond within 5 business days. The decision of the editorial desk is final and binding within the directory; users retain all rights under Indian consumer law.'],
      ['X',   'Returns of physical items',
        'This is a directory of services. We do not sell physical goods, so traditional "return" of a physical item is not applicable. Any physical merchandise we may sell from time to time (e.g. branded gifts) follows a standard 7-day return window — the rules above apply for service bookings only.'],
    ];
    ?>

    <?php foreach ($sections as $idx => $s): [$roman, $title, $body] = $s; ?>
      <article class="py-6 md:py-8 border-b border-white/10 last:border-b-0">
        <div class="flex items-baseline gap-3 mb-3">
          <span class="font-display italic text-2xl md:text-3xl text-emerald-300 leading-none"><?= esc($roman) ?>.</span>
          <span class="text-[9px] md:text-[10px] tracking-[0.4em] font-bold text-white/55 uppercase">Section <?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
        </div>
        <h2 class="font-display font-bold text-2xl md:text-3xl text-white leading-tight tracking-tight"><?= esc($title) ?></h2>
        <p class="mt-3 text-[14px] md:text-base text-white/70 leading-[1.75]"><?= esc($body) ?></p>
      </article>
    <?php endforeach; ?>

    <!-- File a refund CTA -->
    <div class="mt-8 rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 md:p-6 text-center">
      <h3 class="font-display font-bold text-xl md:text-2xl text-white mb-1.5">Need a refund?</h3>
      <p class="text-[13px] md:text-sm text-white/65 mb-4">Send a single WhatsApp message — the editor reads everything within 5 minutes.</p>
      <a href="<?= esc(site_whatsapp_link("Hi, I'd like to file a refund / return request.")) ?>" target="_blank" rel="noopener"
         class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-emerald-600 to-emerald-500 text-white text-xs md:text-sm font-bold tracking-[0.18em] uppercase shadow-lg shadow-emerald-600/40 hover:-translate-y-0.5 transition">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487"/></svg>
        File refund on WhatsApp
      </a>
    </div>

    <div class="mt-7 flex flex-wrap items-center justify-center gap-3 text-[11px] tracking-[0.25em] uppercase font-bold">
      <a href="<?= base_url('privacy') ?>" class="text-white/60 hover:text-white transition">Privacy</a>
      <span class="text-white/20">·</span>
      <a href="<?= base_url('terms') ?>"   class="text-white/60 hover:text-white transition">Terms</a>
      <span class="text-white/20">·</span>
      <a href="<?= base_url('dmca') ?>"    class="text-white/60 hover:text-white transition">DMCA</a>
      <span class="text-white/20">·</span>
      <a href="<?= base_url('contact') ?>" class="text-white/60 hover:text-white transition">Contact</a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
