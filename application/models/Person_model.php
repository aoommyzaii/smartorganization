<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Person_model extends CI_Model
{

        public function data_person_list()
        {
                $this->db->select('a.*,b.person_position_name,c.person_prefix_name,d.person_sex_name,e.department_sub_name');
                $this->db->join('person_position b','b.person_position_id = a.person_position','left');
                $this->db->join('person_prefix c','c.person_prefix_id = a.person_prefix','left');
                $this->db->join('person_sex d','d.person_sex_id = a.person_sex','left');
                $this->db->join('department_sub e','e.department_sub_id = a.department_sub','left');
                $this->db->order_by('a.id_person', 'ASC');
                $query = $this->db->get('person a');
                return $query->result();
        }
        public function get_dataequipment($equipment_id)
        {
                $this->db->select('n.*,g.equipment_group_id,g.equipment_group_name,t.equipment_type_id,t.equipment_type_name,s.equipment_subunit_id,s.equipment_subunit_name,p.equipment_packingunit_id,p.equipment_packingunit_name');
                $this->db->where('n.equipment_id', $equipment_id);
                $this->db->join('equipment_group g', 'g.equipment_group_id=n.equipment_group');
                $this->db->join('equipment_type t', 't.equipment_type_id=n.equipment_type');
                $this->db->join('equipment_subunit s', 's.equipment_subunit_id=n.equipment_subunit');
                $this->db->join('equipment_packingunit p', 'p.equipment_packingunit_id=n.equipment_packingunit');
                $query = $this->db->get('equipment_num n');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }

//QUERY บุคลากร
        public function insert_person()
        {
                $data = array(
                'username' => $this->input->post('person_email'),
                'person_email' => $this->input->post('person_email'),
                'password' => sha1($this->input->post('password')),
                'person_prefix' => $this->input->post('person_prefix'),
                'person_name' => $this->input->post('person_name'),
                'person_lastname' => $this->input->post('person_lastname'),
                'person_sex' => $this->input->post('person_sex'),
                'person_position' => $this->input->post('person_position'),
                'department' => '1',
                'department_sub' => $this->input->post('department_sub'),
                'department_sub_phone' => $this->input->post('department_sub_phone'),
                'agreement' => 'agree',
                'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $query=$this->db->insert('person',$data);
        }
        public function insert_person_menu()
        {
                $data = array(
                // 'username' => $this->input->post('person_email'),
                'menu_1' => $this->input->post('menu_1'),
                'menu_2' => $this->input->post('menu_2')
                );
                // die(print_r($data));
                $query=$this->db->insert('menu',$data);
        }
        public function update_profile()
        {
                $data = array(
                        'person_prefix' => $this->input->post('person_prefix'),
                        'person_name' => $this->input->post('person_name'),
                        'person_lastname' => $this->input->post('person_lastname'),
                        'person_sex' => $this->input->post('person_sex'),
                        'person_position' => $this->input->post('person_position'),
                        'department_sub' => $this->input->post('department_sub'),
                        'department_sub_phone' => $this->input->post('department_sub_phone'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('id_person', $this->input->post('id_person'));
                $query = $this->db->update('person', $data);
        }
        public function update_menu()
        {
                $data = array(
                        'menu_1' => $this->input->post('menu_1'),
                        'menu_2' => $this->input->post('menu_2')
                );
                // die(print_r($data));
                $this->db->where('id_person', $this->input->post('id_person'));
                $query = $this->db->update('menu', $data);
        }
        
//QUERY คำนำหน้า ----------------------------------------------------------------------------------------------
        public function data_prefix_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.person_prefix_id', 'ASC');
                $query = $this->db->get('person_prefix a');
                return $query->result();
        }
        public function data_prefix($person_prefix_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.person_prefix_id', $person_prefix_id);
                $this->db->order_by('a.person_prefix_id', 'ASC');
                $query = $this->db->get('person_prefix a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_prefix()
        {
                $data = array(
                        'person_prefix_name' => $this->input->post('person_prefix_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('person_prefix', $data);

        }
        public function update_prefix()
        {
                $data = array(
                        'person_prefix_name' => $this->input->post('person_prefix_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('person_prefix_id', $this->input->post('person_prefix_id'));
                $query = $this->db->update('person_prefix', $data);

        }

//QUERY เพศ ----------------------------------------------------------------------------------------------
        public function data_sex_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.person_sex_id', 'ASC');
                $query = $this->db->get('person_sex a');
                return $query->result();
        }
        public function data_sex($person_sex_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.person_sex_id', $person_sex_id);
                $this->db->order_by('a.person_sex_id', 'ASC');
                $query = $this->db->get('person_sex a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_sex()
        {
                $data = array(
                        'person_sex_name' => $this->input->post('person_sex_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('person_sex', $data);

        }
        public function update_sex()
        {
                $data = array(
                        'person_sex_name' => $this->input->post('person_sex_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('person_sex_id', $this->input->post('person_sex_id'));
                $query = $this->db->update('person_sex', $data);

        }

//QUERY ตำแหน่ง ----------------------------------------------------------------------------------------------
         public function data_position_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.person_position_id', 'ASC');
                $query = $this->db->get('person_position a');
                return $query->result();
        }
        public function data_position($person_position_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.person_position_id', $person_position_id);
                $this->db->order_by('a.person_position_id', 'ASC');
                $query = $this->db->get('person_position a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_position()
        {
                $data = array(
                        'person_position_name' => $this->input->post('person_position_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('person_position', $data);

        }
        public function update_position()
        {
                $data = array(
                        'person_position_name' => $this->input->post('person_position_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('person_position_id', $this->input->post('person_position_id'));
                $query = $this->db->update('person_position', $data);

        }

//QUERY หน่วยงาน / แผนก ----------------------------------------------------------------------------------------------
         public function data_department_sub_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.department_sub_id', 'ASC');
                $query = $this->db->get('department_sub a');
                return $query->result();
        }
        public function data_department_sub($department_sub_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.department_sub_id', $department_sub_id);
                $this->db->order_by('a.department_sub_id', 'ASC');
                $query = $this->db->get('department_sub a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_department_sub()
        {
                $data = array(
                        'department_sub_name' => $this->input->post('department_sub_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('department_sub', $data);

        }
        public function update_department_sub()
        {
                $data = array(
                        'department_sub_name' => $this->input->post('department_sub_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('department_sub_id', $this->input->post('department_sub_id'));
                $query = $this->db->update('department_sub', $data);

        }
}
