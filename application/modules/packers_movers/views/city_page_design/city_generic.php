<?php
/**
 * Data-driven city content used for every city that has no hand-written copy.
 * Builds three blocks from real data (coordinates, nearby towns in the same state file,
 * branch details, approximate distances), so each page is genuinely different:
 *   $pm_intro  - opening section
 *   $pm_why    - why choose us / services
 *   $pm_local  - nearby towns, routes, branch / nearest branch, FAQs, call to action
 * Expects (from the including view): $city, $state, $st, $cities, $company3, $phone, $phonehtml,
 * $stateYear, $experience and optionally $related_branch.
 */
if (!function_exists('pm_gc_haversine')) {
    function pm_gc_haversine($lat1, $lon1, $lat2, $lon2)
    {
        $r = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        return $r * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
    function pm_gc_slug($v)
    {
        return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($v)), '-');
    }
    function pm_gc_e($v)
    {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    }
    function pm_gc_road($straight_km, $step = 10)
    {
        // straight-line distance -> rough road distance
        return max($step, (int) (round($straight_km * 1.3 / $step) * $step));
    }
}

$pm_is_mp = (strcasecmp(trim((string) $state), 'Madhya Pradesh') === 0);
// MP branch cities, in priority order (used for hub linking on every MP page)
$pm_mp_branch_cities = array('Indore', 'Bhopal', 'Jabalpur', 'Gwalior', 'Sagar', 'Katni', 'Ujjain', 'Dewas', 'Satna', 'Rewa',
    'Damoh', 'Shahdol', 'Tikamgarh', 'Bina', 'Narsinghpur', 'Panna', 'Sehore', 'Narmadapuram', 'Neemuch', 'Chhatarpur', 'Khandwa');
$pm_city = pm_gc_e($city);
$pm_state = pm_gc_e($state);
$pm_phone = pm_gc_e($phone);
$pm_phonehtml = 'tel:' . pm_gc_e(preg_replace('/^tel:/', '', (string) $phonehtml));
$pm_year = isset($stateYear) ? $stateYear : '2003';
$pm_exp = isset($experience) ? $experience : (date('Y') - 2003);

// ---- own coordinates --------------------------------------------------------------------
$pm_lat = null;
$pm_lon = null;
if (!empty($cities) && is_array($cities)) {
    foreach ($cities as $ct) {
        if (isset($ct['nm'], $ct['lat'], $ct['lon']) && strcasecmp($ct['nm'], $city) === 0) {
            $pm_lat = (float) $ct['lat'];
            $pm_lon = (float) $ct['lon'];
            break;
        }
    }
}

// ---- nearby towns from the same state file ----------------------------------------------
$pm_nearby = array();
if ($pm_lat !== null) {
    $seen = array(strtolower($city) => true);
    foreach ($cities as $ct) {
        if (!isset($ct['nm'], $ct['lat'], $ct['lon'])) {
            continue;
        }
        $nm = trim($ct['nm']);
        $key = strtolower($nm);
        if (isset($seen[$key]) || preg_match('/\b(sector|phase|block)\b/i', $nm)) {
            continue;
        }
        $d = pm_gc_haversine($pm_lat, $pm_lon, (float) $ct['lat'], (float) $ct['lon']);
        if ($d < 3 || $d > 150) {
            continue;
        }
        $seen[$key] = true;
        $pm_nearby[] = array('nm' => $nm, 'd' => $d);
    }
    usort($pm_nearby, function ($a, $b) {
        return $a['d'] < $b['d'] ? -1 : 1;
    });
    $pm_nearby = array_slice($pm_nearby, 0, $pm_is_mp ? 12 : 8);
}

// ---- long-distance routes (approximate) -------------------------------------------------
$pm_hubs = array(
    'Delhi NCR' => array(28.6139, 77.2090), 'Mumbai' => array(19.0760, 72.8777),
    'Bengaluru' => array(12.9716, 77.5946), 'Hyderabad' => array(17.3850, 78.4867),
    'Chennai' => array(13.0827, 80.2707), 'Kolkata' => array(22.5726, 88.3639),
    'Pune' => array(18.5204, 73.8567), 'Ahmedabad' => array(23.0225, 72.5714),
    'Jaipur' => array(26.9124, 75.7873), 'Lucknow' => array(26.8467, 80.9462),
    'Indore' => array(22.7196, 75.8577), 'Bhopal' => array(23.2599, 77.4126),
    'Nagpur' => array(21.1458, 79.0882), 'Chandigarh' => array(30.7333, 76.7794),
);
$pm_routes = array();
if ($pm_lat !== null) {
    $all = array();
    foreach ($pm_hubs as $name => $c) {
        if (strcasecmp($name, $city) === 0) {
            continue;
        }
        $d = pm_gc_haversine($pm_lat, $pm_lon, $c[0], $c[1]);
        if ($d < 40) {
            continue;
        }
        $all[$name] = $d;
    }
    asort($all);
    $near3 = array_slice(array_keys($all), 0, 4);
    $pick = array_unique(array_merge($near3, array_intersect(array('Delhi NCR', 'Mumbai', 'Bengaluru'), array_keys($all))));
    foreach (array_slice($pick, 0, 7) as $name) {
        $pm_routes[$name] = pm_gc_road($all[$name]);
    }
}

