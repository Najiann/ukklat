<?php
class M_user extends CI_Model {
    
    public function getById($id_user)
    {
        return $this->db
                    ->where('id_user', $id_user)
                    ->get('users')
                    ->row();
    }

    public function getAll()
    {
        return $this->db->get('users')->result();
    }

    public function update($id_user, $data)
    {
        $this->db->where('id_user', $id_user);
        return $this->db->update('users', $data);
    }
    
    // TAMBAH INI (opsional tapi berguna)
    public function getByRole($role)
    {
        return $this->db
                    ->where('role', $role)
                    ->get('users')
                    ->result();
    }
    
    // TAMBAH INI (buat delete user)
    public function delete($id_user)
    {
        return $this->db->delete('users', ['id_user' => $id_user]);
    }
}