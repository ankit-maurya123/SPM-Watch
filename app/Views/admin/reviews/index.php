<?php
$pageTitle = 'Reviews';
$active    = 'reviews';
ob_start();
?>

<!-- Stat counts -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
  <?php
  $cards = [
    ['label' => 'Total',     'value' => $counts['total'],    'tone' => 'amber',   'sub' => 'all reviews'],
    ['label' => 'Pending',   'value' => $counts['pending'],  'tone' => 'amber',   'sub' => 'awaiting review'],
    ['label' => 'Approved',  'value' => $counts['approved'], 'tone' => 'emerald', 'sub' => 'live on profile'],
    ['label' => 'Avg Rating','value' => ($avg ?: '—'),       'tone' => 'rose',    'sub' => 'across approved'],
  ];
  $tones = [
    'amber'   => ['bg'=>'bg-amber-500/15','ring'=>'ring-amber-400/30','text'=>'text-amber-300'],
    'emerald' => ['bg'=>'bg-emerald-500/15','ring'=>'ring-emerald-400/30','text'=>'text-emerald-300'],
    'rose'    => ['bg'=>'bg-rose-500/15','ring'=>'ring-rose-400/30','text'=>'text-rose-300'],
    'red'     => ['bg'=>'bg-red-500/15','ring'=>'ring-red-400/30','text'=>'text-red-300'],
  ];
  foreach ($cards as $c): $t = $tones[$c['tone']]; ?>
    <div class="rounded-xl bg-white/[0.03] ring-1 ring-white/10 p-4">
      <div class="flex items-center gap-2 mb-1">
        <span class="w-1.5 h-1.5 rounded-full <?= str_replace('bg-','bg-',$t['bg']) ?>" style="background:<?= $c['tone']==='amber' ? '#fbbf24' : ($c['tone']==='emerald' ? '#34d399' : '#fb7185') ?>"></span>
        <span class="text-[9px] tracking-[0.3em] font-bold text-white/55 uppercase"><?= esc($c['label']) ?></span>
      </div>
      <div class="font-display font-bold text-2xl md:text-3xl text-white leading-none flex items-baseline gap-1">
        <?= esc($c['value']) ?>
        <?php if ($c['label'] === 'Avg Rating' && $avg): ?>
          <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.6 7.6H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.5 2.4-7.4L2 9.6h7.4z"/></svg>
        <?php endif; ?>
      </div>
      <div class="mt-1 text-[10px] <?= $t['text'] ?>"><?= esc($c['sub']) ?></div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Filter bar -->
<form method="get" class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-4 md:p-5 mb-5">
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
    <div class="lg:col-span-2">
      <label class="text-[9px] tracking-[0.3em] font-bold text-white/55 uppercase">Search</label>
      <input type="text" name="q" value="<?= esc($filters['q']) ?>" placeholder="Reviewer, title, message…"
             class="mt-1.5 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white placeholder:text-white/35 focus:ring-red-500/40 outline-none transition text-sm">
    </div>
    <div>
      <label class="text-[9px] tracking-[0.3em] font-bold text-white/55 uppercase">Status</label>
      <select name="status" class="mt-1.5 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition text-sm">
        <option value="">All</option>
        <?php foreach (['pending','approved','spam'] as $s): ?>
          <option value="<?= $s ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="text-[9px] tracking-[0.3em] font-bold text-white/55 uppercase">Min Rating</label>
      <select name="rating" class="mt-1.5 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition text-sm">
        <option value="">Any</option>
        <?php for ($i = 5; $i >= 1; $i--): ?>
          <option value="<?= $i ?>" <?= (int) $filters['rating'] === $i ? 'selected' : '' ?>><?= $i ?>★ &amp; up</option>
        <?php endfor; ?>
      </select>
    </div>
    <div>
      <label class="text-[9px] tracking-[0.3em] font-bold text-white/55 uppercase">Profile</label>
      <select name="profile_id" class="mt-1.5 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition text-sm">
        <option value="">All</option>
        <?php foreach ($profiles as $p): ?>
          <option value="<?= $p['id'] ?>" <?= (int) $filters['profile_id'] === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="mt-3 flex items-center gap-2">
    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-[11px] font-bold tracking-wider shadow-md shadow-red-600/40 hover:-translate-y-0.5 transition">Apply</button>
    <a href="<?= base_url('admin/reviews') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/5 ring-1 ring-white/10 text-white/70 text-[11px] font-bold tracking-wider hover:bg-white/10 hover:text-white transition">Reset</a>
    <span class="ml-auto"></span>
    <a href="<?= base_url('admin/reviews/create') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-[11px] font-bold tracking-wider shadow-md shadow-red-600/40 hover:-translate-y-0.5 transition">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      New review
    </a>
  </div>
</form>

