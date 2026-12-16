<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
$mp_cards = array(
    array('Indore', 'Home, office and vehicle shifting in Indore.'),
    array('Bhopal', 'Home and office packing and moving in Bhopal.'),
    array('Jabalpur', 'Local and intercity moves from our Jabalpur branch.'),
    array('Gwalior', 'Moves in and out of Gwalior.'),
    array('Sagar', 'Packers and movers in Sagar and nearby towns.'),
    array('Katni', 'Local shifting and interstate moves from Katni.'),
    array('Ujjain', 'Household and office relocation in Ujjain.'),
    array('Satna', 'Shifting services in Satna.'),
    array('Rewa', 'Packers and movers for Rewa and nearby towns.'),
    array('Damoh', 'Safe packing and moving from Damoh.'),
    array('Shahdol', 'Shifting from Shahdol to anywhere in MP or India.'),
    array('Dewas', 'Home and office moves in Dewas.'),
);
?>
<section class="mp-office-directory py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold text-primary mb-2">Packers and Movers in Madhya Pradesh</h2>
        <p class="mb-4">Madhya Pradesh is one of our main service areas. We have branches across MP, so a move between MP cities, or from MP to any other state, is planned and handled by a team that knows the routes. Pick your city for the local branch details, nearby towns and approximate route distances.</p>
        <div class="row g-3">
            <?php foreach ($mp_cards as $c): ?>
                <div class="col-12 col-sm-6 col-lg-4">
                    <a href="<?= site_url(strtolower($c[0]) . '-packers-movers-madhya-pradesh') ?>" class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                            <h3 class="h6 fw-bold text-dark mb-1">Packers and Movers in <?= $c[0] ?> MP</h3>
                            <p class="small text-muted mb-0"><?= $c[1] ?></p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="mt-4 mb-0"><a href="<?= site_url('madhya-pradesh') ?>" class="fw-bold">See all Madhya Pradesh cities we serve &rarr;</a></p>
    </div>
</section>
