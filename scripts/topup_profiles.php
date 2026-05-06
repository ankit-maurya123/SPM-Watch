<?php
/**
 * Top-up admin_profiles so every location AND every category has >= 3 profiles.
 *
 * Constraints:
 *   - Clones are made from the 20 source profiles (id <= 20).
 *   - Within a single category, no two profiles may share the same source.
 *     (Two clones of the same source must go to DIFFERENT categories.)
 *   - The source profiles themselves count as already-assigned to whatever
 *     category they are currently in.
 *
 * Usage:  php scripts/topup_profiles.php
 */

const MIN_PER = 3;

$db = new mysqli('127.0.0.1', 'root', '', 'bangaloreweb');
if ($db->connect_errno) {
    fwrite(STDERR, "DB connect failed: {$db->connect_error}\n");
    exit(1);
}
$db->set_charset('utf8mb4');

/* ---------- load taxonomy ---------- */
$cats = [];
$res = $db->query("SELECT id, name FROM admin_categories ORDER BY id");
while ($r = $res->fetch_assoc()) $cats[(int)$r['id']] = $r['name'];

$locs = [];
$res = $db->query("SELECT id, name FROM admin_locations ORDER BY id");
while ($r = $res->fetch_assoc()) $locs[(int)$r['id']] = $r['name'];

/* ---------- load source pool (id <= 20) ---------- */
$res = $db->query("SELECT * FROM admin_profiles WHERE id <= 20 ORDER BY id");
$pool = [];
while ($r = $res->fetch_assoc()) $pool[] = $r;
if (!$pool) { fwrite(STDERR, "No source profiles to clone from.\n"); exit(1); }
$poolBySrcId = [];
foreach ($pool as $p) $poolBySrcId[(int)$p['id']] = $p;

/* ---------- current counts + per-category source-usage map ---------- */
$catCount = array_fill_keys(array_keys($cats), 0);
$locCount = array_fill_keys(array_keys($locs), 0);
// catSources[cat_id] = set of source profile ids already used in that cat
$catSources = array_fill_keys(array_keys($cats), []);

$res = $db->query("SELECT id, category_id, location_id FROM admin_profiles");
while ($r = $res->fetch_assoc()) {
    $cid = (int)$r['category_id'];
    $lid = (int)$r['location_id'];
    if ($cid) $catCount[$cid]++;
    if ($lid) $locCount[$lid]++;
    // Source rows (id <= 20) consider themselves their own source.
    // Cloned rows added by a previous run also occupy the cat slot, but we
    // can't tell their source from the row itself — wipe & rebuild approach:
    // since we just deleted clones in the prior step, every current row IS
    // a source row. Treat its own id as the source id.
    if ($cid && (int)$r['id'] <= 20) $catSources[$cid][(int)$r['id']] = true;
}

/* ---------- build deficit slot queues ---------- */
$catDeficit = [];
foreach ($catCount as $cid => $c) $catDeficit[$cid] = max(0, MIN_PER - $c);
$locDeficit = [];
foreach ($locCount as $lid => $c) $locDeficit[$lid] = max(0, MIN_PER - $c);

$catSlots = []; // ordered list of cat_ids needing 1 more row
foreach ($catDeficit as $cid => $d) for ($i = 0; $i < $d; $i++) $catSlots[] = $cid;
$locSlots = [];
foreach ($locDeficit as $lid => $d) for ($i = 0; $i < $d; $i++) $locSlots[] = $lid;

$total = max(count($catSlots), count($locSlots));

// Pad shorter queue with cats/locs that already meet the minimum (cycle).
$rrCat = 0; $catKeys = array_keys($cats);
while (count($catSlots) < $total) {
    $catSlots[] = $catKeys[$rrCat++ % count($catKeys)];
}
$rrLoc = 0; $locKeys = array_keys($locs);
while (count($locSlots) < $total) {
    $locSlots[] = $locKeys[$rrLoc++ % count($locKeys)];
}

