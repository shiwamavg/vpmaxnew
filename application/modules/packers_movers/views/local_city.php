<?php
$parent_city = isset($city) ? $city : '';
$locality_name = isset($locality) ? $locality : '';
$company_name = isset($company3) ? $company3 : 'VP Max Packers and Movers';
$phone_number = isset($phone) ? $phone : '';
$phone_link = isset($phonehtml) ? $phonehtml : '';
// Rank other pickup areas by approximate straight-line proximity within this city.
// Coordinates are for sorting only, not estimates of driving distance or travel time.
$distances = [];
$names = [];
foreach ($areas as $area) {
    $key = pm_slug($area['nm']);
    if ($parent_slug === 'nagpur' && $key === $parent_slug) continue;
    if ($key === '' || $key === $locality_slug || isset($names[$key])) continue;
    $names[$key] = $area['nm'];
    $distances[$key] = INF;
    if (isset($area['lat'], $area['lon'], $selected_area['lat'], $selected_area['lon'])
        && is_numeric($area['lat']) && is_numeric($area['lon'])
        && is_numeric($selected_area['lat']) && is_numeric($selected_area['lon'])) {
        $dx = ($area['lon'] - $selected_area['lon']) * cos(deg2rad($selected_area['lat']));
        $dy = $area['lat'] - $selected_area['lat'];
        $distances[$key] = $dx * $dx + $dy * $dy;
    }
}
asort($distances, SORT_NUMERIC);
$nearby_areas = array_slice(array_keys($distances), 0, 8);
?>
<link rel="stylesheet" href="<?= base_url('assets/css/local_city.css') ?>">