// ---- Madhya Pradesh: routes inside MP first --------------------------------------------
$pm_mp_routes = array();
if ($pm_is_mp && $pm_lat !== null) {
    $mp_hubs = array(
        'Indore' => array(22.7196, 75.8577), 'Bhopal' => array(23.2599, 77.4126), 'Jabalpur' => array(23.1815, 79.9864),
        'Gwalior' => array(26.2183, 78.1828), 'Sagar' => array(23.8388, 78.7378), 'Ujjain' => array(23.1765, 75.7885),
        'Rewa' => array(24.5362, 81.3037), 'Satna' => array(24.5806, 80.8322), 'Katni' => array(23.8355, 80.3942),
    );
    $tmp = array();
    foreach ($mp_hubs as $hn => $c) {
        if (strcasecmp($hn, $city) === 0) {
            continue;
        }
        $d = pm_gc_haversine($pm_lat, $pm_lon, $c[0], $c[1]);
        if ($d >= 10) {
            $tmp[$hn] = $d;
        }
    }
    asort($tmp);
    foreach (array_slice($tmp, 0, 6, true) as $hn => $d) {
        $pm_mp_routes[$hn] = pm_gc_road($d);
    }
    // out-of-state routes: the usual outbound destinations from MP
    $pm_routes = array();
    foreach (array('Delhi NCR', 'Mumbai', 'Pune', 'Nagpur', 'Hyderabad', 'Lucknow') as $hn) {
        $c = $pm_hubs[$hn];
        $pm_routes[$hn] = pm_gc_road(pm_gc_haversine($pm_lat, $pm_lon, $c[0], $c[1]));
    }
}

// ---- nearest branch (when this city has no branch of its own) ---------------------------
$pm_branch_cities = array(
    'Indore' => array(22.7196, 75.8577), 'Bhopal' => array(23.2599, 77.4126), 'Jabalpur' => array(23.1815, 79.9864),
    'Katni' => array(23.8355, 80.3942), 'Sagar' => array(23.8388, 78.7378), 'Gwalior' => array(26.2183, 78.1828),
    'Satna' => array(24.5806, 80.8322), 'Rewa' => array(24.5362, 81.3037), 'Ujjain' => array(23.1765, 75.7885),
    'Dewas' => array(22.9676, 76.0534), 'Raipur' => array(21.2514, 81.6296), 'Nagpur' => array(21.1458, 79.0882),
    'Pune' => array(18.5204, 73.8567), 'Mumbai' => array(19.0760, 72.8777), 'Delhi' => array(28.6139, 77.2090),
    'Gurugram' => array(28.4595, 77.0266), 'Noida' => array(28.5355, 77.3910), 'Ghaziabad' => array(28.6692, 77.4538),
    'Bahadurgarh' => array(28.6929, 76.9356), 'Rohtak' => array(28.8955, 76.6066), 'Hisar' => array(29.1492, 75.7217),
    'Chandigarh' => array(30.7333, 76.7794), 'Jaipur' => array(26.9124, 75.7873), 'Lucknow' => array(26.8467, 80.9462),
    'Patna' => array(25.5941, 85.1376), 'Kolkata' => array(22.5726, 88.3639), 'Bhubaneswar' => array(20.2961, 85.8245),
    'Guwahati' => array(26.1445, 91.7362), 'Ahmedabad' => array(23.0225, 72.5714), 'Surat' => array(21.1702, 72.8311),
    'Vadodara' => array(22.3072, 73.1812), 'Hyderabad' => array(17.3850, 78.4867), 'Bengaluru' => array(12.9716, 77.5946),
    'Chennai' => array(13.0827, 80.2707), 'Khandwa' => array(21.8314, 76.3498), 'Neemuch' => array(24.4764, 74.8624),
    'Tikamgarh' => array(24.7433, 78.8306), 'Damoh' => array(23.8333, 79.4500), 'Shahdol' => array(23.2956, 81.3561),
    'Dharuhera' => array(28.2055, 76.7969), 'Manesar' => array(28.3476, 76.9358), 'Sohna' => array(28.2474, 77.0654),
    'Palwal' => array(28.1447, 77.3255), 'Jhajjar' => array(28.6063, 76.6565), 'Rohini' => array(28.7495, 77.0565),
    'Sehore' => array(23.2000, 77.0833), 'Narsinghpur' => array(22.9486, 79.1940), 'Narmadapuram' => array(22.7539, 77.7267),
    'Panna' => array(24.7172, 80.1854), 'Bina' => array(24.1833, 78.2000),
);
$pm_has_branch = !empty($related_branch);
$pm_nearest_branch = null;
if (!$pm_has_branch && $pm_lat !== null) {
    $best = null;
    foreach ($pm_branch_cities as $bn => $c) {
        if (strcasecmp($bn, $city) === 0 || ($pm_is_mp && !in_array($bn, $pm_mp_branch_cities, true))) {
            continue;
        }
        $d = pm_gc_haversine($pm_lat, $pm_lon, $c[0], $c[1]);
        if ($best === null || $d < $best[1]) {
            $best = array($bn, $d);
        }
    }
    if ($best !== null) {
        $pm_nearest_branch = array('name' => $best[0], 'km' => pm_gc_road($best[1], 5));
    }
}

