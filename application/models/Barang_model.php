<?php
class Barang_model extends CI_Model {

    public function get_all() {
        return $this->db->get('barang')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('barang', ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('barang', $data);
    }

    public function update($id, $data) {
        return $this->db->update('barang', $data, ['id' => $id]);
    }

    public function delete($id) {
        return $this->db->delete('barang', ['id' => $id]);
    }
}