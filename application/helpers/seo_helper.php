<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| SEO helper: one place for the branch list, city validation and
| indexing rules, shared by controllers, header and sitemap generator.
*/

/*
| Templated pages (non-branch city pages, from-to pages, city service pages)
| reuse the same text with only the city name swapped. Google treats that as
| scaled / doorway content, so they are served as "noindex, follow" and kept
| out of the sitemap. Set to TRUE only after these pages get unique content.
*/
if (!defined('SEO_INDEX_TEMPLATE_PAGES')) {
    define('SEO_INDEX_TEMPLATE_PAGES', FALSE);
}

if (!function_exists('seo_slug')) {
    function seo_slug($value)
    {
        $value = strtolower(trim((string) $value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);
        return trim($value, '-');
    }
}

if (!function_exists('seo_branches')) {
    /** Real branch offices. 'state' must match the state part of the city page URL. */
    function seo_branches()
    {
        return [
            ['city' => 'Ghaziabad', 'state' => 'Uttar Pradesh', 'contact_person' => 'Mr Pankaj Sir', 'address' => 'Office No. 088, Gaur City 1 Rd, Gaur City 1, Sector 4, Ghaziabad, Uttar Pradesh 201009', 'phone' => '9870104515'],
            ['city' => 'Pune', 'state' => 'Maharashtra', 'contact_person' => 'Pawan Choudhary', 'address' => 'House No.35,Niranjan Madhav Rd, Shaniwar Peth, Pune, Maharashtra 411030', 'phone' => '9671113460'],
            ['city' => 'Ahmedabad', 'state' => 'Gujarat', 'contact_person' => 'Mr Balwan Choudhary', 'address' => '6, sarvoday estate Narol, Ahmedabad - 382405', 'phone' => '09109083460'],
            ['city' => 'Gurgaon', 'state' => 'Haryana', 'contact_person' => 'Mr. Kuldeep Verma', 'address' => 'Shop No 3, Phase, 2, Carterpuri Rd, Block B, Sheetla Colony, Ashok Vihar Phase 2, Gurugram, 122001', 'phone' => '9034951515'],
            ['city' => 'Secunderabad', 'state' => 'Telangana', 'contact_person' => 'Mr Dusa Ram', 'address' => 'Plot No. 30 Kistamma Enclav Old Alwal Secunderabad', 'phone' => '9630263460'],
            ['city' => 'Surat', 'state' => 'Gujarat', 'contact_person' => 'KD Singh', 'address' => 'Plot No.49, Sai Nagar, Dindoli, Surat - 395009 (Gujarat)', 'phone' => '9729809807'],
            ['city' => 'Raipur', 'state' => 'Chhattisgarh', 'contact_person' => 'Mr Soni Ji', 'address' => 'Avanti Vihar Sector-2, Raipur-492001', 'phone' => '9630263460'],
            ['city' => 'Indore', 'state' => 'Madhya Pradesh', 'contact_person' => 'Pramod Kumar', 'address' => 'RH 517, Pink City Scheme No.78 Phase No.1 Indore 452010 (MP)', 'phone' => '9669453460'],
            ['city' => 'Katni', 'state' => 'Madhya Pradesh', 'contact_person' => 'Mr. PK Ranoliya', 'address' => 'Shop No 2, near SBI ATM, Jharra Tikuriya, Katni, Madhya Pradesh 483501', 'phone' => '09630483460'],
            ['city' => 'Bhopal', 'state' => 'Madhya Pradesh', 'contact_person' => 'Mr.PK', 'address' => 'Office No.542, Rajadhani Paras City Transport Nagar, Kokta Bhopal', 'phone' => '9630153460'],
            ['city' => 'Guwahati', 'state' => 'Assam', 'contact_person' => '', 'address' => 'Barush Road, Near Surya Tower, Ulubari, Guwahati, Assam-781007', 'phone' => '9630263460'],
            ['city' => 'Vadodara', 'state' => 'Gujarat', 'contact_person' => 'Mr. Arvind Sharma', 'address' => 'Sb 1 Rachna Avenues Opp Axis Bank Near Sundam Nagar Gotri, Vadodara, Gujarat-390021', 'phone' => '09993603460'],
            ['city' => 'Nagpur', 'state' => 'Maharashtra', 'contact_person' => 'Pawan Choudhary', 'address' => 'House No. 901, Plot No.44 Amravati Road Nagpur 440023', 'phone' => '+919671113460'],
            ['city' => 'Jaipur', 'state' => 'Rajasthan', 'contact_person' => 'Mr. Sarwan Ji', 'address' => 'Shop No-8 Yadav Bhawan Bhoora Patal Nagar Chitrakoot Behaend SBBBJ Jaipur', 'phone' => '9630263460'],
            ['city' => 'Chennai', 'state' => 'Tamil Nadu', 'contact_person' => '', 'address' => 'Basement Next to Alsa Mail, 150 Montieth Road, Egmore, Chennai, Tamilnadu-600008', 'phone' => '09109063460'],
            ['city' => 'Chandigarh', 'state' => 'Chandigarh', 'contact_person' => 'Mr.Amit Kumar', 'address' => 'Plot No. -15, Sector-26,Transport Nagar, Chandigarh -160101', 'phone' => '9289959515'],
            ['city' => 'Jabalpur', 'state' => 'Madhya Pradesh', 'contact_person' => 'Mr. Mohit Garg', 'address' => '1355, Kanchan Vihar, Vijay Nagar, Jabalpur, Raksha, Madhya Pradesh 482002', 'phone' => '09993603460'],
            ['city' => 'Bangalore', 'state' => 'Karnataka', 'contact_person' => 'Mr.Sandeep Kumar', 'address' => 'Sy.No.65/1, Heggadadevanapura Village, Dasanapura Hobli, Bangalore North Taluk - 562162', 'phone' => '9379005001'],
            ['city' => 'Noida', 'state' => 'Uttar Pradesh', 'contact_person' => 'Mr Ravi Kumar', 'address' => 'E-168, Near Sharma Transport, Sector-7, Noida, Uttar Pradesh- 201301', 'phone' => '9993983460'],
            ['city' => 'Lucknow', 'state' => 'Uttar Pradesh', 'contact_person' => 'Manoj Saini', 'address' => 'Shop No. 36, Indira Nagar, Lucknow, Uttar Pradesh-226016', 'phone' => '09630483460'],
            ['city' => 'Bahadurgarh', 'state' => 'Haryana', 'contact_person' => 'Mr. Kuldeep', 'address' => '422,Shiv Chowk, Kailash Colony. Near Shiv Mandir, Bahadurgarh, 125407', 'phone' => '9109063460'],
            ['city' => 'Bengaluru', 'state' => 'Karnataka', 'contact_person' => 'Mr Balwan Choudhary', 'address' => '670, 100 Feet Rd, Defence Colony, Indiranagar, Bengaluru, Karnataka 560038', 'phone' => '09630483460'],
            ['city' => 'Hyderabad', 'state' => 'Telangana', 'contact_person' => '', 'address' => 'Road No.13, nearby masjid e Rehmat, Zahara Nagar, Banjara Hills, Hyderabad, Telangana 500034', 'phone' => '09109063460'],
            ['city' => 'Chhatarpur', 'state' => 'Delhi', 'contact_person' => 'Jyoti', 'address' => 'Shop No 44, D-87, near Chattarpur Enclave, Chhatarpur Enclave Phase 2, Chattarpur Enclave, Chhatarpur, New Delhi, Delhi 110074', 'phone' => '09034951515'],
            ['city' => 'Damoh', 'state' => 'Madhya Pradesh', 'contact_person' => '', 'address' => 'Shop No 22, Rd, near SBI Bank, Naka, Killai, Jabalpur, Madhya Pradesh 470661', 'phone' => '09630483460'],
            ['city' => 'Gwalior', 'state' => 'Madhya Pradesh', 'contact_person' => 'Mr. Monesh Sharma', 'address' => 'Shop No. 8 City Center, Jiwaji University, Mahalgaon, Gwalior, Madhya Pradesh 474002', 'phone' => '09752383460'],
            ['city' => 'Delhi', 'state' => 'Delhi', 'contact_person' => 'KD Singh', 'address' => 'Shop.3 Old Mini Market Janpath Road New Delhi Code 110001', 'phone' => '9310951515'],
            ['city' => 'Tikamgarh', 'state' => 'Madhya Pradesh', 'contact_person' => 'Pk Singh', 'address' => 'Shop No. 11, State Bank, Kile Ka Maidan, near Anand Lodge, Tikamgarh, Madhya Pradesh 472001', 'phone' => '09993983460'],
            ['city' => 'Satna', 'state' => 'Madhya Pradesh', 'contact_person' => 'Pramod Kumar', 'address' => 'Office No. 022, Rajendra Nagar Rd, Rajendra Nagar, Satna, Madhya Pradesh 485001', 'phone' => '09752383460'],
            ['city' => 'Bina', 'state' => 'Madhya Pradesh', 'contact_person' => 'PK Singh', 'address' => 'Shop No. 5 Malkhedi Railway Station Rd, Chitrakoot, Bina, Madhya Pradesh 470113', 'phone' => '9109083460'],
            ['city' => 'Sagar', 'state' => 'Madhya Pradesh', 'contact_person' => 'Pramod Kumar', 'address' => 'Ground Floor, Shop 2, JL Institute Of Study Center, Tilak Ganj, Ward 14, Sagar, Madhya Pradesh 470002', 'phone' => '9630263460'],
            ['city' => 'Narsinghpur', 'state' => 'Madhya Pradesh', 'contact_person' => 'PK Singh', 'address' => 'Shop No. 5, Bariya Chouraha Main Road Rani Pipariya, Narsinghpur, Madhya Pradesh 487110', 'phone' => '09109083460'],
            ['city' => 'Rewa', 'state' => 'Madhya Pradesh', 'contact_person' => 'JP Sir', 'address' => 'Shop No. 41, Ground Floor Vidya Nagar Colony, Rewa, Madhya Pradesh 486001', 'phone' => '09752383460'],
            ['city' => 'Panna', 'state' => 'Madhya Pradesh', 'contact_person' => '', 'address' => 'Shop No. 341, Ground Floore Agra Mohalla, Panna, Madhya Pradesh 488001', 'phone' => '09993603460'],
            ['city' => 'Sehore', 'state' => 'Madhya Pradesh', 'contact_person' => '', 'address' => 'Office No. 011, Englishpura Main Rd, near Kotwali Chouraha, Sindhi Colony, Sehore, Madhya Pradesh 466001', 'phone' => '9993983460'],
            ['city' => 'Dharuhera', 'state' => 'Haryana', 'contact_person' => '', 'address' => 'Shop No. 73, Sector 6, Dharuhera, Haryana 123106', 'phone' => '09870104515'],
            ['city' => 'Narmadapuram', 'state' => 'Madhya Pradesh', 'contact_person' => '', 'address' => 'Office No. 2, Main, Babai Rd, Kalika Nagar, Narmadapuram, Madhya Pradesh 461001', 'phone' => '9109083460'],
            ['city' => 'Rohtak', 'state' => 'Haryana', 'contact_person' => '', 'address' => 'Shop No. 93 Sonipat Rd, Model Town, Rohtak, Haryana 124001', 'phone' => '09034999515'],
            ['city' => 'Shahpura', 'state' => 'Haryana', 'contact_person' => '', 'address' => 'Shop No.29, Sector 15 Part 2, Sector 15, Shahpura, Gurugram, Haryana 303103', 'phone' => '09034999515'],
            ['city' => 'Palwal', 'state' => 'Haryana', 'contact_person' => '', 'address' => 'Office No. 06, Committee Chowk Dharamshala, Minar Gate Area, Palwal, Haryana 121102', 'phone' => '9109063460'],
            ['city' => 'Jhajjar', 'state' => 'Haryana', 'contact_person' => '', 'address' => 'Shop No. 441, Ground Floore Bhatti Gate, Jhajjar, Jhajjarrural, Haryana 124103', 'phone' => '09870104515'],
            ['city' => 'Sohna', 'state' => 'Haryana', 'contact_person' => '', 'address' => 'Office No. 112 Ground Floor, Maharaja Agardsain Rd, Rajoria Nagar, Sohna, Sohna Rural, Haryana 122103', 'phone' => '9870104515'],
            ['city' => 'Rohini', 'state' => 'Delhi', 'contact_person' => '', 'address' => 'H1/39, H-1 Sector 16, Sector 16H, Rohini, Delhi, 110089', 'phone' => '9034999515'],
            ['city' => 'Hisar', 'state' => 'Haryana', 'contact_person' => '', 'address' => 'Shop No. 31, K41, Kaimri- Mangali Rd, Sector 15, PLA, Hisar, Haryana 125001', 'phone' => '09034999515'],
            ['city' => 'Patna', 'state' => 'Bihar', 'contact_person' => 'Nitin Kuma', 'address' => 'Shop. No.39, Singh Market, Cantt Road, near DRM OFFICE, Garikhana, Khagaul, Patna, Bihar 801503', 'phone' => '09109083460'],
            ['city' => 'Mumbai', 'state' => 'Maharashtra', 'contact_person' => 'Pawan Choudhary', 'address' => 'Shop No. A-5, Meherzin Society, 109, Wodehouse Rd, Mumbai, Maharashtra 400005', 'phone' => '+919671113460'],
            ['city' => 'Kolkata', 'state' => 'West Bengal', 'contact_person' => '', 'address' => 'Shop No. 783, Paddapukur, Ashutosh Mukherjee Rd, Jadubabur Bazar, Bhowanipore, Kolkata, West Bengal 700020', 'phone' => '09034921515'],
            ['city' => 'Shahdol', 'state' => 'Madhya Pradesh', 'contact_person' => '', 'address' => 'Office No. 033, Swami Vivekanand Complex, near Chaudhary Agency, Itwari Mohalla, Umaria, Shahdol, Madhya Pradesh 484001', 'phone' => '9993603460'],
            ['city' => 'Neemuch', 'state' => 'Madhya Pradesh', 'contact_person' => '', 'address' => 'Shop No. 13, Ward No. 28, Sanjavni Colony, Dr. Radhakrishnan Nagar, Vikas Nagar, Neemuch, Madhya Pradesh 458441', 'phone' => '9109083460'],
            ['city' => 'Dewas', 'state' => 'Madhya Pradesh', 'contact_person' => '', 'address' => 'Office No. 099 Ward, 25, Pathan Kuan, Sector 1, Gomti Nagar, Dewas, Madhya Pradesh 455001', 'phone' => '9685873460'],
            ['city' => 'Chhatarpur', 'state' => 'Delhi', 'contact_person' => '', 'address' => 'Shop No-44, D-87, Chhatarpur Enclave Phase 2, Chattarpur Enclave, Chhatarpur, New Delhi, Delhi 110074', 'phone' => '09034951515'],
            ['city' => 'Manesar', 'state' => 'Haryana', 'contact_person' => '', 'address' => 'Shop No 52, opposite Bal Bharti School, Sector 1, Manesar, Gurugram, Haryana 122052', 'phone' => '9870104515'],
            ['city' => 'Bhubaneswar', 'state' => 'Odisha', 'contact_person' => '', 'address' => 'Shop No. 441, Prasanti Vihar Rd, Prasanti Vihar, Patia, Bhubaneswar, Odisha 751024', 'phone' => '09993603460'],
            ['city' => 'Sagar', 'state' => 'Madhya Pradesh', 'contact_person' => 'Pramod Kumar', 'address' => 'Ground Floor, Shop 2, JL Institute Of Study Center, Tilak Ganj, Ward 14, Sagar, Madhya Pradesh 470002', 'phone' => '9630263460'],
            ['city' => 'Ujjain', 'state' => 'Madhya Pradesh', 'contact_person' => 'SK Singh', 'address' => 'Office No. 066, Dewas Rd, Rishi Nagar, Ujjain, Madhya Pradesh 456010', 'phone' => '9685873460'],
            ['city' => 'Gurugram', 'state' => 'Haryana', 'contact_person' => 'KD Singh', 'address' => 'Plot No. 5, Gali Number 1, near CRPF Camp Chowk, Shiv Vihar, Sector 12, Gurugram, Haryana 122001', 'phone' => '9870104515'],
            ['city' => 'khandwa', 'state' => 'Madhya Pradesh', 'contact_person' => '', 'address' => 'Office No. 11, Nehru Stadium, Civil Line, Khandwa, Madhya Pradesh 450001', 'phone' => '9630483460'],
        ];
    }
}

if (!function_exists('seo_find_branch')) {
    /** Branch for a city. When $state is given it must match the branch state too. */
    function seo_find_branch($city, $state = null)
    {
        foreach (seo_branches() as $branch) {
            if (strcasecmp($branch['city'], trim($city)) !== 0) {
                continue;
            }
            if ($state !== null && $state !== '' && seo_slug($branch['state']) !== seo_slug($state)) {
                continue;
            }
            return $branch;
        }
        return null;
    }
}

if (!function_exists('seo_is_branch_city')) {
    function seo_is_branch_city($city, $state = null)
    {
        return seo_find_branch($city, $state) !== null;
    }
}

if (!function_exists('seo_data_file_names')) {
    /** City/locality names (as slugs) listed in one packers_movers data file. */
    function seo_data_file_names($file_slug)
    {
        static $cache = [];
        $file_slug = seo_slug($file_slug);
        if (isset($cache[$file_slug])) {
            return $cache[$file_slug];
        }

        $names = [];
        $path = APPPATH . 'modules/packers_movers/views/data/' . $file_slug . '.php';
        if ($file_slug !== '' && is_file($path)) {
            $cities = [];
            include $path;
            if (is_array($cities)) {
                foreach ($cities as $row) {
                    $name = isset($row['nm']) ? $row['nm'] : (isset($row['city']) ? $row['city'] : '');
                    if ($name !== '') {
                        $names[seo_slug($name)] = true;
                    }
                }
            }
        }
        return $cache[$file_slug] = $names;
    }
}

if (!function_exists('seo_all_city_slugs')) {
    /** Every known city slug: all-India list, all state files and branch cities. */
    function seo_all_city_slugs()
    {
        static $all = null;
        if ($all !== null) {
            return $all;
        }

        $all = [];
        foreach (glob(APPPATH . 'modules/packers_movers/views/data/*.php') as $file) {
            $all += seo_data_file_names(basename($file, '.php'));
        }
        foreach (seo_branches() as $branch) {
            $all[seo_slug($branch['city'])] = true;
        }
        return $all;
    }
}

if (!function_exists('seo_city_exists')) {
    /**
     * TRUE when the city is a real place we list. With $state, the city must
     * be in that state's data file, in the all-India list for that state, or be
     * a branch in that state.
     */
    function seo_city_exists($city, $state = null)
    {
        $city_slug = seo_slug($city);
        if ($city_slug === '') {
            return false;
        }
        if ($state === null || $state === '') {
            $all = seo_all_city_slugs();
            return isset($all[$city_slug]);
        }

        $state_slug = seo_slug($state);
        $state_names = seo_data_file_names($state_slug);
        if (isset($state_names[$city_slug]) || seo_is_branch_city($city, $state)) {
            return true;
        }

        static $india = null;
        if ($india === null) {
            $india = [];
            $path = APPPATH . 'modules/packers_movers/views/data/cities.php';
            if (is_file($path)) {
                $cities = [];
                include $path;
                foreach ((array) $cities as $row) {
                    if (!empty($row['city']) && !empty($row['state'])) {
                        $india[seo_slug($row['state'])][seo_slug($row['city'])] = true;
                    }
                }
            }
        }
        return isset($india[$state_slug][$city_slug]);
    }
}

if (!function_exists('seo_template_robots')) {
    /** Robots value for templated pages: index only when the page is backed by a real branch. */
    function seo_template_robots($is_branch_page)
    {
        return ($is_branch_page || SEO_INDEX_TEMPLATE_PAGES) ? 'index, follow' : 'noindex, follow';
    }
}

if (!function_exists('seo_not_found')) {
    /** Render the site's own "page not found" page (same status as unknown URLs) and stop. */
    function seo_not_found()
    {
        echo Modules::run('home/error');
        exit;
    }
}
