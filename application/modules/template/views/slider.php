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
            <span class="text-white fw-medium lh-sm iso-badge-text">ISO Certified & Government Authorised<br>Packers and
              Movers</span>
          </div>

          <div class="hero-text-box ms-0">
            <h1 class="hero-title" itemprop="name">
              ISO Certified IBA Approved <span class="hero-title-highlight">Packers and Movers</span> in Madhya Pradesh &amp; Across India
            </h1>
            <p class="hero-lead mt-3" itemprop="description">
              ISO Certified & IBA Authorised Packers and Movers offering safe, affordable, and reliable home, office, and vehicle relocation services.
            </p>
          </div>

          <!-- Google Rating Box -->
          <?php $this->load->view('reviews/rating_link') ?>

        </div>
      </div>
    </div>
  </div>
</section>

<!-- Quote Form Card -->
<div class="container hero-quote-wrapper">
  <div class="row">
    <div class="col-12">
      <?php $this->load->view('contacts/quoteform1') ?>
      <p class="bg-white rounded px-3 py-2 mb-0 text-center text-dark">
        Moving in Indore? <a class="fw-bold text-primary text-decoration-underline" href="<?= site_url('indore-packers-movers-madhya-pradesh') ?>">See Indore shifting charges and office details</a>
      </p>
    </div>
  </div>
</div>

<!-- Mobile Trust Badge Bar (Mobile Only, Outside the Card) -->
<div class="mobile-trust-bar d-flex d-lg-none py-3 bg-white border-bottom">
  <div class="container-fluid px-1">
    <div class="row g-0 justify-content-center align-items-stretch">
      <div class="col-3 d-flex flex-column align-items-center text-center trust-mobile-item">
        <i class="bi bi-shield-check trust-icon-circle mb-2"></i>
        <strong>100% Secure</strong>
        <span>Your data is safe</span>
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