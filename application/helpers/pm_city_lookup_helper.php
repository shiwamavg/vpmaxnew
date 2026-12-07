<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * City existence checks, so made-up URLs such as /anything-packers-movers-madhya-pradesh
 * return a real 404 instead of a full page (a crawl trap / doorway pattern).
 */
if (!function_exists('pm_slug')) {
    function pm_slug($value)
    {
        return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(urldecode((string) $value))), '-');
    }
}

if (!function_exists('pm_known_city_slugs')) {
    function pm_known_city_slugs($state_slug = null)
    {
        static $cache = array();
        $key = $state_slug ? $state_slug : '*';
        if (isset($cache[$key])) {
            return $cache[$key];
        }
        $dir = APPPATH . 'modules/packers_movers/views/data/';
        $files = $state_slug ? array($dir . $state_slug . '.php') : glob($dir . '*.php');
        $slugs = array();
        $load = function ($f) {
            $cities = array();
            include $f;
            return $cities;
        };
        foreach ((array) $files as $f) {
            $b = basename($f);
            if (!is_file($f) || $b === 'cities.php' || $b === 'states.php') {
                continue;
            }
            foreach ($load($f) as $ct) {
                if (!empty($ct['nm'])) {
                    $slugs[pm_slug($ct['nm'])] = true;
                }
            }
        }
        // Branch cities are always valid, even if a data file lacks them.
        foreach (array('ghaziabad', 'pune', 'ahmedabad', 'gurgaon', 'gurugram', 'secunderabad', 'surat', 'raipur', 'indore', 'katni',
            'bhopal', 'guwahati', 'vadodara', 'nagpur', 'jaipur', 'chennai', 'chandigarh', 'jabalpur', 'bangalore', 'bengaluru',
            'noida', 'lucknow', 'bahadurgarh', 'hyderabad', 'chhatarpur', 'damoh', 'gwalior', 'delhi', 'tikamgarh', 'satna', 'bina',
            'sagar', 'narsinghpur', 'rewa', 'panna', 'sehore', 'dharuhera', 'narmadapuram', 'rohtak', 'shahpura', 'palwal',
            'jhajjar', 'sohna', 'rohini', 'hisar', 'patna', 'mumbai', 'kolkata', 'shahdol', 'neemuch', 'dewas', 'manesar',
            'bhubaneswar', 'ujjain', 'khandwa', 'rewari') as $b) {
            $slugs[$b] = true;
        }
        return $cache[$key] = $slugs;
    }
}

if (!function_exists('pm_city_exists')) {
    /** True when $city (any spelling) is a real city in the data files. */
    function pm_city_exists($city, $state_slug = null)
    {
        $slug = pm_slug($city);
        if ($slug === '') {
            return false;
        }
        $slugs = pm_known_city_slugs($state_slug);
        return isset($slugs[$slug]);
    }
}
