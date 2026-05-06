<?php
$pageTitle = 'Profiles';
$active    = 'profiles';
ob_start();
?>

<!-- ===== Filter bar ===== -->
<form method="get" class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-4 md:p-5 mb-5">
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
    <div class="lg:col-span-2">
      <label class="text-[9px] tracking-[0.3em] font-bold text-white/55 uppercase">Search</label>
      <div class="relative mt-1.5">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35"/></svg>
        <input type="text" name="q" value="<?= esc($q) ?>" placeholder="Name, phone, slug…"
               class="w-full pl-10 pr-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-sm text-white placeholder:text-white/35 focus:ring-red-500/40 outline-none transition">
      </div>
    </div>
    <div>
      <label class="text-[9px] tracking-[0.3em] font-bold text-white/55 uppercase">Status</label>
      <select name="status" class="mt-1.5 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-sm text-white focus:ring-red-500/40 outline-none transition">
        <option value="">All</option>
        <?php foreach (['active','inactive','draft'] as $s): ?>
          <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="text-[9px] tracking-[0.3em] font-bold text-white/55 uppercase">Category</label>
      <select name="category_id" class="mt-1.5 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-sm text-white focus:ring-red-500/40 outline-none transition">
        <option value="">All</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= (int)($filters['category_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="text-[9px] tracking-[0.3em] font-bold text-white/55 uppercase">Location</label>
      <select name="location_id" class="mt-1.5 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-sm text-white focus:ring-red-500/40 outline-none transition">
        <option value="">All</option>
        <?php foreach ($locations as $loc): ?>
          <option value="<?= $loc['id'] ?>" <?= (int)($filters['location_id'] ?? 0) === (int)$loc['id'] ? 'selected' : '' ?>><?= esc($loc['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="mt-3 flex items-center gap-2">
    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-[11px] font-bold tracking-wider shadow-md shadow-red-600/40 hover:-translate-y-0.5 transition">Apply</button>
    <a href="<?= base_url('admin/profiles') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/5 ring-1 ring-white/10 text-white/70 text-[11px] font-bold tracking-wider hover:bg-white/10 hover:text-white transition">Reset</a>
  </div>
</form>

<!-- ===== Profile table ===== -->
<div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 overflow-hidden">
  <div class="flex items-center justify-between px-5 py-4 border-b border-white/10">
    <div>
      <h2 class="font-display text-lg font-bold text-white"><?= count($rows) ?> profiles</h2>
    </div>
    <a href="<?= base_url('admin/profiles/create') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-[11px] font-bold tracking-wider shadow-md shadow-red-600/40 hover:-translate-y-0.5 transition">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      New profile
    </a>
  </div>

  <?php if (empty($rows)): ?>
    <div class="px-5 py-16 text-center">
      <div class="inline-flex w-14 h-14 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10 mb-3">
        <svg class="w-6 h-6 text-white/45" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35"/></svg>
      </div>
      <h3 class="font-display text-xl font-bold text-white">No profiles found</h3>
      <p class="mt-2 text-sm text-white/55">Try a different filter or <a href="<?= base_url('admin/profiles/create') ?>" class="text-red-400 hover:text-red-300">add a new profile</a>.</p>
    </div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-[10px] tracking-[0.2em] text-white/45 uppercase font-bold border-b border-white/10">
            <th class="px-5 py-3">Profile</th>
            <th class="px-3 py-3 hidden md:table-cell">Category</th>
            <th class="px-3 py-3 hidden lg:table-cell">Location</th>
            <th class="px-3 py-3 hidden sm:table-cell">Age</th>
            <th class="px-3 py-3">Status</th>
            <th class="px-3 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
          <?php foreach ($rows as $r): ?>
            <tr class="hover:bg-white/[0.02] transition">
              <td class="px-5 py-3">
                <div class="flex items-center gap-3">
                  <?php
                    $galleryArr = [];
                    if (!empty($r['gallery'])) {
                        $tmp = json_decode($r['gallery'], true);
                        if (is_array($tmp)) $galleryArr = $tmp;
                    }
                    $galleryCount = count($galleryArr);
                  ?>
                  <div class="relative flex-shrink-0">
                    <?php if (!empty($r['image'])): ?>
                      <img src="<?= base_url($r['image']) ?>" alt="" class="w-11 h-11 rounded-xl object-cover ring-1 ring-white/10">
                    <?php else: ?>
                      <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-red-500/30 to-amber-400/20 ring-1 ring-white/10 flex items-center justify-center text-white/60 text-xs font-bold">
                        <?= esc(strtoupper(substr($r['name'], 0, 1))) ?>
                      </div>
                    <?php endif; ?>
                    <?php if ($galleryCount > 1): ?>
                      <span class="absolute -bottom-1 -right-1 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-amber-400 ring-2 ring-neutral-950 text-amber-950 text-[9px] font-bold leading-none" title="<?= $galleryCount ?> images"><?= $galleryCount ?></span>
                    <?php endif; ?>
                  </div>
                  <div class="min-w-0">
                    <div class="font-semibold text-white flex items-center gap-1.5">
                      <?= esc($r['name']) ?>
                      <?php if ($r['is_featured']): ?>
                        <span class="text-amber-300" title="Featured">★</span>
                      <?php endif; ?>
                    </div>
                    <div class="text-[11px] text-white/45 font-mono"><?= esc($r['phone'] ?? '') ?></div>
                  </div>
                </div>
              </td>
              <td class="px-3 py-3 hidden md:table-cell text-white/65"><?= esc($r['category_name'] ?? '—') ?></td>
              <td class="px-3 py-3 hidden lg:table-cell text-white/65"><?= esc($r['location_name'] ?? '—') ?></td>
              <td class="px-3 py-3 hidden sm:table-cell text-white/65"><?= esc($r['age'] ?? '—') ?></td>
              <td class="px-3 py-3">
                <?php
                $statusColor = ['active'=>'emerald','inactive'=>'rose','draft'=>'amber'][$r['status']] ?? 'white';
                ?>
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-<?= $statusColor ?>-500/15 ring-1 ring-<?= $statusColor ?>-400/30 text-[9px] tracking-[0.2em] font-bold text-<?= $statusColor ?>-300 uppercase">
                  <span class="w-1 h-1 rounded-full bg-<?= $statusColor ?>-400"></span>
                  <?= esc($r['status']) ?>
                </span>
              </td>
              <td class="px-3 py-3">
                <div class="flex items-center justify-end gap-1">
                  <a href="<?= base_url('admin/profiles/show/' . $r['id']) ?>" title="View" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-white/5 ring-1 ring-white/10 text-white/65 hover:bg-white/15 hover:text-white transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                  </a>
                  <a href="<?= base_url('admin/profiles/edit/' . $r['id']) ?>" title="Edit" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-amber-500/10 ring-1 ring-amber-400/25 text-amber-300 hover:bg-amber-500/25 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                  </a>
                  <form method="post" action="<?= base_url('admin/profiles/delete/' . $r['id']) ?>" data-confirm="Delete profile &quot;<?= esc($r['name']) ?>&quot;?" class="inline">
                    <?= csrf_field() ?>
                    <button type="submit" title="Delete" class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-red-500/10 ring-1 ring-red-400/25 text-red-300 hover:bg-red-500/25 transition">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 01-2 2H9a2 2 0 01-2-2L5 6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
