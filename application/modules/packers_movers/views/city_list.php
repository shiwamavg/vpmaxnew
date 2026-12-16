<?php
$st = strtolower(str_replace(" ", "-", $state));
include "data/$st.php";
$state = ucwords($state);
?>

<!-- Breadcrumbs Section -->
<?php $this->load->view('about/dynamic_breadcrumbs', [
    'bc_h1' =>  (strtolower($state) === 'madhya pradesh') ? "Packers and Movers in Madhya Pradesh" : ucwords($state)." service areas",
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
                <p>Choose an office to see its address and telephone number. For other towns, check pickup availability using the directory below.</p>
                <p class="mb-2">
                <?php foreach (array('Indore','Bhopal','Jabalpur','Gwalior','Sagar','Katni','Ujjain','Dewas','Satna','Rewa','Damoh','Shahdol','Tikamgarh','Bina','Narsinghpur','Panna','Sehore','Narmadapuram','Neemuch','Khandwa') as $fc): ?>
                    <a class="btn btn-sm btn-outline-primary rounded-pill me-1 mb-1" href="<?= site_url(strtolower($fc) . '-packers-movers-madhya-pradesh') ?>"><?= $fc ?></a>
                <?php endforeach; ?>
                </p>
                <h2 class="h4 fw-bold mt-4">All Madhya Pradesh cities and towns</h2>
            </div>
            <?php endif; ?>
            <?php
            $local = isset(pm_locality_parents()[$st]);
            // Include offices even when the public town list omits them.
            if (!$local) {
                foreach (pm_branches() as $office) {
                    if ($office['state'] === $st) {
                        $cities[] = ['nm' => ucwords($office['city'])];
                    }
                }
            }
            $seen = [];
            foreach ($cities as $ct):
                $link = pm_slug($ct['nm']);
                if ($link === $st && in_array($st, ['nagpur', 'uttar-pradesh'], true)) continue;
                if (!$link || isset($seen[$link]) || (!$local && pm_city_alias($st, $link))) continue;
                $seen[$link] = true;
                $city_url = $local ? "$st/$link" : "$link-packers-movers-$st";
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
                                    <span class="h5"><b><?= html_escape($ct['nm']) ?></b></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
