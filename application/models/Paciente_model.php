<?php
class Paciente_model extends CI_Model {

    public function get_all() {
        return $this->db->get('pacientes')->result();
    }

    public function get_one($id) {
        return $this->db->get_where('pacientes', ['id' => $id])->row();
    }

    public function insert($data) {
        $this->db->insert('pacientes', $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('pacientes', $data);
    }

    public function delete($id) {
        $this->db->delete('pacientes', ['id' => $id]);
    }
}