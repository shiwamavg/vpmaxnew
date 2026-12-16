<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="container">
    <div class="row">
        
        <div class="col-lg-12 mt-2">
            <?php include __DIR__ . '/city_generic.php'; ?>
        </div>
    </div>
</div>
<?php $this->load->view('home/chart_table'); ?>
<div class="container">
    <div class="row">
        <div class="col-lg-12 pt-2 pb-2">
            <img loading="lazy" src="<?= base_url() ?>assets/images/city_page/vp_max_team_and_truck.webp"
                alt="VP Max team and truck" width="1800" height="600" class="w-100 h-auto">
        </div>

    </div>

</div>

<?php
include 'city_map.php';

include 'city_service.php';
$this->load->view('reviews/review_widget');
?>
<div class="container city-more-info">
    <?php if (in_array($st . '/' . $ctlink, ['madhya-pradesh/gwalior', 'madhya-pradesh/bhopal', 'madhya-pradesh/jabalpur', 'chhattisgarh/raipur'], true)): ?>
        <div class="row align-items-center g-4 my-3">
            <div class="col-lg-5 text-center">
                <iframe src="https://www.youtube.com/embed/G6D60xzSkKM?rel=0"
                    title="VP Max packing and moving video" width="320" height="480"
                    style="max-width:100%" loading="lazy" allowfullscreen></iframe>
            </div>
            <div class="col-lg-7"><?php include __DIR__ . '/city_content.php'; ?></div>
        </div>
    <?php else: ?>
        <?php include __DIR__ . '/city_content.php'; ?>
    <?php endif; ?>
    <?php include __DIR__ . '/city_routes.php'; ?>

<?php $this->load->view('template/important_link');

$this->load->view('home/credentials');
$this->load->view('home/certificate');?>
<?php 
if ( strtolower($city) == "ujjain" || strtolower($city) == "dewas" || strtolower($city) == "sagar" || strtolower($city) == "jabalpur" || strtolower($city) == "pune" || strtolower($city) == "nagpur" || strtolower($city) == "wardha") {
    include 'localcities.php';
} ?>
<?php if (strtolower($city) == 'indore' || strtolower($city) == 'bhopal') { ?>
    <div>
        <?php include 'city_from_to_links.php'; ?>
    </div>
<?php } ?>
</div>