// ---- helpers for links ------------------------------------------------------------------
$pm_state_slug = isset($st) ? $st : pm_gc_slug($state);
$pm_variant = abs(crc32(strtolower($city))) % 3;

// =========================================================================================
// BLOCK 1: intro
// =========================================================================================
ob_start();
?>
<h2 class="fw-bold mb-3 text-primary">Packers and Movers in <?= $pm_city ?>, <?= $pm_state ?><?= $pm_is_mp ? ' (MP)' : '' ?></h2>
<?php if ($pm_variant === 0): ?>
<p>Planning to shift in or out of <strong><?= $pm_city ?></strong>? <?= pm_gc_e($company3) ?> has been handling home, office and vehicle relocation since <?= $pm_year ?>, so every move is planned around your inventory, access and dates before a single box is packed.</p>
<?php elseif ($pm_variant === 1): ?>
<p>Choosing <strong>packers and movers in <?= $pm_city ?></strong> is mostly about trust: will the team turn up on time, pack properly and deliver without surprise charges? <?= pm_gc_e($company3) ?> has worked in the moving industry for <?= $pm_exp ?>+ years and gives a written quote before you commit.</p>
<?php else: ?>
<p>Whether you are moving within <strong><?= $pm_city ?></strong> or to another state, <?= pm_gc_e($company3) ?> takes care of packing, loading, transport, unloading and re-arrangement. We have been in the relocation business since <?= $pm_year ?>.</p>
<?php endif; ?>
<?php if ($pm_has_branch): ?>
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 my-3">
    <h3 class="h5 fw-bold mb-2">Our <?= $pm_city ?> branch</h3>
    <p class="mb-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= pm_gc_e($related_branch['address']) ?></p>
    <p class="mb-0"><i class="bi bi-telephone-fill text-success me-1"></i> <a href="<?= $pm_phonehtml ?>" class="fw-bold text-decoration-none"><?= $pm_phone ?></a> &middot; Mon&ndash;Sun, 8:00 AM &ndash; 8:00 PM</p>
</div>
<?php elseif ($pm_nearest_branch): ?>
<p>We serve <?= $pm_city ?> through our nearest branch in <strong><?= pm_gc_e($pm_nearest_branch['name']) ?></strong>, roughly <?= $pm_nearest_branch['km'] ?> km away by road, which keeps pick-up and quoting close to home. Call <a href="<?= $pm_phonehtml ?>" class="fw-bold text-decoration-none"><?= $pm_phone ?></a> to book a visit.</p>
<?php endif; ?>
<?php if ($pm_is_mp): ?>
<p>Madhya Pradesh is one of our main service areas. We run branches across MP, including Indore, Bhopal, Jabalpur, Gwalior, Sagar and Katni, and we move households, offices and vehicles between MP towns as well as to other states. For a move in or out of <?= $pm_city ?>, you are dealing with a team that knows MP towns and routes.</p>
<?php endif; ?>
<p>If you are comparing movers, ask for the same things from every company: a written quote with the packing list, GST billing, a named coordinator and the exact loading date. We give you all four, and a free quote even if you decide to go elsewhere.</p>
<?php
$pm_intro = ob_get_clean();

