<?php

class M_booking extends CI_Model {
    
    public function getByUser($id_user)
    {
        $this->db->select('booking.*, mekanik.nama as nama_mekanik');
        $this->db->from('booking');
        $this->db->join('users as mekanik','mekanik.id_user = booking.id_mekanik', 'left');
        $this->db->where('booking.id_user', $id_user);
        $this->db->order_by('booking.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function getById($id_booking)
    {
        return $this->db
                    ->where('id_booking', $id_booking)
                    ->get('booking')
                    ->row();
    }

    public function getWaiting()
    {
        return $this->db
                    ->where('status', 'waiting')
                    ->where('id_mekanik iS NULL')
                    ->order_by('tanggal_booking','ASC')
                    ->order_by('no_antrian', 'ASC')
                    ->get('booking')
                    ->result();
    }

    public function getByMekanik($id_mekanik)
    {
        return $this->db
                    ->where('id_mekanik', $id_mekanik)
                    ->where_in('status', ['waiting', 'progress'])
                    ->get('booking')
                    ->result();
    }

    public function getNextAntrian($tanggal)
    {
        $this->db->select_max('no_antrian');
        $this->db->where('tanggal_booking', $tanggal);
        $query = $this->db->get('booking');
        $row = $query->row();

        if($row->no_antrian == NULL) {
            return 1;
        } else{
            return $row->no_antrian + 1;
        }
        }

    public function insert($data)
    {
        return $this->db->insert('booking', $data);
    }

    public function update_status($id_booking, $status)
    {
        $this->db->where('id_booking', $id_booking);
        return $this->db->update('booking', ['status' => $status]);
    }   

    public function assignMekanik($id_booking, $id_mekanik)
    {
        $this->db->where('id_booking', $id_booking);
        return $this->db->update('booking', ['id_mekanik' => $id_mekanik]);
    }
}