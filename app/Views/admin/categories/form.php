<?php
$pageTitle = $row ? 'Edit Category' : 'New Category';
$active    = 'categories';
$action    = $row ? base_url('admin/categories/edit/' . $row['id']) : base_url('admin/categories/create');
$v = function ($k, $d = '') use ($row) { return esc(old($k, $row[$k] ?? $d)); };
ob_start();
?>

<form method="post" action="<?= $action ?>" class="max-w-3xl space-y-5">
  <?= csrf_field() ?>

  <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-5 space-y-4">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Name *</span>
        <input data-slug-source="#catSlug" type="text" name="name" required value="<?= $v('name') ?>"
               class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
      </label>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Slug *</span>
        <input id="catSlug" type="text" name="slug" required value="<?= $v('slug') ?>"
               class="mt-2 w-full px-4 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white font-mono text-sm focus:ring-red-500/40 outline-none transition">
      </label>
    </div>

    <label class="block">
      <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Description</span>
      <textarea name="description" rows="3" class="mt-2 w-full px-4 py-3 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition"><?= $v('description') ?></textarea>
    </label>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Icon</span>
        <input type="text" name="icon" value="<?= $v('icon') ?>" placeholder="crown / globe / heart"
               class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
      </label>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Color</span>
        <select name="color" class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
          <?php foreach (['red','amber','rose','orange','emerald','sky'] as $c): ?>
            <option value="<?= $c ?>" <?= ($row['color'] ?? 'red') === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="block">
        <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Sort order</span>
        <input type="number" name="sort_order" value="<?= esc(old('sort_order', $row['sort_order'] ?? 0)) ?>"
               class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
      </label>
    </div>

    <label class="block max-w-xs">
      <span class="text-[10px] tracking-[0.25em] font-bold text-white/55 uppercase">Status</span>
      <select name="status" class="mt-2 w-full px-3 py-2.5 rounded-xl bg-white/5 ring-1 ring-white/10 text-white focus:ring-red-500/40 outline-none transition">
        <option value="active"   <?= ($row['status'] ?? 'active') === 'active'   ? 'selected' : '' ?>>Active</option>
        <option value="inactive" <?= ($row['status'] ?? '')       === 'inactive' ? 'selected' : '' ?>>Inactive</option>
      </select>
    </label>
  </div>

  <div class="flex gap-2">
    <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold tracking-[0.18em] uppercase shadow-lg shadow-red-600/40 hover:-translate-y-0.5 transition">
      <?= $row ? 'Update' : 'Create' ?> category
    </button>
    <a href="<?= base_url('admin/categories') ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white/5 ring-1 ring-white/10 text-white/70 text-xs font-bold tracking-[0.18em] uppercase hover:bg-white/10 hover:text-white transition">Cancel</a>
  </div>
</form>

<?php if ($row && isset($profiles)):
  $pivotIds = $pivotIds ?? [];
  $isAttachedFn = fn ($p) =>
      (int) $p['category_id'] === (int) $row['id']
      || isset($pivotIds[(int) $p['id']]);
  $attached = array_filter($profiles, $isAttachedFn);
