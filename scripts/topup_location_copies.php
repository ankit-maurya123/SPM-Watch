<?php
/**
 * Top-up admin_location_profiles (pivot) so every location shows >= 4 profiles
 * on the public site. No new admin_profiles rows are created — only pivot
 * "copy" rows are added.
 *
 * Rules:
 *   - For each location, count = (profiles with primary location == this loc)
 *                              + (pivot rows for this loc)
 *   - If count < 4, add (4 - count) pivot rows.
 *   - Each pivot row references a source profile that is NOT already this
 *     location's primary AND not already in the pivot for this location.
 *   - Pick across the 20 sources round-robin so it doesn't always lean on
 *     the same few profiles.
 *
 * Usage: php scripts/topup_location_copies.php
 */

const MIN_PER_LOC = 4;

$db = new mysqli('127.0.0.1', 'root', '', 'bangaloreweb');
if ($db->connect_errno) { fwrite(STDERR, "DB: {$db->connect_error}\n"); exit(1); }
$db->set_charset('utf8mb4');

/* locations */
$locs = [];
$res = $db->query("SELECT id, name FROM admin_locations WHERE status='active' ORDER BY id");
while ($r = $res->fetch_assoc()) $locs[(int)$r['id']] = $r['name'];

/* sources: all active profiles (the 20) */
$sources = [];
$res = $db->query("SELECT id, name, location_id FROM admin_profiles WHERE status='active' ORDER BY id");
while ($r = $res->fetch_assoc()) $sources[(int)$r['id']] = $r;
if (!$sources) { fwrite(STDERR, "No source profiles.\n"); exit(1); }

/* primaries per location: ids of profiles whose primary location is this loc */
$primaryByLoc = array_fill_keys(array_keys($locs), []);
foreach ($sources as $pid => $p) {
    $lid = (int)$p['location_id'];
    if ($lid && isset($primaryByLoc[$lid])) $primaryByLoc[$lid][$pid] = true;
}

/* existing pivot rows per location */
$pivotByLoc = array_fill_keys(array_keys($locs), []);
$res = $db->query("SELECT location_id, profile_id FROM admin_location_profiles");
while ($r = $res->fetch_assoc()) {
    $lid = (int)$r['location_id']; $pid = (int)$r['profile_id'];
    if (isset($pivotByLoc[$lid])) $pivotByLoc[$lid][$pid] = true;
}

/* prepared insert */
$stmt = $db->prepare("INSERT IGNORE INTO admin_location_profiles (location_id, profile_id, sort_order, created_at) VALUES (?, ?, ?, NOW())");
if (!$stmt) { fwrite(STDERR, "Prepare: {$db->error}\n"); exit(1); }

$srcIds = array_keys($sources);
$rrCursor = 0; // global round-robin cursor over source ids
$inserted = 0;

foreach ($locs as $lid => $lname) {
    $primaryCount = count($primaryByLoc[$lid]);
    $pivotCount   = count($pivotByLoc[$lid]);
    $current      = $primaryCount + $pivotCount;
    $need         = max(0, MIN_PER_LOC - $current);
    if ($need === 0) continue;

    $excluded = $primaryByLoc[$lid] + $pivotByLoc[$lid]; // ids to skip
    $picked   = 0;
    $tries    = 0; // safety against infinite loop
    while ($picked < $need && $tries < count($srcIds) * 2) {
        $sid = $srcIds[$rrCursor % count($srcIds)];
        $rrCursor++;
        $tries++;
        if (isset($excluded[$sid])) continue;
        $sort = ($pivotCount + $picked) * 10;
        $stmt->bind_param('iii', $lid, $sid, $sort);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $inserted++; $picked++;
            $excluded[$sid] = true;
        }
    }
    if ($picked < $need) {
        fprintf(STDERR, "WARN: location %d (%s) only filled %d/%d\n", $lid, $lname, $picked, $need);
    }
}
$stmt->close();

echo "Inserted {$inserted} pivot row(s). Target per location = " . MIN_PER_LOC . "\n\n";

echo "== Visible profiles per location (primary + copies) ==\n";
$res = $db->query(
  "SELECT l.id, l.name,
          (SELECT COUNT(*) FROM admin_profiles WHERE status='active' AND location_id=l.id) AS prim,
          (SELECT COUNT(*) FROM admin_location_profiles WHERE location_id=l.id)             AS pivot
   FROM admin_locations l
   WHERE l.status='active'
   ORDER BY l.id"
);
while ($r = $res->fetch_assoc()) {
    $tot = (int)$r['prim'] + (int)$r['pivot'];
    printf("  %2d. %-22s primary=%-2d  copies=%-2d  total=%d %s\n",
        $r['id'], $r['name'], $r['prim'], $r['pivot'], $tot, $tot >= MIN_PER_LOC ? '' : '  (under)');
}

$db->close();
