<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		if($this->session->userdata('user_id') == null){
			redirect('login');
		}
		$this->load->library('routerosLogin');
		$this->load->model('welcome_model');
	}

	public function index()
	{
		$user_id = $this->session->userdata('user_id');
		$session_active = $this->welcome_model->get_router_session("WHERE user_id='$user_id' LIMIT 1")->result_array();
		$data = array(
			'title' => 'Mikman',
			'get_router' => $this->welcome_model->get_router("WHERE id_user='$user_id'")->result(),
			'router_session_active' => $session_active[0]['router_id'],
			'css' => '',
            'js' => ''
		);
		$data['js_init'] = '';

		$this->load->view('template/bordash/header_template', $data);
		$this->load->view('welcome/index', $data);
		$this->load->view('template/bordash/footer_template', $data);
	}

	public function select_router($id = '')
	{
		$router = $this->welcome_model->get_router("WHERE id='$id'")->row();

		$fsock = @fsockopen($router->ip_mik, $router->port_mik, $errno, $errstr, 5);
		if (!$fsock) {
			$this->session->set_flashdata('connection_to_router', '<script>$(document).ready(function(){toastr.error("Connection timeout :(")});</script>');
			redirect('welcome/index');
		} else {

			if ( $this->routeroslogin->connect($router->ip_mik, $router->port_mik, $router->username_mik, $router->password_mik) )
        	{
        		
				$this->welcome_model->on_update_router_session($router->id_user, $router->id);
				$datas = [
		            'router_session_id' => $router->id,
		        ];
		        $this->session->set_userdata($datas);
				redirect('home');

			}else{
				$this->session->set_flashdata('connection_to_router', '<script>$(document).ready(function(){toastr.warning("Username or password invalide :(")});</script>');
				redirect('welcome/index');
			}
		}
		@fclose($fsock);
	}

	public function add_router()
	{

		$data = array(
			'title' => 'Mikman',
			'css' => array(
				base_url('bordash/vendors/form-wizard/jquery.steps.css'),
			),
            'js' => array(
				base_url('bordash/vendors/form-wizard/jquery.steps.min.js'),
			)
		);
		$data['js_init'] = "
		<script>
		$(document).ready(function(){
			$('#wizard1').steps({
				headerTag: 'h3',
				bodyTag: 'section',
				autoFocus: true,
				titleTemplate: '<span class=".'wizard-index'.">#index#</span> #title#'
			});
		});
		</script>
		";

		$this->load->view('template/bordash/header_template', $data);
		$this->load->view('welcome/add_router', $data);
		$this->load->view('template/bordash/footer_template', $data);

	}

	public function edit_router($id = null)
	{

		$data = array(
			'title' => 'Mikman',
			'router' => $this->welcome_model->get_router("WHERE id='$id'")->row(),
			'css' => array(
				base_url('bordash/vendors/form-wizard/jquery.steps.css'),
			),
            'js' => array(
				base_url('bordash/vendors/form-wizard/jquery.steps.min.js'),
			)
		);
		$data['js_init'] = "
		<script>
		$(document).ready(function(){
			$('#wizard1').steps({
				headerTag: 'h3',
				bodyTag: 'section',
				autoFocus: true,
				titleTemplate: '<span class=".'wizard-index'.">#index#</span> #title#'
			});
		});
		</script>
		";

		$this->load->view('template/bordash/header_template', $data);
		$this->load->view('welcome/edit_router', $data);
		$this->load->view('template/bordash/footer_template', $data);

	}

	public function process_router()
	{

		$editor = $this->input->post('editor');
		$router_id = $this->input->post('router_id');
		$ip_mik = $this->input->post('ip_mik');
        $port_mik = $this->input->post('port_mik');
        $username_mik = $this->input->post('username_mik');
        $password_mik = $this->input->post('password_mik');
        $dns_name_hotspot_mikrotik = $this->input->post('dns_name_hotspot_mikrotik');
        $interface_graph = $this->input->post('interface_graph');
        $company = $this->input->post('company');
        $address = $this->input->post('address');
        $phone = $this->input->post('phone');
        $currency = $this->input->post('currency');
        $cp_longitude = $this->input->post('cp_longitude');
        $cp_latitude = $this->input->post('cp_latitude');
        $telegram_token_id = $this->input->post('telegram_token_id');
        $telegram_chat_id = $this->input->post('telegram_chat_id');
        $userman_customer = $this->input->post('userman_customer');

        if($editor = 'yes')
        {

        	$data = array(
        		'id_user' => $this->session->userdata('user_id'),
        		'ip_mik' => $ip_mik,
        		'port_mik' => $port_mik, 
        		'username_mik' => $username_mik, 
        		'password_mik' => $password_mik, 
        		'dns_name_hotspot_mikrotik' => $dns_name_hotspot_mikrotik, 
        		'interface_graph' => $interface_graph, 
        		'company' => $company, 
        		'address' => $address, 
        		'phone' => $phone, 
        		'currency' => $currency, 
        		'cp_longitude' => $cp_longitude, 
        		'cp_latitude' => $cp_latitude, 
        		'telegram_token_id' => $telegram_token_id, 
        		'telegram_chat_id' => $telegram_chat_id, 
        		'create_at' => date("Y-m-d H:i:s"), 
        	);

        	$this->welcome_model->update_data('tbl_router', $data, array('id' => $router_id));
        	$this->session->set_flashdata('connection_to_router', '<script>$(document).ready(function(){toastr.error("Connection timeout :(")});</script>');
			redirect('welcome/index');

        }
        else
        {

        	$data = array(
        		'id' => $id,
        		'id_user' => $this->session->userdata('user_id'),
        		'ip_mik' => $ip_mik, 
        		'port_mik' => $port_mik, 
        		'username_mik' => $username_mik, 
        		'password_mik' => $password_mik, 
        		'dns_name_hotspot_mikrotik' => $dns_name_hotspot_mikrotik, 
        		'interface_graph' => $interface_graph, 
        		'company' => $company, 
        		'address' => $address, 
        		'phone' => $phone, 
        		'currency' => $currency, 
        		'cp_longitude' => $cp_longitude, 
        		'cp_latitude' => $cp_latitude, 
        		'telegram_token_id' => $telegram_token_id,  
        		'telegram_chat_id' => $telegram_chat_id, 
        		'create_at' => date("Y-m-d H:i:s"), 
        	);

        	$this->welcome_model->insert_data('tbl_router', $data);
        	$this->session->set_flashdata('connection_to_router', '<script>$(document).ready(function(){toastr.error("Connection timeout :(")});</script>');
			redirect('welcome/index');

        }

	}

	public function delete_router($id = null)
	{
		$this->welcome_model->delete_router("WHERE id='$id'");
		$this->welcome_model->delete_router_session("WHERE router_id='$id'");
		$this->session->set_flashdata('connection_to_router', '<script>$(document).ready(function(){toastr.error("Connection timeout :(")});</script>');
		redirect('welcome/index');
	}

}
