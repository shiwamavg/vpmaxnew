<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Packers_movers extends MX_Controller
{
    function index()
    {
        $data['title'] = "Moving Service Areas Across India | " . $this->comp['company3'];
        $data['description'] = $this->comp['company3'] . " lists pickup areas by city and state. Find local contact details and check availability for your moving date.";
        $data['module'] = "packers_movers";
        $data['view_file'] = "states";
        echo Modules::run('template/layout2', $data);
    }
    function state()
    {
        $data['title'] = "Moving Service Areas Across India | " . $this->comp['company3'];
        $data['description'] = $this->comp['company3'] . " lists pickup areas by city and state. Find local contact details and check availability for your moving date.";
        $data['module'] = "packers_movers";
        $data['view_file'] = "states";
        echo Modules::run('template/layout2', $data);
    }
    function state_services($state)
    {
        $this->load->module('home');
        $this->home->oldurl_to_newurl();
        $this->load->helper('text');
        $this->load->helper('pm_city_lookup');
        $key = pm_slug($state);
        $aliases = ['gujrat' => 'gujarat', 'maharastra' => 'maharashtra', 'bangalore' => 'bangalore-packers-movers-karnataka'];
        if (isset($aliases[$key])) {
            redirect($aliases[$key], 'location', 301);
            return;
        }
        // Only publish directories with a matching public route and data source.
        $directories = ['bihar', 'delhi', 'west-bengal', 'gujarat', 'punjab', 'maharashtra',
            'haryana', 'rajasthan', 'uttar-pradesh', 'jharkhand', 'assam', 'karnataka',
            'tamil-nadu', 'madhya-pradesh', 'telangana', 'nagaland', 'kerala', 'odisha', 'chhattisgarh'];
        if ((!in_array($key, $directories, true) && !isset(pm_locality_parents()[$key]))
            || !is_file(APPPATH . 'modules/packers_movers/views/data/' . $key . '.php')) {
            echo Modules::run('home/error');
            return;
        }
        if ($this->uri->uri_string() !== $key) {
            redirect($key, 'location', 301);
            return;
        }
        $state = $key;
        $state = ucwords(str_replace("-", " ", $state));
        $is_mp = (strtolower($state) === 'madhya pradesh');
        $data = array(
            "state" => $state,
            "title" => $is_mp ? "Packers and Movers in Madhya Pradesh | VP Max - Free Quote" : $this->comp['company3'] . " | $state service areas",
            "description" => $is_mp
                ? "Packers and movers in Madhya Pradesh: branches in Indore, Bhopal, Jabalpur, Gwalior, Sagar and Katni. Home and office shifting across MP. Free quote."
                : "Find moving services in $state. Choose your pickup area, check contact details and request a quote for home or office shifting.",
            "keywords" => "$state " . $this->comp['company3'] . " in $state",
            "module" => "packers_movers",
            "view_file" => "city_list",
        );
        echo Modules::run('template/layout2', $data);
    }
    private function get_title($city, $state, $nearby = [])
    {
        $state_slug = pm_slug($state);
        $slug = pm_slug($city);
        $branch = pm_branch($city, $state);
        $guides = require APPPATH . 'modules/packers_movers/views/city_page_design/pickup_guides.php';
        $guide = $guides[$state_slug . '/' . $slug] ?? null;
        $place = $city;
        // Keep the state visible for smaller towns and ambiguous office names.
        if ((!$branch || in_array($slug, ['sagar', 'shahpura', 'chhatarpur', 'rohini'], true))
            && $slug !== $state_slug) {
            $place .= ', ' . ($state_slug === 'madhya-pradesh' ? 'MP' : $state);
        }
        $title = "Packers and Movers in $place | VP Max";
        if ($state_slug === 'madhya-pradesh' && $slug === 'indore') {
            $title = 'Packers and Movers in Indore | Shifting Charges | VP Max';
        }

        if ($guide) {
            $description = $guide['description'];
        } elseif ($branch) {
            $description = "Contact the VP Max office in $place for a moving quote. Compare packing, transport and unloading costs for your route.";
        } elseif ($nearby) {
            $destination = reset($nearby)['city'];
            $description = "Moving from $place? Check pickup by PIN code, compare shifting estimates and see the driving route to $destination.";
        } else {
            $description = "Check pickup availability in $place. Estimate moving costs by home size and distance, then request a quote for your addresses.";
        }
        return ['title' => $title, 'desc' => $description, 'place' => $place, 'advice' => $guide['advice'] ?? null];
    }

    // Only compare points in the requested state. Straight-line distance is for ordering links.
    private function nearby_locations($state, $city, $cities)
    {
        $origin = null;
        foreach ($cities as $row) {
            if (pm_slug($row['nm'] ?? '') === $city && is_numeric($row['lat'] ?? null) && is_numeric($row['lon'] ?? null)) {
                $origin = $row;
                break;
            }
        }
        $nearby = $offices = [];
        if ($origin) {
            foreach ($cities as $row) {
                $slug = pm_slug($row['nm'] ?? '');
                if ($state === 'uttar-pradesh' && $slug === $state) continue;
                if (!$slug || $slug === $city || pm_city_alias($state, $slug)
                    || !is_numeric($row['lat'] ?? null) || !is_numeric($row['lon'] ?? null)) continue;
                $dlat = deg2rad($row['lat'] - $origin['lat']);
                $dlon = deg2rad($row['lon'] - $origin['lon']);
                $a = sin($dlat / 2) ** 2 + cos(deg2rad($origin['lat'])) * cos(deg2rad($row['lat'])) * sin($dlon / 2) ** 2;
                $distance = 12742 * asin(min(1, sqrt($a)));
                $item = ['city' => $row['nm'], 'distance' => $distance, 'url' => site_url($slug . '-packers-movers-' . $state)];
                if ($distance > 0 && $distance <= 100) $nearby[$slug] = $item;
                if (pm_branch($slug, $state)) $offices[$slug] = $item;
            }
            $by_distance = static function ($a, $b) {
                return $a['distance'] <=> $b['distance'];
            };
            uasort($nearby, $by_distance);
            uasort($offices, $by_distance);
        }
        $offices = array_slice($offices, 0, 3, true);
        return [
            'nearby_places' => array_slice(array_diff_key($nearby, $offices), 0, 6, true),
            'other_offices' => $offices,
            'lat' => $origin['lat'] ?? null,
            'lon' => $origin['lon'] ?? null,
        ];
    }

    function city($state = 'Bihar', $city = 'Patna')
    {
        $this->load->helper('text');
        $state = str_replace("_", " ", $state);
        $state = ucwords(str_replace("-", " ", $state));
        $city = str_replace("_", " ", $city);
        $city = urldecode(ucwords(str_replace("-", " ", $city)));
        $state_slug = strtolower(str_replace(' ', '-', $state));
        $city_slug = strtolower(str_replace(' ', '-', $city));
        $this->load->helper('pm_city_lookup');
        if (isset(pm_locality_parents()[$state_slug])) {
            $this->local_city($state_slug, $city_slug);
            return;
        }
        if ($state_slug === 'uttar-pradesh' && $city_slug === $state_slug) {
            redirect('uttar-pradesh', 'location', 301);
            return;
        }
        $alias = pm_city_alias($state_slug, $city_slug);
        if ($alias) {
            redirect($alias . '-packers-movers-' . $state_slug, 'location', 301);
            return;
        }
        if (!preg_match('/^[a-z0-9-]+$/D', $state_slug)
            || !is_file(APPPATH . 'modules/packers_movers/views/data/' . $state_slug . '.php')
            || !pm_city_exists($city, $state_slug)) {
            echo Modules::run('home/error');
            return;
        }
        $preferred = pm_slug($city) . '-packers-movers-' . $state_slug;
        if (trim($this->uri->uri_string(), '/') !== $preferred) {
            redirect($preferred, 'location', 301);
            return;
        }
        $branches = pm_branch($city, $state_slug);
        $cities = $this->load_locations($state_slug);
        $locations = $this->nearby_locations($state_slug, $city_slug, $cities);
        $seo = $this->get_title($city, $state, $locations['nearby_places']);
        $statelink = $state_slug;
        $data = array(
            "city" => $city,
            "state" => $state,
            'cities' => $cities,
            'related_branch' => $branches,
            'place_name' => $seo['place'],
            'pickup_advice' => $seo['advice'],
            'img' => is_file(FCPATH . "assets/images/state/$statelink.webp")
                ? base_url("assets/images/state/$statelink.webp") : base_url('assets/images/about/vp_max_truck.webp'),
            "title" => $seo['title'],
            "description" => $seo['desc'],
            "keywords" => "packers and movers $city, home shifting, office relocation, safe packing, moving services",
            "module" => "packers_movers",
            "view_file" => "view_service",
        );
        $data = array_merge($data, $locations);
        // States where we have no branch: keep these thin pages out of the index so MP and branch cities get the crawl budget.
        if (pm_city_noindex($state_slug, $city)) {
            $data['noindex'] = true;
        }
        if(@$branches){
            $phn = substr(preg_replace('/\D/', '', $branches['phone']), -10);
            $data['phone'] = $phn;
            $data['phonehtml'] = "tel:+91$phn";
            $data['phone1'] = "+91$phn";
            $data['phonehtml1'] = "tel:+91$phn";
            $data['phone2'] = $phn;
            $data['phonehtml2'] = "tel:+91$phn";
            $data['address1'] = $branches['address'];
        }
        echo Modules::run('template/layout2', $data);
    }

    function local_city($parent_city, $locality)
    {
        $this->load->helper('text');

        $this->load->helper('pm_city_lookup');
        $parent_slug = pm_slug($parent_city);
        $locality_slug = pm_slug($locality);
        $primary_states = pm_locality_parents();
        if (!$locality_slug || !isset($primary_states[$parent_slug])) {
            echo Modules::run('home/error');
            return;
        }
        if ($parent_slug === 'nagpur' && $locality_slug === $parent_slug) {
            redirect('nagpur-packers-movers-maharashtra', 'location', 301);
            return;
        }
        $parent_city = ucwords(str_replace('-', ' ', $parent_slug));
        $areas = $this->load_locations($parent_slug);
        $selected = null;
        foreach ($areas as $area) {
            if (pm_slug($area['nm']) === $locality_slug) {
                $selected = $area;
                break;
            }
        }
        if (!$selected) {
            echo Modules::run('home/error');
            return;
        }
        $preferred = $parent_slug . '/' . $locality_slug;
        if ($this->uri->uri_string() !== $preferred) {
            redirect($preferred, 'location', 301);
            return;
        }
        $locality = $selected['nm'];
        $place = $locality_slug === $parent_slug ? $parent_city : "$locality, $parent_city";
        $branch = pm_branch($parent_city, $primary_states[$parent_slug] ?? '');
        $primary_url = $parent_slug === 'chandigarh'
            ? site_url('chandigarh/chandigarh')
            : site_url($parent_slug . '-packers-movers-' . $primary_states[$parent_slug]);
        $profile = $parent_slug === 'chandigarh' && $locality_slug === 'chandigarh'
            ? $this->get_title($parent_city, 'Chandigarh') : null;
        $title = "Packers and Movers in $place | VP Max";
        $access = [
            'indore/vijay-nagar' => 'Check the loading gate near AB Road and reserve the goods lift before pickup.',
            'indore/nipania' => 'Confirm the tower, service entrance and time slot for the goods lift.',
            'indore/super-corridor' => 'Share a pin for the gate of the new building and confirm when the keys will be ready.',
            'bhopal/mp-nagar' => 'Include the zone and office number. Check whether the vehicle needs a loading pass.',
            'bhopal/kolar-road' => 'Confirm the approach lane and measure staircase turns before moving large furniture.',
            'bhopal/arera-colony' => 'Share the block and house number and mark the entrance where the vehicle can stop.',
            'raipur/pandri' => 'For a shop move, agree on a collection time and label cartons by delivery stop.',
            'jabalpur/sadar' => 'Check where the truck can wait and ask about carrying charges from the entrance.',
            'pune/pimpri-chinchwad' => 'Confirm the society gate, goods lift slot and unloading hours at the new building.',
        ];
        $hint = $access[$preferred] ?? null;
        if (!$hint && preg_match('/\b(airport|station|terminal)\b/i', $locality)) {
            $hint = 'Confirm an accessible street address and loading point before arranging pickup.';
        } elseif (!$hint && preg_match('/\b(industrial|midc|business park|it park)\b/i', $locality)) {
            $hint = 'Check entry passes, vehicle height limits and loading bay hours for a workplace move.';
        } elseif (!$hint && preg_match('/\bsector\b/i', $locality)) {
            $hint = 'Include your block and plot or tower number. Confirm the gate for the moving vehicle.';
        }
        $description = $profile['desc'] ?? ($hint ? "Moving in $place? $hint Request a quote."
            : "Check pickup in $place. Plan vehicle access, packing and unloading, then request a quote for your moving date.");
        $data = array(
            'city' => $parent_city,
            'locality' => $locality,
            'locality_slug' => $locality_slug,
            'parent_slug' => $parent_slug,
            'state' => isset($primary_states[$parent_slug])
                ? ucwords(str_replace('-', ' ', $primary_states[$parent_slug]))
                : '',
            'primary_city_url' => $primary_url,
            'areas' => $areas,
            'selected_area' => $selected,
            'pickup_advice' => $profile['advice'] ?? $hint,
            'place' => $place,
            'related_branch' => $branch,
            'title' => $title,
            'description' => $description,
            'keywords' => "packers and movers in $locality, movers in $locality, local shifting in $locality $parent_city",
            'module' => 'packers_movers',
            'view_file' => 'local_city'
        );

        if ($branch) {
            $data['phone'] = $branch['phone'];
            $data['phonehtml'] = 'tel:+91' . substr(preg_replace('/\D/', '', $branch['phone']), -10);
            $data['address1'] = $branch['address'];
        }

        echo Modules::run('template/layout2', $data);
    }

    private function load_locations($parent_slug)
    {
        $data_file = APPPATH . 'modules/packers_movers/views/data/' . $parent_slug . '.php';
        if (!is_file($data_file)) {
            return array();
        }

        $cities = array();
        include $data_file;
        return is_array($cities) ? $cities : array();
    }
}
