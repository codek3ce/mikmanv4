<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Router extends CI_Controller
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
		
	}

	public function system_healt()
	{
		
	}


	public function hotspot_users()
	{
		$router_session_id = $this->session->userdata('router_session_id');
        $router = $this->dashboard_model->get_router("WHERE id='$router_session_id'")->row();

		$fsock = fsockopen($router->ip_mik, $router->port_mik, $errno, $errstr, 5);
		if (!$fsock) {
			echo "connection_timeout";
		} else {

			if ( $this->routeros->connect($router->ip_mik, $router->port_mik, $router->username_mik, $router->password_mik) )
        	{
			
				$response = $this->routeros->comm('/ip/hotspot/user/getall');

				$callback = array(
				    'draw' => 0,
				    'recordsTotal'=> count($response),
				    'recordsFiltered'=> count($response),
				    'data'=> $response ,
				);
				header('Content-Type: application/json');
				echo json_encode($callback);

				$this->routeros->disconnect();
			
			}else{
				echo "username or password invalide";
			}
		}
		fclose($fsock);
	}

	public function hotspot_user_profiles()
	{
		$router_session_id = $this->session->userdata('router_session_id');
        $router = $this->dashboard_model->get_router("WHERE id='$router_session_id'")->row();

		$fsock = fsockopen($router->ip_mik, $router->port_mik, $errno, $errstr, 5);
		if (!$fsock) {
			echo "connection_timeout";
		} else {

			if ( $this->routeros->connect($router->ip_mik, $router->port_mik, $router->username_mik, $router->password_mik) )
        	{
			
				$response = $this->routeros->comm('/ip/hotspot/user/profile/getall');

				$callback = array(
				    'draw' => 0,
				    'recordsTotal'=> count($response),
				    'recordsFiltered'=> count($response),
				    'data'=> $response ,
				);
				header('Content-Type: application/json');
				echo json_encode($callback);

				$this->routeros->disconnect();
			
			}else{
				echo "username or password invalide";
			}
		}
		fclose($fsock);
	}

}
