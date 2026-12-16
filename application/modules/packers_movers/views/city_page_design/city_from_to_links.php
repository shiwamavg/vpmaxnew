<?php
defined('BASEPATH') or exit('No direct script access allowed');
$destinations = [
    'Mumbai' => 'maharashtra', 'Delhi' => 'delhi', 'Bengaluru' => 'karnataka',
    'Chennai' => 'tamil-nadu', 'Hyderabad' => 'telangana', 'Pune' => 'maharashtra',
    'Ahmedabad' => 'gujarat', 'Jaipur' => 'rajasthan', 'Lucknow' => 'uttar-pradesh',
    'Nagpur' => 'maharashtra', 'Gurugram' => 'haryana', 'Noida' => 'uttar-pradesh',
];
?>
<section class="search-location-section py-4">
    <div class="container">
        <h2 class="h5 fw-bold">Moving from <?= html_escape($city) ?> to another state?</h2>
        <p>Choose your destination to find the receiving office and check delivery arrangements.</p>
        <ul class="row list-unstyled">
            <?php foreach ($destinations as $destination => $region): ?>
                <li class="col-6 col-md-4 col-lg-3 py-1">
                    <a href="<?= site_url(pm_slug($destination) . '-packers-movers-' . $region) ?>">
                        <?= html_escape($destination) ?> office
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
