<?php
/*
| Unique local section for branch-city pages. Content lives in
| branch_content_data.php; nothing is shown for cities without an entry.
*/
if (!empty($related_branch)) {
    $branch_content = array();
    include __DIR__ . '/branch_content_data.php';
    $bc_key = seo_slug($city);
    $bc = isset($branch_content[$bc_key]) ? $branch_content[$bc_key] : null;
    if ($bc && (empty($bc['state']) || seo_slug($bc['state']) === seo_slug($state))) {
        $bc_phone = '+91 ' . substr(preg_replace('/\D/', '', $related_branch['phone']), -10);
        $bc_body = strtr($bc['body'], array(
            '{address}' => htmlspecialchars($related_branch['address'], ENT_QUOTES, 'UTF-8'),
            '{phone}' => '<a href="tel:' . str_replace(' ', '', $bc_phone) . '">' . $bc_phone . '</a>',
        ));
?>
<section class="branch-local-content py-3">
    <h2 class="text-primary"><?= htmlspecialchars($bc['heading'], ENT_QUOTES, 'UTF-8') ?></h2>
    <?= $bc_body ?>
</section>
<?php
    }
}
