<?php

class User extends CI_Controller {
    public function __construct() 
    {
        parent::__construct();

        if(!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }

        if($this->session->userdata('role') != 'pelanggan') {
            redirect('auth/login');
        }

        $this->load->model('M_auth');
        $this->load->model('M_booking');
        $this->load->model('M_user');
    }

    public function dashboard()
    {
        $id_user = $this->session->userdata('id_user');

        $data['booking'] = $this->M_booking->getByUser($id_user);
        $data['user'] = $this->M_user->getById($id_user);
        $this->load->view('user/dashboard', $data);
    }

    public function booking()
    {
        $this->load->view('user/booking_form');
    }

    public function do_booking()
    {
        $tanggal = $this->input->post('tanggal_booking');

        // antrian
        $next_antrian = $this->M_booking->getNextAntrian($tanggal);

        $data = array(
            'id_user'                       => $this->session->userdata('id_user'),
            'perangkat'                     => $this->input->post('perangkat'),
            'device_type'                   => $this->input->post('device_type'),
            'keluhan'                       => $this->input->post('keluhan'),
            'tanggal_booking'               => $tanggal,
            'no_antrian'                    => $next_antrian,
            'status'                        => 'waiting',
            'created_at'                    => date('Y-m-d H:i:s')
        );

        $this->M_booking->insert($data);
        $this->session->set_flashdata('success','berhasil!! no antrian: ' . $next_antrian);
        redirect('user/dashboard');
    }
}