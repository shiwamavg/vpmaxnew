<?php defined('BASEPATH') or exit('No direct script access allowed');
if ($nearby_places): ?>
<h2 class="h4 fw-bold mt-4">Moving between <?= html_escape($city) ?> and nearby areas</h2>
<p>Use the road distance between your actual addresses in the moving cost calculator. The routes below start at the town or area shown.</p>
<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead><tr><th scope="col">Destination</th><th scope="col">Driving directions from <?= html_escape($city) ?></th></tr></thead>
        <tbody>
        <?php foreach ($nearby_places as $place):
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
if ($other_offices): ?>
<h2 class="h4 fw-bold mt-4"><?= $related_branch ? 'Other VP Max offices in ' : 'VP Max offices in ' ?><?= html_escape($state) ?></h2>
<ul>
    <?php foreach ($other_offices as $office): ?>
        <li><a href="<?= $office['url'] ?>"><?= html_escape($office['city']) ?> office and contact details</a></li>
    <?php endforeach; ?>
</ul>
<?php endif;
if (in_array($st, ['madhya-pradesh', 'haryana', 'delhi', 'assam', 'chhattisgarh'], true)): ?>
<p><a class="fw-bold" href="<?= site_url($st) ?>">Browse all service areas in <?= html_escape($state) ?></a></p>
<?php endif;
