<section class="home-page-slider" itemscope itemtype="https://schema.org/WPHeader">
  <div class="home-page-slider-content">
    <div class="container">


      <div class="row">
        <!-- Text aligns left now -->
        <div class="col-lg-8 col-md-10 hero-text-col text-start pb-4">

          <!-- ISO Badge -->
          <div class="iso-badge d-inline-flex align-items-center mb-4 rounded-3 p-1 pe-3">
            <div class="iso-icon-wrapper rounded text-white d-flex align-items-center justify-content-center me-3">
              <i class="bi bi-shield-check fs-5"></i>
            </div>
            <span class="text-white fw-medium lh-sm iso-badge-text">ISO Certified Company<br>VP Max Packers and
              Movers</span>
          </div>

          <div class="hero-text-box ms-0">
            <h1 class="hero-title" itemprop="name">
              VP Max <b>Packers and Movers in <?= html_escape($city) ?><?php if (in_array(pm_slug($city), ['deori', 'chhatarpur', 'baikunthpur', 'narayangarh', 'patan', 'shahpura', 'bilaspur', 'mustafabad', 'badarpur'], true)): ?>, <?= html_escape($state) ?><?php endif; ?></b>
            </h1>
            <p class="hero-lead mt-3" itemprop="description"><?=$description?></p>
          </div>
          
          <div class="row">
            <div class="col-12 pb-3">
              <nav aria-label="breadcrumb">
                <ol class="pm-city-breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">
                  <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    <a itemprop="item" href="<?= site_url() ?>" class="pm-bc-link">
                      <span itemprop="name">Home</span>
                    </a>
                    <meta itemprop="position" content="1" />
                  </li>
                  <li class="pm-bc-sep">›</li>
                  <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    <a itemprop="item" href="<?= site_url('our-location') ?>" class="pm-bc-link">
                      <span itemprop="name">Our Location</span>
                    </a>
                    <meta itemprop="position" content="2" />
                  </li>
                  <li class="pm-bc-sep">›</li>
                  <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    <meta itemprop="item" content="<?= current_url() ?>">
                    <span itemprop="name" class="pm-bc-current"
                      aria-current="page"><?= isset($city) ? $city : 'City' ?></span>
                    <meta itemprop="position" content="3" />
                  </li>
                </ol>
              </nav>
            </div>
          </div>
          
          <?php $this->load->view('reviews/rating_link') ?>

        </div>
      </div>
    </div>
  </div>
</section>

<div class="container hero-quote-wrapper">
  <div class="row">
    <div class="col-12">
      <?php $this->load->view('contacts/quoteform1') ?>
    </div>
  </div>
</div>

<div class="mobile-trust-bar d-flex d-lg-none py-3 bg-white border-bottom">
  <div class="container-fluid px-1">
    <div class="row g-0 justify-content-center align-items-stretch">
      <div class="col-3 d-flex flex-column align-items-center text-center trust-mobile-item">
        <i class="bi bi-shield-check trust-icon-circle mb-2"></i>
        <strong>100% Secure</strong>
        <span>Safe and Secure Relocation</span>
      </div>
      <div class="col-3 d-flex flex-column align-items-center text-center trust-mobile-item">
        <i class="bi bi-clock trust-icon-circle mb-2"></i>
        <strong>Quick Reply</strong>
        <span>Fast callback</span>
      </div>
      <div class="col-3 d-flex flex-column align-items-center text-center trust-mobile-item">
        <i class="bi bi-currency-rupee trust-icon-circle mb-2"></i>
        <strong>Best Price</strong>
        <span>Free written quote</span>
      </div>
      <div class="col-3 d-flex flex-column align-items-center text-center trust-mobile-item">
        <i class="bi bi-headset trust-icon-circle mb-2"></i>
        <strong>Daily Support</strong>
        <span>8 AM - 8 PM</span>
      </div>
    </div>
  </div>
</div>