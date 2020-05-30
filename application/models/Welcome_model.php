<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome_model extends CI_Model
{
    function get_router($where = '')
    {
        return $this->db->query("SELECT * FROM tbl_router $where");
    }

    function get_router_session($where = '')
    {
        return $this->db->query("SELECT * FROM tbl_session $where");
    }

    function on_update_router_session($user_id, $router_id)
    {
        return $this->db->query("INSERT INTO tbl_session (user_id, router_id) VALUES ('$user_id', '$router_id') ON DUPLICATE KEY UPDATE router_id='$router_id'");
    }

    function delete_router($where = '')
    {
        return $this->db->query("DELETE FROM tbl_router $where");
    }

    function delete_router_session($where = '')
    {
        return $this->db->query("DELETE FROM tbl_session $where");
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