// =========================================================================================
// BLOCK 2: why us + services
// =========================================================================================
ob_start();
?>
<h2 class="fs-4 fw-bold">Why <?= $pm_city ?> families and businesses choose <?= pm_gc_e($company3) ?></h2>
<ul class="fs-6 ps-4 mb-3">
    <li><strong>ISO 9001:2015 certified</strong> processes, IBA approval, GST invoicing and a registered trademark.</li>
    <li><strong>Written, itemised quote</strong> after you share your inventory or after a survey, with no hidden add-ons on moving day.</li>
    <li><strong>Multi-layer packing</strong> with bubble wrap, foam sheets, stretch film and corrugated cartons for electronics, glass and furniture.</li>
    <li><strong>Trained loaders and a coordinator</strong> who stays in touch from pick-up to unloading.</li>
    <li><strong>One company for every move type</strong>: <a href="<?= site_url('household-shifting') ?>">household</a>, <a href="<?= site_url('office-shifting') ?>">office</a>, <a href="<?= site_url('local-shifting') ?>">local</a>, <a href="<?= site_url('car-transportation-service') ?>">car</a> and <a href="<?= site_url('bike-transportation-service') ?>">bike</a> transport, <a href="<?= site_url('warehouse-and-storage-services') ?>">storage</a> and <a href="<?= site_url('international-shifting') ?>">international</a> moves.</li>
</ul>
<h3 class="fs-5 fw-bold mt-4">Services available in <?= $pm_city ?></h3>
<div class="row g-3 mb-3">
    <div class="col-md-6"><div class="p-3 bg-light rounded-3 h-100"><h4 class="h6 fw-bold">Home shifting</h4><p class="mb-0 small">Room-by-room packing, furniture dismantling and refitting, careful loading and delivery to your new <?= $pm_city ?> address or any other city.</p></div></div>
    <div class="col-md-6"><div class="p-3 bg-light rounded-3 h-100"><h4 class="h6 fw-bold">Office relocation</h4><p class="mb-0 small">Workstations, computers, servers and files packed and labelled so your team can start work again with minimum downtime.</p></div></div>
    <div class="col-md-6"><div class="p-3 bg-light rounded-3 h-100"><h4 class="h6 fw-bold">Car and bike transport</h4><p class="mb-0 small">Vehicles move by carrier with tyre locks and anti-scratch protection.</p></div></div>
    <div class="col-md-6"><div class="p-3 bg-light rounded-3 h-100"><h4 class="h6 fw-bold">Storage and part-load</h4><p class="mb-0 small">Short-term storage and part-load options if your new place is not ready or you are only moving a few items.</p></div></div>
</div>
<p>Need a quick quote for <?= $pm_city ?>? Call <a href="<?= $pm_phonehtml ?>" class="fw-bold text-primary"><?= $pm_phone ?></a>. Booking 5&ndash;7 days ahead usually gives you your preferred date, especially at month-end and on weekends.</p>
<?php
$pm_why = ob_get_clean();

