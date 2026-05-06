<?php ob_start();
$g = function (string $k, string $default = '') use ($settings) { return esc($settings[$k] ?? $default); };
?>

<form method="post" action="<?= base_url('admin/settings') ?>" class="max-w-4xl space-y-5">
  <?= csrf_field() ?>

  <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5 md:p-7">
    <h3 class="font-display text-lg font-bold text-white mb-4">Site Identity</h3>
    <div class="grid sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Site Name</label>
        <input type="text" name="site_name" value="<?= $g('site_name') ?>" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      </div>
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Tagline</label>
        <input type="text" name="tagline" value="<?= $g('tagline') ?>" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      </div>
    </div>
  </div>

  <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5 md:p-7">
    <h3 class="font-display text-lg font-bold text-white mb-4">Contact</h3>
    <div class="grid sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Phone</label>
        <input type="text" name="phone" value="<?= $g('phone') ?>" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      </div>
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">WhatsApp (digits only)</label>
        <input type="text" name="whatsapp" value="<?= $g('whatsapp') ?>" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      </div>
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Email</label>
        <input type="email" name="email" value="<?= $g('email') ?>" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      </div>
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Address</label>
        <input type="text" name="address" value="<?= $g('address') ?>" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      </div>
    </div>
  </div>

  <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5 md:p-7">
    <h3 class="font-display text-lg font-bold text-white mb-4">Social Links</h3>
    <div class="grid sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Instagram</label>
        <input type="text" name="instagram" value="<?= $g('instagram') ?>" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      </div>
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Facebook</label>
        <input type="text" name="facebook" value="<?= $g('facebook') ?>" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      </div>
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Twitter</label>
        <input type="text" name="twitter" value="<?= $g('twitter') ?>" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      </div>
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Telegram</label>
        <input type="text" name="telegram" value="<?= $g('telegram') ?>" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      </div>
    </div>
  </div>

  <div class="rounded-2xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] ring-1 ring-white/10 p-5 md:p-7">
    <h3 class="font-display text-lg font-bold text-white mb-4">SEO</h3>
    <div class="space-y-4">
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Default Description</label>
        <textarea name="seo_description" rows="2" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400"><?= $g('seo_description') ?></textarea>
      </div>
      <div>
        <label class="block text-[10px] tracking-[0.3em] text-white/55 uppercase font-bold mb-1.5">Default Keywords</label>
        <input type="text" name="seo_keywords" value="<?= $g('seo_keywords') ?>" class="w-full bg-white/10 ring-1 ring-white/15 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400">
      </div>
    </div>
  </div>

  <button type="submit" class="px-7 py-3 rounded-full bg-gradient-to-r from-red-600 to-amber-500 text-white text-xs font-bold tracking-[0.22em] uppercase shadow-lg">Save Settings</button>
</form>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php';
