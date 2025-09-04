<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Inventory_model extends CI_Model
{

        // query ช่างโยธา
        public function getequipment1($postData)
        {

                $response = array();

                if (isset($postData['search'])) {
                        // Select record
                        $this->db->select('b.equipment_num,b.equipment_id,b.equipment_name');
                        //     $this->db->where('b.id_type_repair', 7);
                        //     $this->db->where('b.status', 1);
                        //     $this->db->join('tbl_member a', 'a.id_member=b.id_member', 'left');
                        $this->db->where("b.equipment_num like '%" . $postData['search'] . "%'");
                        $records = $this->db->get('equipment_num b')->result();
                        foreach ($records as $row) {
                                $response[] = array("label" => $row->equipment_num, "equipment_name" => $row->equipment_name, "equipment_id" => $row->equipment_id);
                        }
                }

                return $response;
        }

        public function userdata($id_person)
        {
                $this->db->where('id_person', $id_person);
                $query = $this->db->get('person');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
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
        public function dataequipment($department)
        {
                $this->db->select('*');
                $this->db->where('department_sub_id', $department);
                $query = $this->db->get('department_sub');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function equipment_record_id($equipment_record_id)
        {
                $this->db->select('equipment_record.*,b.*');
                $this->db->where('equipment_record_id', $equipment_record_id);
                $this->db->join('equipment_depart_transfer b', 'b.equipment_depart_transfer_id=equipment_record.equipment_record_transfer');
                $query = $this->db->get('equipment_record');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function update_equipment_num()
        {
                $filename = $this->upload->file_name;
                $data = array(
                        'equipment_num' => $this->input->post('equipment_num'),
                        'equipment_name' => $this->input->post('equipment_name'),
                        'equipment_style' => $this->input->post('equipment_style'),
                        'equipment_group' => $this->input->post('equipment_group'),
                        'equipment_detail' => $this->input->post('equipment_detail'),
                        'equipment_type' => $this->input->post('equipment_type'),
                        'equipment_subunit' => $this->input->post('equipment_subunit'),
                        'equipment_packingunit' => $this->input->post('equipment_packingunit'),
                        'equipment_imag' => $this->input->post('equipment_imag'),
                        'id_person_update' => $this->input->post('id_person'),
                        'date_time_add' => date('Y-m-d H:i:s'),
                        'equipment_imag' => $filename
                );
                // die(print_r($data));
                $this->db->where('equipment_id', $this->input->post('equipment_id'));
                $query = $this->db->update('equipment_num', $data);
        }
        public function insert_equipment_num($equipment_num)
        {
                $filename = $this->upload->file_name;
                $data = array(
                        'equipment_num' => $equipment_num,
                        'equipment_name' => $this->input->post('equipment_name'),
                        'equipment_style' => $this->input->post('equipment_style'),
                        'equipment_group' => $this->input->post('equipment_group'),
                        'equipment_detail' => $this->input->post('equipment_detail'),
                        'equipment_type' => $this->input->post('equipment_type'),
                        'equipment_subunit' => $this->input->post('equipment_subunit'),
                        'equipment_packingunit' => $this->input->post('equipment_packingunit'),
                        'equipment_imag' => $this->input->post('equipment_imag'),
                        'id_person_add' => $this->input->post('id_person'),
                        'date_time_add' => date('Y-m-d H:i:s'),
                        'equipment_imag' => $filename
                );
                // die(print_r($data));
                $this->db->insert('equipment_num', $data);
        }
        public function insert_equipment_sub($equipment_num, $equipment_sub_num)
        {
                $filename = $this->upload->file_name;
                $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;
                $data = array(
                        'equipment_full_num' => $equipment_full_num,
                        'equipment_year_id' => $this->input->post('equipment_sub_year'),
                        'equipment_num' => $this->input->post('equipment_num'),
                        'equipment_sub_num' => $this->input->post('equipment_sub_num'),
                        'equipment_sub_name' => $this->input->post('equipment_sub_name'),
                        'equipment_sub_style' => $this->input->post('equipment_sub_style'),
                        'equipment_sub_serial' => $this->input->post('equipment_sub_serial'),
                        'equipment_sub_unit' => $this->input->post('equipment_sub_unit'),
                        'equipment_sub_brand' => $this->input->post('equipment_sub_brand'),
                        'equipment_sub_model' => $this->input->post('equipment_sub_modle'),
                        'equipment_sub_color' => $this->input->post('equipment_sub_color'),
                        'equipment_sub_size' => $this->input->post('equipment_sub_size'),
                        'equipment_sub_price' => $this->input->post('equipment_sub_price'),
                        'date_received' => $this->input->post('date_received'),
                        'equipment_usb_origin' => $this->input->post('equipment_usb_origin'),
                        'equipment_sub_typebuy' => $this->input->post('equipment_sub_typebuy'),
                        'equipment_sub_typemoney' => $this->input->post('equipment_sub_typemoney'),
                        'equipment_sub_type' => $this->input->post('equipment_sub_type'),
                        'equipment_sub_risk' => $this->input->post('equipment_sub_risk'),
                        'equipment_sub_dealer' => $this->input->post('equipment_sub_dealer'),
                        'equipment_sub_location' => $this->input->post('equipment_sub_location'),
                        'equipment_sub_building' => $this->input->post('equipment_sub_building'),
                        'equipment_sub_floor' => $this->input->post('equipment_sub_floor'),
                        'equipment_sub_room' => $this->input->post('equipment_sub_room'),
                        'equipment_sub_note' => $this->input->post('equipment_sub_note'),
                        'equipment_sub_status' => $this->input->post('equipment_sub_status'),
                        'equipment_sub_life' => $this->input->post('equipment_sub_life'),
                        'equipment_sub_endlife' => $this->input->post('equipment_sub_endlife'),
                        'id_person_add' => $this->input->post('id_person'),
                        'date_time_add' => date('Y-m-d H:i:s'),
                        'equipment_sub_imag' => $filename
                );
                // die(print_r($data));
                $this->db->insert('equipment_sub', $data);
        }
        public function insert_to_equipment_record($equipment_num, $equipment_sub_num)
        {
                $filename = $this->upload->file_name;
                $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;
                $data = array(
                        'equipment_full_num' => $equipment_full_num,
                        'equipment_year_id' => $this->input->post('equipment_sub_year'),
                        'equipment_num' => $this->input->post('equipment_num'),
                        'equipment_sub_num' => $this->input->post('equipment_sub_num'),
                        'equipment_sub_name' => $this->input->post('equipment_sub_name'),
                        'equipment_sub_style' => $this->input->post('equipment_sub_style'),
                        'equipment_sub_serial' => $this->input->post('equipment_sub_serial'),
                        'equipment_sub_unit' => $this->input->post('equipment_sub_unit'),
                        'equipment_sub_brand' => $this->input->post('equipment_sub_brand'),
                        'equipment_sub_model' => $this->input->post('equipment_sub_modle'),
                        'equipment_sub_color' => $this->input->post('equipment_sub_color'),
                        'equipment_sub_size' => $this->input->post('equipment_sub_size'),
                        'equipment_sub_price' => $this->input->post('equipment_sub_price'),
                        'date_received' => $this->input->post('date_received'),
                        'equipment_usb_origin' => $this->input->post('equipment_usb_origin'),
                        'equipment_sub_typebuy' => $this->input->post('equipment_sub_typebuy'),
                        'equipment_sub_typemoney' => $this->input->post('equipment_sub_typemoney'),
                        'equipment_sub_type' => $this->input->post('equipment_sub_type'),
                        'equipment_sub_risk' => $this->input->post('equipment_sub_risk'),
                        'equipment_sub_dealer' => $this->input->post('equipment_sub_dealer'),
                        'equipment_sub_location' => $this->input->post('equipment_sub_location'),
                        'equipment_sub_building' => $this->input->post('equipment_sub_building'),
                        'equipment_sub_floor' => $this->input->post('equipment_sub_floor'),
                        'equipment_sub_room' => $this->input->post('equipment_sub_room'),
                        'equipment_sub_note' => $this->input->post('equipment_sub_note'),
                        'equipment_sub_status' => $this->input->post('equipment_sub_status'),
                        'equipment_sub_life' => $this->input->post('equipment_sub_life'),
                        'equipment_sub_endlife' => $this->input->post('equipment_sub_endlife'),
                        'id_person_add' => $this->input->post('id_person'),
                        'date_time_add' => date('Y-m-d H:i:s'),
                        'equipment_sub_imag' => $filename
                );
                // die(print_r($data));
                $this->db->insert('equipment_sub', $data);
        }
        public function update_equipment_sub($equipment_id)
        {
                $filename = $this->upload->file_name;
                // $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;
                $data = array(
                        // 'equipment_full_num' => $equipment_full_num,
                        'equipment_year_id' => $this->input->post('equipment_sub_year'),
                        'equipment_num' => $this->input->post('equipment_num'),
                        'equipment_sub_num' => $this->input->post('equipment_sub_num'),
                        'equipment_sub_name' => $this->input->post('equipment_sub_name'),
                        'equipment_sub_style' => $this->input->post('equipment_sub_style'),
                        'equipment_sub_serial' => $this->input->post('equipment_sub_serial'),
                        'equipment_sub_unit' => $this->input->post('equipment_sub_unit'),
                        'equipment_sub_brand' => $this->input->post('equipment_sub_brand'),
                        'equipment_sub_model' => $this->input->post('equipment_sub_modle'),
                        'equipment_sub_color' => $this->input->post('equipment_sub_color'),
                        'equipment_sub_size' => $this->input->post('equipment_sub_size'),
                        'equipment_sub_price' => $this->input->post('equipment_sub_price'),
                        'date_received' => $this->input->post('date_received'),
                        'equipment_sub_origin' => $this->input->post('equipment_sub_origin'),
                        'equipment_sub_typebuy' => $this->input->post('equipment_sub_typebuy'),
                        'equipment_sub_typemoney' => $this->input->post('equipment_sub_typemoney'),
                        'equipment_sub_type' => $this->input->post('equipment_sub_type'),
                        'equipment_sub_risk' => $this->input->post('equipment_sub_risk'),
                        'equipment_sub_dealer' => $this->input->post('equipment_sub_dealer'),
                        'equipment_sub_location' => $this->input->post('equipment_sub_location'),
                        'equipment_sub_building' => $this->input->post('equipment_sub_building'),
                        'equipment_sub_floor' => $this->input->post('equipment_sub_floor'),
                        'equipment_sub_room' => $this->input->post('equipment_sub_room'),
                        'equipment_sub_note' => $this->input->post('equipment_sub_note'),
                        'equipment_sub_status' => $this->input->post('equipment_sub_status'),
                        'equipment_sub_life' => $this->input->post('equipment_sub_life'),
                        'equipment_sub_endlife' => $this->input->post('equipment_sub_endlife'),
                        'id_person_add' => $this->input->post('id_person'),
                        'date_time_add' => date('Y-m-d H:i:s'),
                        'equipment_sub_imag' => $filename
                );
                // die(print_r($data));
                $this->db->where('equipment_sub_id', $this->input->post('equipment_id'));
                $this->db->update('equipment_sub', $data);
        }
        public function update_equipment_sub_withdraw($equipment_id)
        {

                $data = array(
                        'equipment_sub_location' => $this->input->post('equipment_sub_location'),
                        'equipment_sub_building' => $this->input->post('equipment_sub_building'),
                        'equipment_sub_floor' => $this->input->post('equipment_sub_floor'),
                        'equipment_sub_room' => $this->input->post('equipment_sub_room'),
                        'equipment_sub_note' => $this->input->post('equipment_sub_note'),
                        'equipment_sub_status' => $this->input->post('equipment_sub_status'),
                        'id_person_update' => $this->input->post('id_person'),
                        'date_time_update' => date('Y-m-d H:i:s')
                );
                // die(print_r($data));
                $this->db->where('equipment_sub_id', $this->input->post('equipment_id'));
                $this->db->update('equipment_sub', $data);
        }
        public function update_equipment_sub_transfer($equipment_id)
        {

                $data = array(
                        'equipment_sub_location' => $this->input->post('equipment_sub_location'),
                        'equipment_sub_building' => $this->input->post('equipment_sub_building'),
                        'equipment_sub_floor' => $this->input->post('equipment_sub_floor'),
                        'equipment_sub_room' => $this->input->post('equipment_sub_room'),
                        'equipment_sub_note' => $this->input->post('equipment_sub_note'),
                        'equipment_sub_status' => $this->input->post('equipment_sub_status'),
                        'id_person_update' => $this->input->post('id_person'),
                        'equipment_depart_transfer' => $this->input->post('equipment_depart_transfer'),
                        'date_time_update' => date('Y-m-d H:i:s')
                );
                // die(print_r($data));
                $this->db->where('equipment_sub_id', $this->input->post('equipment_id'));
                $this->db->update('equipment_sub', $data);
        }
        public function insert_equipment_sub_withdraw_log()
        {
                $equipment_num = $this->input->post('equipment_num');
                $equipment_id = $this->input->post('equipment_id');
                $equipment_sub_num = $this->input->post('equipment_sub_num');
                $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;
                $data = array(
                        // 'equipment_full_num' => $equipment_full_num,
                        'equipment_num' => $equipment_full_num,
                        'equipment_name' => $this->input->post('equipment_name'),
                        'amount' => '1',
                        'subunit' => $this->input->post('equipment_subunit'),
                        'price' => $this->input->post('equipment_sub_price'),
                        'sum_price' => $this->input->post('equipment_sub_price'),
                        'equipment_record_id' => $this->input->post('equipment_record_id'),
                        'equipment_record_year' => $this->input->post('fiscal_year'),
                        'equipment_department_sub' => $this->input->post('equipment_sub_location'),
                        'id_equipment' => $this->input->post('equipment_id'),
                        'doc_num_withdraw' => $this->input->post('doc_num'),
                        'depart_withdraw' => $this->input->post('depart_id'),
                        'equipment_record_type' => $this->input->post('equipment_record_type'),
                        'date_time' => date('Y-m-d H:i:s')
                );
                // die(print_r($data));
                $this->db->insert('equipment_sub_log', $data);
        }
        public function insert_equipment_sub_return_log()
        {
                $equipment_num = $this->input->post('equipment_num');
                $equipment_id = $this->input->post('equipment_id');
                $equipment_sub_num = $this->input->post('equipment_sub_num');
                $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;
                $data = array(
                        // 'equipment_full_num' => $equipment_full_num,
                        'equipment_num' => $equipment_full_num,
                        'equipment_name' => $this->input->post('equipment_name'),
                        'amount' => '1',
                        'subunit' => $this->input->post('equipment_subunit'),
                        'price' => $this->input->post('equipment_sub_price'),
                        'sum_price' => $this->input->post('equipment_sub_price'),
                        'equipment_record_id' => $this->input->post('equipment_record_id'),
                        'equipment_record_year' => $this->input->post('fiscal_year'),
                        'equipment_department_sub' => $this->input->post('equipment_sub_location'),
                        'id_equipment' => $this->input->post('equipment_id'),
                        'doc_num_return' => $this->input->post('doc_num'),
                        'depart_return' => $this->input->post('depart_id'),
                        'equipment_record_type' => $this->input->post('equipment_record_type'),
                        'date_time' => date('Y-m-d H:i:s')
                );
                // die(print_r($data));
                $this->db->insert('equipment_sub_log', $data);
        }
        public function insert_equipment_sub_transfer_log()
        {
                $equipment_num = $this->input->post('equipment_num');
                $equipment_id = $this->input->post('equipment_id');
                $equipment_sub_num = $this->input->post('equipment_sub_num');
                $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;
                $data = array(
                        // 'equipment_full_num' => $equipment_full_num,
                        'equipment_num' => $equipment_full_num,
                        'equipment_name' => $this->input->post('equipment_name'),
                        'amount' => '1',
                        'subunit' => $this->input->post('equipment_subunit'),
                        'price' => $this->input->post('equipment_sub_price'),
                        'sum_price' => $this->input->post('equipment_sub_price'),
                        'equipment_record_id' => $this->input->post('equipment_record_id'),
                        'equipment_record_year' => $this->input->post('fiscal_year'),
                        'equipment_department_sub' => $this->input->post('equipment_sub_location'),
                        'id_equipment' => $this->input->post('equipment_id'),
                        'doc_num_transfer' => $this->input->post('doc_num'),
                        'depart_transfer' => $this->input->post('equipment_depart_transfer'),
                        'equipment_record_type' => $this->input->post('equipment_record_type'),
                        'date_time' => date('Y-m-d H:i:s')
                );
                // die(print_r($data));
                $this->db->insert('equipment_sub_log', $data);
        }
        public function all_equipment_num()
        {
                $this->db->select('*');
                // $this->db->join('tbl_department_sub', 'tbl_department_sub.id_department_sub = construction_plan.department_id');
                // $this->db->join('tbl_member','tbl_member.id_member = construction_plan.id_member','left');
                // $this->db->where('id_member',$id_member);
                // $this->db->where('equipment_type');
                $this->db->order_by('equipment_id', 'DESC');
                $query = $this->db->get('equipment_num');
                return $query->result();
        }
        public function data_equipment($equipment_num)
        {
                $this->db->where('equipment_num', $equipment_num);
                $query = $this->db->get('equipment_num');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function data_equipment_num($equipment_num)
        {
                $this->db->select('n.*,g.equipment_group_id,g.equipment_group_name,t.equipment_type_id,t.equipment_type_name,s.equipment_subunit_id,s.equipment_subunit_name,p.equipment_packingunit_id,p.equipment_packingunit_name');
                $this->db->where('n.equipment_num', $equipment_num);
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
        public function data_equipment_sub($equipment_sub_id)
        {
                $this->db->select('equipment_sub.*,a.equipment_subunit_name,b.equipment_brand_name,c.equipment_model_name,d.equipment_color_name,e.equipment_size_name,
                f.equipment_origin_name,g.equipment_typebuy_name,h.equipment_typemoney_name,i.equipment_type_name,j.equipment_dealer_name,k.department_sub_name,l.building_name,
                m.building_floor_name,n.equipment_status_name,o.equipment_depart_transfer_name');
                // $this->db->select('equipment_sub.*,a.equipment_subunit_name,b.equipment_packingunit_name');
                $this->db->join('equipment_subunit a', 'a.equipment_subunit_id=equipment_sub.equipment_sub_unit');
                $this->db->join('equipment_brand b', 'b.equipment_brand_id=equipment_sub.equipment_sub_brand');
                $this->db->join('equipment_model c', 'c.equipment_model_id=equipment_sub.equipment_sub_model');
                $this->db->join('equipment_color d', 'd.equipment_color_id=equipment_sub.equipment_sub_color');
                $this->db->join('equipment_size e', 'e.equipment_size_id=equipment_sub.equipment_sub_size');
                $this->db->join('equipment_origin f', 'f.equipment_origin_id=equipment_sub.equipment_sub_origin');
                $this->db->join('equipment_typebuy g', 'g.equipment_typebuy_id=equipment_sub.equipment_sub_typebuy');
                $this->db->join('equipment_typemoney h', 'h.equipment_typemoney_id=equipment_sub.equipment_sub_typemoney');
                $this->db->join('equipment_type i', 'i.equipment_type_id=equipment_sub.equipment_sub_type');
                $this->db->join('equipment_dealer j', 'j.equipment_dealer_id=equipment_sub.equipment_sub_dealer');
                $this->db->join('department_sub k', 'k.department_sub_id=equipment_sub.equipment_sub_location');
                $this->db->join('building l', 'l.building_id=equipment_sub.equipment_sub_building');
                $this->db->join('building_floor m', 'm.building_floor_id=equipment_sub.equipment_sub_floor');
                $this->db->join('equipment_status n', 'n.equipment_status_id=equipment_sub.equipment_sub_status');
                $this->db->join('equipment_depart_transfer o', 'o.equipment_depart_transfer_id=equipment_sub.equipment_depart_transfer');
                $this->db->where('equipment_sub_id', $equipment_sub_id);
                $query = $this->db->get('equipment_sub');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function data_equipment_for_add($equipment_num)
        {
                $this->db->select('n.*,g.equipment_group_id,g.equipment_group_name,t.equipment_type_id,t.equipment_type_name,s.equipment_subunit_id,s.equipment_subunit_name,p.equipment_packingunit_id,p.equipment_packingunit_name');
                $this->db->where('n.equipment_num', $equipment_num);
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
        public function query_equipment_sub($equipment_num)
        {
                $this->db->select('es.*,ds.department_sub_name,tm.equipment_typemoney_name,tb.equipment_typebuy_name,est.equipment_status_name');
                $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=es.equipment_sub_typebuy');
                $this->db->join('equipment_status est', 'est.equipment_status_id=es.equipment_sub_status');
                $this->db->where('es.equipment_num', $equipment_num);
                $this->db->order_by('es.equipment_sub_num', 'ASC');
                $query = $this->db->get('equipment_sub es');
                return $query->result();
        }
        public function query_equipment_sub1($equipment_record_id, $equipment_num)
        {
                $this->db->select('es.*,ds.department_sub_name,tm.equipment_typemoney_name,tb.equipment_typebuy_name,est.equipment_status_name');
                // $this->db->select('es.*');
                $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=es.equipment_sub_typebuy');
                $this->db->join('equipment_status est', 'est.equipment_status_id=es.equipment_sub_status');
                $this->db->where('es.equipment_num', $equipment_num);
                $this->db->order_by('es.equipment_sub_num', 'ASC');
                $query = $this->db->get('equipment_sub es');
                return $query->result();
        }
        public function query_equipment_sub_for_receive($equipment_num)
        {
                $this->db->select('es.*,ds.department_sub_name,tm.equipment_typemoney_name,tb.equipment_typebuy_name,est.equipment_status_name');
                // $this->db->select('es.*');
                $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=es.equipment_sub_typebuy');
                $this->db->join('equipment_status est', 'est.equipment_status_id=es.equipment_sub_status');
                $this->db->where('es.equipment_num', $equipment_num);
                $this->db->order_by('es.equipment_sub_num', 'ASC');
                $query = $this->db->get('equipment_sub es');
                return $query->result();
        }
        public function query_equipment_sub_for_withdraw($equipment_num)
        {
                $this->db->select('es.*,ds.department_sub_name,tm.equipment_typemoney_name,tb.equipment_typebuy_name,est.equipment_status_name');
                // $this->db->select('es.*');
                $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=es.equipment_sub_typebuy');
                $this->db->join('equipment_status est', 'est.equipment_status_id=es.equipment_sub_status');
                $this->db->where('es.equipment_num', $equipment_num);
                $this->db->where('es.equipment_sub_location', '1');
                $this->db->order_by('es.equipment_sub_num', 'ASC');
                $query = $this->db->get('equipment_sub es');
                return $query->result();
        }
        public function query_equipment_sub_for_return($equipment_num, $equipment_record_department_sub)
        {
                $this->db->select('es.*,ds.department_sub_name,tm.equipment_typemoney_name,tb.equipment_typebuy_name,est.equipment_status_name');
                // $this->db->select('es.*');
                $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=es.equipment_sub_typebuy');
                $this->db->join('equipment_status est', 'est.equipment_status_id=es.equipment_sub_status');
                $this->db->where('es.equipment_num', $equipment_num);
                $this->db->where('es.equipment_sub_location', $equipment_record_department_sub);
                $this->db->order_by('es.equipment_sub_num', 'ASC');
                $query = $this->db->get('equipment_sub es');
                return $query->result();
        }
        public function query_equipment_sub_for_transfer($equipment_num, $equipment_record_department_sub)
        {
                $this->db->select('es.*,ds.department_sub_name,tm.equipment_typemoney_name,tb.equipment_typebuy_name,est.equipment_status_name');
                // $this->db->select('es.*');
                $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=es.equipment_sub_typebuy');
                $this->db->join('equipment_status est', 'est.equipment_status_id=es.equipment_sub_status');
                $this->db->where('es.equipment_num', $equipment_num);
                $this->db->where('es.equipment_sub_location', $equipment_record_department_sub);
                $this->db->order_by('es.equipment_sub_num', 'ASC');
                $query = $this->db->get('equipment_sub es');
                return $query->result();
        }
        public function query_equipment_p3105_where($equipment_num)
        {
                // $this->db->select('rc.*,rct.equipment_record_type_name,dl.equipment_dealer_name,department_sub_name');
                $this->db->select("rc.*, RIGHT(rc.equipment_record_year, 2) AS last_two_characters_year,rct.equipment_record_type_name,dl.equipment_dealer_name,department_sub_name");
                $this->db->join('equipment_record_type rct', 'rct.equipment_record_type_id=rc.equipment_record_type');
                $this->db->join('equipment_dealer dl', 'dl.equipment_dealer_id=rc.equipment_record_from');
                $this->db->join('department_sub ds', 'ds.department_sub_id=rc.equipment_record_from');
                $this->db->where('rc.equipment_record_num', $equipment_num);
                $this->db->order_by('rc.equipment_record_date_register', 'ASC');
                $query = $this->db->get('equipment_record rc');
                return $query->result();
        }
        public function data_equipment_p3105_where($equipment_record_id)
        {
                // $this->db->select('rc.*,rct.equipment_record_type_name,dl.equipment_dealer_name,department_sub_name');
                $this->db->select("rc.*, RIGHT(rc.equipment_record_year, 2) AS last_two_characters_year,
                rct.equipment_record_type_name,dl.equipment_dealer_name,esu.equipment_subunit_name,eb.equipment_brand_name,
                em.equipment_model_name,ec.equipment_color_name,es.equipment_size_name,etm.equipment_typemoney_name,
                etb.equipment_typebuy_name,et.equipment_type_name,eo.equipment_origin_name");
                $this->db->join('equipment_record_type rct', 'rct.equipment_record_type_id=rc.equipment_record_type');
                $this->db->join('equipment_dealer dl', 'dl.equipment_dealer_id=rc.equipment_record_from');
                // $this->db->join('department_sub ds', 'ds.department_sub_id=rc.equipment_record_department_sub');
                $this->db->join('equipment_subunit esu', 'esu.equipment_subunit_id=rc.equipment_record_subunit');
                $this->db->join('equipment_brand eb', 'eb.equipment_brand_id=rc.equipment_record_brand');
                $this->db->join('equipment_model em', 'em.equipment_model_id=rc.equipment_record_model');
                $this->db->join('equipment_color ec', 'ec.equipment_color_id=rc.equipment_record_color');
                $this->db->join('equipment_size es', 'es.equipment_size_id=rc.equipment_record_size');
                $this->db->join('equipment_typemoney etm', 'etm.equipment_typemoney_id=rc.equipment_record_typemoney');
                $this->db->join('equipment_typebuy etb', 'etb.equipment_typebuy_id=rc.equipment_record_typebuy');
                $this->db->join('equipment_type et', 'et.equipment_type_id=rc.equipment_record_typeequipment');
                $this->db->join('equipment_origin eo', 'eo.equipment_origin_id=rc.equipment_record_origin');
                $this->db->where('rc.equipment_record_id', $equipment_record_id);
                $this->db->order_by('rc.equipment_record_date_register', 'ASC');
                $query = $this->db->get('equipment_record rc');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function all_equipment($type)
        {
                // $this->db->join('tbl_department_sub', 'tbl_department_sub.id_department_sub = construction_plan.department_id');
                // $this->db->join('tbl_member','tbl_member.id_member = construction_plan.id_member','left');
                // $this->db->where('id_member',$id_member);
                $this->db->where('equipment_type', $type);
                // $this->db->order_by('id_construction_plan', 'DESC');
                $query = $this->db->get('equipment_list');
                return $query->result();
        }
        // public function query_equipment_sub_all()
        // {
        //         // $this->db->where('equipment_num',$equipment_num);
        //         $this->db->select('es.*,ds.department_sub_name,tm.equipment_typemoney_name,tb.equipment_typebuy_name,est.equipment_status_name');
        //         $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
        //         $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
        //         $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=es.equipment_sub_typebuy');
        //         $this->db->join('equipment_status est', 'est.equipment_status_id=es.equipment_sub_status');
        //         $this->db->order_by('equipment_sub_id', 'DESC');
        //         $query = $this->db->get('equipment_sub es');
        //         return $query->result();
        // }
        public function query_equipment_sub_all()
        {
                // $this->db->where('equipment_num',$equipment_num);
                $this->db->select('es.equipment_full_num,es.equipment_sub_name,es.equipment_sub_id,ds.department_sub_name,tm.equipment_typemoney_name,tb.equipment_typebuy_name,est.equipment_status_name');
                $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=es.equipment_sub_typebuy');
                $this->db->join('equipment_status est', 'est.equipment_status_id=es.equipment_sub_status');
                $this->db->order_by('equipment_sub_id', 'DESC');
                $query = $this->db->get('equipment_sub es');
                return $query->result();
        }
        public function query_equipment_sub_where($department_sub_id)
        {
                if ($department_sub_id == 'null') {
                        $this->db->select('es.equipment_full_num,es.equipment_sub_name,es.equipment_sub_id,ds.department_sub_name,tm.equipment_typemoney_name,tb.equipment_typebuy_name,est.equipment_status_name');
                        $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
                        $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                        $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=es.equipment_sub_typebuy');
                        $this->db->join('equipment_status est', 'est.equipment_status_id=es.equipment_sub_status');
                        $query = $this->db->get('equipment_sub es');
                        return $query->result();
                }
                //     return FALSE;
                $this->db->select('es.*,ds.department_sub_name,tm.equipment_typemoney_name,tb.equipment_typebuy_name,est.equipment_status_name');
                $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=es.equipment_sub_typebuy');
                $this->db->join('equipment_status est', 'est.equipment_status_id=es.equipment_sub_status');
                $this->db->group_start();
                $this->db->or_where('equipment_sub_location', $department_sub_id);
                // $this->db->or_where('member_tech2',$id_member);
                // $this->db->or_where('member_tech3',$id_member);
                $this->db->group_end();
                $query = $this->db->get('equipment_sub es');
                return $query->result();
        }
        public function usermenu($id_person)
        {
                $this->db->where('id_person', $id_person);
                $this->db->join('menu', 'menu.id = person.id_person');
                $query = $this->db->get('person');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function read($id_table)
        {
                $this->db->where('id_table', $id_table);
                $query = $this->db->get('tabel_reserve');
                if ($query->num_rows() > 0) {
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
        public function query_equipment_for_p3105($fiscal_year)
        {
                if ($fiscal_year == '-') {
                        $this->db->select("rc.*, RIGHT(rc.equipment_record_year, 2) AS last_two_characters_year,rct.equipment_record_type_name,dl.equipment_dealer_name,department_sub_name");
                        $this->db->join('equipment_record_type rct', 'rct.equipment_record_type_id=rc.equipment_record_type');
                        $this->db->join('equipment_dealer dl', 'dl.equipment_dealer_id=rc.equipment_record_from');
                        $this->db->join('department_sub ds', 'ds.department_sub_id=rc.equipment_record_department_sub');
                        $this->db->where('rc.status_del', 1);
                        $this->db->order_by('rc.equipment_record_id', 'DESC');
                        $query = $this->db->get('equipment_record rc');
                        return $query->result();
                }
                //     return FALSE;
                $this->db->select("rc.*, RIGHT(rc.equipment_record_year, 2) AS last_two_characters_year,rct.equipment_record_type_name,
                dl.equipment_dealer_name,department_sub_name,edt.equipment_depart_transfer_name");
                $this->db->join('equipment_record_type rct', 'rct.equipment_record_type_id=rc.equipment_record_type');
                $this->db->join('equipment_dealer dl', 'dl.equipment_dealer_id=rc.equipment_record_from');
                $this->db->join('department_sub ds', 'ds.department_sub_id=rc.equipment_record_department_sub');
                $this->db->join('equipment_depart_transfer edt', 'edt.equipment_depart_transfer_id=rc.equipment_record_transfer');
                $this->db->group_start();
                $this->db->or_where('equipment_record_year', $fiscal_year);
                $this->db->or_where('rc.status_del', 1);
                // $this->db->or_where('member_tech3',$id_member);
                $this->db->group_end();
                $this->db->order_by('rc.equipment_record_id', 'DESC');
                $query = $this->db->get('equipment_record rc');
                return $query->result();
        }
        // $this->db->select("rc.*, RIGHT(rc.equipment_record_year, 2) AS last_two_characters_year,rct.equipment_record_type_name,dl.equipment_dealer_name,department_sub_name");
        // $this->db->join('equipment_record_type rct', 'rct.equipment_record_type_id=rc.equipment_record_type');
        // $this->db->join('equipment_dealer dl', 'dl.equipment_dealer_id=rc.equipment_record_from');
        // $this->db->join('department_sub ds', 'ds.department_sub_id=rc.equipment_record_from');
        // $this->db->where('rc.equipment_record_num', $equipment_num);
        // $this->db->order_by('rc.equipment_record_date_register', 'ASC');
        // $query = $this->db->get('equipment_record rc');
        // return $query->result();
        // public function data_equipment_record($equipment_record_id)
        // {
        //         // $this->db->select('rc.*,rct.equipment_record_type_name,dl.equipment_dealer_name,department_sub_name');
        //         $this->db->select("rc.*");
        //         // $this->db->join('equipment_record_type rct', 'rct.equipment_record_type_id=rc.equipment_record_type');
        //         // $this->db->join('equipment_dealer dl', 'dl.equipment_dealer_id=rc.equipment_record_from');
        //         // // $this->db->join('department_sub ds', 'ds.department_sub_id=rc.equipment_record_department_sub');
        //         // $this->db->join('equipment_subunit esu', 'esu.equipment_subunit_id=rc.equipment_record_subunit');
        //         // $this->db->join('equipment_brand eb', 'eb.equipment_brand_id=rc.equipment_record_brand');
        //         // $this->db->join('equipment_model em', 'em.equipment_model_id=rc.equipment_record_model');
        //         // $this->db->join('equipment_color ec', 'ec.equipment_color_id=rc.equipment_record_color');
        //         // $this->db->join('equipment_size es', 'es.equipment_size_id=rc.equipment_record_size');
        //         // $this->db->join('equipment_typemoney etm', 'etm.equipment_typemoney_id=rc.equipment_record_typemoney');
        //         // $this->db->join('equipment_typebuy etb', 'etb.equipment_typebuy_id=rc.equipment_record_typebuy');
        //         // $this->db->join('equipment_type et', 'et.equipment_type_id=rc.equipment_record_typeequipment');
        //         // $this->db->join('equipment_origin eo', 'eo.equipment_origin_id=rc.equipment_record_origin');
        //         $this->db->where('rc.equipment_record_id', $equipment_record_id);
        //         // $this->db->order_by('rc.equipment_record_date_register', 'ASC');
        //         $query = $this->db->get('equipment_record rc');
        //         if ($query->num_rows() > 0) {
        //                 $data = $query->row();
        //                 return $data;
        //         }
        //         return FALSE;
        // }
        public function data_equipment_record($equipment_record_id)
        {
                $this->db->select('rc.equipment_record_id,rc.equipment_record_year,rc.equipment_record_type,rc.equipment_record_from,
                rc.equipment_record_typemoney,rc.equipment_record_style,rc.equipment_record_serial,rc.equipment_record_subunit,
                rc.equipment_record_brand,rc.equipment_record_model,rc.equipment_record_color,rc.equipment_record_size,rc.equipment_record_dealer,
                rc.equipment_record_origin,rc.equipment_record_typebuy,rc.equipment_record_typeequipment,rc.equipment_record_num_file_relevant,
                rct.equipment_record_type_name,dl.equipment_dealer_name,etm.equipment_typemoney_name,esu.equipment_subunit_name,
                eb.equipment_brand_name,em.equipment_model_name,ec.equipment_color_name,es.equipment_size_name,eo.equipment_origin_name,
                et.equipment_type_name,etb.equipment_typebuy_name,el.*');
                // $this->db->select("rc.*, RIGHT(rc.equipment_record_year, 2) AS last_two_characters_year,
                // rct.equipment_record_type_name,dl.equipment_dealer_name,esu.equipment_subunit_name,eb.equipment_brand_name,
                // em.equipment_model_name,ec.equipment_color_name,es.equipment_size_name,etm.equipment_typemoney_name,
                // etb.equipment_typebuy_name,et.equipment_type_name,eo.equipment_origin_name");
                $this->db->join('equipment_record_type rct', 'rct.equipment_record_type_id=rc.equipment_record_type');
                $this->db->join('equipment_dealer dl', 'dl.equipment_dealer_id=rc.equipment_record_from');
                // $this->db->join('department_sub ds', 'ds.department_sub_id=rc.equipment_record_department_sub');
                $this->db->join('equipment_subunit esu', 'esu.equipment_subunit_id=rc.equipment_record_subunit');
                $this->db->join('equipment_brand eb', 'eb.equipment_brand_id=rc.equipment_record_brand');
                $this->db->join('equipment_model em', 'em.equipment_model_id=rc.equipment_record_model');
                $this->db->join('equipment_color ec', 'ec.equipment_color_id=rc.equipment_record_color');
                $this->db->join('equipment_size es', 'es.equipment_size_id=rc.equipment_record_size');
                $this->db->join('equipment_typemoney etm', 'etm.equipment_typemoney_id=rc.equipment_record_typemoney');
                $this->db->join('equipment_typebuy etb', 'etb.equipment_typebuy_id=rc.equipment_record_typebuy');
                $this->db->join('equipment_type et', 'et.equipment_type_id=rc.equipment_record_typeequipment');
                $this->db->join('equipment_origin eo', 'eo.equipment_origin_id=rc.equipment_record_origin');
                $this->db->join('equipment_log el', 'el.equipment_record_id=rc.equipment_record_id');
                $this->db->where('rc.equipment_record_id', $equipment_record_id);
                $this->db->order_by('rc.equipment_record_date_register', 'ASC');
                $query = $this->db->get('equipment_record rc');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function data_equipment_record_for_receive($equipment_record_id)
        {
                // $this->db->select('rc.*,rct.equipment_record_type_name,dl.equipment_dealer_name,department_sub_name');
                $this->db->select("rc.*, RIGHT(rc.equipment_record_year, 2) AS last_two_characters_year,
                rct.equipment_record_type_name,dl.equipment_dealer_name,esu.equipment_subunit_name,eb.equipment_brand_name,
                em.equipment_model_name,ec.equipment_color_name,es.equipment_size_name,etm.equipment_typemoney_name,
                etb.equipment_typebuy_name,et.equipment_type_name,eo.equipment_origin_name");
                $this->db->join('equipment_record_type rct', 'rct.equipment_record_type_id=rc.equipment_record_type');
                $this->db->join('equipment_dealer dl', 'dl.equipment_dealer_id=rc.equipment_record_from');
                // $this->db->join('department_sub ds', 'ds.department_sub_id=rc.equipment_record_department_sub');
                $this->db->join('equipment_subunit esu', 'esu.equipment_subunit_id=rc.equipment_record_subunit');
                $this->db->join('equipment_brand eb', 'eb.equipment_brand_id=rc.equipment_record_brand');
                $this->db->join('equipment_model em', 'em.equipment_model_id=rc.equipment_record_model');
                $this->db->join('equipment_color ec', 'ec.equipment_color_id=rc.equipment_record_color');
                $this->db->join('equipment_size es', 'es.equipment_size_id=rc.equipment_record_size');
                $this->db->join('equipment_typemoney etm', 'etm.equipment_typemoney_id=rc.equipment_record_typemoney');
                $this->db->join('equipment_typebuy etb', 'etb.equipment_typebuy_id=rc.equipment_record_typebuy');
                $this->db->join('equipment_type et', 'et.equipment_type_id=rc.equipment_record_typeequipment');
                $this->db->join('equipment_origin eo', 'eo.equipment_origin_id=rc.equipment_record_origin');
                $this->db->where('rc.equipment_record_id', $equipment_record_id);
                $this->db->order_by('rc.equipment_record_date_register', 'ASC');
                $query = $this->db->get('equipment_record rc');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function data_equipment_record_for_receive2($equipment_num)
        {
                $this->db->select('rc.equipment_record_id,rc.equipment_record_year,rc.equipment_record_type,rc.equipment_record_from,
                rc.equipment_record_typemoney,rc.equipment_record_style,rc.equipment_record_serial,rc.equipment_record_subunit,
                rc.equipment_record_brand,rc.equipment_record_model,rc.equipment_record_color,rc.equipment_record_size,rc.equipment_record_dealer,
                rc.equipment_record_origin,rc.equipment_record_typebuy,rc.equipment_record_typeequipment,rc.equipment_record_num_file_relevant,
                rct.equipment_record_type_name,dl.equipment_dealer_name,etm.equipment_typemoney_name,esu.equipment_subunit_name,
                eb.equipment_brand_name,em.equipment_model_name,ec.equipment_color_name,es.equipment_size_name,eo.equipment_origin_name,
                et.equipment_type_name,etb.equipment_typebuy_name,el.*');
                // $this->db->select("rc.*, RIGHT(rc.equipment_record_year, 2) AS last_two_characters_year,
                // rct.equipment_record_type_name,dl.equipment_dealer_name,esu.equipment_subunit_name,eb.equipment_brand_name,
                // em.equipment_model_name,ec.equipment_color_name,es.equipment_size_name,etm.equipment_typemoney_name,
                // etb.equipment_typebuy_name,et.equipment_type_name,eo.equipment_origin_name");
                $this->db->join('equipment_record_type rct', 'rct.equipment_record_type_id=rc.equipment_record_type');
                $this->db->join('equipment_dealer dl', 'dl.equipment_dealer_id=rc.equipment_record_from');
                // $this->db->join('department_sub ds', 'ds.department_sub_id=rc.equipment_record_department_sub');
                $this->db->join('equipment_subunit esu', 'esu.equipment_subunit_id=rc.equipment_record_subunit');
                $this->db->join('equipment_brand eb', 'eb.equipment_brand_id=rc.equipment_record_brand');
                $this->db->join('equipment_model em', 'em.equipment_model_id=rc.equipment_record_model');
                $this->db->join('equipment_color ec', 'ec.equipment_color_id=rc.equipment_record_color');
                $this->db->join('equipment_size es', 'es.equipment_size_id=rc.equipment_record_size');
                $this->db->join('equipment_typemoney etm', 'etm.equipment_typemoney_id=rc.equipment_record_typemoney');
                $this->db->join('equipment_typebuy etb', 'etb.equipment_typebuy_id=rc.equipment_record_typebuy');
                $this->db->join('equipment_type et', 'et.equipment_type_id=rc.equipment_record_typeequipment');
                $this->db->join('equipment_origin eo', 'eo.equipment_origin_id=rc.equipment_record_origin');
                $this->db->join('equipment_log el', 'el.equipment_record_id=rc.equipment_record_id');
                $this->db->where('el.equipment_num', $equipment_num);
                $this->db->order_by('rc.equipment_record_date_register', 'ASC');
                $query = $this->db->get('equipment_record rc');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function data_equipment_record_for_receive2_full($equipment_full_num)
        {
                $this->db->select('es.equipment_num,es.equipment_sub_name,es.equipment_sub_price,es.equipment_record_id,es.equipment_year_id,es.equipment_record_type,es.equipment_sub_dealer,es.date_received,
                es.equipment_sub_typemoney,es.equipment_sub_style,es.equipment_sub_serial,es.equipment_sub_unit,
                es.equipment_sub_brand,es.equipment_sub_model,es.equipment_sub_color,es.equipment_sub_size,
                es.equipment_sub_origin,es.equipment_sub_typebuy,es.equipment_sub_type,es.equipment_num_relevant,
                rct.equipment_record_type_name,dl.equipment_dealer_name,etm.equipment_typemoney_name,esu.equipment_subunit_name,
                eb.equipment_brand_name,em.equipment_model_name,ec.equipment_color_name,esz.equipment_size_name,eo.equipment_origin_name,
                et.equipment_type_name,etb.equipment_typebuy_name,es.equipment_sub_life,es.equipment_sub_endlife');
                $this->db->join('equipment_record_type rct', 'rct.equipment_record_type_id=es.equipment_record_type');
                $this->db->join('equipment_dealer dl', 'dl.equipment_dealer_id=es.equipment_sub_dealer');
                $this->db->join('equipment_subunit esu', 'esu.equipment_subunit_id=es.equipment_sub_unit');
                $this->db->join('equipment_brand eb', 'eb.equipment_brand_id=es.equipment_sub_brand');
                $this->db->join('equipment_model em', 'em.equipment_model_id=es.equipment_sub_model');
                $this->db->join('equipment_color ec', 'ec.equipment_color_id=es.equipment_sub_color');
                $this->db->join('equipment_size esz', 'esz.equipment_size_id=es.equipment_sub_size');
                $this->db->join('equipment_typemoney etm', 'etm.equipment_typemoney_id=es.equipment_sub_typemoney');
                $this->db->join('equipment_typebuy etb', 'etb.equipment_typebuy_id=es.equipment_sub_typebuy');
                $this->db->join('equipment_type et', 'et.equipment_type_id=es.equipment_sub_type');
                $this->db->join('equipment_origin eo', 'eo.equipment_origin_id=es.equipment_sub_origin');
                // $this->db->join('equipment_log el', 'el.equipment_record_id=rc.equipment_record_id');
                $this->db->where('es.equipment_full_num', $equipment_full_num);
                $query = $this->db->get('equipment_sub es');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function data_equipment_full($equipment_full_num)
        {
                $this->db->select('es.*');
                $this->db->where('es.equipment_full_num', $equipment_full_num);
                $query = $this->db->get('equipment_sub es');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function query_maxnum($equipment_num)
        {
                $this->db->select("RIGHT(equipment_sub_num, 3) AS last_num");
                $this->db->where('equipment_num', $equipment_num);
                $this->db->order_by('equipment_sub_num', 'DESC');
                $query = $this->db->get('equipment_sub');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function query_maxnum_full1($equipment_full_num)
        {
                $this->db->select("RIGHT(equipment_sub_num, 3) AS last_num");
                $this->db->where('equipment_full_num', $equipment_full_num);
                $this->db->order_by('equipment_sub_num', 'DESC');
                $query = $this->db->get('equipment_sub');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function query_maxnum_full($equipment_num)
        {
                $this->db->select("MAX(equipment_sub_num) AS last_num");
                $this->db->where('equipment_num', $equipment_num);
                $query = $this->db->get('equipment_sub');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function data_equipment_p3105_where1($equipment_record_id)
        {
                // $this->db->select('rc.*,rct.equipment_record_type_name,dl.equipment_dealer_name,department_sub_name');
                $this->db->select("rc.*, RIGHT(rc.equipment_record_year, 2) AS last_two_characters_year,
                rct.equipment_record_type_name,dl.equipment_dealer_name,esu.equipment_subunit_name,eb.equipment_brand_name,
                em.equipment_model_name,ec.equipment_color_name,es.equipment_size_name,etm.equipment_typemoney_name,
                etb.equipment_typebuy_name,et.equipment_type_name,eo.equipment_origin_name");
                $this->db->join('equipment_record_type rct', 'rct.equipment_record_type_id=rc.equipment_record_type');
                $this->db->join('equipment_dealer dl', 'dl.equipment_dealer_id=rc.equipment_record_from');
                // $this->db->join('department_sub ds', 'ds.department_sub_id=rc.equipment_record_department_sub');
                $this->db->join('equipment_subunit esu', 'esu.equipment_subunit_id=rc.equipment_record_subunit');
                $this->db->join('equipment_brand eb', 'eb.equipment_brand_id=rc.equipment_record_brand');
                $this->db->join('equipment_model em', 'em.equipment_model_id=rc.equipment_record_model');
                $this->db->join('equipment_color ec', 'ec.equipment_color_id=rc.equipment_record_color');
                $this->db->join('equipment_size es', 'es.equipment_size_id=rc.equipment_record_size');
                $this->db->join('equipment_typemoney etm', 'etm.equipment_typemoney_id=rc.equipment_record_typemoney');
                $this->db->join('equipment_typebuy etb', 'etb.equipment_typebuy_id=rc.equipment_record_typebuy');
                $this->db->join('equipment_type et', 'et.equipment_type_id=rc.equipment_record_typeequipment');
                $this->db->join('equipment_origin eo', 'eo.equipment_origin_id=rc.equipment_record_origin');
                $this->db->where('rc.equipment_record_id', $equipment_record_id);
                $this->db->order_by('rc.equipment_record_date_register', 'ASC');
                $query = $this->db->get('equipment_record rc');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function withdraw_update_equipment_sub()
        {
                $data = array(
                        'equipment_sub_location' => $this->input->post('equipment_sub_location'),
                        'equipment_sub_building' => $this->input->post('equipment_sub_building'),
                        'equipment_sub_floor' => $this->input->post('equipment_sub_floor'),
                        'equipment_sub_room' => $this->input->post('equipment_sub_room'),
                        'equipment_sub_note' => $this->input->post('equipment_sub_note'),
                        'equipment_sub_status' => $this->input->post('equipment_sub_status'),
                        'equipment_sub_life' => $this->input->post('equipment_sub_life'),
                        'equipment_sub_endlife' => $this->input->post('equipment_sub_endlife'),
                        'equipment_record_id' => $this->input->post('equipment_record_id'),
                        'id_person_update' => $this->input->post('id_person'),
                        'date_time_update' => date('Y-m-d H:i:s')
                );
                // die(print_r($data));
                $this->db->where('equipment_sub_id', $this->input->post('equipment_id'));
                $query = $this->db->update('equipment_sub', $data);
        }
        public function withdraw_insert_equipment_sub()
        {
                $filename = $this->upload->file_name;
                $data = array(
                        'equipment_record_year' => $this->input->post('equipment_sub_year'),
                        'equipment_record_type' => $this->input->post('equipment_record_type'),
                        'equipment_record_from' => $this->input->post('equipment_sub_dealer'),
                        'equipment_record_name' => $this->input->post('equipment_sub_name'),
                        'equipment_record_num' => $this->input->post('equipment_num'),
                        'equipment_record_style' => $this->input->post('equipment_sub_style'),
                        'equipment_record_serial' => $this->input->post('equipment_sub_serial'),
                        'equipment_record_subunit' => $this->input->post('equipment_sub_unit'),
                        'equipment_record_date_register' => date('Y-m-d H:i:s'),
                        'equipment_record_date_collect' => date('Y-m-d H:i:s'),
                        'equipment_record_amount' => $this->input->post('equipment_sub_amount'),
                        'equipment_record_price' => $this->input->post('equipment_sub_price'),
                        'equipment_record_sum_price' => $this->input->post('equipment_sub_price'),
                        'equipment_record_brand' => $this->input->post('equipment_sub_brand'),
                        'equipment_record_model' => $this->input->post('equipment_sub_modle'),
                        'equipment_record_color' => $this->input->post('equipment_sub_color'),
                        'equipment_record_size' => $this->input->post('equipment_sub_size'),
                        'equipment_record_origin' => $this->input->post('equipment_sub_origin'),
                        'equipment_record_typebuy' => $this->input->post('equipment_sub_typebuy'),
                        'equipment_record_typemoney' => $this->input->post('equipment_sub_typemoney'),
                        'equipment_record_typeequipment' => $this->input->post('equipment_sub_type'),
                        'equipment_record_department_sub' => $this->input->post('equipment_sub_location'),
                        'equipment_record_dealer' => $this->input->post('equipment_sub_dealer'),
                        'equipment_record_num_file_relevant' => $this->input->post('equipment_record_num_file_relevant'),
                        'id_person_add' => $this->input->post('id_person'),
                        'date_time_add' => date('Y-m-d H:i:s'),
                        'equipment_record_file_relevant' => $filename

                );
                //       die(print_r($data));

                //file 
                $this->db->insert('equipment_record', $data);
        }
        public function withdraw_insert()
        {
                if (!empty($this->input->post('addmore'))) {


                        foreach ($this->input->post('addmore') as $key => $value) {


                                $this->db->insert('equipment_withdraw', $value);
                        }
                }
        }
        public function withdraw_update()
        {

                $data = array(

                        'department_sub_number_file' => $this->input->post('addmore[0][department_sub_number_file]'),
                        'fiscal_year' => $this->input->post('addmore[0][fiscal_year]'),
                        'date_time' => date('Y-m-d H:i:s')
                );
                $this->db->where('department_sub_number_file', $this->input->post('department_sub_number_file'));
                $query = $this->db->update('equipment_withdraw', $data);
        }
        public function withdraw_insert2()
        {
                // $filename = $this->upload->file_name;
                $data = array(
                        'equipment_record_year' => $this->input->post('addmore[0][fiscal_year]'),
                        'equipment_record_type' => '7',
                        'equipment_record_from' => '1',
                        'equipment_record_name' => $this->input->post('addmore[0][equipment_name]'),
                        'equipment_record_num' => $this->input->post('addmore[0][equipment_num]'),
                        'equipment_record_style' => '-',
                        'equipment_record_serial' => '-',
                        'equipment_record_subunit' => '1',
                        'equipment_record_date_register' => date('Y-m-d H:i:s'),
                        'equipment_record_date_collect' => date('Y-m-d H:i:s'),
                        'equipment_record_amount' => $this->input->post('addmore[0][amount]'),
                        'equipment_record_price' => $this->input->post('addmore[0][price]'),
                        'equipment_record_sum_price' => $this->input->post('addmore[0][sum_price]'),
                        'equipment_record_brand' => '1',
                        'equipment_record_model' => '1',
                        'equipment_record_color' => '1',
                        'equipment_record_size' => '1',
                        'equipment_record_origin' => '1',
                        'equipment_record_typebuy' => '1',
                        'equipment_record_typemoney' => '1',
                        'equipment_record_typeequipment' => '1',
                        'equipment_record_department_sub' => $this->input->post('department_sub'),
                        'equipment_record_dealer' => '1',
                        'equipment_record_num_file_relevant' => $this->input->post('addmore[0][department_sub_number_file]'),
                        'id_person_add' => $this->input->post('id_person'),
                        'date_time_add' => date('Y-m-d H:i:s')
                        // 'equipment_record_file_relevant' => $filename

                );
                //       die(print_r($data));

                //file 
                $this->db->insert('equipment_record', $data);
        }
        public function query_equipment_record($equipment_num)
        {
                $this->db->select('el.*,er.equipment_record_id,er.equipment_record_type,er.equipment_record_date_register,ert.equipment_record_type_name');
                // $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
                // $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                // $this->db->join('equipment_num en', 'en.equipment_num=el.equipment_num');
                $this->db->join('equipment_record_type ert', 'ert.equipment_record_type_id=er.equipment_record_type');
                $this->db->join('equipment_record er', 'er.equipment_record_id=el.equipment_record_id', 'left');
                $this->db->where('el.equipment_num', $equipment_num);
                // $this->db->order_by('rc.equipment_sub_num', 'ASC');
                $query = $this->db->get('equipment_log el');
                return $query->result();
        }
        public function query_equipment_record1($equipment_num)
        {
                $this->db->select('el.*,RIGHT(er.equipment_record_year, 2) AS last_two_characters_year,er.equipment_record_id,
                er.equipment_record_type,er.equipment_record_date_register,er.equipment_record_dealer,er.equipment_record_department_sub,
                er.equipment_record_typebuy,ert.equipment_record_type_name,ed.equipment_dealer_name,ds.department_sub_name,etb.equipment_typebuy_name,
                er.equipment_record_typemoney,etm.equipment_typemoney_name,er.equipment_record_typewithdraw,er.equipment_record_transfer,edt.equipment_depart_transfer_name');
                // $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                // $this->db->join('equipment_num en', 'en.equipment_num=el.equipment_num');
                $this->db->join('equipment_typebuy etb', 'etb.equipment_typebuy_id=er.equipment_record_typebuy');
                $this->db->join('equipment_typemoney etm', 'etm.equipment_typemoney_id=er.equipment_record_typemoney');
                $this->db->join('department_sub ds', 'ds.department_sub_id=er.equipment_record_department_sub');
                $this->db->join('equipment_dealer ed', 'ed.equipment_dealer_id=er.equipment_record_dealer');
                $this->db->join('equipment_record_type ert', 'ert.equipment_record_type_id=er.equipment_record_type');
                $this->db->join('equipment_log el', 'el.equipment_record_id=er.equipment_record_id', 'left');
                $this->db->join('equipment_depart_transfer edt', 'edt.equipment_depart_transfer_id=er.equipment_record_transfer', 'left');
                $this->db->where('el.equipment_num', $equipment_num);
                // $this->db->order_by('rc.equipment_sub_num', 'ASC');
                $query = $this->db->get('equipment_record er');
                return $query->result();
        }

        //CRUD Hist การซ่อมบำรุง
        public function insert_equipment_hist()
        {
                if (!empty($this->input->post('addmore'))) {
                        foreach ($this->input->post('addmore') as $key => $value) {
                                // die(print_r($value));
                                $this->db->insert('equipment_hist', $value);
                        }
                }
        }

        public function all_equipment_sub()
        {
                $this->db->select('COUNT(equipment_sub_id) AS all_equipment_sub');
                $this->db->from('equipment_sub');
                // $this->db->group_start();
                // $this->db->where('member_tech1',$id_member);
                // $this->db->or_where('member_tech2',$id_member);
                // $this->db->or_where('member_tech3',$id_member);
                // $this->db->group_end();
                $query = $this->db->get();
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function equipment_sub_low()
        {
                $this->db->select('equipment_sub_type,COUNT(equipment_sub_id) AS equipment_sub_low');
                $this->db->from('equipment_sub');
                $this->db->group_start();
                $this->db->where('equipment_sub_type', 2);
                // $this->db->or_where('member_tech2',$id_member);
                // $this->db->or_where('member_tech3',$id_member);
                $this->db->group_end();
                $query = $this->db->get();
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function equipment_sub_high()
        {
                $this->db->select('equipment_sub_type,COUNT(equipment_sub_id) AS equipment_sub_high');
                $this->db->from('equipment_sub');
                $this->db->group_start();
                $this->db->where('equipment_sub_type', 3);
                // $this->db->or_where('member_tech2',$id_member);
                // $this->db->or_where('member_tech3',$id_member);
                $this->db->group_end();
                $query = $this->db->get();
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function sum_equipment_sub()
        {
                $this->db->select('SUM(equipment_sub_price) AS sum_equipment_sub');
                $this->db->from('equipment_sub');
                // $this->db->group_start();
                // $this->db->where('member_tech1',$id_member);
                // $this->db->or_where('member_tech2',$id_member);
                // $this->db->or_where('member_tech3',$id_member);
                // $this->db->group_end();
                $query = $this->db->get();
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
}
