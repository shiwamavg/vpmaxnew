<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');
$trail = !empty($breadcrumbs) && is_array($breadcrumbs) ? $breadcrumbs : [['name' => $bc_current ?? '']];
array_unshift($trail, ['name' => 'Home', 'url' => site_url()]);
$items = [];
foreach ($trail as $crumb) {
    $label = trim(html_entity_decode(strip_tags($crumb['name'] ?? $crumb['title'] ?? ''), ENT_QUOTES, 'UTF-8'));
    if ($label === '') continue;
    $item = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $label];
    if (!empty($crumb['url']) && preg_match('~^https?://~i', $crumb['url'])) {
        $item['item'] = $crumb['url'];
    }
    $items[] = $item;
}
$valid = count($items) >= 2;
foreach (array_slice($items, 0, -1) as $item) {
    if (!isset($item['item'])) $valid = false;
}
if ($valid): ?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endif; ?>
<section class="dynamic-bc-section">
    <div class="container">
        <nav class="dyn-bc-nav" aria-label="breadcrumb">
            <a href="<?= site_url() ?>">Home</a>
            <?php if (isset($breadcrumbs) && is_array($breadcrumbs) && !empty($breadcrumbs)): ?>
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <span class="dyn-bc-sep">›</span>
                    <?php if (isset($crumb['url']) && !empty($crumb['url']) && $crumb['url'] !== 'javascript:void(0)'): ?>
                        <a href="<?= $crumb['url'] ?>"><?= isset($crumb['name']) ? $crumb['name'] : $crumb['title'] ?></a>
                    <?php else: ?>
                        <span
                            class="dyn-bc-current"><?= isset($crumb['name']) ? $crumb['name'] : (isset($crumb['title']) ? $crumb['title'] : '') ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <span class="dyn-bc-sep">›</span>
                <span class="dyn-bc-current"><?= isset($bc_current) ? $bc_current : '' ?></span>
            <?php endif; ?>
        </nav>
        <h1><?= isset($bc_h1) ? $bc_h1 : '' ?></h1>
        <?php if (isset($bc_desc) && !empty($bc_desc)): ?>
            <p class="dyn-bc-desc"><?= $bc_desc ?></p>
        <?php endif; ?>
    </div>
</section>