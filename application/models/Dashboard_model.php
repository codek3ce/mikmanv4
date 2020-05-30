<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    function get_router($where = '')
    {
        return $this->db->query("SELECT * FROM tbl_router $where");
    }

    function insert_data($table, $data)
    {
        return $this->db->insert($table, $data);
    }

    function update_data($table, $data, $where)
    {
        return $this->db->update($table, $data, $where);
    }

    function delete_data($table, $where)
    {
        return $this->db->delete($table, $where);
    }
}
