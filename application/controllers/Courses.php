<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Courses extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->form_validation->set_error_delimiters('<p class="error">', '</p>');
        $this->form_validation->set_message('required', 'El campo {field} es obligatorio.');
        $this->form_validation->set_message('max_length', 'El campo {field} no puede tener más de {param} caracteres.');
        $this->form_validation->set_message('is_unique', 'El {field} ya está registrado.');
        $this->form_validation->set_message('is_natural_no_zero', 'El campo {field} debe ser un número mayor a cero.');
        $this->form_validation->set_message('less_than_equal_to', 'El campo {field} no puede ser mayor a {param}.');
    }

    public function index()
    {
        $data['title'] = 'Cursos';
        $data['courses'] = $this->Course_model->get_all();
        $this->render('courses/index', $data);
    }

    public function create()
    {
        $this->set_rules(TRUE);

        if ($this->form_validation->run()) {
            $this->Course_model->insert($this->course_from_request());
            redirect('courses');
        }

        $data['title'] = 'Crear curso';
        $data['action'] = 'courses/create';
        $data['button'] = 'Crear curso';
        $data['course'] = array('name' => '', 'code' => '', 'career_id' => '', 'credits' => '', 'description' => '');
        $data['careers'] = $this->Career_model->get_all();
        $this->render('courses/form', $data);
    }

    public function edit($id = 0)
    {
        $course = $this->Course_model->get_by_id((int) $id);
        if (!$course) {
            show_404();
        }

        $this->set_rules($this->input->post('code') !== $course['code']);

        if ($this->form_validation->run()) {
            $this->Course_model->update($course['id'], $this->course_from_request());
            redirect('courses');
        }

        $data['title'] = 'Editar curso';
        $data['action'] = 'courses/edit/' . $course['id'];
        $data['button'] = 'Guardar cambios';
        $data['course'] = $course;
        $data['careers'] = $this->Career_model->get_all();
        $this->render('courses/form', $data);
    }

    public function delete($id = 0)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $this->Course_model->delete((int) $id);
        redirect('courses');
    }

    private function set_rules($check_unique_code)
    {
        $code_rules = 'trim|required|max_length[20]' . ($check_unique_code ? '|is_unique[courses.code]' : '');

        $this->form_validation->set_rules('name', 'nombre', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('code', 'código', $code_rules);
        $this->form_validation->set_rules('career_id', 'carrera', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('credits', 'créditos', 'required|is_natural_no_zero|less_than_equal_to[255]');
        $this->form_validation->set_rules('description', 'descripción', 'trim|max_length[1000]');
    }

    private function course_from_request()
    {
        return array(
            'name' => $this->input->post('name'),
            'code' => $this->input->post('code'),
            'career_id' => (int) $this->input->post('career_id'),
            'credits' => (int) $this->input->post('credits'),
            'description' => $this->input->post('description'),
        );
    }

    private function render($view, $data)
    {
        $this->load->view('templates/header', $data);
        $this->load->view($view, $data);
        $this->load->view('templates/footer');
    }
}
