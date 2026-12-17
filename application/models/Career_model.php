<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Career_model extends CI_Model
{
    public function get_all()
    {
        return $this->db->order_by('id')->get('careers')->result_array();
    }
}
