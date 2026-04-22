<?php

class M_auth extends CI_Model {
    
    public function register($data)
    {
        return $this->db->insert('users', $data);
    }

    public function getByEmail($email)
    {
        return $this->db->get_where('users', ['email' => $email])->row();
    }
}