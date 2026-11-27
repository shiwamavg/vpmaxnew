<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class From_to extends MX_Controller
{
    function index($from_city = '', $to_city = '')
    {
        $this->load->helper('text');
        
        $from_city = str_replace("_", " ", $from_city);
        $from_city = urldecode(ucwords(str_replace("-", " ", $from_city)));
        
        $to_city = str_replace("_", " ", $to_city);
        $to_city = urldecode(ucwords(str_replace("-", " ", $to_city)));

        // Both ends must be real places; "from-mars-to-moon" used to return an indexable page.
        if (!seo_city_exists($from_city) || !seo_city_exists($to_city)
            || strcasecmp($from_city, $to_city) === 0) {
            seo_not_found();
        }

        $data = array(
            "from_city" => $from_city,
            "to_city" => $to_city,
            "title" => "Best Packers and Movers from $from_city to $to_city | " . $this->comp['company3'],
            "description" => "Hire top-rated packers and movers from $from_city to $to_city. " . $this->comp['company3'] . " offers reliable household shifting and vehicle transport services at affordable rates.",
            "keywords" => "packers and movers $from_city to $to_city, intercity shifting, home relocation, transport services",
            // Route pages share one template, so they stay out of the index (see seo_helper.php).
            "robots" => seo_template_robots(false),
            "module" => "from_to",
            "view_file" => "index",
        );
        echo Modules::run('template/layout2', $data);
    }
}
