<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		if($this->session->userdata('user_id') == null){
			redirect('login');
		}
		$this->load->model('dashboard_model');
	}	

	public function index()
	{
		$router_session_id = $this->session->userdata('router_session_id');
        $router = $this->dashboard_model->get_router("WHERE id='$router_session_id'")->row();

		$fsock = fsockopen($router->ip_mik, $router->port_mik, $errno, $errstr, 5);
		if (!$fsock) 
		{
			echo "connection_timeout";
		} 
		else 
		{

			if ( $this->routeros->connect($router->ip_mik, $router->port_mik, $router->username_mik, $router->password_mik) )
        	{
			
				// get system resource MikroTik
				$getresource = $this->routeros->comm("/system/resource/print");
				$resource = $getresource[0];

				// get routeboard info
				$getrouterboard = $this->routeros->comm("/system/routerboard/print");
				$routerboard = $getrouterboard[0];

				// get & counting hotspot users
				$countallusers = $this->routeros->comm("/ip/hotspot/user/print", array("count-only" => ""));

				// get & counting hotspot active
				$counthotspotactive = $this->routeros->comm("/ip/hotspot/active/print", array("count-only" => ""));

				$this->routeros->disconnect();
			
			}
			else
			{
				echo "username or password invalide";
			}
		}
		fclose($fsock);

		$data = array(
			'title' => 'Home',
			'resource' => $resource,
			'routerboard' => $routerboard,
			'countallusers' => $countallusers,
			'counthotspotactive' => $counthotspotactive,
			'css' => array(
			   base_url('bordash/vendors/dataTable/dataTables.min.css'),
            ),
            'js' => array(
                base_url('bordash/vendors/dataTable/jquery.dataTables.min.js'),
                base_url('bordash/vendors/dataTable/dataTables.bootstrap4.min.js'),
                base_url('bordash/vendors/dataTable/dataTables.responsive.min.js'),
            ),
		);

		$this->load->view('template/bordash/header_template', $data);
		$this->load->view('home/index', $data);
		$this->load->view('template/bordash/footer_template', $data);
	}

}
