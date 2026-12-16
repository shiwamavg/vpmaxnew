<?php
defined('BASEPATH') or exit('No direct script access allowed');
$CI =& get_instance();
$CI->load->database();
$CI->load->model('reviews/Reviewmdl');
$summary = $CI->Reviewmdl->published_summary();
?>
<a class="google-rating-box d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 mt-3 text-white"
   href="<?= site_url('reviews') ?>">
    <i class="bi bi-chat-quote-fill text-warning" aria-hidden="true"></i>
    <?php if ($summary['count']): ?>
        <strong><?= number_format($summary['average'], 1) ?>/5</strong>
        <span>VP Max across India &middot; <?= number_format($summary['count']) ?> website <?= $summary['count'] === 1 ? 'review' : 'reviews' ?></span>
    <?php else: ?>
        <span>Read or leave a VP Max review</span>
    <?php endif; ?>
</a>
