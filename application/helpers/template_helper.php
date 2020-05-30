<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('render_super')) {
    function render_super($view, $data)
    {
        $ci = &get_instance();
        $ci->load->view('template/super/header', $data);
        $ci->load->view($view, $data);
        $ci->load->view('template/super/footer');
    }
}

if (!function_exists('render_admin')) {
    function render_admin($view, $data)
    {
        $ci = &get_instance();
        $ci->load->view('template/admin/header', $data);
        $ci->load->view($view, $data);
        $ci->load->view('template/admin/footer');
    }
}

if (!function_exists('render_member')) {
    function render_member($view, $data)
    {
        $ci = &get_instance();
        $ci->load->view('template/member/header', $data);
        $ci->load->view($view, $data);
        $ci->load->view('template/member/footer');
    }
}
/* End of file Template.php */
/* Location: ./system/application/libraries/Template.php */
