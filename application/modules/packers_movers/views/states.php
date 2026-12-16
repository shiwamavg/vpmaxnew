<!-- Breadcrumbs Section -->
<?php $this->load->view('about/dynamic_breadcrumbs', [
    'bc_h1' => 'Moving service areas across India',
    'bc_desc' => '',
    'breadcrumbs' => [
        ['name' => 'Our Location']
    ]
]);


?>
<section class="container pt-4">
    <h2 class="h4">Find a pickup area or branch</h2>
    <p>Choose a city or state below to check pickup areas. For a move in
        <a href="<?= site_url('assam') ?>">Assam</a>, browse the town directory or
        <a href="<?= site_url('guwahati-packers-movers-assam') ?>">contact the Guwahati branch</a>.
        For other states, see the <a href="<?= site_url('branch-address') ?>">branch directory</a>
        for addresses and phone numbers. Confirm your PIN code and moving date before booking.</p>
</section>
<?php $this->load->view('packers_movers/state_widget.php'); ?>
