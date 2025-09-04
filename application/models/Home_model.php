<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
class Home_model extends CI_Model {

        public function query()
        {
                // $this->db->order_by('status', 'DESC');
                $this->db->order_by('id_table', 'ASC');
                $query = $this->db->get('tabel_reserve');
                return $query->result();

        }
        public function read($id_table){
                $this->db->where('id_table',$id_table);
                $query = $this->db->get('tabel_reserve');
                if($query->num_rows() > 0){
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function update()
        {
                $data = array(
                        'student_name' => $this->input->post('student_name'),
                        'num_phone' => $this->input->post('num_phone'),
                        'level_room' => $this->input->post('level_room'),
                        'status' => $this->input->post('status'),
                        'date_reserve' => date('Y-m-d'),
                        'time_reserve' => date('H:i:s')
                );
                // die(print_r($data));
                $this->db->where('id_table', $this->input->post('id_table'));
                $this->db->update('tabel_reserve', $data);
        }
}

        








