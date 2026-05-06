<?php
$pageTitle = 'Inquiry';
$active    = 'inquiries';
ob_start();
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

  <div class="lg:col-span-2 rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-6">
    <div class="flex items-center gap-3 mb-4">
      <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-500/30 to-amber-400/20 ring-1 ring-white/10 flex items-center justify-center text-white font-bold">
        <?= esc(strtoupper(substr($row['name'], 0, 1))) ?>
      </div>
      <div>
        <h1 class="font-display font-bold text-2xl text-white"><?= esc($row['name']) ?></h1>
        <div class="text-[11px] tracking-wider text-white/50 font-mono"><?= esc(date('M d, Y · H:i', strtotime($row['created_at']))) ?></div>
      </div>
    </div>

    <?php if ($row['subject']): ?>
      <div class="mb-3 text-[10px] tracking-[0.3em] font-bold text-amber-300 uppercase">Subject</div>
      <h2 class="font-display text-xl font-bold text-white mb-4"><?= esc($row['subject']) ?></h2>
    <?php endif; ?>

    <div class="text-[10px] tracking-[0.3em] font-bold text-amber-300 uppercase mb-2">Message</div>
    <div class="text-white/80 leading-relaxed whitespace-pre-line"><?= esc($row['message']) ?></div>

    <?php if ($row['notes']): ?>
      <div class="mt-6 pt-5 border-t border-white/10">
        <div class="text-[10px] tracking-[0.3em] font-bold text-amber-300 uppercase mb-2">Internal notes</div>
        <p class="text-white/65 leading-relaxed"><?= esc($row['notes']) ?></p>
      </div>
    <?php endif; ?>
  </div>

  <div class="space-y-5">
    <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5">
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold mb-3">Contact</h3>
      <ul class="space-y-2 text-sm">
        <?php if ($row['phone']): ?><li class="flex gap-2"><span class="text-white/45 w-20">Phone</span><a href="tel:<?= esc($row['phone']) ?>" class="text-white hover:text-red-300 transition"><?= esc($row['phone']) ?></a></li><?php endif; ?>
        <?php if ($row['email']): ?><li class="flex gap-2"><span class="text-white/45 w-20">Email</span><a href="mailto:<?= esc($row['email']) ?>" class="text-white hover:text-red-300 transition truncate"><?= esc($row['email']) ?></a></li><?php endif; ?>
      </ul>
    </div>

    <form method="post" action="<?= base_url('admin/inquiries/status/' . $row['id']) ?>" class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 space-y-3">
      <?= csrf_field() ?>
      <h3 class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">Update status</h3>
      <select name="status" class="w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
        <?php foreach (['new','read','replied','spam'] as $s): ?>
          <option value="<?= $s ?>" <?= $row['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
      <textarea name="notes" rows="3" placeholder="Internal notes…" class="w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white text-sm focus:ring-red-500/40 outline-none transition"><?= esc($row['notes'] ?? '') ?></textarea>
      <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.18em] uppercase shadow-md shadow-red-600/40 hover:-translate-y-0.5 transition">Save</button>
    </form>

    <form method="post" action="<?= base_url('admin/inquiries/delete/' . $row['id']) ?>" data-confirm="Delete this inquiry?">
      <?= csrf_field() ?>
      <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-red-500/10 ring-1 ring-red-400/25 text-red-300 text-xs font-bold tracking-[0.18em] uppercase hover:bg-red-500/20 transition">
        Delete inquiry
      </button>
    </form>

    <a href="<?= base_url('admin/inquiries') ?>" class="block text-center text-[11px] tracking-[0.25em] uppercase font-bold text-white/55 hover:text-white transition">← Back to all inquiries</a>
  </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
