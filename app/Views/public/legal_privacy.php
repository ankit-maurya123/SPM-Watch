<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$lastUpdated = 'April 30, 2026';
$tone = 'red';
?>

<!-- ===== Breadcrumb ===== -->
<nav class="relative z-10 max-w-3xl mx-auto px-5 md:px-8 -mt-[60px] md:-mt-[88px] pt-[80px] md:pt-[110px] text-[11px] md:text-xs text-white/45 tracking-wider">
  <ol class="flex items-center gap-1.5 flex-wrap">
    <li><a href="<?= base_url('/') ?>" class="hover:text-white transition">Home</a></li>
    <li class="text-white/25">/</li>
    <li class="text-white">Privacy Policy</li>
  </ol>
</nav>

<!-- ===== HERO ===== -->
<section class="relative bg-black text-white pt-6 pb-6 md:pt-10 md:pb-10 overflow-hidden">
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[600px] h-[400px] rounded-full bg-red-600/15 blur-3xl"></div>
    <div class="absolute bottom-0 -right-20 w-72 h-72 rounded-full bg-amber-500/10 blur-3xl"></div>
  </div>
  <div class="relative mx-auto max-w-3xl px-5 md:px-8">
    <div class="inline-flex items-center gap-2.5 mb-3 md:mb-4">
      <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-red-500"></span>
      <span class="text-[10px] md:text-xs tracking-[0.4em] text-red-300 uppercase font-bold">Legal · Last updated <?= esc($lastUpdated) ?></span>
    </div>
    <h1 class="font-display font-bold text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight">
      Privacy is <span class="bg-gradient-to-r from-red-500 via-rose-400 to-amber-400 bg-clip-text text-transparent italic font-medium">sacred.</span>
    </h1>
    <p class="mt-4 md:mt-5 text-sm md:text-base text-white/65 leading-relaxed max-w-2xl">
      Plain-English breakdown of what we collect, what we don't, and how we keep your evening private.
    </p>
  </div>
</section>

<!-- ===== Body ===== -->
<section class="relative bg-black text-white pt-2 pb-12 md:pb-16 overflow-hidden">
  <div class="relative mx-auto max-w-3xl px-5 md:px-8">

    <?php
    $sections = [
      ['I',   'What we don\'t collect',
        'No accounts. No usernames. No passwords. We do not require you to register, log in, sign up, or create a profile to browse, search, or message anyone listed on this site. We have no record of who you are.'],
      ['II',  'What we do collect (briefly)',
        'A standard web-server log captures IP address, browser type, and the page you visited — automatically deleted after 7 days. No third-party trackers, no Facebook pixel, no Google Analytics, no advertising cookies. We do not sell, trade, or share this data with anyone.'],
      ['III', 'WhatsApp messages',
        'Conversations on WhatsApp happen between you and the companion directly. We are not a party to those messages and we cannot read them. WhatsApp itself uses end-to-end encryption — neither we nor any intermediary sees the contents.'],
      ['IV',  'Cookies',
        'We use one essential cookie to keep your browsing session working (e.g. saving favourites locally). It expires when you close the tab. There are no advertising or analytics cookies of any kind.'],
      ['V',   'Browsing history',
        'Nothing is saved server-side. Use private/incognito mode if you want extra peace of mind — when you close the tab, the entire history of your visit disappears with it.'],
      ['VI',  'Children',
        'This site is for users 18 years of age or older. We do not knowingly serve, store, or interact with anyone under 18 in any capacity.'],
      ['VII', 'Your rights',
        'You can ask us to delete the IP-log entries for your address by emailing the address listed in the footer. We will respond within 7 days. Beyond that there is nothing else for us to delete — we don\'t have any data on you.'],
      ['VIII','Changes to this policy',
        'When the policy changes, we update the "last updated" date at the top. Material changes are announced on the home page for 14 days before they take effect.'],
      ['IX',  'Contact',
        'Privacy questions go to the email or WhatsApp listed in the footer. The editorial desk reads everything within 5 minutes during the day.'],
    ];
    ?>

    <?php foreach ($sections as $idx => $s): [$roman, $title, $body] = $s; ?>
      <article class="py-6 md:py-8 border-b border-white/10 last:border-b-0">
        <div class="flex items-baseline gap-3 mb-3">
          <span class="font-display italic text-2xl md:text-3xl text-red-400 leading-none">
            <?= esc($roman) ?>.
          </span>
          <span class="text-[9px] md:text-[10px] tracking-[0.4em] font-bold text-white/55 uppercase">
            Section <?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?>
          </span>
        </div>
        <h2 class="font-display font-bold text-2xl md:text-3xl text-white leading-tight tracking-tight"><?= esc($title) ?></h2>
        <p class="mt-3 text-[14px] md:text-base text-white/70 leading-[1.75]"><?= esc($body) ?></p>
      </article>
    <?php endforeach; ?>

    <!-- Closing -->
    <div class="mt-8 pt-5 border-t border-white/10 text-center">
      <p class="font-display italic text-lg md:text-xl text-white/85 leading-snug max-w-xl mx-auto">
        "Your visit doesn't live on a server, in a log, or in anyone's database. <span class="bg-gradient-to-r from-red-500 to-amber-400 bg-clip-text text-transparent not-italic font-semibold">Including ours.</span>"
      </p>
      <div class="mt-4 inline-flex items-center gap-2.5">
        <span class="inline-block h-px w-7 bg-gradient-to-r from-transparent to-red-500"></span>
        <span class="text-[9px] md:text-[10px] tracking-[0.4em] font-bold text-white/65 uppercase">— The editorial desk</span>
        <span class="inline-block h-px w-7 bg-gradient-to-l from-transparent to-amber-400"></span>
      </div>
    </div>

    <!-- Quick links -->
    <div class="mt-8 flex flex-wrap items-center justify-center gap-3 text-[11px] tracking-[0.25em] uppercase font-bold">
      <a href="<?= base_url('terms') ?>"      class="text-white/60 hover:text-white transition">Terms</a>
      <span class="text-white/20">·</span>
      <a href="<?= base_url('dmca') ?>" class="text-white/60 hover:text-white transition">DMCA</a>
      <span class="text-white/20">·</span>
      <a href="<?= base_url('contact') ?>"    class="text-white/60 hover:text-white transition">Contact</a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
