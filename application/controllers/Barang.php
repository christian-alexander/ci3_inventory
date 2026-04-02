<?php
class Barang extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Barang_model');
    }

    public function index() {
        $data['barang'] = $this->Barang_model->get_all();
        $this->load->view('layouts/header');
        $this->load->view('barang/index', $data);
        $this->load->view('layouts/footer');
    }

    public function tambah() {
        $this->load->view('layouts/header');
        $this->load->view('barang/tambah');
        $this->load->view('layouts/footer');
    }

    public function simpan() {
        $data = [
            'nama_barang' => $this->input->post('nama_barang'),
            'stok' => $this->input->post('stok'),
            'harga' => $this->input->post('harga')
        ];

        $this->Barang_model->insert($data);
        redirect('barang');
    }

    public function edit($id) {
        $data['barang'] = $this->Barang_model->get_by_id($id);
        $this->load->view('layouts/header');
        $this->load->view('barang/edit', $data);
        $this->load->view('layouts/footer');
    }

    public function update($id) {
        $data = [
            'nama_barang' => $this->input->post('nama_barang'),
            'stok' => $this->input->post('stok'),
            'harga' => $this->input->post('harga')
        ];

        $this->Barang_model->update($id, $data);
        redirect('barang');
    }

    public function delete($id) {
        $this->Barang_model->delete($id);
        redirect('barang');
    }
}