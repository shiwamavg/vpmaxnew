<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Sitemap extends MX_Controller {
    
    public function index() {
        $this->write_file();
    }

    private function slugify($value) {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);
        return trim($value, '-');
    }

    private function load_state_cities($file, $state_slug) {
        $path = APPPATH . 'modules/packers_movers/views/data/' . $file . '.php';
        if (!is_file($path)) {
            return [];
        }

        $cities = [];
        include $path;

        if (empty($cities) || !is_array($cities)) {
            return [];
        }

        $items = [];
        foreach ($cities as $city) {
            if (empty($city['nm'])) {
                continue;
            }

            $items[] = [
                'city' => $this->slugify($city['nm']),
                'state' => $state_slug
            ];
        }

        return $items;
    }

    private function locality_parent_slugs() {
        return [
            'bhopal', 'chandigarh', 'dewas', 'ghaziabad', 'gurugram', 'indore',
            'jabalpur', 'mumbai', 'nagpur', 'pune', 'raipur', 'sagar', 'ujjain', 'wardha'
        ];
    }

    private function load_city_localities($parent_slug) {
        $path = APPPATH . 'modules/packers_movers/views/data/' . $parent_slug . '.php';
        if (!is_file($path)) {
            return [];
        }

        $cities = [];
        include $path;

        if (empty($cities) || !is_array($cities)) {
            return [];
        }

        $items = [];
        foreach ($cities as $city) {
            if (empty($city['nm'])) {
                continue;
            }

            $items[] = [
                'city' => $this->slugify($city['nm']),
                'parent' => $parent_slug
            ];
        }

        return $items;
    }

    private function imported_city_list() {
        $states = [
            'madhya-pradesh' => 'madhya-pradesh',
            'haryana' => 'haryana',
            // 'punjab' => 'punjab',  // no branch there: thin pages, noindexed and out of the sitemap
            // 'himachal-pradesh' => 'himachal-pradesh',
            'delhi' => 'delhi',
            // 'uttarakhand' => 'uttarakhand',
            // 'jammu-and-kashmir' => 'jammu-and-kashmir',
        ];

        $cities = [];
        foreach ($states as $file => $state_slug) {
            $cities = array_merge($cities, $this->load_state_cities($file, $state_slug));
        }

        // foreach ($this->locality_parent_slugs() as $parent_slug) {
        //     $cities = array_merge($cities, $this->load_city_localities($parent_slug));
        // }

        return $cities;
    }
    
    public function write_file() {
        // echo 3434;die();
        $xml = $this->generate_sitemap_xml();
        $path = FCPATH . 'sitemap.xml';

        if (file_put_contents($path, $xml) === false) {
            show_error('Unable to write sitemap.xml file.', 500);
            return;
        }

        header('Content-Type: text/plain; charset=utf-8');
        echo 'Sitemap written to ' . $path;
    }

    private function generate_sitemap_xml() {
        $base_url = 'https://vpmaxpackersandmovers.com';
        
        // Cities list from footer.php
        $cities = [
    // ["city" => "Mumbai", "state" => "maharashtra"],
    ["city" => "Delhi", "state" => "delhi"],
    // ["city" => "Bengaluru", "state" => "karnataka"],
    // ["city" => "Chennai", "state" => "tamil-nadu"],
    // ["city" => "Hyderabad", "state" => "telangana"],
    // ["city" => "Kolkata", "state" => "west-bengal"],
    // ["city" => "Pune", "state" => "maharashtra"],
    // ["city" => "Ahmedabad", "state" => "gujarat"],
    ["city" => "Jaipur", "state" => "rajasthan"],
    // ["city" => "Chandigarh", "state" => "chandigarh"],
    ["city" => "Gurgaon", "state" => "haryana"],
    ["city" => "Noida", "state" => "uttar-pradesh"],
    ["city" => "Faridabad", "state" => "haryana"],
    ["city" => "Ghaziabad", "state" => "uttar-pradesh"],
    ["city" => "Lucknow", "state" => "uttar-pradesh"],
    ["city" => "Kanpur", "state" => "uttar-pradesh"],
    ["city" => "Indore", "state" => "madhya-pradesh"],
    ["city" => "Bhopal", "state" => "madhya-pradesh"],
    // ["city" => "Nagpur", "state" => "maharashtra"],
    ["city" => "Surat", "state" => "gujarat"],
    ["city" => "Vadodara", "state" => "gujarat"],
    ["city" => "Rajkot", "state" => "gujarat"],
    ["city" => "Udaipur", "state" => "rajasthan"],
    ["city" => "Jodhpur", "state" => "rajasthan"],
    ["city" => "Amritsar", "state" => "punjab"],
    ["city" => "Ludhiana", "state" => "punjab"],
    ["city" => "Patiala", "state" => "punjab"],
    ["city" => "Dehradun", "state" => "uttarakhand"],
    ["city" => "Haridwar", "state" => "uttarakhand"],
    // ["city" => "Ranchi", "state" => "jharkhand"],
    // ["city" => "Jamshedpur", "state" => "jharkhand"],
    // ["city" => "Bhubaneswar", "state" => "odisha"],
    // ["city" => "Cuttack", "state" => "odisha"],
    // ["city" => "Patna", "state" => "bihar"],
    // ["city" => "Gaya", "state" => "bihar"],
    // ["city" => "Guwahati", "state" => "assam"],
    // ["city" => "Shillong", "state" => "meghalaya"],
    // ["city" => "Kohima", "state" => "nagaland"],
    // ["city" => "Imphal", "state" => "manipur"],
    // ["city" => "Aizawl", "state" => "mizoram"],
    // ["city" => "Agartala", "state" => "tripura"],
    // ["city" => "Itanagar", "state" => "arunachal-pradesh"],
    // ["city" => "Thiruvananthapuram", "state" => "kerala"],
    // ["city" => "Kochi", "state" => "kerala"],
    // ["city" => "Coimbatore", "state" => "tamil-nadu"],
    // ["city" => "Madurai", "state" => "tamil-nadu"],
    // ["city" => "Trichy", "state" => "tamil-nadu"],
    // ["city" => "Salem", "state" => "tamil-nadu"]
];

        $cities = array_merge( $this->imported_city_list(),$cities);
        
        $services = [
            // 'home-shifting-in-',
            // 'office-shifting-in-',
            // 'car-transport-in-',
            // 'bike-transport-in-',
            // 'iba-approved-packers-in-',
            // 'international-service-in-',  // thin templated pages: kept out of sitemap and noindexed
        ];
        
        $urls = [];
        
        // Static pages
        $static_pages = [
            ['', '1.0', 'weekly'],
            ['madhya-pradesh', '1.0', 'weekly'],
            ['about-us', '0.8', 'monthly'],
            ['household-shifting', '0.8', 'monthly'],
            ['office-shifting', '0.8', 'monthly'],
            ['local-shifting', '0.8', 'monthly'],
            ['domestic-shifting', '0.8', 'monthly'],
            ['international-shifting', '0.8', 'monthly'],
            ['car-transportation-service', '0.8', 'monthly'],
            ['bike-transportation-service', '0.8', 'monthly'],
            ['loading-and-unloading', '0.8', 'monthly'],
            ['packing-and-moving', '0.8', 'monthly'],
            ['warehouse-and-storage-services', '0.8', 'monthly'],
            ['reviews', '0.9', 'weekly'],
            ['contact-us', '0.7', 'monthly'],
            ['blog', '0.7', 'weekly'],
            ['photo-gallery', '0.6', 'monthly'],
            ['video-gallery', '0.6', 'monthly'],
            ['branch-address', '0.8', 'monthly'],
            ['our-location', '0.8', 'monthly'],
            ['why-choose-us', '0.7', 'monthly'],
            ['mission-and-vision', '0.7', 'monthly'],
            ['iba-approved-packers', '0.7', 'monthly'],
            ['faqs', '0.7', 'monthly'],
            ['certificates', '0.7', 'monthly'],
            ['iso-certification', '0.7', 'monthly'],
            ['payment-mode', '0.6', 'monthly'],
            ['award-gallery', '0.6', 'monthly'],
            ['our-philosophy', '0.6', 'monthly'],
            ['privacy-policy', '0.3', 'yearly'],
            ['terms-and-conditions', '0.3', 'yearly'],
            ['refund-policy', '0.3', 'yearly'],
            ['disclaimer', '0.3', 'yearly'],
            ['moving-guide', '0.6', 'monthly'],
            ['packing-material', '0.6', 'monthly'],
            ['avoid-fraud-packers-and-movers', '0.6', 'monthly'],
            ['sitemap', '0.4', 'monthly'],
        ];
        
        foreach ($static_pages as $page) {
            $urls[] = [
                'loc' => $base_url . '/' . $page[0],
                'priority' => $page[1],
                'changefreq' => $page[2],
                'lastmod' => date('Y-m-d')
            ];
        }
        
        // City + Service pages
        $seen_urls = [];
        foreach ($cities as $city) {
            // Packers movers pages
            $city['city'] = str_replace(' ', '-', strtolower($city['city']));
            $city_url = !empty($city['parent'])
                ? $base_url . '/' . $city['parent'] . '/' . $city['city']
                : $base_url . '/' . $city['city'] . '-packers-movers-' . $city['state'];
            if (empty($seen_urls[$city_url])) {
                $urls[] = [
                    'loc' => $city_url,
                    'priority' => (substr($city_url, -strlen('-packers-movers-madhya-pradesh')) === '-packers-movers-madhya-pradesh') ? '0.9' : '0.6',
                    'changefreq' => 'weekly',
                    'lastmod' => date('Y-m-d')
                ];
                $seen_urls[$city_url] = true;
            }
            
            // Service-specific pages
            foreach ($services as $service) {
                $city['city']= str_replace(' ', '-', strtolower($city['city']));
                $service_url = $base_url . '/' . $service . $city['city'];
                if (!empty($seen_urls[$service_url])) {
                    continue;
                }

                $urls[] = [
                    'loc' => $service_url,
                    'priority' => '0.5',
                    'changefreq' => 'weekly',
                    'lastmod' => date('Y-m-d')
                ];
                $seen_urls[$service_url] = true;
            }
        }
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        foreach ($urls as $url) {
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars($url['loc'], ENT_XML1, 'UTF-8') . '</loc>' . "\n";
            $xml .= '    <lastmod>' . $url['lastmod'] . '</lastmod>' . "\n";
            $xml .= '    <changefreq>' . $url['changefreq'] . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $url['priority'] . '</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }
        
        $xml .= '</urlset>' . "\n";

        return $xml;
    }
}
