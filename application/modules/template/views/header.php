<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= html_escape($title) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php
  $this->load->helper('url');
  if (!@$description) {
    $description = "$company3 India offers reliable and efficient moving and storage solutions, ensuring your belongings are transported safely and securely to your new destination.";
  }
  if (!@$city)
    $city = "$addressRegion";
  if (!@$state)
    $state = "$companystate";
  $default_img = false;
  if (!@$img) {
    $img = base_url('') . "assets/images/logo/logo.webp";
    $default_img = true;
  }
  // Derive the public path from the routed URI, without a local install prefix or query.
  $req_path = '/' . strtolower(trim($this->uri->uri_string(), '/'));
  if ($req_path === '/home' || $req_path === '/index.php') {
    $req_path = '/';
  }
  $canon_host = 'vpmaxpackersandmovers.com';
  $site_root = 'https://' . $canon_host . '/';
  $url = $site_root . ltrim($req_path, '/');
  if ($req_path === '/reviews' && !empty($review_offset)) {
    $url .= '?per_page=' . (int) $review_offset;
  }
  ?>
  <meta name="description" content="<?= html_escape($description) ?>"/>
  <link rel="canonical" href="<?= html_escape($url) ?>"/>
  <meta property="og:title" content="<?= html_escape($title) ?>">
  <meta property="og:type" content="<?= !empty($article_url) ? 'article' : 'website' ?>">
  <meta property="og:site_name" content="<?= $company3 ?>"/>
  <meta property="og:image" content="<?= $img ?>"/>
  <meta property="og:url" content="<?= html_escape($url) ?>"/>
  <meta property="og:description" content="<?= html_escape($description) ?>"/>
  <meta name="twitter:card" content="<?= $default_img ? 'summary' : 'summary_large_image' ?>"/>
  <meta name="twitter:title" content="<?= html_escape($title) ?>"/>
  <meta name="twitter:description" content="<?= html_escape($description) ?>"/>
  <meta name="twitter:image" content="<?= $img ?>"/>
  <meta name="twitter:domain" content="<?= $canon_host ?>"/>
  <meta name="twitter:site" content="@vpmaxpackers"/>
  <?php
    $this->load->helper('pm_city_lookup');
    $currentSlug = trim($req_path, '/');
    if (!empty($noindex) || isset(pm_locality_parents()[$currentSlug]) || ($this->uri->segment(1) === "reviews" && $this->uri->segment(2) === "view")) {
  ?>
  <meta name="robots" content="noindex, follow">
  <?php } else { ?>
  <meta name="robots" content="index, follow"/>
  <?php } ?>
  <meta property="al:web:url" content="<?= html_escape($url) ?>">
  <link rel="manifest" href="<?= base_url('manifest.webmanifest') ?>">
  <meta name="apple-mobile-web-app-title" content="VP Max">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <script defer src="<?= base_url('assets/js/install.js') ?>"></script>
  <meta name="theme-color" content="<?= $themeColor ?>">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <link rel="apple-touch-icon" href="<?= base_url('assets/images/logo/favicon.webp') ?>">
  <link rel="shortcut icon" href="<?= base_url('assets/images/logo/favicon.webp') ?>">

  <?php
  $ld_org = array(
    "@context" => "https://schema.org",
    "@type" => "Organization",
    "@id" => $site_root . "#organization",
    "name" => $company3,
    "url" => $site_root,
    "logo" => $site_root . "assets/images/logo/logo.webp",
  );
  echo '<script type="application/ld+json">' . json_encode($ld_org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";

  // A coverage area is not a street address. Publish an office only on its own page.
  $is_city_page = ($module ?? '') === 'packers_movers' && ($view_file ?? '') === 'view_service';
  $is_home = ($module ?? '') === 'home' && ($view_file ?? '') === 'home';
  if (empty($disable_org_schema) && ($is_home || $is_city_page)) {
    $place = ['@type' => 'City', 'name' => $city . ', ' . $state];
    $entity = [
      '@context' => 'https://schema.org',
      '@type' => 'Service',
      'name' => 'Packing and moving in ' . $city,
      'provider' => ['@id' => $ld_org['@id']],
      'areaServed' => $place,
      'url' => $url,
    ];
    if ($is_home || !empty($related_branch)) {
      $street = $is_home ? $address1 : $related_branch['address'];
      $postal = [
        '@type' => 'PostalAddress',
        'streetAddress' => trim(strip_tags($street)),
        'addressLocality' => $is_home ? $addressRegion : $city,
        'addressRegion' => $is_home ? $companystate : $state,
        'addressCountry' => 'IN',
      ];
      if ($is_home) {
        $postal['postalCode'] = $postalCode;
      } elseif (preg_match('/\b[1-9][0-9]{5}\b/', $street, $pin)) {
        $postal['postalCode'] = $pin[0];
      }
      $entity = [
        '@context' => 'https://schema.org',
        '@type' => 'MovingCompany',
        '@id' => $url . '#office',
        'parentOrganization' => ['@id' => $ld_org['@id']],
        'name' => $company3,
        'url' => $url,
        'image' => $img,
        'address' => $postal,
        'areaServed' => $is_home ? ['@type' => 'Country', 'name' => 'India'] : $place,
        'telephone' => '+91' . substr(preg_replace('/\D/', '', $phone), -10),
        'email' => $mail,
      ];
    }
    echo '<script type="application/ld+json">' . json_encode($entity, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>' . "\n";
  }
  ?>
  <?php $has_hero = $is_home || $is_city_page; ?>
  <?php if ($has_hero): ?>
    <link rel="preload" as="image" type="image/avif" fetchpriority="high" media="(max-width: 991px)" href="<?= base_url('assets/images/slider/hero-mobile.avif') ?>">
    <link rel="preload" as="image" type="image/avif" fetchpriority="high" media="(min-width: 992px)" href="<?= base_url('assets/images/slider/hero-desktop.avif') ?>">
  <?php endif; ?>
  <link rel="preload" as="font" type="font/woff2" crossorigin href="<?= base_url('assets/fonts/outfit-latin.woff2') ?>">

  <?php
  $inline_hero = $has_hero && is_readable(FCPATH . 'assets/css/hero-critical.css');
  if ($inline_hero) {
    $critical = file_get_contents(FCPATH . 'assets/css/hero-critical.css');
    echo '<style>' . str_replace('../', base_url('assets/'), $critical) . '</style>';
  }
  $sheet_url = base_url('assets/css/vp-site.min.css?v=3.4');
  if ($inline_hero): ?>
    <link rel="stylesheet" href="<?= $sheet_url ?>" media="(min-width: 992px)" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="<?= $sheet_url ?>"></noscript>
  <?php else: ?>
    <link rel="stylesheet" href="<?= $sheet_url ?>">
  <?php endif; ?>
  <script <?= $has_hero ? 'defer' : '' ?> src="<?= base_url('assets/js/jquery-3.7.1.min.js') ?>"></script>
  <style>
.text-danger {color: rgb(176 5 21) !important;}
.phone-helpline-label,.text-dark {color:#000}
.brand-logo {max-height: 100px;} 
.pm-cred-icon-sm{width:22px}.pm-cred-value-sm {font-size: .85rem;}
.pm-cred-label-sm {font-size: .6rem;}
  </style>
</head>