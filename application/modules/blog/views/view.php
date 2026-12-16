<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>
<?php
$byline = trim($article['author'] ?? '');
$publisher = ['@type' => 'Organization', 'name' => $company3, 'url' => 'https://vpmaxpackersandmovers.com/'];
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $article['title'],
    'description' => $description,
    'image' => $article['image_url'],
    'mainEntityOfPage' => $article_url,
    'author' => $byline ? ['@type' => 'Person', 'name' => $byline] : $publisher,
    'publisher' => $publisher,
];
if ($article['created_at']) $schema['datePublished'] = $article['created_at'];
?>
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<link rel="stylesheet" href="<?= base_url("assets/css/blog_modules.css") ?>">
<article class="main">
    <!-- Breadcrumbs Section -->
    <?php $this->load->view('about/dynamic_breadcrumbs', [
        'bc_h1' => html_escape($article['title']),
        'bc_desc' => '',
        'breadcrumbs' => [
            ['name' => 'Blog', 'url' => site_url('blog')],
            ['name' => html_escape($article['title'])]
        ]
    ]);
    ?>
    <!-- Blog Single Post -->
    <section class="blog-details-section py-5 bg-light">
        <div class="container my-3">
            <div class="row ">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm">
                        <!-- Image -->
                        <div class="mb-4 rounded-4 overflow-hidden shadow-sm position-relative">
                            <img fetchpriority="high" src="<?= html_escape($article['image_url']) ?>" alt="" class="img-fluid w-100 blog-details-img">
                        </div>
                        <!-- Meta Info -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-3 border-bottom">
                            <div class="d-flex gap-3 text-muted small">
                                <?php if ($article['created_at']): ?>
                                    <time datetime="<?= $article['created_at'] ?>"><?= date('j M Y', strtotime($article['created_at'])) ?></time>
                                <?php endif; ?>
                                <span>By <?= html_escape($byline ?: $company3) ?></span>
                            </div>
                            <div>
                                <button class="btn btn-sm px-3 rounded-pill fw-bold blog-btn-share" data-bs-toggle="modal" data-bs-target="#shareModal">
                                    <i class="bi bi-share me-1"></i> Share Post
                                </button>
                            </div>
                        </div>
                        <!-- Blog Details -->
                        <div class="blog-content-wrapper text-muted">
                            <?php
                            // Admin may save plain text or HTML from the editor
                            $content = (string) $article['description'];
                            echo $content === strip_tags($content) ? nl2br(htmlspecialchars($content)) : $content;
                            ?>
                        </div>
                    </div>
                </div>
                <!-- Sidebar -->
                <div class="col-lg-4">
                    <aside class="blog-sidebar sticky-top blog-sidebar-sticky">
                        <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
                            <h5 class="fw-bold mb-4 pb-2 border-bottom blog-icon-primary">Recent Posts</h5>
                            <div class="recent-posts-list">
                                <?php if (!empty($recent_posts)): ?>
                                    <?php foreach ($recent_posts as $post_arr): $post = (object)$post_arr; ?>
                                        <a href="<?= site_url('blog/'.$post->slug) ?>" class="d-flex align-items-center gap-3 mb-3 text-decoration-none post-link-item blog-post-link-item">
                                            <div class="flex-shrink-0">
                                                <img loading="lazy" src="<?= $post->image_url ?>" alt="" class="rounded-3 shadow-sm blog-recent-post-img">
                                            </div>
                                            <div>
                                                <h6 class="fw-bold text-dark mb-1 blog-post-title"><?= html_escape($post->title) ?></h6>
                                                <small class="text-muted"><i class="bi bi-clock me-1"></i> <?= $post->created_at ? date('M d, Y', strtotime($post->created_at)) : '' ?></small>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted"><a href="<?= site_url('blog') ?>">Moving checklist and packing guides</a></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- Sticky CTA Widget -->
                        <div class="bg-light p-4 rounded-4 shadow-sm text-center border-top border-4 blog-border-warning">
                            <div class="mb-3">
                                <i class="bi bi-headset blog-icon-lg-primary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Need Moving Help?</h5>
                            <p class="text-muted small mb-4">Get a quick and free estimate for your relocation directly from our experts.</p>
                            <button class="btn w-100 fw-bold py-2 rounded-pill shadow-sm blog-btn-quote" data-bs-toggle="modal" data-bs-target="#qteModal">
                                <i class="bi bi-file-earmark-text me-2"></i> Get a Free Quote
                            </button>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
</article>
<!-- Share Modal -->
<div class="modal fade" id="shareModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold blog-icon-primary">Share this post</h5>
                <button type="button" class="btn-close" aria-label="Close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-grid gap-3 social-buttons">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($article_url) ?>" target="_blank" rel="noopener noreferrer" class="btn text-white py-2 rounded-3 fw-bold blog-bg-fb">
                        <i class="bi bi-facebook me-2"></i> Share on Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url=<?= rawurlencode($article_url) ?>" target="_blank" rel="noopener noreferrer" class="btn text-white py-2 rounded-3 fw-bold blog-bg-tw">
                        <i class="bi bi-twitter me-2"></i> Share on Twitter
                    </a>
                    <a href="https://api.whatsapp.com/send?text=<?= rawurlencode($article_url) ?>" target="_blank" rel="noopener noreferrer" class="btn text-white py-2 rounded-3 fw-bold blog-bg-wa">
                        <i class="bi bi-whatsapp me-2"></i> Share on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
