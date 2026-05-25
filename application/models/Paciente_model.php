<?php
defined('BASEPATH') OR exit('No acceso al codigo');

class Paciente_model extends CI_Model {
    private $tabla = 'pacientes';
    public function __construct() {
        parent::__construct();
    }

    // Obtener todos los pacientes
    public function get_all() {
        return $this->db->get($this->tabla)->result_array();
    }

    // Obtener un paciente por ID
    public function get_by_id($id) {
        return $this->db
                    ->where('id', $id)
                    ->get($this->tabla)
                    ->row_array();
    }

    // Insertar un nuevo paciente
    public function crear($data) {
        return $this->db->insert($this->tabla, $data);
    }

    // Actualizar un paciente existente
    public function actualizar($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->tabla, $data);
    }

    // Eliminar un paciente
    public function eliminar($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->tabla);
    }
}
?>