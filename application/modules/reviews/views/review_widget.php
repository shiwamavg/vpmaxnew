<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

$CI =& get_instance();
$CI->load->database();
$CI->load->model('reviews/Reviewmdl');
$review_city = ($view_file ?? '') === 'view_service' ? $city : '';
$recent_reviews = $CI->Reviewmdl->recent_published(5, $review_city);
if (!$recent_reviews) {
    return;
}
?>

<section class="reviews-section py-4 position-relative overflow-hidden">

    <!-- Background Decor -->
    <div class="review-bg-dots"></div>
    <div class="review-bg-shape-1"></div>
    <div class="review-bg-shape-2"></div>

    <div class="container position-relative review-z2">

        <!-- Header -->
        <div class="text-center mb-4">
            <!-- Platform Directory Badge -->
            <div class="d-inline-flex align-items-center gap-2 mb-3 px-4 py-2 rounded-pill reviews-badge">
                <i class="bi bi-patch-check-fill text-white reviews-badge-icon"></i>
                <span class="text-uppercase fw-bold font-outfit small text-white reviews-badge-text">Customer Reviews</span>
            </div>

            <!-- Title -->
            <h2 class="mb-2 font-outfit fw-bolder text-white reviews-title">
                Recent reviews<?= $review_city ? ' from ' . html_escape($review_city) : ' of VP Max' ?>
            </h2>

            <!-- Star Divider -->
            <div class="d-flex align-items-center justify-content-center gap-3 mb-3">
                <div class="reviews-star-line"></div>
                <i class="bi bi-star-fill text-white reviews-star-icon"></i>
                <div class="reviews-star-line"></div>
            </div>


        </div>

        <!-- Reviews Grid (Horizontal Scrollable) -->
        <div class="row flex-nowrap g-4 mb-4 overflow-auto pb-4 review-scroll-container">
            <?php
            $color_classes = ['review-avatar-bg-0', 'review-avatar-bg-1', 'review-avatar-bg-2', 'review-avatar-bg-3', 'review-avatar-bg-4'];
            if (!empty($recent_reviews)):
                foreach ($recent_reviews as $index => $rev):
                    $r_name = isset($rev['name']) ? htmlspecialchars(trim($rev['name'])) : 'Customer';
                    $r_initial = strtoupper(substr($r_name, 0, 1));
                    $r_color_class = $color_classes[$index % count($color_classes)];
                    $r_city = isset($rev['r_title']) ? htmlspecialchars(trim($rev['r_title'])) : 'India';
                    $r_time = isset($rev['posted_date']) ? date('M j, Y', strtotime($rev['posted_date'])) : 'Recently';
                    $r_msg = isset($rev['r_desc']) ? htmlspecialchars($rev['r_desc']) : '';
                    $r_rating = isset($rev['stars']) ? (int) $rev['stars'] : 5;
                    ?>
                    <div class="col-11 col-md-6 col-lg-4 d-flex review-card-wrapper">
                        <div class="card w-100 border-0 shadow-lg rounded-4 p-4 h-100 bg-white position-relative review-card-hover review-card-main">

                            <!-- Quote Decor -->
                            <i class="bi bi-quote position-absolute review-quote-icon"></i>

                            <!-- User Info -->
                            <div class="d-flex align-items-center mb-4 position-relative review-z2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold me-3 shadow-sm review-avatar <?= $r_color_class ?>">
                                    <?= $r_initial ?>
                                </div>
                                <div>
                                    <span class="h5 mb-0 fw-bold d-flex align-items-center gap-1 review-username">
                                        <span><?= $r_name ?></span> 
                                    </span>
                                    <div class="text-muted mt-1 review-location">
                                        <i class="bi bi-geo-alt-fill review-location-icon"></i> <?= $r_city ?> &bull; <?= $r_time ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Published star rating -->
                            <div class="d-flex align-items-center justify-content-between mb-3 position-relative review-z2">
                                <div class="text-warning review-stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?= $i <= $r_rating ? '-fill' : '' ?>"></i>
                                    <?php endfor; ?>
                                </div>

                            </div>

                            <!-- Review Text -->
                            <p class="mb-4 position-relative review-text review-z2">
                                <?= $r_msg ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach;
            else: ?>
                <div class="col-12 text-center text-white">
                    <p>No reviews yet.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <button type="button" data-bs-toggle="modal" data-bs-target="#reviewModal"
                class="btn px-4 py-2 rounded-pill font-outfit fw-bold d-flex align-items-center gap-2 text-white review-btn-write">
                <i class="bi bi-pencil-square"></i> Write a Review
            </button>
            <a href="<?= site_url('reviews') ?>"
                class="btn px-4 py-2 rounded-pill font-outfit fw-bold text-decoration-none d-flex align-items-center gap-2 text-white border-0 shadow-sm review-btn-all">
                Show All Reviews <i class="bi bi-arrow-right"></i>
            </a>
        </div>

    </div>
</section>
