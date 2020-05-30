<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('login_model');
        if($this->session->userdata('user_id') != null){
            redirect('welcome');
        }
    }

    public function index()
    {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required', array('required' => 'You must provide a %s.')
        );
        if ($this->form_validation->run() == FALSE)
        {
                $this->load->view('login');
        }
        else
        {
                $this->_login_process();
        }
    }

    private function _login_process()
    {

        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $query_user = $this->login_model->get_user("WHERE username='$username' AND password='$password'")->row();

        if($query_user != null)
        {
            $datas = [
                'user_id' => $query_user->id,
                'user_name' => $query_user->name_user,
            ];

            $this->session->set_userdata($datas);
            redirect('welcome/index');
        }
        else{
            $this->session->set_flashdata('message', 'Username or password invalide.');
            redirect('login/index');
        }
        
    }

}
