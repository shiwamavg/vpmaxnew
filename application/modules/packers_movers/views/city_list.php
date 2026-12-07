<?php
$st = strtolower(str_replace(" ", "-", $state));
include "data/$st.php";
$state = ucwords($state);
?>

<!-- Breadcrumbs Section -->
<?php $this->load->view('about/dynamic_breadcrumbs', [
    'bc_h1' =>  (strtolower($state) === 'madhya pradesh') ? "Packers and Movers in Madhya Pradesh" : ucwords($state)." branches",
    'bc_desc' => '',
    'breadcrumbs' => [
        ['name' => 'Our Location', 'url' => site_url('our-location')],
        ['name' => ucwords($state)],

    ]
]);
?>
<div class="pm-list-service-page">
    <div class="container pm-list-feature-section">
        <div class="row">
            <p><?= $description ?></p>
            <?php if (strtolower($state) === 'madhya pradesh'): ?>
            <div class="col-12 mb-3">
                <h2 class="h4 fw-bold text-primary">Our Madhya Pradesh branches</h2>
                <p>We operate branches across MP. Start with your nearest city: each page has the local branch details, nearby towns and approximate route distances.</p>
                <p class="mb-2">
                <?php foreach (array('Indore','Bhopal','Jabalpur','Gwalior','Sagar','Katni','Ujjain','Dewas','Satna','Rewa','Damoh','Shahdol','Tikamgarh','Bina','Narsinghpur','Panna','Sehore','Narmadapuram','Neemuch','Chhatarpur','Khandwa') as $fc): ?>
                    <a class="btn btn-sm btn-outline-primary rounded-pill me-1 mb-1" href="<?= site_url(strtolower($fc) . '-packers-movers-madhya-pradesh') ?>"><?= $fc ?></a>
                <?php endforeach; ?>
                </p>
                <h2 class="h4 fw-bold mt-4">All Madhya Pradesh cities and towns</h2>
            </div>
            <?php endif; ?>
            <?php
            $st = str_replace(" ", "-", $state);
            // These datasets contain localities within a city, not state-level cities.
            $locality_parent_slugs = [
                'bhopal', 'chandigarh', 'dewas', 'ghaziabad', 'gurugram', 'indore',
                'jabalpur', 'mumbai', 'nagpur', 'pune', 'raipur', 'sagar', 'ujjain', 'wardha'
            ];
            foreach ($cities as $ct):
                $link = urlencode(strtolower(str_replace(" ", "-", $ct['nm'])));
                $statename = urlencode(strtolower(str_replace(" ", "-", $st)));
                $city_url = in_array($statename, $locality_parent_slugs, true)
                    ? "$statename/$link"
                    : "$link-packers-movers-$statename";
                ?>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 mb-3">
                    <a href="<?= site_url($city_url) ?>"
                        class="pm-list-city-card-link d-block h-100 text-decoration-none">
                        <div class="pm-list-city-card card border-0 shadow h-100">
                            <div class="card-body pm-list-card-body">
                                <!-- Truck Icon on Left -->
                                <div class="pm-list-icon">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <!-- Title on Right -->
                                <div class="pm-list-city-name">
                                    <h5>Packers and Movers <b><?= $ct['nm'] ?></b></h5>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
</main>
