<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Course_model extends CI_Model
{
    public function get_all()
    {
        return $this->db
            ->select('courses.*, careers.name AS career_name')
            ->join('careers', 'careers.id = courses.career_id')
            ->order_by('courses.code')
            ->get('courses')
            ->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('courses', array('id' => $id))->row_array();
    }

    public function insert($course)
    {
        return $this->db->insert('courses', $course);
    }

    public function update($id, $course)
    {
        return $this->db->where('id', $id)->update('courses', $course);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete('courses');
    }
}
