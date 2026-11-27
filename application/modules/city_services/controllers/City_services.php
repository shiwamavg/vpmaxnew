<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class City_services extends MX_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->helper('text');
    }

    private function format_city($city_slug) {
        $city = str_replace("_", " ", $city_slug);
        $city = urldecode(ucwords(str_replace("-", " ", $city)));
        // Unknown places (e.g. "home-shifting-in-anything") used to render indexable pages.
        if (!seo_city_exists($city)) {
            seo_not_found();
        }
        return $city;
    }

    private function render($data) {
        // City + service pages reuse one template per service, so they are noindexed
        // unless SEO_INDEX_TEMPLATE_PAGES is turned on (see seo_helper.php).
        $data['robots'] = seo_template_robots(false);
        echo Modules::run('template/layout2', $data);
    }
    

    function home_shifting($city_slug)
    {
        $city = $this->format_city($city_slug);
        $data['city'] = $city;
        $data['ctlink'] = $city_slug;
        $data['title'] = "Home Shifting in $city - " . $this->comp['company3'];
        $data['description'] = "Get reliable, safe, and professional home shifting services in $city from " . $this->comp['company3'] . ". Smooth door-to-door household relocation at affordable rates.";
        $data['module'] = "city_services";
        $data['view_file'] = "home";
        $this->render($data);
    }

    function office_shifting($city_slug)
    {
        $city = $this->format_city($city_slug);
        $data['city'] = $city;
        $data['ctlink'] = $city_slug;
        $data['title'] = "Office Relocation Services in $city - " . $this->comp['company3'];
        $data['description'] = "Smooth and secure office shifting services in $city by " . $this->comp['company3'] . ". Minimize downtime with our experienced office relocation experts.";
        $data['module'] = "city_services";
        $data['view_file'] = "office";
        $this->render($data);
    }

    function car_transport($city_slug)
    {
        $city = $this->format_city($city_slug);
        $data['city'] = $city;
        $data['ctlink'] = $city_slug;
        $data['title'] = "Car Transport Services in $city - " . $this->comp['company3'];
        $data['description'] = "Secure car carrier and transportation services in $city by " . $this->comp['company3'] . ". On-time and damage-free vehicle delivery across India.";
        $data['module'] = "city_services";
        $data['view_file'] = "car_transport";
        $this->render($data);
    }

    function bike_transport($city_slug)
    {
        $city = $this->format_city($city_slug);
        $data['city'] = $city;
        $data['ctlink'] = $city_slug;
        $data['title'] = "Bike Transport Services in $city - " . $this->comp['company3'];
        $data['description'] = "Hire trusted two-wheeler and bike shifting services in $city from " . $this->comp['company3'] . ". We ensure scratch-free and timely delivery.";
        $data['module'] = "city_services";
        $data['view_file'] = "bike_transport";
        $this->render($data);
    }

    function international_service($city_slug)
    {
        $city = $this->format_city($city_slug);
        $data['city'] = $city;
        $data['ctlink'] = $city_slug;
        $data['title'] = "International Relocation & Moving Services in $city | " . $this->comp['company3'];
        $data['description'] = "Get reliable, safe, and professional international relocation services in $city from " . $this->comp['company3'] . ". Smooth overseas moving at affordable rates.";
        $data['module'] = "city_services";
        $data['view_file'] = "international_service";
        $this->render($data);
    }

    function iba_approved_packers($city_slug)
    {
        $city = $this->format_city($city_slug);
        $data['city'] = $city;
        $data['ctlink'] = $city_slug;
        $data['title'] = "IBA Approved Packers and Movers in $city | " . $this->comp['company3'];
        $data['description'] = "Hire IBA approved, verified, and certified packers and movers in $city from " . $this->comp['company3'] . " for safe, secure, and hassle-free relocation.";
        $data['module'] = "city_services";
        $data['view_file'] = "iba_approved_packers";
        $this->render($data);
    }
}
