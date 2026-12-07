<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class City_services extends MX_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->helper('text');
    }

    private function known_city($city_slug) {
        $this->load->helper('pm_city_lookup');
        if (!pm_city_exists($city_slug)) {
            echo Modules::run('home/error');
            return false;
        }
        return true;
    }

    private function format_city($city_slug) {
        $city = str_replace("_", " ", $city_slug);
        return urldecode(ucwords(str_replace("-", " ", $city)));
    }
    

    function home_shifting($city_slug)
    {
        if (!$this->known_city($city_slug)) { return; }
        $city = $this->format_city($city_slug);
        $data['city'] = $city;
        $data['ctlink'] = $city_slug;
        $data['title'] = "Home Shifting in $city - " . $this->comp['company3'];
        $data['description'] = "Get reliable, safe, and professional home shifting services in $city from " . $this->comp['company3'] . ". Smooth door-to-door household relocation at affordable rates.";
        $data['noindex'] = true; // thin templated page
        $data['module'] = "city_services";
        $data['view_file'] = "home";
        echo Modules::run('template/layout2', $data);
    }

    function office_shifting($city_slug)
    {
        if (!$this->known_city($city_slug)) { return; }
        $city = $this->format_city($city_slug);
        $data['city'] = $city;
        $data['ctlink'] = $city_slug;
        $data['title'] = "Office Relocation Services in $city - " . $this->comp['company3'];
        $data['description'] = "Smooth and secure office shifting services in $city by " . $this->comp['company3'] . ". Minimize downtime with our experienced office relocation experts.";
        $data['noindex'] = true; // thin templated page
        $data['module'] = "city_services";
        $data['view_file'] = "office";
        echo Modules::run('template/layout2', $data);
    }

    function car_transport($city_slug)
    {
        if (!$this->known_city($city_slug)) { return; }
        $city = $this->format_city($city_slug);
        $data['city'] = $city;
        $data['ctlink'] = $city_slug;
        $data['title'] = "Car Transport Services in $city - " . $this->comp['company3'];
        $data['description'] = "Secure car carrier and transportation services in $city by " . $this->comp['company3'] . ". On-time and damage-free vehicle delivery across India.";
        $data['noindex'] = true; // thin templated page
        $data['module'] = "city_services";
        $data['view_file'] = "car_transport";
        echo Modules::run('template/layout2', $data);
    }

    function bike_transport($city_slug)
    {
        if (!$this->known_city($city_slug)) { return; }
        $city = $this->format_city($city_slug);
        $data['city'] = $city;
        $data['ctlink'] = $city_slug;
        $data['title'] = "Bike Transport Services in $city - " . $this->comp['company3'];
        $data['description'] = "Hire trusted two-wheeler and bike shifting services in $city from " . $this->comp['company3'] . ". We ensure scratch-free and timely delivery.";
        $data['noindex'] = true; // thin templated page
        $data['module'] = "city_services";
        $data['view_file'] = "bike_transport";
        echo Modules::run('template/layout2', $data);
    }

    function international_service($city_slug)
    {
        if (!$this->known_city($city_slug)) { return; }
        $city = $this->format_city($city_slug);
        $data['city'] = $city;
        $data['ctlink'] = $city_slug;
        $data['title'] = "International Relocation & Moving Services in $city | " . $this->comp['company3'];
        $data['description'] = "Get reliable, safe, and professional international relocation services in $city from " . $this->comp['company3'] . ". Smooth overseas moving at affordable rates.";
        $data['noindex'] = true; // thin templated page
        $data['module'] = "city_services";
        $data['view_file'] = "international_service";
        echo Modules::run('template/layout2', $data);
    }

    function iba_approved_packers($city_slug)
    {
        if (!$this->known_city($city_slug)) { return; }
        $city = $this->format_city($city_slug);
        $data['city'] = $city;
        $data['ctlink'] = $city_slug;
        $data['title'] = "IBA Approved Packers and Movers in $city | " . $this->comp['company3'];
        $data['description'] = "Hire IBA approved, verified, and certified packers and movers in $city from " . $this->comp['company3'] . " for safe, secure, and hassle-free relocation.";
        $data['noindex'] = true; // thin templated page
        $data['module'] = "city_services";
        $data['view_file'] = "iba_approved_packers";
        echo Modules::run('template/layout2', $data);
    }
}
