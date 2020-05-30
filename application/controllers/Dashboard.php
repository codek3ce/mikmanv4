<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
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

		if ( $this->routeros->connect($router->ip_mik, $router->port_mik, $router->username_mik, $router->password_mik) )
		{
			
			$datas = array(
				'identity' => $this->routeros->comm("/system/identity/print"), 
				'count_hotspot_active' => $this->routeros->comm("/ip/hotspot/active/print", array("count-only" => "")), 
				'count_dhcp_lease' => $this->routeros->comm("/ip/dhcp-server/lease/print", array("count-only" => "")), 
				'resource' => $this->routeros->comm("/system/resource/print"), 
				'healt' => $this->routeros->comm("/system/healt/print"), 
				'clock' => $this->routeros->comm("/system/clock/print"), 
			);

			$this->routeros->disconnect();
		}

		render_admin('dashboard/index', $datas);
	}
}