// =========================================================================================
// BLOCK 3: nearby, routes, FAQ
// =========================================================================================
ob_start();
if (!empty($pm_nearby)) {
    ?>
<h2 class="fs-4 fw-bold mt-4">Nearby towns we cover around <?= $pm_city ?></h2>
<p>Moving to or from a town near <?= $pm_city ?>? We also handle shifting from these places, with approximate distances from <?= $pm_city ?>:</p>
<ul class="ms-4 mb-3">
    <?php foreach ($pm_nearby as $n): ?>
    <li><a href="<?= site_url(pm_gc_slug($n['nm']) . '-packers-movers-' . $pm_state_slug) ?>">Packers and movers in <?= pm_gc_e($n['nm']) ?></a> &ndash; about <?= pm_gc_road($n['d'], 5) ?> km</li>
    <?php endforeach; ?>
</ul>
<?php
}
if (!empty($pm_mp_routes)) {
    ?>
<h2 class="fs-4 fw-bold mt-4">Moving within Madhya Pradesh from <?= $pm_city ?></h2>
<p>Approximate road distances to the main MP cities we serve. We confirm the exact schedule in writing when you book.</p>
<div class="table-responsive mb-3">
    <table class="table table-sm table-bordered align-middle">
        <thead class="table-light"><tr><th>Route</th><th>Approx. road distance</th></tr></thead>
        <tbody>
        <?php foreach ($pm_mp_routes as $dest => $km): ?>
            <tr><td><?= $pm_city ?> to <a href="<?= site_url(pm_gc_slug($dest) . '-packers-movers-madhya-pradesh') ?>"><?= pm_gc_e($dest) ?></a></td><td>~<?= number_format($km) ?> km</td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
}
if (!empty($pm_routes)) {
    ?>
<h2 class="fs-4 fw-bold mt-4"><?= $pm_is_mp ? 'Moving from ' . $pm_city . ' to other states' : 'Moving from ' . $pm_city . ' to other cities' ?></h2>
<p>Approximate road distances for popular long-distance routes. Exact transit time depends on the load, the route and weather, and we confirm the schedule in writing when you book.</p>
<div class="table-responsive mb-3">
    <table class="table table-sm table-bordered align-middle">
        <thead class="table-light"><tr><th>Route</th><th>Approx. road distance</th></tr></thead>
        <tbody>
        <?php foreach ($pm_routes as $dest => $km): ?>
            <tr><td><?= $pm_city ?> to <?= pm_gc_e($dest) ?></td><td>~<?= number_format($km) ?> km</td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
}
?>
<h2 class="fs-4 fw-bold mt-4">Questions people ask before moving in <?= $pm_city ?></h2>
<div class="mb-3">
    <h3 class="h6 fw-bold">How much do packers and movers charge in <?= $pm_city ?>?</h3>
    <p>The price depends on the volume of goods, the distance, the floor and whether a lift is available, plus any car or bike transport. Local shifts are priced differently from interstate moves. Send us your inventory and we give you a written quote, free of charge.</p>
    <h3 class="h6 fw-bold">How early should I book?</h3>
    <p>Book at least 5&ndash;7 days before your move. Month-end, weekends and the summer and festival seasons fill up fast, so earlier is better.</p>
    <?php if (!empty($pm_routes)): $first = key($pm_routes); ?>
    <h3 class="h6 fw-bold">Do you move from <?= $pm_city ?> to <?= pm_gc_e($first) ?> and other states?</h3>
    <p>Yes. <?= $pm_city ?> to <?= pm_gc_e($first) ?> is roughly <?= number_format($pm_routes[$first]) ?> km by road, and we run household, office and vehicle moves to all major Indian cities.</p>
    <?php endif; ?>
    <h3 class="h6 fw-bold">Is my furniture and electronics safe during the move?</h3>
    <p>Fragile items get multi-layer packing, and furniture is dismantled where needed. Insurance is available for long-distance and high-value consignments; ask us when you request a quote.</p>
    <?php if ($pm_is_mp): ?>
    <h3 class="h6 fw-bold">Do you serve every town and district in Madhya Pradesh?</h3>
    <p>We cover cities and towns across Madhya Pradesh, with branches in Indore, Bhopal, Jabalpur, Gwalior, Sagar, Katni and other MP cities. If your town is not listed on our site, call us and we will confirm pick-up and delivery for your address.</p>
    <?php endif; ?>
    <h3 class="h6 fw-bold">Can I move only a few items?</h3>
    <p>Yes. Part-load and small-shifting options are available for students, single-room moves and individual items.</p>
</div>
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-4 text-center">
    <h3 class="h5 fw-bold">Get a free moving quote for <?= $pm_city ?></h3>
    <p class="mb-3">Call us or request a callback and we will respond with a written estimate.</p>
    <a href="<?= $pm_phonehtml ?>" class="btn btn-danger btn-lg rounded-pill px-4 mx-auto"><i class="bi bi-telephone-fill me-2"></i><?= $pm_phone ?></a>
</div>
<?php
$pm_local = ob_get_clean();

// MP hub links (reused on hand-written MP pages too)
$pm_mp_links = '';
if ($pm_is_mp) {
    ob_start();
    ?>
<h2 class="fs-4 fw-bold mt-4">Packers and movers across Madhya Pradesh</h2>
<p>Moving between MP cities or from another MP town? Our branches and service pages:</p>
<ul class="ms-4 mb-3 row row-cols-2 row-cols-md-3 list-unstyled">
    <?php foreach ($pm_mp_branch_cities as $bn): if (strcasecmp($bn, $city) === 0) { continue; } ?>
    <li class="col mb-1"><a href="<?= site_url(pm_gc_slug($bn) . '-packers-movers-madhya-pradesh') ?>">Packers and Movers <?= pm_gc_e($bn) ?></a></li>
    <?php endforeach; ?>
</ul>
<p><a href="<?= site_url('madhya-pradesh') ?>" class="fw-bold">See all Madhya Pradesh cities we serve &rarr;</a></p>
<?php
    $pm_mp_links = ob_get_clean();
    $pm_local .= $pm_mp_links;
}
// Tidy stray spaces before punctuation left by inline template tags.
foreach (array('pm_intro', 'pm_why', 'pm_local', 'pm_mp_links') as $pm_k) {
    $$pm_k = preg_replace('/\s+([,.:;?!])(?=\s|<|$)/', '$1', $$pm_k);
}
