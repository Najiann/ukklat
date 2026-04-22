<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Cek login
        if(!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Cek role harus admin
        if($this->session->userdata('role') != 'admin') {
            redirect('auth/login');
        }
        
        // Load model
        $this->load->model('M_admin');
        $this->load->model('M_booking');
        $this->load->model('M_user');
    }

    // ========== DASHBOARD ADMIN ==========
    public function index() {
        // Ambil semua booking yang masih waiting dan belum ada mekanik
        $data['bookings'] = $this->M_booking->getWaiting();
        
        // Ambil semua mekanik (untuk dropdown assign)
        $data['mekanik'] = $this->M_user->getByRole('mekanik');
        
        // Ambil semua user (untuk dikelola)
        $data['users'] = $this->M_user->getAll();
        
        $this->load->view('admin/dashboard', $data);
    }

    // ========== ASSIGN MEKANIK KE BOOKING ==========
    public function assign() {
        $id_booking = $this->input->post('id_booking');
        $id_mekanik = $this->input->post('id_mekanik');
        
        $this->M_booking->assignMekanik($id_booking, $id_mekanik);
        
        $this->session->set_flashdata('success', 'Mekanik berhasil ditugaskan');
        redirect('admin');
    }

    // ========== HAPUS USER ==========
    public function delete_user($id_user) {
        $this->M_user->delete($id_user);
        
        $this->session->set_flashdata('success', 'User berhasil dihapus');
        redirect('admin');
    }
    
    // ========== JADIKAN MEMBER / CABUT MEMBER ==========
    public function toggle_member($id_user) {
        $user = $this->M_user->get_by_id($id_user);
        
        if($user->is_member == 1) {
            $this->M_user->update($id_user, ['is_member' => 0]);
            $this->session->set_flashdata('success', 'Status member dicabut');
        } else {
            $this->M_user->update($id_user, ['is_member' => 1]);
            $this->session->set_flashdata('success', 'User menjadi member');
        }
        
        redirect('admin');
    }
}