<!-- Reviews list -->
<div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 overflow-hidden">
  <div class="px-5 py-4 border-b border-white/10">
    <h2 class="font-display text-lg font-bold text-white"><?= count($rows) ?> reviews</h2>
  </div>

  <?php if (empty($rows)): ?>
    <div class="px-5 py-16 text-center">
      <div class="inline-flex w-14 h-14 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 mb-3">
        <svg class="w-6 h-6 text-white/45" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
      </div>
      <h3 class="font-display text-xl font-bold text-white">No reviews found</h3>
      <p class="mt-2 text-sm text-white/55">Try a different filter.</p>
    </div>
  <?php else: ?>
    <ul class="divide-y divide-white/5">
      <?php foreach ($rows as $r): ?>
        <li class="hover:bg-white/[0.02] transition">
          <div class="flex items-start gap-3 px-4 md:px-5 py-4">

            <!-- Profile thumb -->
            <a href="<?= base_url('admin/profiles/show/' . $r['profile_id']) ?>" class="flex-shrink-0">
              <?php if (!empty($r['profile_image'])): ?>
                <img src="<?= base_url($r['profile_image']) ?>" alt="" class="w-11 h-11 rounded-xl object-cover ring-1 ring-white/10">
              <?php else: ?>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-red-500/30 to-amber-400/20 ring-1 ring-white/10 flex items-center justify-center text-white/60 text-xs font-bold">
                  <?= esc(strtoupper(substr($r['profile_name'] ?? '?', 0, 1))) ?>
                </div>
              <?php endif; ?>
            </a>

            <div class="flex-1 min-w-0">
              <!-- Top line: profile + rating + status -->
              <div class="flex items-center gap-2 flex-wrap mb-1">
                <a href="<?= base_url('admin/profiles/show/' . $r['profile_id']) ?>" class="font-semibold text-white hover:text-red-300 transition truncate"><?= esc($r['profile_name'] ?? '— deleted profile —') ?></a>
                <span class="text-white/30">·</span>
                <span class="font-mono text-[11px] text-white/65"><?= esc($r['reviewer']) ?></span>
                <div class="flex items-center gap-0.5 ml-1">
                  <?php for ($i = 1; $i <= 5; $i++): ?>
                    <svg class="w-3 h-3 <?= $i <= $r['rating'] ? 'text-amber-400' : 'text-white/15' ?>" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.6 7.6H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.5 2.4-7.4L2 9.6h7.4z"/></svg>
                  <?php endfor; ?>
                </div>
                <?php $sc = ['pending'=>'amber','approved'=>'emerald','spam'=>'red'][$r['status']] ?? 'white'; ?>
                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-<?= $sc ?>-500/15 ring-1 ring-<?= $sc ?>-400/30 text-[8px] tracking-[0.25em] font-bold text-<?= $sc ?>-300 uppercase ml-auto"><?= esc($r['status']) ?></span>
                <?php if ($r['is_top']): ?>
                  <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-amber-500/15 ring-1 ring-amber-400/30 text-[8px] tracking-[0.25em] font-bold text-amber-300 uppercase">★ Top</span>
                <?php endif; ?>
              </div>

              <?php if ($r['title']): ?>
                <h3 class="font-display font-bold text-white text-sm md:text-base leading-tight"><?= esc($r['title']) ?></h3>
              <?php endif; ?>
              <p class="mt-1 text-[12px] md:text-sm text-white/65 line-clamp-2 leading-relaxed"><?= esc($r['message']) ?></p>
              <div class="mt-1.5 text-[10px] tracking-wider text-white/35 font-mono"><?= esc(date('M d, Y · H:i', strtotime($r['created_at']))) ?></div>

              <!-- Inline action row -->
              <div class="mt-2 flex items-center gap-1 flex-wrap">
                <!-- Quick status changes -->
                <?php if ($r['status'] !== 'approved'): ?>
                  <form method="post" action="<?= base_url('admin/reviews/status/' . $r['id']) ?>" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-emerald-500/10 ring-1 ring-emerald-400/25 text-emerald-300 text-[9px] font-bold tracking-wider uppercase hover:bg-emerald-500/25 transition">
                      <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                      Approve
                    </button>
                  </form>
                <?php endif; ?>
                <?php if ($r['status'] !== 'spam'): ?>
                  <form method="post" action="<?= base_url('admin/reviews/status/' . $r['id']) ?>" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="spam">
                    <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-red-500/10 ring-1 ring-red-400/25 text-red-300 text-[9px] font-bold tracking-wider uppercase hover:bg-red-500/25 transition">
                      Spam
                    </button>
                  </form>
                <?php endif; ?>
                <form method="post" action="<?= base_url('admin/reviews/toggle-top/' . $r['id']) ?>" class="inline">
                  <?= csrf_field() ?>
                  <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded-full <?= $r['is_top'] ? 'bg-amber-500/25 text-amber-200' : 'bg-amber-500/10 text-amber-300' ?> ring-1 ring-amber-400/25 text-[9px] font-bold tracking-wider uppercase hover:bg-amber-500/25 transition">
                    <?= $r['is_top'] ? '★ Top' : '☆ Mark Top' ?>
                  </button>
                </form>
              </div>
            </div>

            <!-- Right action buttons -->
            <div class="flex items-center gap-1 flex-shrink-0">
              <a href="<?= base_url('admin/reviews/show/' . $r['id']) ?>" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-white/5 ring-1 ring-white/10 text-white/65 hover:bg-white/15 hover:text-white transition" title="View">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
              </a>
              <a href="<?= base_url('admin/reviews/edit/' . $r['id']) ?>" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-amber-500/10 ring-1 ring-amber-400/25 text-amber-300 hover:bg-amber-500/25 transition" title="Edit">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
              </a>
              <form method="post" action="<?= base_url('admin/reviews/delete/' . $r['id']) ?>" data-confirm="Delete this review?" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-red-500/10 ring-1 ring-red-400/25 text-red-300 hover:bg-red-500/25 transition" title="Delete">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 01-2 2H9a2 2 0 01-2-2L5 6"/></svg>
                </button>
              </form>
            </div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
