<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed'); 

$services = [
    [
        'title' => 'International moves',
        'url' => 'international-shifting',
        'image' => 'international-shifting-services.webp',
        'icon' => 'bi-globe'
    ],
    [
        'title' => 'Car Transport',
        'url' => 'car-transportation-service',
        'image' => 'car-transportation-services.webp',
        'icon' => 'bi-car-front-fill'
    ],
    [
        'title' => 'Bike Transport',
        'url' => 'bike-transportation-service',
        'image' => 'bike-transportation-services.webp',
        'icon' => 'bi-bicycle'
    ],
    [
        'title' => 'IBA approval details',
        'url' => 'iba-approved-packers',
        'image' => 'domestic-shifting-services.webp',
        'icon' => 'bi-shield-check'
    ]
];
?>



<div class="container py-2 mt-2 mb-2">
    <h2 class="h4 fw-bold mb-3">Moving services and booking information</h2>
    <p>Compare <a href="<?= site_url('household-shifting') ?>">home shifting</a> and <a href="<?= site_url('office-shifting') ?>">office relocation</a> options, or check arrangements for a separate vehicle shipment.</p>
    <div class="row g-2 g-md-3 justify-content-center">

        <?php foreach ($services as $service) : ?>
        <div class="col-6 col-md-3 col-lg-3">
            <a href="<?= site_url($service['url']) ?>"
                class="pm-premium-service-card text-decoration-none d-flex flex-column align-items-center text-center h-100"
                style="position:relative; overflow:hidden">
                <img loading="lazy" decoding="async" alt="" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
                     src="<?= base_url('assets/images/services/' . $service['image']) ?>">
                <div class="pm-premium-service-overlay"></div>
                <div class="pm-service-content position-relative w-100 z-1">
                    <div class="pm-service-sm-icon-wrap mb-1">
                        <i class="bi <?= $service['icon'] ?>"></i>
                    </div>
                    <h3 class="h5 pm-premium-title mb-0 fw-bold"><?= $service['title'] ?></h3>
                </div>
            </a>
        </div>
        <?php endforeach; ?>

    </div>
</div>