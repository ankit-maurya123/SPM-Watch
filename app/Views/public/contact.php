<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
helper('site');
$siteEmail   = site_setting('email');
$sitePhone   = site_setting('phone');
$siteAddress = site_setting('address');
$siteWA      = preg_replace('/\D/', '', (string) site_setting('whatsapp', '919999999999'));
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
      <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Get in Touch</span>
      <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-red-400"></span>
    </div>
    <h1 class="font-display font-bold text-5xl md:text-7xl leading-[0.95] tracking-tight text-white">
      Talk to a
      <span class="block bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">specialist.</span>
    </h1>
    <p class="mt-6 max-w-xl mx-auto text-base md:text-lg text-white/65 leading-relaxed">
      Call, WhatsApp, or visit our MG Road boutique. We're real people, and we know watches inside out.
    </p>
  </div>
</section>

<!-- ============ CONTACT METHODS + FORM ============ -->
<section id="thanks" class="relative py-10 md:py-16">
  <div class="mx-auto max-w-7xl px-5 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">

    <!-- Contact methods -->
    <div class="lg:col-span-5 space-y-4">
      <?php if ($sitePhone): ?>
      <a href="tel:<?= esc($sitePhone) ?>"
         class="group flex items-start gap-4 p-5 rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 hover:ring-red-400/30 transition">
        <span class="inline-flex w-12 h-12 items-center justify-center rounded-xl bg-gradient-to-br from-red-500 to-red-700 text-white shadow-lg shadow-red-500/40">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
        </span>
        <div>
          <div class="text-[10px] tracking-[0.3em] text-red-300 uppercase font-bold">Call us</div>
          <div class="mt-1 font-display text-lg font-bold text-white"><?= esc($sitePhone) ?></div>
          <div class="text-xs text-white/50 mt-0.5">Mon–Sat · 10 AM – 9 PM</div>
        </div>
      </a>
      <?php endif; ?>

      <a href="https://wa.me/<?= esc($siteWA) ?>" target="_blank" rel="noopener"
         class="group flex items-start gap-4 p-5 rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 hover:ring-emerald-400/30 transition">
        <span class="inline-flex w-12 h-12 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-white shadow-lg shadow-emerald-500/40">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/></svg>
        </span>
        <div>
          <div class="text-[10px] tracking-[0.3em] text-emerald-300 uppercase font-bold">WhatsApp</div>
          <div class="mt-1 font-display text-lg font-bold text-white">Chat anytime</div>
          <div class="text-xs text-white/50 mt-0.5">Usually reply within 15 minutes</div>
        </div>
      </a>

      <?php if ($siteEmail): ?>
      <a href="mailto:<?= esc($siteEmail) ?>"
         class="group flex items-start gap-4 p-5 rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 hover:ring-amber-400/30 transition">
        <span class="inline-flex w-12 h-12 items-center justify-center rounded-xl bg-gradient-to-br from-amber-500 to-amber-700 text-white shadow-lg shadow-amber-500/40">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </span>
        <div>
          <div class="text-[10px] tracking-[0.3em] text-amber-300 uppercase font-bold">Email</div>
          <div class="mt-1 font-display text-base font-bold text-white break-all"><?= esc($siteEmail) ?></div>
          <div class="text-xs text-white/50 mt-0.5">We reply within 24 hours</div>
        </div>
      </a>
      <?php endif; ?>

      <?php if ($siteAddress): ?>
      <div class="flex items-start gap-4 p-5 rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10">
        <span class="inline-flex w-12 h-12 items-center justify-center rounded-xl bg-gradient-to-br from-rose-500 to-rose-700 text-white shadow-lg shadow-rose-500/40">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </span>
        <div>
          <div class="text-[10px] tracking-[0.3em] text-rose-300 uppercase font-bold">Visit Boutique</div>
          <div class="mt-1 text-sm text-white/85 leading-relaxed"><?= esc($siteAddress) ?></div>
          <div class="text-xs text-white/50 mt-0.5">Mon–Sat · 10 AM – 9 PM</div>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Form -->
    <div class="lg:col-span-7">
      <div class="rounded-3xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-6 md:p-10">
        <div class="inline-flex items-center gap-2.5 mb-3">
          <span class="inline-block h-px w-7 bg-gradient-to-r from-red-500 to-amber-400"></span>
          <span class="text-[10px] tracking-[0.4em] text-amber-300 uppercase font-bold">Send a message</span>
        </div>
        <h2 class="font-display text-2xl md:text-3xl font-bold text-white tracking-tight">Tell us what you're looking for</h2>
        <p class="mt-2 text-white/55 text-sm">Whether it's a specific reference, a service request, or you just want to chat watches — drop a note and we'll be in touch.</p>

        <form method="post" action="<?= base_url('contact') ?>" class="mt-7 space-y-4">
          <?= csrf_field() ?>
          <div class="grid sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Name *</label>
              <input type="text" name="name" required value="<?= esc(old('name')) ?>"
                     class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 transition">
            </div>
            <div>
              <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Phone</label>
              <input type="text" name="phone" value="<?= esc(old('phone')) ?>"
                     class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 transition">
            </div>
          </div>
          <div>
            <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Email</label>
            <input type="email" name="email" value="<?= esc(old('email')) ?>"
                   class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 transition">
          </div>
          <div>
            <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Subject</label>
            <input type="text" name="subject" placeholder="e.g. Looking for Rolex Submariner" value="<?= esc(old('subject')) ?>"
                   class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 transition">
          </div>
          <div>
            <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-2">Message *</label>
            <textarea name="message" rows="5" required
                      class="w-full bg-white/10 ring-1 ring-white/15 text-white placeholder-white/30 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 transition"><?= esc(old('message')) ?></textarea>
          </div>
          <button type="submit"
                  class="w-full inline-flex items-center justify-center gap-2 px-7 py-4 rounded-full bg-gradient-to-r from-red-600 via-red-500 to-amber-500 text-white text-xs md:text-sm font-bold tracking-[0.22em] uppercase shadow-2xl shadow-red-600/40 hover:-translate-y-0.5 transition">
            Send Message
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