<div class="local-city-page">
    

    <section class="local-city-hero">
        <div class="container">
            <div class="local-city-hero-grid">
                <div class="local-city-hero-copy">
                    <nav aria-label="Breadcrumb" class="mb-3" itemscope itemtype="https://schema.org/BreadcrumbList">
                        <span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a href="<?= site_url() ?>" class="text-reset" itemprop="item"><span itemprop="name">Home</span></a>
                            <meta itemprop="position" content="1">
                        </span> ›
                        <span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a href="<?= site_url($parent_slug) ?>" class="text-reset" itemprop="item"><span itemprop="name"><?= html_escape($parent_city) ?> areas</span></a>
                            <meta itemprop="position" content="2">
                        </span> ›
                        <span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <span itemprop="name" aria-current="page"><?= html_escape($locality_name) ?></span>
                            <meta itemprop="position" content="3">
                        </span>
                    </nav>
                    <span class="local-city-kicker"><i class="bi bi-geo-alt-fill"></i> Local moving specialists</span>
                    <h1>Packers and Movers in <em><?= html_escape($place) ?></em></h1>
                    <p class="local-city-lead"><?= html_escape($pickup_advice ?: 'Share the pickup PIN code, building entrance and delivery floor so the estimate includes loading and unloading at both addresses.') ?></p>
                    <div class="local-city-actions">
                        <a class="local-city-button local-city-button-primary" href="#local-quote"><i class="bi bi-chat-square-text"></i> Get a free quote</a>
                        <?php if ($phone_link): ?><a class="local-city-button local-city-button-light" href="<?= htmlspecialchars($phone_link) ?>"><i class="bi bi-telephone"></i> <?= htmlspecialchars($phone_number) ?></a><?php endif; ?>
                    </div>
                    <div class="local-city-trust-row">
                        <span><i class="bi bi-shield-check"></i> Safe handling</span>
                        <span><i class="bi bi-clock-history"></i> On-time planning</span>
                        <span><i class="bi bi-receipt"></i> Clear quotation</span>
                    </div>
                </div>
                <div class="local-city-hero-panel">
                    <span class="local-city-panel-label">Your local move, planned</span>
                    <strong><?= htmlspecialchars($locality_name) ?></strong>
                    <span class="local-city-panel-route"><i class="bi bi-arrow-right"></i> <?= htmlspecialchars($parent_city) ?> and beyond</span>
                    <div class="local-city-panel-line"></div>
                    <p>Send a list of large items and the date you need the keys handed over. Ask for the collection and delivery windows in writing.</p>
                    <?php if ($parent_slug === 'chandigarh' && $locality_slug === 'chandigarh'): ?>
                    <a class="local-city-primary-link" href="<?= site_url('branch-address') ?>">Find branch contact details</a>
                    <?php else: ?>
                    <a class="local-city-primary-link" href="<?= htmlspecialchars($primary_city_url) ?>">
                        Explore all services in <?= htmlspecialchars($parent_city) ?> <i class="bi bi-arrow-up-right"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="local-city-enquiry section-space" id="local-enquiry">
        <div class="container">
            <div class="local-city-enquiry-copy local-city-enquiry-intro">
                <span class="local-city-section-kicker">Get a moving estimate</span>
                <h2>Tell us about your move in <?= htmlspecialchars($locality_name) ?>.</h2>
                <p>Include stairs, parking distance and any furniture that needs dismantling.</p>
                <ul class="local-city-enquiry-points">
                    <li><i class="bi bi-check2-circle"></i> Pickup availability for <?= html_escape($locality_name) ?></li>
                    <li><i class="bi bi-check2-circle"></i> Packing and transport options for your budget</li>
                    <li><i class="bi bi-check2-circle"></i> No-obligation quotation</li>
                </ul>
            </div>
            <div class="col-sm-12 local-city-enquiry-form">
                <?php 
                $this->load->view('contacts/quoteform', array('city' => "$locality, $city")); ?>
            </div>
        </div>
    </section>

    <section class="local-city-intro section-space">
        <div class="container local-city-narrow-grid">
            <div>
                <span class="local-city-section-kicker">A smoother moving day</span>
                <h2>What to check before booking</h2>
            </div>
            <div class="local-city-intro-copy">
                <?php if ($parent_slug === 'indore' && $locality_slug === 'vijay-nagar'): ?>
                    <p>For a move near Vijay Nagar Square, send a pin for the entrance where loading is allowed. If your building faces AB Road, check whether the vehicle must use a service road or a rear gate. A landmark alone can leave the crew on the wrong side of the road.</p>
                    <p>Moving from a flat to an office or apartment in another scheme? Share both scheme numbers and building names. Confirm the goods lift slot before setting a pickup time and ask for any extra carrying charges in writing.</p>
                <?php elseif (preg_match('/\b(airport|station|terminal)\b/i', $locality_name)): ?>
                    <p>Use a street address and a public loading point near <?= html_escape($locality_name) ?>. Confirm access with the premises before booking. Include the walking distance from parking to the pickup door in the estimate.</p>
                <?php elseif (preg_match('/\b(industrial|midc|estate|business park|it park)\b/i', $locality_name)): ?>
                    <p>For an <a href="<?= site_url('office-shifting') ?>">office move</a>, check gate passes, loading bay hours and vehicle height restrictions. Label equipment by room and record who will sign for it at the destination.</p>
                <?php else: ?>
                    <p>Measure the largest cupboard or sofa against the lift door and staircase turns. If it needs dismantling, ask whether assembly at the new address is included in the <a href="<?= site_url('household-shifting') ?>">household moving quote</a>.</p>
                <?php endif; ?>
                <p>Compare quotes using the same <a href="<?= site_url('moving-guide') ?>">moving checklist</a>. Ask for separate costs for packing, stairs, carrying from the gate and waiting time.</p>
            </div>
        </div>
    </section>

    <section class="local-city-map-section section-space">
        <div class="container">
            <div class="local-city-section-heading">
                <div>
                    <span class="local-city-section-kicker">Find our team</span>
                    <h2><?= html_escape($parent_city) ?> <?= $related_branch ? 'office' : 'pickup enquiries' ?></h2>
                </div>
                <p>Confirm the pickup point and access hours for <?= html_escape($locality_name) ?> with <?= $related_branch ? 'our ' . html_escape($parent_city) . ' branch' : 'the booking team' ?>.</p>
            </div>
            <?php include __DIR__ . '/city_page_design/city_map.php'; ?>
        </div>
    </section>

    <section class="local-city-services section-space">
        <div class="container">
            <div class="local-city-section-heading">
                <div>
                    <span class="local-city-section-kicker">What we handle</span>
                    <h2>What are you moving?</h2>
                </div>
                <p>Choose the service that fits your move. We can combine services for a complete relocation plan.</p>
            </div>
            <div class="local-city-service-grid">
                <article><i class="bi bi-house-heart"></i><h3>Home shifting</h3><p>Careful packing and organized loading for apartments, houses, and independent homes.</p></article>
                <article><i class="bi bi-building"></i><h3>Office relocation</h3><p>Move workstations, files, equipment, and furniture with a plan that limits downtime.</p></article>
                <article><i class="bi bi-car-front"></i><h3>Car and bike transport</h3><p>Secure vehicle movement alongside your household goods or as a separate service.</p></article>
                <article><i class="bi bi-box-seam"></i><h3>Local packing</h3><p>Right-sized packing for fragile kitchenware, electronics, furniture, and everyday essentials.</p></article>
            </div>
        </div>
    </section>

    <?php if (!empty($nearby_areas)): ?>
    <section class="local-city-areas section-space">
        <div class="container">
            <span class="local-city-section-kicker">Location directory</span>
            <h2 class="text-white">More areas around <?= html_escape($parent_city) ?></h2>
            <div class="local-city-area-list">
                <?php foreach ($nearby_areas as $area_slug): ?>
                    <a href="<?= site_url($parent_slug . '/' . $area_slug) ?>"><?= html_escape($names[$area_slug]) ?> <i class="bi bi-arrow-up-right"></i></a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="local-city-cta" id="local-quote">
        <div class="container local-city-cta-inner">
            <div><span class="local-city-section-kicker">Booking enquiries</span><h2>Let's plan your move in <?= htmlspecialchars($locality_name) ?>.</h2><p>Send both addresses and your preferred pickup date.</p></div>
            <a class="local-city-button local-city-button-primary" href="<?= site_url('contact-us') ?>"><i class="bi bi-arrow-right"></i> Request a quotation</a>
        </div>
    </section>
</div>
