<?php
/**
 * Top-up admin_category_profiles (pivot) so every category shows >= MIN profiles
 * on the public site. No new admin_profiles rows are created — only pivot
 * "copy" rows are added.
 *
 * Rules mirror the location top-up:
 *   - count = (profiles whose primary category == this cat)
 *           + (pivot rows for this cat)
 *   - If count < MIN, add (MIN - count) pivot rows.
 *   - Each pivot row references a source profile that is NOT already this
 *     category's primary AND not already in the pivot for this category.
 *   - Round-robin over the 20 sources so picks spread evenly.
 *
 * Usage: php scripts/topup_category_copies.php
 */

const MIN_PER_CAT = 3;

$db = new mysqli('127.0.0.1', 'root', '', 'bangaloreweb');
if ($db->connect_errno) { fwrite(STDERR, "DB: {$db->connect_error}\n"); exit(1); }
$db->set_charset('utf8mb4');

$cats = [];
$res = $db->query("SELECT id, name FROM admin_categories WHERE status='active' ORDER BY id");
while ($r = $res->fetch_assoc()) $cats[(int)$r['id']] = $r['name'];

$sources = [];
$res = $db->query("SELECT id, name, category_id FROM admin_profiles WHERE status='active' ORDER BY id");
while ($r = $res->fetch_assoc()) $sources[(int)$r['id']] = $r;
if (!$sources) { fwrite(STDERR, "No source profiles.\n"); exit(1); }

$primaryByCat = array_fill_keys(array_keys($cats), []);
foreach ($sources as $pid => $p) {
    $cid = (int)$p['category_id'];
    if ($cid && isset($primaryByCat[$cid])) $primaryByCat[$cid][$pid] = true;
}

$pivotByCat = array_fill_keys(array_keys($cats), []);
$res = $db->query("SELECT category_id, profile_id FROM admin_category_profiles");
while ($r = $res->fetch_assoc()) {
    $cid = (int)$r['category_id']; $pid = (int)$r['profile_id'];
    if (isset($pivotByCat[$cid])) $pivotByCat[$cid][$pid] = true;
}

$stmt = $db->prepare("INSERT IGNORE INTO admin_category_profiles (category_id, profile_id, sort_order, created_at) VALUES (?, ?, ?, NOW())");
if (!$stmt) { fwrite(STDERR, "Prepare: {$db->error}\n"); exit(1); }

$srcIds = array_keys($sources);
$rrCursor = 0;
$inserted = 0;

foreach ($cats as $cid => $cname) {
    $primaryCount = count($primaryByCat[$cid]);
    $pivotCount   = count($pivotByCat[$cid]);
    $current      = $primaryCount + $pivotCount;
    $need         = max(0, MIN_PER_CAT - $current);
    if ($need === 0) continue;

    $excluded = $primaryByCat[$cid] + $pivotByCat[$cid];
    $picked   = 0;
    $tries    = 0;
    while ($picked < $need && $tries < count($srcIds) * 2) {
        $sid = $srcIds[$rrCursor % count($srcIds)];
        $rrCursor++;
        $tries++;
        if (isset($excluded[$sid])) continue;
        $sort = ($pivotCount + $picked) * 10;
        $stmt->bind_param('iii', $cid, $sid, $sort);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $inserted++; $picked++;
            $excluded[$sid] = true;
        }
    }
    if ($picked < $need) {
        fprintf(STDERR, "WARN: category %d (%s) only filled %d/%d\n", $cid, $cname, $picked, $need);
    }
}
$stmt->close();

echo "Inserted {$inserted} pivot row(s). Target per category = " . MIN_PER_CAT . "\n\n";

echo "== Visible profiles per category (primary + copies) ==\n";
$res = $db->query(
  "SELECT c.id, c.name,
          (SELECT COUNT(*) FROM admin_profiles WHERE status='active' AND category_id=c.id) AS prim,
          (SELECT COUNT(*) FROM admin_category_profiles WHERE category_id=c.id)             AS pivot
   FROM admin_categories c
   WHERE c.status='active'
   ORDER BY c.id"
);
while ($r = $res->fetch_assoc()) {
    $tot = (int)$r['prim'] + (int)$r['pivot'];
    printf("  %2d. %-22s primary=%-2d  copies=%-2d  total=%d %s\n",
        $r['id'], $r['name'], $r['prim'], $r['pivot'], $tot, $tot >= MIN_PER_CAT ? '' : '  (under)');
}

$db->close();
