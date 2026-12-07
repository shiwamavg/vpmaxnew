<?php
$locations = [
    // Only cities where we have a branch (no doorway-style links to places we do not serve from an office).
    ["city" => "Delhi", "state" => "delhi"],
    ["city" => "Gurgaon", "state" => "haryana"],
    ["city" => "Noida", "state" => "uttar-pradesh"],
    ["city" => "Ghaziabad", "state" => "uttar-pradesh"],
    ["city" => "Lucknow", "state" => "uttar-pradesh"],
    ["city" => "Chandigarh", "state" => "chandigarh"],
    ["city" => "Jaipur", "state" => "rajasthan"],
    ["city" => "Ahmedabad", "state" => "gujarat"],
    ["city" => "Surat", "state" => "gujarat"],
    ["city" => "Vadodara", "state" => "gujarat"],
    ["city" => "Mumbai", "state" => "maharashtra"],
    ["city" => "Pune", "state" => "maharashtra"],
    ["city" => "Nagpur", "state" => "maharashtra"],
    ["city" => "Raipur", "state" => "chhattisgarh"],
    ["city" => "Hyderabad", "state" => "telangana"],
    ["city" => "Bengaluru", "state" => "karnataka"],
    ["city" => "Chennai", "state" => "tamil-nadu"],
    ["city" => "Kolkata", "state" => "west-bengal"],
    ["city" => "Patna", "state" => "bihar"],
    ["city" => "Bhubaneswar", "state" => "odisha"],
    ["city" => "Guwahati", "state" => "assam"],
];
?>

<?php
// Madhya Pradesh first: sitewide links to the canonical MP city pages.
$mp_branch_cities = array('Indore', 'Bhopal', 'Jabalpur', 'Gwalior', 'Sagar', 'Katni', 'Ujjain', 'Dewas', 'Satna', 'Rewa',
    'Damoh', 'Shahdol', 'Tikamgarh', 'Bina', 'Narsinghpur', 'Panna', 'Sehore', 'Narmadapuram', 'Neemuch', 'Chhatarpur', 'Khandwa');
?>
<section class="search-location-section pt-5 pb-0">
    <div class="container">
        <div class="location-heading mb-4">
            <h2 class="h5 fw-bold mb-0">Packers and Movers in Madhya Pradesh</h2>
        </div>
        <div class="row g-3">
            <?php foreach ($mp_branch_cities as $mp_city): ?>
                <div class="col-6 col-sm-6 col-md-4 col-lg-4 col-xl-3">
                    <ul class="location-list mb-0">
                        <li>
                            <a href="<?= site_url(strtolower(str_replace(' ', '-', $mp_city)) . '-packers-movers-madhya-pradesh') ?>"
                                aria-label="Packers and Movers in <?= $mp_city ?>, Madhya Pradesh"><?= $mp_city ?></a>
                        </li>
                    </ul>
                </div>
            <?php endforeach; ?>
            <div class="col-6 col-sm-6 col-md-4 col-lg-4 col-xl-3">
                <ul class="location-list mb-0"><li><a href="<?= site_url('madhya-pradesh') ?>"><strong>All Madhya Pradesh cities</strong></a></li></ul>
            </div>
        </div>
    </div>
</section>

<section class="search-location-section py-5">
    <div class="container">

        <div class="location-heading mb-4">
            <h2 class="h5 fw-bold mb-0">Our Branches in Other States</h2>
        </div>

        <div class="row g-3">
            <?php
            // City hubs use their root URL; their localities use /{city}/{locality}.
            $locality_parent_slugs = [
                // 'bhopal', 'chandigarh', 'dewas', 'ghaziabad', 'gurugram', 'indore',
                // 'jabalpur', 'mumbai', 'nagpur', 'pune', 'raipur', 'sagar', 'ujjain', 'wardha'
            ];
            ?>
            <?php foreach ($locations as $location):
                $citySlug = strtolower(str_replace(' ', '-', $location['city']));
                $link = in_array($citySlug, $locality_parent_slugs, true)
                    ? $citySlug
                    : $citySlug . "-packers-movers-" . $location['state'];
                ?>
                <div class="col-6 col-sm-6 col-md-4 col-lg-4 col-xl-3">
                    <ul class="location-list mb-0">
                        <li>
                            <a href="<?= site_url($link) ?>" aria-label="Packers and Movers in <?= $location['city'] ?>">
                                <?= $location['city'] ?>
                            </a>
                        </li>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
