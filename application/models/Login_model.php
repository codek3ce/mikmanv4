<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login_model extends CI_Model
{
   	function get_user($where = '')
    {
        return $this->db->query("SELECT * FROM tbl_user $where");
    }
}
