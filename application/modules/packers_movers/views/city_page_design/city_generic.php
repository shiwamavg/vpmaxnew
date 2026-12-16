<?php
// Coordinates rank directory links only. Travel distance depends on the actual road route.
if (!function_exists('pm_gc_haversine')) {
    function pm_gc_haversine($lat1, $lon1, $lat2, $lon2)
    {
        $r = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        return $r * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}

$pm_is_mp = $st === 'madhya-pradesh';
$pm_city = html_escape($city);
$pm_state = html_escape($state);
$pm_has_branch = !empty($related_branch);
$pm_phone = html_escape($phone);
$pm_phonehtml = 'tel:+91' . substr(preg_replace('/\D/', '', $phone), -10);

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

$pm_nearby = [];
$pm_offices = [];
foreach ($cities as $ct) {
    if (!isset($ct['nm'], $ct['lat'], $ct['lon']) || $pm_lat === null) {
        continue;
    }
    $slug = pm_slug($ct['nm']);
    if ($slug === $ctlink || $slug === '' || pm_city_alias($st, $slug)) {
        continue;
    }
    $distance = pm_gc_haversine($pm_lat, $pm_lon, (float) $ct['lat'], (float) $ct['lon']);
    $item = ['city' => $ct['nm'], 'distance' => $distance, 'url' => site_url($slug . '-packers-movers-' . $st)];
    if ($distance > 0 && $distance <= 100) {
        $pm_nearby[$slug] = $item;
    }
    if (pm_branch($slug, $st)) {
        $pm_offices[$slug] = $item;
    }
}
$by_distance = static function ($a, $b) {
    return $a['distance'] <=> $b['distance'];
};
uasort($pm_nearby, $by_distance);
uasort($pm_offices, $by_distance);
$pm_offices = array_slice($pm_offices, 0, 3, true);
$pm_nearby = array_slice(array_diff_key($pm_nearby, $pm_offices), 0, 6);
$guides = require __DIR__ . '/pickup_guides.php';
$guide = $guides[$st][$ctlink] ?? null;

ob_start();
?>
<div class="row g-3 align-items-start py-3">
    <div class="col-md-7">
        <h2 class="h4 fw-bold"><?= $pm_has_branch ? 'Arrange a pickup in ' : 'Check pickup availability in ' ?><?= $pm_city ?></h2>
        <?php if ($guide): ?>
            <p><?= html_escape($guide) ?></p>
        <?php endif; ?>
        <?php if ($pm_has_branch): ?>
            <p>For a written estimate, send your move date, both addresses, floor numbers and a list of large items to the <?= $pm_city ?> team.</p>
        <?php else: ?>
            <p>Send the pickup PIN code in <?= $pm_city ?>, <?= $pm_state ?>, your destination and moving date. Ask which office would send the vehicle, when it can arrive and whether travel to your address costs extra.</p>
        <?php endif; ?>
        <a href="#moving-charges" class="fw-bold text-decoration-underline">Compare estimated shifting charges</a>
    </div>
    <div class="col-md-5">
        <div class="bg-light rounded-3 p-3">
            <?php if ($pm_has_branch): ?>
                <h3 class="h5 fw-bold"><?= $pm_city ?> office</h3>
                <address class="mb-2"><?= html_escape($related_branch['address']) ?></address>
            <?php else: ?>
                <h3 class="h5 fw-bold">VP Max booking enquiries</h3>
                <p class="mb-2">Confirm service for your address before booking.</p>
            <?php endif; ?>
            <a class="fw-bold text-primary" href="<?= $pm_phonehtml ?>">Call <?= $pm_phone ?></a>
        </div>
    </div>
</div>
<?php
$pm_intro = ob_get_clean();

ob_start();
if ($pm_nearby): ?>
<h2 class="h4 fw-bold mt-4">Moving between <?= $pm_city ?> and nearby areas</h2>
<p>Choose your other address to check local information, or open a driving route to estimate the distance for the fare calculator.</p>
<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead><tr><th scope="col">Destination</th><th scope="col">Driving directions from <?= $pm_city ?></th></tr></thead>
        <tbody>
        <?php foreach ($pm_nearby as $place):
            $map = 'https://www.google.com/maps/dir/?' . http_build_query([
                'api' => 1, 'origin' => "$city, $state, India",
                'destination' => $place['city'] . ", $state, India", 'travelmode' => 'driving',
            ]);
        ?>
            <tr>
                <th scope="row"><a href="<?= $place['url'] ?>"><?= html_escape($place['city']) ?></a></th>
                <td><a href="<?= html_escape($map) ?>">View route to <?= html_escape($place['city']) ?> on Google Maps</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif;
$pm_why = ob_get_clean();

ob_start();
if ($pm_offices): ?>
<h2 class="h4 fw-bold mt-4">Other VP Max offices in <?= $pm_state ?></h2>
<ul>
    <?php foreach ($pm_offices as $office): ?>
        <li><a href="<?= $office['url'] ?>"><?= html_escape($office['city']) ?> office and contact details</a></li>
    <?php endforeach; ?>
</ul>
<?php endif;
if (in_array($st, ['madhya-pradesh', 'haryana', 'delhi'], true)): ?>
<p><a class="fw-bold" href="<?= site_url($st) ?>">Browse all service areas in <?= $pm_state ?></a></p>
<?php endif;
$pm_local = ob_get_clean();
$pm_mp_links = $pm_is_mp ? $pm_local : '';

// Tidy stray spaces before punctuation left by inline template tags.
foreach (array('pm_intro', 'pm_why', 'pm_local', 'pm_mp_links') as $pm_k) {
    $$pm_k = preg_replace('/\s+([,.:;?!])(?=\s|<|$)/', '$1', $$pm_k);
}
