<?php defined('BASEPATH') or exit('No direct script access allowed');

function pm_blog_slug($value)
{
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower((string) $value)), '-');
}

function pm_blog_text($value)
{
    $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', $text));
}

// One set of visible posts and stable paths for cards, article pages and the sitemap.
function pm_blog_posts($db)
{
    $posts = [];
    $used = ['view' => true];
    foreach ($db->order_by('b_id', 'asc')->get('blog')->result_array() as $row) {
        $title = trim($row['title'] ?? '');
        $text = pm_blog_text($row['description'] ?? '');
        if ($title === '' || $text === '' ||
            (strcasecmp($title, 'qwerty') === 0 && strcasecmp($text, 'qwerty') === 0)) {
            continue;
        }
        $row['id'] = (int) $row['b_id'];
        $slug = pm_blog_slug($row['slug'] ?? '') ?: pm_blog_slug($title);
        if (!$slug || ctype_digit($slug)) $slug = 'post-' . $row['id'];
        while (isset($used[$slug])) $slug .= '-' . $row['id'];
        $used[$slug] = true;
        $row['slug'] = $slug;
        $row['excerpt'] = mb_strimwidth($text, 0, 155, '…', 'UTF-8');
        $date = DateTime::createFromFormat('!d/m/Y', $row['date'] ?? '');
        $stamp = strtotime($row['timestamp'] ?? '');
        $row['created_at'] = $date && $date->format('d/m/Y') === $row['date']
            ? $date->format('Y-m-d') : ($stamp ? date('Y-m-d', $stamp) : null);
        $image = basename($row['image'] ?? '');
        $row['image_url'] = $image && is_file(FCPATH . 'assets/uploads/blog/' . $image)
            ? base_url('assets/uploads/blog/' . rawurlencode($image)) : base_url('assets/images/about/our-team-small.webp');
        $posts[] = $row;
    }
    return $posts;
}
