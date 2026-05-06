<?php
$pageTitle = 'Inquiries';
$active    = 'inquiries';
ob_start();
?>

<!-- Status counts -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
  <?php
  $cards = [
    ['label' => 'New',     'value' => $counts['new'],     'tone' => 'emerald'],
    ['label' => 'Read',    'value' => $counts['read'],    'tone' => 'amber'],
    ['label' => 'Replied', 'value' => $counts['replied'], 'tone' => 'rose'],
    ['label' => 'Spam',    'value' => $counts['spam'],    'tone' => 'red'],
  ];
  foreach ($cards as $c): ?>
    <div class="rounded-xl bg-white/[0.03] ring-1 ring-white/10 px-4 py-3">
      <div class="flex items-center gap-2 mb-1">
        <span class="w-1.5 h-1.5 rounded-full bg-<?= $c['tone'] ?>-400"></span>
        <span class="text-[9px] tracking-[0.3em] font-bold text-white/55 uppercase"><?= esc($c['label']) ?></span>
      </div>
      <div class="font-display font-bold text-2xl text-white"><?= esc($c['value']) ?></div>
    </div>
  <?php endforeach; ?>
</div>

<div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 overflow-hidden">
  <div class="px-5 py-4 border-b border-white/10">
    <h2 class="font-display text-lg font-bold text-white"><?= count($rows) ?> inquiries</h2>
  </div>
  <?php if (empty($rows)): ?>
    <div class="px-5 py-16 text-center text-white/55">No inquiries yet.</div>
  <?php else: ?>
    <ul class="divide-y divide-white/5">
      <?php foreach ($rows as $r): ?>
        <li class="hover:bg-white/[0.02] transition">
          <a href="<?= base_url('admin/inquiries/show/' . $r['id']) ?>" class="flex items-start gap-4 px-5 py-4">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-500/30 to-amber-400/20 ring-1 ring-white/10 flex items-center justify-center text-white/70 font-bold flex-shrink-0"><?= esc(strtoupper(substr($r['name'], 0, 1))) ?></div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 mb-0.5 flex-wrap">
                <span class="font-semibold text-white truncate"><?= esc($r['name']) ?></span>
                <?php $sc = ['new'=>'emerald','read'=>'amber','replied'=>'rose','spam'=>'red'][$r['status']] ?? 'white'; ?>
                <span class="text-[9px] tracking-[0.25em] font-bold text-<?= $sc ?>-300 bg-<?= $sc ?>-500/15 px-1.5 py-0.5 rounded-full uppercase"><?= esc($r['status']) ?></span>
                <?php if (!empty($r['phone'])): ?><span class="text-[11px] text-white/45 font-mono"><?= esc($r['phone']) ?></span><?php endif; ?>
              </div>
              <div class="text-[12px] text-white/55 line-clamp-2"><?= esc(mb_substr($r['message'], 0, 180)) ?></div>
              <div class="mt-1 text-[10px] tracking-wider text-white/35 font-mono"><?= esc(date('M d, Y · H:i', strtotime($r['created_at']))) ?></div>
            </div>
            <svg class="w-4 h-4 text-white/35 flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
