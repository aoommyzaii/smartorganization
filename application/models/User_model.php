<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
class User_model extends CI_Model {

        public function userdata($id_person)
        {
            $this->db->select('person.*,pr.person_prefix_name,s.person_sex_name,
            po.person_position_name,de.department_name,ds.department_sub_name');
            $this->db->where('person.id_person',$id_person);
            $this->db->join('menu', 'menu.id_person = person.id_person');
            $this->db->join('person_prefix pr', 'pr.person_prefix_id = person.person_prefix');
            $this->db->join('person_sex s', 's.person_sex_id = person.person_sex');
            $this->db->join('person_position po', 'po.person_position_id=person.person_sex');
            $this->db->join('department de', 'de.department_id=person.department');
            $this->db->join('department_sub ds', 'ds.department_sub_id=person.department_sub');
            $query = $this->db->get('person');
            if($query->num_rows() > 0){
                    $data = $query->row();
                    return $data;
            }
            return FALSE;
        }
        public function usermenu($id_person)
        {
            $this->db->where('p.id_person',$id_person);
            $this->db->join('menu m', 'm.id_person = p.id_person');
            $query = $this->db->get('person p');
            if($query->num_rows() > 0){
                    $data = $query->row();
                    return $data;
            }
            return FALSE;
        }
        public function usermenu1($person_username)
        {
            $this->db->where('p.username',$person_username);
            $this->db->join('menu m', 'm.username = p.username');
            $query = $this->db->get('person p');
            if($query->num_rows() > 0){
                    $data = $query->row();
                    return $data;
            }
            return FALSE;
        }
        public function update_profile($id_person)
        {
                $data = array(
                        'person_prefix' => $this->input->post('person_prefix'),
                        'person_name' => $this->input->post('person_name'),
                        'person_lastname' => $this->input->post('person_lastname'),
                        'person_sex' => $this->input->post('person_sex'),
                        'person_position' => $this->input->post('person_position'),
                        'department_sub' => $this->input->post('department_sub'),
                        'department_sub_phone' => $this->input->post('department_sub_phone'),
                        'person_email' => $this->input->post('person_email')
                );
                // die(print_r($data));
                $this->db->where('id_person', $id_person);
                $query = $this->db->update('person', $data);
        }
}