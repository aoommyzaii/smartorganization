<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Supply_setting_model extends CI_Model
{

        // public function data_person_list()
        // {
        //         $this->db->select('a.*,b.person_position_name,c.person_prefix_name,d.person_sex_name,e.department_sub_name');
        //         $this->db->join('person_position b','b.person_position_id = a.person_position','left');
        //         $this->db->join('person_prefix c','c.person_prefix_id = a.person_prefix','left');
        //         $this->db->join('person_sex d','d.person_sex_id = a.person_sex','left');
        //         $this->db->join('department_sub e','e.department_sub_id = a.department_sub','left');
        //         $this->db->order_by('a.id_person', 'ASC');
        //         $query = $this->db->get('person a');
        //         return $query->result();
        // }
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
        //QUERY อาคาร ----------------------------------------------------------------------------------------------
        public function data_building_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.building_id', 'ASC');
                $query = $this->db->get('building a');
                return $query->result();
        }
        public function data_building($building_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.building_id', $building_id);
                $this->db->order_by('a.building_id', 'ASC');
                $query = $this->db->get('building a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_building()
        {
                $data = array(
                        'building_name' => $this->input->post('building_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('building', $data);
        }
        public function update_building()
        {
                $data = array(
                        'building_name' => $this->input->post('building_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('building_id', $this->input->post('building_id'));
                $query = $this->db->update('building', $data);
        }

        //QUERY ชั้น ----------------------------------------------------------------------------------------------
        public function data_building_floor_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.building_floor_id', 'ASC');
                $query = $this->db->get('building_floor a');
                return $query->result();
        }
        public function data_building_floor($building_floor_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.building_floor_id', $building_floor_id);
                $this->db->order_by('a.building_floor_id', 'ASC');
                $query = $this->db->get('building_floor a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_building_floor()
        {
                $data = array(
                        'building_floor_name' => $this->input->post('building_floor_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('building_floor', $data);
        }
        public function update_building_floor()
        {
                $data = array(
                        'building_floor_name' => $this->input->post('building_floor_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('building_floor_id', $this->input->post('building_floor_id'));
                $query = $this->db->update('building_floor', $data);
        }

        //QUERY ปีงบประมาณ ----------------------------------------------------------------------------------------------
        public function data_fiscal_year_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.fiscal_year_id', 'ASC');
                $query = $this->db->get('fiscal_year a');
                return $query->result();
        }
        public function data_fiscal_year($fiscal_year_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.fiscal_year_id', $fiscal_year_id);
                $this->db->order_by('a.fiscal_year_id', 'ASC');
                $query = $this->db->get('fiscal_year a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_fiscal_year()
        {
                $data = array(
                        'fiscal_year_name' => $this->input->post('fiscal_year_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('fiscal_year', $data);
        }
        public function update_fiscal_year()
        {
                $data = array(
                        'fiscal_year_name' => $this->input->post('fiscal_year_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('fiscal_year_id', $this->input->post('fiscal_year_id'));
                $query = $this->db->update('fiscal_year', $data);
        }

        //QUERY ขนาด -----------------------------------------------------------------------------------------------------
        public function data_equipment_size_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_size_id', 'ASC');
                $query = $this->db->get('equipment_size a');
                return $query->result();
        }
        public function data_equipment_size($equipment_size_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_size_id', $equipment_size_id);
                $this->db->order_by('a.equipment_size_id', 'ASC');
                $query = $this->db->get('equipment_size a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_size()
        {
                $data = array(
                        'equipment_size_name' => $this->input->post('equipment_size_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_size', $data);
        }
        public function update_equipment_size()
        {
                $data = array(
                        'equipment_size_name' => $this->input->post('equipment_size_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_size_id', $this->input->post('equipment_size_id'));
                $query = $this->db->update('equipment_size', $data);
        }

        //QUERY ยี่ห้อ / แบรนด์ -----------------------------------------------------------------------------------------------------
        public function data_equipment_brand_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_brand_id', 'ASC');
                $query = $this->db->get('equipment_brand a');
                return $query->result();
        }
        public function data_equipment_brand($equipment_brand_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_brand_id', $equipment_brand_id);
                $this->db->order_by('a.equipment_brand_id', 'ASC');
                $query = $this->db->get('equipment_brand a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_brand()
        {
                $data = array(
                        'equipment_brand_name' => $this->input->post('equipment_brand_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_brand', $data);
        }
        public function update_equipment_brand()
        {
                $data = array(
                        'equipment_brand_name' => $this->input->post('equipment_brand_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_brand_id', $this->input->post('equipment_brand_id'));
                $query = $this->db->update('equipment_brand', $data);
        }

        //QUERY รุ่น -----------------------------------------------------------------------------------------------------
        public function data_equipment_model_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_model_id', 'ASC');
                $query = $this->db->get('equipment_model a');
                return $query->result();
        }
        public function data_equipment_model($equipment_model_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_model_id', $equipment_model_id);
                $this->db->order_by('a.equipment_model_id', 'ASC');
                $query = $this->db->get('equipment_model a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_model()
        {
                $data = array(
                        'equipment_model_name' => $this->input->post('equipment_model_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_model', $data);
        }
        public function update_equipment_model()
        {
                $data = array(
                        'equipment_model_name' => $this->input->post('equipment_model_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_model_id', $this->input->post('equipment_model_id'));
                $query = $this->db->update('equipment_model', $data);
        }

        //QUERY สี -----------------------------------------------------------------------------------------------------
        public function data_equipment_color_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_color_id', 'ASC');
                $query = $this->db->get('equipment_color a');
                return $query->result();
        }
        public function data_equipment_color($equipment_model_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_color_id', $equipment_model_id);
                $this->db->order_by('a.equipment_color_id', 'ASC');
                $query = $this->db->get('equipment_color a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_color()
        {
                $data = array(
                        'equipment_color_name' => $this->input->post('equipment_color_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_color', $data);
        }
        public function update_equipment_color()
        {
                $data = array(
                        'equipment_color_name' => $this->input->post('equipment_color_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_color_id', $this->input->post('equipment_color_id'));
                $query = $this->db->update('equipment_color', $data);
        }

        //QUERY ผู้จำหน่าย -----------------------------------------------------------------------------------------------------
        public function data_equipment_dealer_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_dealer_id', 'ASC');
                $query = $this->db->get('equipment_dealer a');
                return $query->result();
        }
        public function data_equipment_dealer($equipment_dealer_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_dealer_id', $equipment_dealer_id);
                $this->db->order_by('a.equipment_dealer_id', 'ASC');
                $query = $this->db->get('equipment_dealer a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_dealer()
        {
                $data = array(
                        'equipment_dealer_name' => $this->input->post('equipment_dealer_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_dealer', $data);
        }
        public function update_equipment_dealer()
        {
                $data = array(
                        'equipment_dealer_name' => $this->input->post('equipment_dealer_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_dealer_id', $this->input->post('equipment_dealer_id'));
                $query = $this->db->update('equipment_dealer', $data);
        }

        //QUERY หน่วยนับ / หน่วยบรรจุ -----------------------------------------------------------------------------------------------------
        public function data_equipment_packing_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_packingunit_id', 'ASC');
                $query = $this->db->get('equipment_packingunit a');
                return $query->result();
        }
        public function data_equipment_packing($equipment_packingunit_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_packingunit_id', $equipment_packingunit_id);
                $this->db->order_by('a.equipment_packingunit_id', 'ASC');
                $query = $this->db->get('equipment_packingunit a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_packing()
        {
                $data = array(
                        'equipment_packingunit_name' => $this->input->post('equipment_packingunit_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_packingunit', $data);
        }
        public function update_equipment_packing()
        {
                $data = array(
                        'equipment_packingunit_name' => $this->input->post('equipment_packingunit_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_packingunit_id', $this->input->post('equipment_packingunit_id'));
                $query = $this->db->update('equipment_packingunit', $data);
        }

        //QUERY หน่วยย่อย -----------------------------------------------------------------------------------------------------
        public function data_equipment_subunit_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_subunit_id', 'ASC');
                $query = $this->db->get('equipment_subunit a');
                return $query->result();
        }
        public function data_equipment_subunit($equipment_subunit_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_subunit_id', $equipment_subunit_id);
                $this->db->order_by('a.equipment_subunit_id', 'ASC');
                $query = $this->db->get('equipment_subunit a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_subunit()
        {
                $data = array(
                        'equipment_subunit_name' => $this->input->post('equipment_subunit_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_subunit', $data);
        }
        public function update_equipment_subunit()
        {
                $data = array(
                        'equipment_subunit_name' => $this->input->post('equipment_subunit_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_subunit_id', $this->input->post('equipment_subunit_id'));
                $query = $this->db->update('equipment_subunit', $data);
        }

        //QUERY หน่วยงานที่รับโอน -----------------------------------------------------------------------------------------------------
        public function data_equipment_departtransfer_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_depart_transfer_id', 'ASC');
                $query = $this->db->get('equipment_depart_transfer a');
                return $query->result();
        }
        public function data_equipment_departtransfer($equipment_depart_transfer_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_depart_transfer_id', $equipment_depart_transfer_id);
                $this->db->order_by('a.equipment_depart_transfer_id', 'ASC');
                $query = $this->db->get('equipment_depart_transfer a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_departtransfer()
        {
                $data = array(
                        'equipment_depart_transfer_name' => $this->input->post('equipment_depart_transfer_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_depart_transfer', $data);
        }
        public function update_equipment_departtransfer()
        {
                $data = array(
                        'equipment_depart_transfer_name' => $this->input->post('equipment_depart_transfer_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_depart_transfer_id', $this->input->post('equipment_depart_transfer_id'));
                $query = $this->db->update('equipment_depart_transfer', $data);
        }

        //QUERY หมวดพัสดุ -----------------------------------------------------------------------------------------------------
        public function data_equipment_group_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_group_id', 'ASC');
                $query = $this->db->get('equipment_group a');
                return $query->result();
        }
        public function data_equipment_group($equipment_group_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_group_id', $equipment_group_id);
                $this->db->order_by('a.equipment_group_id', 'ASC');
                $query = $this->db->get('equipment_group a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_group()
        {
                $data = array(
                        'equipment_group_name' => $this->input->post('equipment_group_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_group', $data);
        }
        public function update_equipment_group()
        {
                $data = array(
                        'equipment_group_name' => $this->input->post('equipment_group_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_group_id', $this->input->post('equipment_group_id'));
                $query = $this->db->update('equipment_group', $data);
        }

        //QUERY วิธีการได้มา -----------------------------------------------------------------------------------------------------
        public function data_equipment_origin_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_origin_id', 'ASC');
                $query = $this->db->get('equipment_origin a');
                return $query->result();
        }
        public function data_equipment_origin($equipment_origin_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_origin_id', $equipment_origin_id);
                $this->db->order_by('a.equipment_origin_id', 'ASC');
                $query = $this->db->get('equipment_origin a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_origin()
        {
                $data = array(
                        'equipment_origin_name' => $this->input->post('equipment_origin_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_origin', $data);
        }
        public function update_equipment_origin()
        {
                $data = array(
                        'equipment_origin_name' => $this->input->post('equipment_origin_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_origin_id', $this->input->post('equipment_origin_id'));
                $query = $this->db->update('equipment_origin', $data);
        }

        //QUERY ประเภทครุภัณฑ์ -----------------------------------------------------------------------------------------------------
        public function data_equipment_type_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_type_id', 'ASC');
                $query = $this->db->get('equipment_type a');
                return $query->result();
        }
        public function data_equipment_type($equipment_type_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_type_id', $equipment_type_id);
                $this->db->order_by('a.equipment_type_id', 'ASC');
                $query = $this->db->get('equipment_type a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_type()
        {
                $data = array(
                        'equipment_type_name' => $this->input->post('equipment_type_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_type', $data);
        }
        public function update_equipment_type()
        {
                $data = array(
                        'equipment_type_name' => $this->input->post('equipment_type_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_type_id', $this->input->post('equipment_type_id'));
                $query = $this->db->update('equipment_type', $data);
        }

        //QUERY การจัดชื้อ -----------------------------------------------------------------------------------------------------
        public function data_equipment_typebuy_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_typebuy_id', 'ASC');
                $query = $this->db->get('equipment_typebuy a');
                return $query->result();
        }
        public function data_equipment_typebuy($equipment_typebuy_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_typebuy_id', $equipment_typebuy_id);
                $this->db->order_by('a.equipment_typebuy_id', 'ASC');
                $query = $this->db->get('equipment_typebuy a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_typebuy()
        {
                $data = array(
                        'equipment_typebuy_name' => $this->input->post('equipment_typebuy_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_typebuy', $data);
        }
        public function update_equipment_typebuy()
        {
                $data = array(
                        'equipment_typebuy_name' => $this->input->post('equipment_typebuy_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_typebuy_id', $this->input->post('equipment_typebuy_id'));
                $query = $this->db->update('equipment_typebuy', $data);
        }

        //QUERY ประเภทเงิน / งบที่ใช้ -----------------------------------------------------------------------------------------------------
        public function data_equipment_typemoney_list()
        {
                $this->db->select('a.*');
                $this->db->order_by('a.equipment_typemoney_id', 'ASC');
                $query = $this->db->get('equipment_typemoney a');
                return $query->result();
        }
        public function data_equipment_typemoney($equipment_typemoney_id)
        {
                $this->db->select('a.*');
                $this->db->where('a.equipment_typemoney_id', $equipment_typemoney_id);
                $this->db->order_by('a.equipment_typemoney_id', 'ASC');
                $query = $this->db->get('equipment_typemoney a');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_equipment_typemoney()
        {
                $data = array(
                        'equipment_typemoney_name' => $this->input->post('equipment_typemoney_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));          
                $this->db->insert('equipment_typemoney', $data);
        }
        public function update_equipment_typemoney()
        {
                $data = array(
                        'equipment_typemoney_name' => $this->input->post('equipment_typemoney_name'),
                        'status' => $this->input->post('status')
                );
                // die(print_r($data));
                $this->db->where('equipment_typemoney_id', $this->input->post('equipment_typemoney_id'));
                $query = $this->db->update('equipment_typemoney', $data);
        }
}