?>
<!-- ============ Profiles in this category ============ -->
<section id="profiles" class="mt-8 max-w-7xl">
  <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 overflow-hidden">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 px-5 py-4 border-b border-white/10">
      <div>
        <p class="text-[9px] tracking-[0.3em] text-amber-300 uppercase font-bold">Manage profiles</p>
        <h3 class="font-display text-lg md:text-xl font-bold text-white">
          Profiles in <span class="text-red-300">"<?= esc($row['name']) ?>"</span>
          <span class="text-white/40 text-sm font-normal">· <?= count($attached) ?> attached / <?= count($profiles) ?> total</span>
        </h3>
        <p class="mt-1 text-[12px] text-white/55">Click <span class="text-emerald-300 font-semibold">+ Add Copy</span> to show a profile in this category — its primary category is preserved. Click <span class="text-red-300 font-semibold">× Remove</span> to take it out of this category.</p>
      </div>
      <form method="get" class="flex gap-2">
        <input type="text" name="pq" value="<?= esc($pq) ?>" placeholder="Search profile name…"
               class="px-3 py-2 rounded-full bg-white/5 ring-1 ring-white/10 text-sm text-white placeholder:text-white/35 focus:ring-red-500/40 outline-none transition w-full md:w-56">
        <?php if ($pq): ?>
          <a href="<?= base_url('admin/categories/edit/' . $row['id']) ?>#profiles" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/5 ring-1 ring-white/10 text-white/55 hover:text-white hover:bg-white/10 transition" title="Clear">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          </a>
        <?php endif; ?>
      </form>
    </div>

    <?php if (empty($profiles)): ?>
      <div class="px-5 py-12 text-center">
        <h4 class="font-display text-lg font-bold text-white">No profiles match</h4>
        <p class="mt-1 text-sm text-white/55"><?= $pq ? 'Try a different search.' : 'Create a profile first to attach it here.' ?></p>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 md:gap-4 p-4 md:p-5">
        <?php foreach ($profiles as $p):
          $isPrimary  = (int) $p['category_id'] === (int) $row['id'];
          $isCopy     = isset($pivotIds[(int) $p['id']]);
          $isAttached = $isPrimary || $isCopy;
          $galleryCnt = 0;
          if (!empty($p['gallery'])) {
            $g = json_decode($p['gallery'], true);
            if (is_array($g)) $galleryCnt = count($g);
          }
        ?>
          <?php
            $cardState = $isPrimary ? 'primary' : ($isCopy ? 'copy' : 'none');
            $hasOtherPrimary = !empty($p['category_id']) && !$isPrimary;
          ?>
          <div class="pivot-card group relative rounded-xl overflow-hidden ring-1 hover:ring-white/30 transition-all"
               data-card="profile"
               data-profile-id="<?= (int) $p['id'] ?>"
               data-state="<?= esc($cardState) ?>"
               data-has-other-primary="<?= $hasOtherPrimary ? '1' : '0' ?>">
            <!-- Photo -->
            <div class="relative aspect-[3/4] overflow-hidden bg-neutral-900">
              <?php if (!empty($p['image'])): ?>
                <img src="<?= base_url($p['image']) ?>" alt="" class="absolute inset-0 w-full h-full object-cover transition-transform group-hover:scale-105" loading="lazy">
              <?php else: ?>
                <div class="absolute inset-0 bg-gradient-to-br from-red-500/30 to-amber-400/20 flex items-center justify-center">
                  <span class="font-display text-4xl text-white/40 font-bold"><?= esc(strtoupper(substr($p['name'], 0, 1))) ?></span>
                </div>
              <?php endif; ?>
              <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/85 to-transparent"></div>

              <!-- Status badges (CSS toggles which is shown via [data-state]) -->
              <span data-badge="primary" class="absolute top-2 left-2 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-emerald-500/95 text-emerald-950 text-[8px] font-bold tracking-[0.2em] uppercase shadow">
                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                Primary
              </span>
              <span data-badge="copy" class="absolute top-2 left-2 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-sky-500/95 text-sky-950 text-[8px] font-bold tracking-[0.2em] uppercase shadow">
                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                Copy
              </span>

              <?php if ($galleryCnt > 1): ?>
                <span class="absolute top-2 right-2 inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full bg-black/60 backdrop-blur ring-1 ring-white/20 text-[9px] font-bold text-white">
                  <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                  <?= $galleryCnt ?>
                </span>
              <?php endif; ?>

              <!-- Name + age overlay bottom-left -->
              <div class="absolute inset-x-2 bottom-2">
                <div class="font-display font-bold text-sm text-white leading-tight truncate"><?= esc($p['name']) ?></div>
                <div class="text-[10px] text-white/65 truncate">
                  <?= esc($p['age'] ?? '—') ?> yrs
                  <?php if (!empty($p['primary_cat_name'])): ?>
                    · <span class="text-amber-200/85">primary: <?= esc($p['primary_cat_name']) ?></span>
                  <?php else: ?>
                    · <span class="text-white/40">no primary</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Action buttons: both forms rendered, CSS shows correct one based on data-state -->
            <div class="p-2">
              <form data-pivot-form data-pivot-action="add" method="post" action="<?= base_url('admin/categories/' . $row['id'] . '/profile-add/' . $p['id']) ?>">
                <?= csrf_field() ?>
                <?php $isCopyOp = !empty($p['category_id']); ?>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-2 py-2 rounded-lg <?= $isCopyOp ? 'bg-sky-500/15 ring-1 ring-sky-400/30 text-sky-300 hover:bg-sky-500/25 hover:text-sky-200' : 'bg-emerald-500/15 ring-1 ring-emerald-400/30 text-emerald-300 hover:bg-emerald-500/25 hover:text-emerald-200' ?> text-[10px] font-bold tracking-[0.18em] uppercase transition disabled:opacity-50">
                  <span data-pending-hide>
                    <?php if ($isCopyOp): ?>
                      <svg class="inline w-3 h-3 mr-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                      Add Copy
                    <?php else: ?>
                      <svg class="inline w-3 h-3 mr-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                      Add
                    <?php endif; ?>
                  </span>
                  <span data-pending-show class="hidden">Saving…</span>
                </button>
              </form>
              <form data-pivot-form data-pivot-action="remove" method="post" action="<?= base_url('admin/categories/' . $row['id'] . '/profile-remove/' . $p['id']) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-2 py-2 rounded-lg bg-red-500/15 ring-1 ring-red-400/30 text-red-300 text-[10px] font-bold tracking-[0.18em] uppercase hover:bg-red-500/25 hover:text-red-200 transition disabled:opacity-50">
                  <span data-pending-hide>
                    <svg class="inline w-3 h-3 mr-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    Remove
                  </span>
                  <span data-pending-show class="hidden">Saving…</span>
                </button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/../_partials/pivot_card_assets.php'; ?>
<?php endif; ?>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
