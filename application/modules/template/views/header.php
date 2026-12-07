<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?></title>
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
  // Clean canonical: pinned host, lowercase path, no query string, no trailing slash.
  $req_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'vpmaxpackersandmovers.com';
  $canon_host = (stripos($req_host, 'vpmaxpackersandmovers.com') !== false) ? 'vpmaxpackersandmovers.com' : $req_host;
  $req_path = strtolower((string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/', PHP_URL_PATH));
  $req_path = '/' . trim($req_path, '/');
  if ($req_path === '/home' || $req_path === '/index.php') {
    $req_path = '/';
  }
  $url = "https://" . $canon_host . $req_path;
  $site_root = "https://" . $canon_host . "/";
  ?>
  <meta name="description" content="<?= @$description ?>"/>
  <link rel="canonical" href="<?= @$url ?>"/>
  <meta property="og:title" content="<?= @$title ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= $company3 ?>"/>
  <meta property="og:image" content="<?= $img ?>"/>
  <meta property="og:url" content="<?= @$url ?>"/>
  <meta property="og:description" content="<?= @$description ?>"/>
  <meta name="twitter:card" content="<?= $default_img ? 'summary' : 'summary_large_image' ?>"/>
  <meta name="twitter:title" content="<?= @$title ?>"/>
  <meta name="twitter:description" content="<?= @$description ?>"/>
  <meta name="twitter:image" content="<?= $img ?>"/>
  <meta name="twitter:domain" content="<?= $canon_host ?>"/>
  <meta name="twitter:site" content="@vpmaxpackers"/>
  <?php
$locality_parent_slugs = [
                'bhopal', 'chandigarh', 'dewas', 'ghaziabad', 'gurugram', 'indore',
                'jabalpur', 'mumbai', 'nagpur', 'pune', 'raipur', 'sagar', 'ujjain', 'wardha'
            ];
            ?>

  <?php
    $currentPath = trim(parse_url($url, PHP_URL_PATH), '/');
    $currentSlug = strtolower($currentPath);
    if (!empty($noindex) || in_array($currentSlug, $locality_parent_slugs, true) || ($this->uri->segment(1) === "reviews" && $this->uri->segment(2) === "view")) {
  ?>
  <meta name="robots" content="noindex, follow">
  <?php } else { ?>
  <meta name="robots" content="index, follow"/>
  <?php } ?>
  <meta property="al:web:url" content="<?= $url ?>">
  <meta name="theme-color" content="<?= $themeColor ?>">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="<?= $themeColor ?>">
  <?php $stateCodes = ['Andhra Pradesh' => 'AP', 'Arunachal Pradesh' => 'AR', 'Assam' => 'AS', 'Bihar' => 'BR', 'Chhattisgarh' => 'CG', 'Goa' => 'GA', 'Gujarat' => 'GJ', 'Haryana' => 'HR', 'Himachal Pradesh' => 'HP', 'Jharkhand' => 'JH', 'Karnataka' => 'KA', 'Kerala' => 'KL', 'Madhya Pradesh' => 'MP', 'Maharashtra' => 'MH', 'Manipur' => 'MN', 'Meghalaya' => 'ML', 'Mizoram' => 'MZ', 'Nagaland' => 'NL', 'Odisha' => 'OR', 'Punjab' => 'PB', 'Rajasthan' => 'RJ', 'Sikkim' => 'SK', 'Tamil Nadu' => 'TN', 'Telangana' => 'TG', 'Tripura' => 'TR', 'Uttar Pradesh' => 'UP', 'Uttarakhand' => 'UK', 'West Bengal' => 'WB', 'Delhi' => 'DL', 'Jammu and Kashmir' => 'JK', 'Ladakh' => 'LA', 'Puducherry' => 'PY', 'Chandigarh' => 'CH', 'Andaman and Nicobar Islands' => 'AN', 'Lakshadweep' => 'LD', 'Dadra and Nagar Haveli and Daman and Diu' => 'DN',];
  $stateName = "$state";
  $stateShortCode = $stateCodes[$stateName] ?? $companystate;
  ?>
  <meta name="geo.region" content="IN-<?= $stateShortCode ?>">
  <meta name="geo.placename" content="<?= @$city ?>">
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

  if (empty($disable_org_schema)) {
    $ld_local = array(
      "@context" => "https://schema.org",
      "@type" => array("LocalBusiness", "MovingCompany"),
      "name" => $company3,
      "url" => $url,
      "image" => array($img),
      "address" => array(
        "@type" => "PostalAddress",
        "streetAddress" => trim(strip_tags((string) $address1)),
        "addressLocality" => (string) $city,
        "postalCode" => (string) $postalCode,
        "addressRegion" => (string) $state,
        "addressCountry" => "IN",
      ),
      "openingHoursSpecification" => array(array(
        "@type" => "OpeningHoursSpecification",
        "dayOfWeek" => array("Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"),
        "opens" => "08:00",
        "closes" => "20:00",
      )),
      "areaServed" => array("@type" => "Country", "name" => "India"),
      "paymentAccepted" => "Cash, UPI, Credit Card, Debit Card, Cheque",
      "priceRange" => "3500 - 150000",
      "telephone" => (string) $phone,
      "email" => (string) $mail,
    );
    if (!empty($lat) && !empty($lon)) {
      $ld_local["geo"] = array("@type" => "GeoCoordinates", "latitude" => (float) $lat, "longitude" => (float) $lon);
    }
    echo '<script type="application/ld+json">' . json_encode($ld_local, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
  }
  ?>
  <link rel="stylesheet" href="<?= base_url("assets/css/style.css?v=2.4") ?>">
  
  <script src="<?= base_url('assets/js/jquery-3.7.1.min.js') ?>"></script>
  <style>
.text-danger {color: rgb(176 5 21) !important;}
.phone-helpline-label,.text-dark {color:#000}
.brand-logo {max-height: 100px;} 
.pm-cred-icon-sm{width:22px}.pm-cred-value-sm {font-size: .85rem;}
.pm-cred-label-sm {font-size: .6rem;}
  </style>
</head>