if ($total === 0) { echo "Already at minimum. Nothing to do.\n"; exit(0); }

/* ---------- helpers for the new rows ---------- */
$firstNames = [
    'Aanya','Aditi','Aisha','Akshara','Alia','Amrita','Anaya','Anika','Anita','Anjali',
    'Anushka','Aradhya','Arpita','Asha','Avani','Ayesha','Bhavna','Bhavya','Charu','Chitra',
    'Damini','Deepa','Diksha','Disha','Ekta','Esha','Falak','Falguni','Garima','Gauri',
    'Geeta','Heena','Hema','Hina','Ila','Indu','Iris','Isha','Janvi','Jasleen',
    'Jyoti','Kajal','Kareena','Khushi','Kiran','Komal','Lavanya','Madhu','Mahira','Mansi',
    'Megha','Mona','Naina','Naomi','Nidhi','Nikita','Nisha','Olivia','Pallavi','Payal',
    'Pia','Pinky','Polina','Pragya','Rachna','Reena','Renu','Rhea','Roshni','Sana',
    'Sarita','Shreya','Simran','Sona','Suhana','Tanya','Tara','Trisha','Uma','Urvashi',
    'Varsha','Vidya','Yamini','Yashi','Zara','Zeenat','Karina','Larisa','Marina','Sofia',
    'Yulia','Daria','Anastasia','Katya','Olga','Alina','Mei','Lin','Nan','Suki',
];
$lastNames = ['Khan','Verma','Gupta','Sharma','Singh','Reddy','Iyer','Patel','Shah','Mehta',
              'Joshi','Kapoor','Bose','Das','Nair','Pillai','Rao','Saxena','Tiwari','Malhotra',
              'Hegde','Shetty','Murthy','Kulkarni','Pai','Acharya'];
$badges = ['none','NEW','TOP','VIP'];
$tones  = ['red','amber','rose','orange'];

$existingSlugs = [];
$res = $db->query("SELECT slug FROM admin_profiles");
while ($r = $res->fetch_assoc()) $existingSlugs[$r['slug']] = true;

$slugify = static function (string $s): string {
    $s = strtolower($s);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-');
};
$uniqueSlug = static function (string $base) use (&$existingSlugs, $slugify): string {
    $base = $slugify($base);
    $slug = $base; $n = 2;
    while (isset($existingSlugs[$slug])) { $slug = $base . '-' . $n; $n++; }
    $existingSlugs[$slug] = true;
    return $slug;
};

/* ---------- pick source for (cat, _) avoiding repeats inside the cat ---------- */
$pickSource = static function (int $cid) use (&$catSources, &$pool): array {
    // Sources not yet used in this category
    $used = $catSources[$cid] ?? [];
    $candidates = [];
    foreach ($pool as $p) {
        if (!isset($used[(int)$p['id']])) $candidates[] = $p;
    }
    if (!$candidates) {
        // Cat has somehow exhausted all 20 sources — fall back to any source
        // (shouldn't happen with MIN_PER = 3 and 20 sources)
        $candidates = $pool;
    }
    // round-robin over candidates per category to spread sources evenly
    static $idxByCat = [];
    $i = $idxByCat[$cid] ?? 0;
    $src = $candidates[$i % count($candidates)];
    $idxByCat[$cid] = $i + 1;
    return $src;
};

/* ---------- insert ---------- */
$stmt = $db->prepare(
    "INSERT INTO admin_profiles
     (name, slug, age, category_id, location_id, phone, whatsapp, image, gallery,
      badge, tone, description, height, ethnicity, rate, tagline,
      is_featured, is_verified, sort_order, views, status, created_at, updated_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())"
);
if (!$stmt) { fwrite(STDERR, "Prepare failed: {$db->error}\n"); exit(1); }

$nextSort = (int)($db->query("SELECT COALESCE(MAX(sort_order),0) AS m FROM admin_profiles")->fetch_assoc()['m']);
$inserted = 0;

