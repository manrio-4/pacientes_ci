<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pacientes extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Paciente_model');
        $this->load->helper('url');
    }

    public function index() {
        $data['pacientes'] = $this->Paciente_model->get_all();
        $this->load->view('pacientes/index', $data);
    }

    public function crear() {
        $this->load->view('pacientes/crear');
    }

    public function guardar() {
        $data = [
            'nombre_completo' => $this->input->post('nombre_completo'),
            'diagnostico'     => $this->input->post('diagnostico'),
            'fecha_ingreso'   => $this->input->post('fecha_ingreso'),
        ];
        $this->Paciente_model->insert($data);
        redirect('pacientes');
    }

    public function editar($id) {
        $data['paciente'] = $this->Paciente_model->get_one($id);
        $this->load->view('pacientes/editar', $data);
    }

    public function actualizar($id) {
        $data = [
            'nombre_completo' => $this->input->post('nombre_completo'),
            'diagnostico'     => $this->input->post('diagnostico'),
            'fecha_ingreso'   => $this->input->post('fecha_ingreso'),
        ];
        $this->Paciente_model->update($id, $data);
        redirect('pacientes');
    }

    public function eliminar($id) {
        $this->Paciente_model->delete($id);
        redirect('pacientes');
    }
}