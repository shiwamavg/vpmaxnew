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
        // Never accept another state's office as proof that this location exists.
        foreach (pm_branches() as $branch) {
            if (!$state_slug || $branch['state'] === $state_slug) {
                $slugs[pm_slug($branch['city'])] = true;
            }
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

function pm_branches()
{
    static $branches;
    if ($branches === null) {
        $branches = require APPPATH . 'config/pm_branches.php';
    }
    return $branches;
}

function pm_branch($city, $state)
{
    static $by_state;
    if ($by_state === null) {
        $by_state = [];
        foreach (pm_branches() as $branch) {
            $by_state[$branch['state']][pm_slug($branch['city'])] = $branch;
        }
    }
    return $by_state[pm_slug($state)][pm_slug($city)] ?? null;
}

function pm_city_alias($state, $city)
{
    $aliases = [
        'madhya-pradesh' => ['saugor' => 'sagar', 'narsimhapur' => 'narsinghpur'],
    ];
    return $aliases[$state][$city] ?? null;
}

function pm_city_noindex($state, $city)
{
    return in_array($state, ['punjab', 'jammu-and-kashmir', 'uttarakhand', 'himachal-pradesh'], true)
        && !pm_branch($city, $state);
}

function pm_locality_parents()
{
    return array(
        'bhopal' => 'madhya-pradesh',
        'chandigarh' => 'chandigarh',
        'dewas' => 'madhya-pradesh',
        'ghaziabad' => 'uttar-pradesh',
        'gurugram' => 'haryana',
        'indore' => 'madhya-pradesh',
        'jabalpur' => 'madhya-pradesh',
        'mumbai' => 'maharashtra',
        'nagpur' => 'maharashtra',
        'pune' => 'maharashtra',
        'raipur' => 'chhattisgarh',
        'sagar' => 'madhya-pradesh',
        'ujjain' => 'madhya-pradesh',
        'wardha' => 'maharashtra'
    );
}
