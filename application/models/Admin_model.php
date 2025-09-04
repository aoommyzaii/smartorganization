<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
class Admin_model extends CI_Model {

        public function insert_admin()
        {
                $data = array(
                'person_name' => $this->input->post('person_name'),
                'username' => $this->input->post('username'),
                'agreement' => $this->input->post('terms'),                
                'password' => sha1($this->input->post('password'))
                );
                $query=$this->db->insert('person',$data);
        }
        public function fetch_user_login($username,$password)
        {
                // echo '<pre>';
                // print_r($_POST);
                // echo '</pre>';
                // exit;

                $this->db->where('username',$username);
                $this->db->where('password',$password);
                $this->db->join('menu','menu.id_person=person.id_person');

                $query = $this->db->get('person');
                return $query->row();
        }
}

        








