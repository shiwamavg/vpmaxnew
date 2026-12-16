<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Template extends MX_Controller 
{   
    
    function __construct()
    {
        parent::__construct();
        // Direct controller URLs can also reach pages that have public routes.
        if (!in_array($this->input->method(), ['get', 'head'], true)) return;
        $path = strtolower(trim($this->uri->uri_string(), '/'));
        $aliases = [
            'home' => '', 'home/index' => '', 'about' => 'about-us', 'about/index' => 'about-us',
            'about/privacy' => 'privacy-policy', 'privacy-and-policy' => 'privacy-policy',
            'about/payment' => 'payment-mode', 'payment-options' => 'payment-mode',
            'packers_movers' => 'our-location', 'packers_movers/index' => 'our-location',
            'packers_movers/state' => 'our-location', 'reviews/index' => 'reviews',
        ];
        if (isset($aliases[$path])) {
            $query = $this->input->server('QUERY_STRING');
            $destination = site_url($aliases[$path]);
            redirect($destination . ($query ? '?' . $query : ''), 'location', 301);
        }
    }

    public function layout1($data=array())
	{
        $data=array_merge($this->comp,$data);
	    $this->load->view('header',$data); 
		$this->load->view('navigation');
		$this->load->view('slider');
		$this->load->view('body');
		$this->load->view('footer');
	}
	
	public function layout2($data)
	{
	    $data=array_merge($this->comp,$data);
		$this->load->view('header',$data); 
		$this->load->view('navigation');
 		$this->load->view('body');
		$this->load->view('footer');
	}
	public function layout3($data)
	{
		$data=array_merge($this->comp,$data);
		$this->load->view('header_error',$data);
		$this->load->view('navigation');
		$this->load->view('body');
		$this->load->view('footer');
	}
	
}