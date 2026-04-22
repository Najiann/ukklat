<?php

class Auth extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_auth');
        $this->load->library('session');
        
    }

    public function register()
    {
        if ($this->input->post()) {
            $data = [
                'nama'              => $this->input->post('nama'),
                'email'             => $this->input->post('email'),
                'password'          => $this->input->post('password'),
                'role'              => 'pelanggan',
                'is_member'         => '0'
            ];

            $this->M_auth->register($data);
            redirect('auth/login');
        }
        $this->load->view('auth/register');
    }

    public function login()
    {
        if($this->input->post()) {
            $email = $this->input->post('email');
            $password = $this->input->post('password');

            $user = $this->M_auth->getByEmail($email);

            if ($user && $password == $user->password) {
                $this->session->set_userdata([
                    'id_user'           => $user->id_user,
                    'nama'              => $user->nama,
                    'email'             => $user->email,
                    'password'          => $user->password,
                    'role'              => $user->role,
                    'is_member'         => $user->is_member,
                    'logged_in'         => true
                ]);

                if ($user->role == 'admin'){
                    redirect('admin');
                } elseif ($user->role == 'mekanik') {
                    redirect('mekanik');
                } else {
                    redirect('user/dashboard');
                }
            } else {
                $this->session->set_flashdata('error', 'wisserorkabeh');
                redirect('auth/login');
            }
        }
        $this->load->view('auth/login');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}