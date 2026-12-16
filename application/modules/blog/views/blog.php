<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<link rel="stylesheet" href="<?= base_url('assets/css/blog_modules.css') ?>">
<?php $this->load->view('about/dynamic_breadcrumbs', [
    'bc_h1' => $page === 1 ? 'Moving checklist and packing guides' : 'Moving articles, page ' . $page,
    'bc_desc' => '',
    'breadcrumbs' => [['name' => 'Blog']]
]); ?>
<div class="blog-section py-5 bg-light">
    <div class="container">
        <?php if ($page === 1): ?>
        <section class="bg-white p-4 p-md-5 rounded-4 shadow-sm mb-4">
            <h2>What to check before you move</h2>
            <p>Start with a room-by-room list. For each large item, note its size, whether it comes apart and which room it belongs in. Send the same list to every mover so you can compare like-for-like estimates.</p>
            <h3 class="h5">Before accepting an estimate</h3>
            <p>Ask for packing, transport, loading, unloading and reassembly as separate items. Confirm whether the vehicle is shared or dedicated and get the delivery window in writing. Use the <a href="<?= site_url('avoid-fraud-packers-and-movers') ?>">mover verification guide</a> before paying a deposit.</p>
            <h3 class="h5">Two days before pickup</h3>
            <p>Reserve the goods lift at both addresses. Check how close a truck can park and tell the team about any stairs. Set aside documents, keys and a first-night bag. Choose <a href="<?= site_url('packing-material') ?>">packing materials</a> for glass, electronics and furniture.</p>
            <h3 class="h5">At pickup and delivery</h3>
            <p>Number each box and photograph existing marks on furniture. Keep a copy of the loading list. At delivery, check each number, inspect fragile items and record any missing or damaged pieces on the delivery note before signing.</p>
            <p class="mb-0">Continue with the <a href="<?= site_url('moving-guide') ?>">moving guide</a>, check <a href="<?= site_url('car-transportation-service') ?>">car transport options</a> or <a href="<?= site_url('branch-address') ?>">find a branch</a>.</p>
        </section>
        <?php endif; ?>
        <?php if ($blogs): ?>
        <h2>Moving articles</h2>
        <div class="row g-4">
            <?php foreach ($blogs as $post): ?>
                <article class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden blog-card">
                        <img loading="lazy" src="<?= html_escape($post['image_url']) ?>" class="card-img-top blog-card-img" alt="">
                        <div class="card-body p-4">
                            <?php if ($post['created_at']): ?>
                                <time datetime="<?= $post['created_at'] ?>"><?= date('j M Y', strtotime($post['created_at'])) ?></time>
                            <?php endif; ?>
                            <h3 class="h5 fw-bold my-3"><a href="<?= site_url('blog/' . $post['slug']) ?>" class="stretched-link"><?= html_escape($post['title']) ?></a></h3>
                            <p><?= html_escape($post['excerpt']) ?></p>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?= $this->pagination->create_links() ?>
        <?php endif; ?>
    </div>
</div>