for ($i = 0; $i < $total; $i++) {
    $cid = $catSlots[$i];
    $lid = $locSlots[$i];
    $src = $pickSource($cid);
    // Mark this source as used in this cat
    $catSources[$cid][(int)$src['id']] = true;

    $first = $firstNames[($i + 7) % count($firstNames)];
    $last  = $lastNames[($i + 3) % count($lastNames)];
    $name  = $first . ' ' . $last;
    $slug  = $uniqueSlug($name);

    $age   = (int)max(21, min(34, ((int)$src['age'] ?: 26) + (($i % 5) - 2)));
    $phone = '+91 9' . str_pad((string)random_int(100000000, 999999999), 9, '0', STR_PAD_LEFT);
    $wa    = '91' . random_int(7000000000, 9999999999);
    $image = $src['image'];
    $gal   = $src['gallery'];

    $badge = $badges[array_rand($badges)];
    $tone  = $tones[array_rand($tones)];
    $locName = $locs[$lid] ?? 'Bangalore';
    $desc  = "Genuine, friendly, and discreet. Available for incall in {$locName} and outcall to nearby hotels. Verified within the last 30 days.";
    $height= "5'" . random_int(3, 9) . '"';
    $ethn  = $src['ethnicity'] ?: 'Indian';
    $rate  = '₹' . random_int(8, 25) . ',000 / hour';
    $tag   = $src['tagline'] ?: null;
    $feat  = in_array($badge, ['TOP','VIP'], true) ? 1 : 0;
    $ver   = 1;
    $sort  = ++$nextSort;
    $views = random_int(40, 1500);

    $stmt->bind_param(
        'ssiiisssssssssssiiii',
        $name, $slug, $age, $cid, $lid, $phone, $wa, $image, $gal,
        $badge, $tone, $desc, $height, $ethn, $rate, $tag,
        $feat, $ver, $sort, $views
    );
    if ($stmt->execute()) $inserted++;
    else fwrite(STDERR, "Insert failed for {$name}: {$stmt->error}\n");
}
$stmt->close();

/* ---------- report ---------- */
echo "Inserted {$inserted} profile(s). Min per cat / loc target = " . MIN_PER . "\n\n";

echo "== Profiles per category ==\n";
$res = $db->query("SELECT c.id, c.name, COUNT(p.id) AS n FROM admin_categories c LEFT JOIN admin_profiles p ON p.category_id=c.id GROUP BY c.id, c.name ORDER BY c.id");
while ($r = $res->fetch_assoc()) printf("  %2d. %-22s %d\n", $r['id'], $r['name'], $r['n']);

echo "\n== Profiles per location ==\n";
$res = $db->query("SELECT l.id, l.name, COUNT(p.id) AS n FROM admin_locations l LEFT JOIN admin_profiles p ON p.location_id=l.id GROUP BY l.id, l.name ORDER BY l.id");
while ($r = $res->fetch_assoc()) printf("  %2d. %-22s %d\n", $r['id'], $r['name'], $r['n']);

/* ---------- audit: verify uniqueness within each category by image source ----- */
echo "\n== Per-category source-image uniqueness audit ==\n";
$res = $db->query(
  "SELECT c.id, c.name, COUNT(*) AS rows_in_cat, COUNT(DISTINCT p.image) AS distinct_images
   FROM admin_categories c
   LEFT JOIN admin_profiles p ON p.category_id = c.id
   GROUP BY c.id, c.name
   ORDER BY c.id"
);
while ($r = $res->fetch_assoc()) {
    $ok = ((int)$r['rows_in_cat'] === (int)$r['distinct_images']) ? 'OK' : 'DUP';
    printf("  %2d. %-22s rows=%d  distinct_images=%d  %s\n", $r['id'], $r['name'], $r['rows_in_cat'], $r['distinct_images'], $ok);
}

$db->close();
