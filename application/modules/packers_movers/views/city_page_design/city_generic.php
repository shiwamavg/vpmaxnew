<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="row g-3 align-items-start py-3">
    <div class="col-md-7">
        <h2 class="h4 fw-bold"><?= $related_branch ? 'Plan a pickup in ' : 'Check pickup availability in ' ?><?= html_escape($place_name) ?></h2>
        <?php if ($pickup_advice): ?>
            <p><?= html_escape($pickup_advice) ?></p>
        <?php elseif ($related_branch): ?>
            <p>For a written estimate, send both addresses, your moving date and a list of furniture and appliances. Include the floor and lift access at each end.</p>
        <?php else: ?>
            <p>Send the PIN code for <?= html_escape($city) ?>, your destination and the pickup date. Ask which office can send a vehicle and whether the price includes travel to your door.</p>
        <?php endif; ?>
        <a href="#moving-charges" class="fw-bold text-decoration-underline">Compare estimated shifting charges</a>
    </div>
    <div class="col-md-5">
        <div class="bg-light rounded-3 p-3">
            <?php if ($related_branch): ?>
                <h3 class="h5 fw-bold"><?= html_escape($city) ?> office</h3>
                <address class="mb-2"><?= html_escape($related_branch['address']) ?></address>
            <?php else: ?>
                <h3 class="h5 fw-bold">VP Max booking enquiries</h3>
                <p class="mb-2">Confirm your pickup address before booking.</p>
            <?php endif; ?>
            <a class="fw-bold text-primary" href="tel:+91<?= substr(preg_replace('/\D/', '', $phone), -10) ?>">Call <?= html_escape($phone) ?></a>
        </div>
    </div>
</div>
