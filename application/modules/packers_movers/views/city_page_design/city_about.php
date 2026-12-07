<?php include 'city_content.php' ?>
<div class="container">
    <div class="row">
        
        <div class="col-lg-12 mt-2">
            <?php echo $htmlcontent ?>
        </div>
        <div class="col-lg-12 pt-2 pb-2">
            <img loading="lazy" src="<?= base_url() ?>assets/images/city_page/vp_max_team_and_truck.webp"
                alt="VP Max team and Truck" class="w-100">
        </div>

    </div>

</div>

<?php
include 'company_details.php';
include 'city_map.php';

//$this->load->view('home/working_process');
$this->load->view('home/chart_table');
$states_28 = [
    'andhra-pradesh',
    'arunachal-pradesh',
    'assam',
    'bihar',
    'chhattisgarh',
    'goa',
    'gujarat',
    'haryana',
    'himachal-pradesh',
    'jharkhand',
    'karnataka',
    'kerala',
    'madhya-pradesh',
    'maharashtra',
    'manipur',
    'meghalaya',
    'mizoram',
    'nagaland',
    'odisha',
    'punjab',
    'rajasthan',
    'sikkim',
    'tamil-nadu',
    'telangana',
    'tripura',
    'uttar-pradesh',
    'bhopal',
    'raipur',
    'uttarakhand',
    'west-bengal'
];
if (in_array($st, $states_28)) {
    include 'city_service.php';
}
?>
<?php // press-release link section removed from city pages (paid/syndicated links look like link spam) ?>
<?php $this->load->view('reviews/review_widget'); ?>

<div class="container">
    <div class="row">
       <section class="cust-section">
    <div class="container">
        <div class="cust-header">
            <span class="fw-bold">
               Our Client Review for Best Packers and Movers in <?= $city ?></span>
        </div>
    </div>
    <div class="cust-slider-container">
        <div class="cust-slider-track">
            <div class="cust-video-card">
                <div class="cust-video-wrapper">
                    <iframe
                        src="https://www.youtube.com/embed/iBs3nkqpxMk"
                        title="Client Review 1"
                        loading="lazy"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="cust-video-info">
                    <div class="cust-client-name">
                        <span>Client Review 1</span>
                    </div>
                </div>
            </div>
            <div class="cust-video-card">
                <div class="cust-video-wrapper">
                    <iframe
                        src="https://www.youtube.com/embed/c2Nuiy2tiSQ"
                        title="Client Review 2"
                        loading="lazy"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="cust-video-info">
                    <div class="cust-client-name">
                        <span>Client Review 2</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container text-center">
        <div class="cust-controls">
            <a href="<?= site_url('video-gallery') ?>" class="cust-read-more">
                <span>Watch More Testimonials</span>
            </a>
        </div>
    </div>
</section>
<style>
.cust-section{padding:80px 0;background:linear-gradient(135deg,#f8f9ff,#eef2ff);position:relative;overflow:hidden}.cust-header{text-align:center;margin-bottom:50px}.cust-header .fw-bold{display:block;font-size:30px;font-weight:700;color:#222}.cust-slider-container{width:100%;overflow:hidden;position:relative}.cust-slider-track{display:flex;width:100%;gap:30px;justify-content:center}.cust-video-card{flex:0 0 340px;width:340px;max-width:100%;background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 10px 30px rgb(0 0 0 / .08);transition:transform 0.4s ease,box-shadow 0.4s ease}.cust-video-card:hover{transform:translateY(-8px);box-shadow:0 15px 40px rgb(0 0 0 / .15)}.cust-video-wrapper{position:relative;width:100%;padding-top:56.25%;background:#000}.cust-video-wrapper iframe{position:absolute;top:0;left:0;width:100%;height:100%;border:0}.cust-video-info{padding:18px;text-align:center}.cust-client-name span{font-size:17px;font-weight:600;color:#333}.cust-controls{margin-top:40px}.cust-read-more{display:inline-block;padding:14px 32px;background:linear-gradient(135deg,#3f65b6,#ee8080);color:#fff;border-radius:50px;text-decoration:none;font-weight:600;transition:all 0.3s ease}.cust-read-more:hover{color:#fff;transform:translateY(-3px);box-shadow:0 10px 25px rgb(255 77 77 / .4)}@media (max-width:767px){.cust-section{padding:60px 0}.cust-header .fw-bold{font-size:24px}.cust-slider-container{overflow:visible}.cust-slider-track{flex-direction:column;align-items:center;gap:20px}.cust-video-card{flex:0 0 auto;width:100%;max-width:340px}.cust-video-info{padding:15px}.cust-client-name span{font-size:16px}}
</style>
        <div class="col-lg-12 mt-2">
            <?php echo $htmlcontent1 ?>
        </div>
        <div class="col-lg-12 mt-2">
            <?php echo $htmlcontent2 ?>
        </div>
<?php if(@$htmlcontent3): ?>
   <div class="container mt-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-6 col-md-6">
            <div class="video-wrapper">
                <iframe
                    src="https://www.youtube.com/embed/G6D60xzSkKM?rel=0"
                    title="Best Packers and Movers in <?=$city?>"
                    width="1080"
                    height="1920"
                    loading="lazy"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
        <div class="col-lg-6 col-md-6">
            <?php echo $htmlcontent3; ?>
        </div>
    </div>
</div>

<style>
.video-wrapper{position:relative;width:100%;max-width:500px;height:520px;margin:0 auto;overflow:hidden;border-radius:12px}.video-wrapper iframe{width:100%;height:100%;border:0}@media (max-width:991px){.video-wrapper{max-width:450px;height:500px}}@media (max-width:575px){.video-wrapper{max-width:100%;height:480px}}
</style>



<?php endif; ?>
        <?php if(@$htmlcontent4): ?>
        <div class="col-lg-12 mt-4">
            <?php echo $htmlcontent4 ?>
        </div>
        <?php endif; ?>
        <?php if(@$htmlcontent5): ?>
        <div class="col-lg-12 mt-2">
            <?php echo $htmlcontent5 ?>
        </div>
        <?php endif; ?>
        <?php if(@$htmlcontent6): ?>
        <div class="col-lg-12 mt-2">
            <?php echo $htmlcontent6 ?>
        </div>
        <?php endif; ?>
    </div>

    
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