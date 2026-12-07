<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class From_to extends MX_Controller
{
    function index($from_city = '', $to_city = '')
    {
        $this->load->helper('text');
        $this->load->helper('pm_city_lookup');
        if (!pm_city_exists($from_city) || !pm_city_exists($to_city)) {
            echo Modules::run('home/error');
            return;
        }

        $from_city = str_replace("_", " ", $from_city);
        $from_city = urldecode(ucwords(str_replace("-", " ", $from_city)));
        
        $to_city = str_replace("_", " ", $to_city);
        $to_city = urldecode(ucwords(str_replace("-", " ", $to_city)));

        $data = array(
            "from_city" => $from_city,
            "to_city" => $to_city,
            "title" => "Best Packers and Movers from $from_city to $to_city | " . $this->comp['company3'],
            "description" => "Hire top-rated packers and movers from $from_city to $to_city. " . $this->comp['company3'] . " offers reliable household shifting and vehicle transport services at affordable rates.",
            "keywords" => "packers and movers $from_city to $to_city, intercity shifting, home relocation, transport services",
            "noindex" => true, // unlimited templated combinations
            "module" => "from_to",
            "view_file" => "index",
        );
        echo Modules::run('template/layout2', $data);
    }
}
