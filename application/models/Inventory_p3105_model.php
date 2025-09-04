<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Inventory_p3105_model extends CI_Model
{
        public function insert_receive_step1()
        {
                $filename = $this->upload->file_name;
                $data = array(
                        'equipment_record_year' => $this->input->post('fiscal_year'),
                        'equipment_record_type' => $this->input->post('equipment_record_type'),
                        'equipment_record_from' => $this->input->post('equipment_dealer'),
                        'equipment_record_name' => '',
                        'equipment_record_num' => '',
                        'equipment_record_style' => '-',
                        'equipment_record_serial' => '-',
                        'equipment_record_subunit' => '1',
                        'equipment_record_date_register' => date('Y-m-d H:i:s'),
                        'equipment_record_date_collect' => date('Y-m-d H:i:s'),
                        'equipment_record_amount' => '',
                        'equipment_record_price' => '',
                        'equipment_record_sum_price' => '',
                        'equipment_record_brand' => '1',
                        'equipment_record_model' => '1',
                        'equipment_record_color' => '1',
                        'equipment_record_size' => '1',
                        'equipment_record_origin' => '1',
                        'equipment_record_typebuy' => $this->input->post('typebuy'),
                        'equipment_record_typemoney' => $this->input->post('typemoney'),
                        'equipment_record_typeequipment' => '1',
                        'equipment_record_department_sub' => '1',
                        'equipment_record_dealer' => $this->input->post('equipment_dealer'),
                        'equipment_record_num_file_relevant' => $this->input->post('department_sub_number_file'),
                        'equipment_record_department_center' => '1',
                        'status_receive' => '1',
                        'equipment_record_transfer' => '1',
                        'status_withdraw' => null,
                        'id_person_add' => $this->input->post('id_person'),
                        'date_time_add' => date('Y-m-d H:i:s'),
                        'equipment_record_file_relevant' => $filename

                              );
                        //       die(print_r($data));

			//file 
                $this->db->insert('equipment_record', $data);
        }
        public function update_receive_step1()
        {
                $filename = $this->upload->file_name;
                $data = array(
                        'equipment_record_year' => $this->input->post('fiscal_year'),
                        'equipment_record_type' => $this->input->post('equipment_record_type'),
                        'equipment_record_from' => $this->input->post('equipment_dealer'),
                        'equipment_record_name' => '',
                        'equipment_record_num' => '',
                        'equipment_record_style' => '-',
                        'equipment_record_serial' => '-',
                        'equipment_record_subunit' => '1',
                        'equipment_record_date_register' => date('Y-m-d H:i:s'),
                        'equipment_record_date_collect' => date('Y-m-d H:i:s'),
                        'equipment_record_amount' => '',
                        'equipment_record_price' => '',
                        'equipment_record_sum_price' => '',
                        'equipment_record_brand' => '1',
                        'equipment_record_model' => '1',
                        'equipment_record_color' => '1',
                        'equipment_record_size' => '1',
                        'equipment_record_origin' => '1',
                        'equipment_record_typebuy' => $this->input->post('typebuy'),
                        'equipment_record_typemoney' => $this->input->post('typemoney'),
                        'equipment_record_typeequipment' => '1',
                        'equipment_record_department_sub' => '1',
                        'equipment_record_dealer' => $this->input->post('equipment_dealer'),
                        'equipment_record_num_file_relevant' => $this->input->post('department_sub_number_file'),
                        'equipment_record_department_center' => '1',
                        'status_receive' => '1',
                        'equipment_record_transfer' => '1',
                        'status_withdraw' => null,
                        'id_person_add' => $this->input->post('id_person'),
                        'date_time_add' => date('Y-m-d H:i:s')

                              );
                            //   die(print_r($data));

			//file 
                $this->db->where('equipment_record_id', $this->input->post('equipment_record_id'));
                $this->db->update('equipment_record', $data);
        }
        public function insert_receive_step2()
        {
                $data = array(
                    
                    'id_person_update' => $this->input->post('id_person'),
                    'equipment_record_num' => $this->input->post('addmore[0][equipment_num]'),
                    'equipment_record_name' => $this->input->post('addmore[0][equipment_name]'),
                    'equipment_record_amount' => $this->input->post('addmore[0][amount]'),
                    'equipment_record_price' => $this->input->post('addmore[0][price]'),
                    'equipment_record_sum_price' => $this->input->post('addmore[0][sum_price]'),
                    'status_receive' => '2'
                );
                        //       die(print_r($data));

                $this->db->where('equipment_record_id', $this->input->post('addmore[0][equipment_record_id]'));
                $this->db->update('equipment_record',$data);

                if(!empty($this->input->post('addmore'))){

           		 foreach ($this->input->post('addmore') as $key => $value)
           		  {
                
                $this->db->insert('equipment_log',$value);
            		}
            
        			} //form vali
        			$data = array(
                    
                    'date_time' => date('Y-m-d H:i:s')
                );
                $this->db->where('equipment_record_id', $this->input->post('addmore[0][equipment_record_id]'));
                $query=$this->db->update('equipment_log',$data);

        }
        public function insert_receive_step3()
        {
                $data = array(
                    
                    'id_person_update' => $this->input->post('id_person'),
                    'status_receive' => '3'
                );
                        //       die(print_r($data));
               
                $this->db->where('equipment_record_id', $this->input->post('equipment_record_id'));
                $query=$this->db->update('equipment_record',$data);

        }
        public function insert_withdraw_step1()
        {
                $filename = $this->upload->file_name;
                $data = array(
                        'equipment_record_year' => $this->input->post('fiscal_year'),
                        'equipment_record_type' => '7',
                        'equipment_record_from' => '1',
                        'equipment_record_name' => '',
                        'equipment_record_num' => '',
                        'equipment_record_style' => '-',
                        'equipment_record_serial' => '-',
                        'equipment_record_subunit' => '1',
                        'equipment_record_date_register' => date('Y-m-d H:i:s'),
                        'equipment_record_date_collect' => date('Y-m-d H:i:s'),
                        'equipment_record_amount' => '',
                        'equipment_record_price' => '',
                        'equipment_record_sum_price' => '',
                        'equipment_record_brand' => '1',
                        'equipment_record_model' => '1',
                        'equipment_record_color' => '1',
                        'equipment_record_size' => '1',
                        'equipment_record_origin' => '1',
                        'equipment_record_typebuy' => '1',
                        'equipment_record_typemoney' => $this->input->post('typemoney'),
                        'equipment_record_typeequipment' => '1',
                        'equipment_record_typewithdraw' => $this->input->post('typewithdraw'),
                        'equipment_record_department_sub' => $this->input->post('department_withdraw'),
                        'equipment_record_dealer' => '1',
                        'equipment_record_num_file_relevant' => $this->input->post('department_sub_number_file'),
                        'equipment_record_department_center' => $this->input->post('department_center'),
                        'status_withdraw' => '1',
                        'equipment_record_transfer' => '1',
                        'id_person_add' => $this->input->post('id_person'),
                        'date_time_add' => date('Y-m-d H:i:s'),
                        'equipment_record_file_relevant' => $filename

                              );
                        //       die(print_r($data));

			//file 
                $this->db->insert('equipment_record', $data);
        }
        public function update_return_step1()
        {
                $data = array(
                        'equipment_record_year' => $this->input->post('fiscal_year'),
                        'equipment_record_type' => '8',
                        'equipment_record_from' => '1',
                        'equipment_record_name' => '',
                        'equipment_record_num' => '',
                        'equipment_record_style' => '-',
                        'equipment_record_serial' => '-',
                        'equipment_record_subunit' => '1',
                        'equipment_record_date_register' => date('Y-m-d H:i:s'),
                        'equipment_record_date_collect' => date('Y-m-d H:i:s'),
                        'equipment_record_amount' => '',
                        'equipment_record_price' => '',
                        'equipment_record_sum_price' => '',
                        'equipment_record_brand' => '1',
                        'equipment_record_model' => '1',
                        'equipment_record_color' => '1',
                        'equipment_record_size' => '1',
                        'equipment_record_origin' => '1',
                        'equipment_record_typebuy' => $this->input->post('typebuy'),
                        'equipment_record_typemoney' => $this->input->post('typemoney'),
                        'equipment_record_typeequipment' => '1',
                        'equipment_record_typereturn' => $this->input->post('typereturn'),
                        'equipment_record_department_sub' => $this->input->post('department_withdraw'),
                        'equipment_record_dealer' => '1',
                        'equipment_record_num_file_relevant' => $this->input->post('department_sub_number_file'),
                        'equipment_record_department_center' => $this->input->post('department_center'),
                        'status_return' => '1',
                        'equipment_record_transfer' => '1',
                        'id_person_update' => $this->input->post('id_person'),
                        'date_time_update' => date('Y-m-d H:i:s')

                              );
                        //       die(print_r($data));

			//file 
                $this->db->where('equipment_record_id', $this->input->post('equipment_record_id'));
                $this->db->update('equipment_record', $data);
        }
        public function insert_return_step1()
        {
                $filename = $this->upload->file_name;
                $data = array(
                        'equipment_record_year' => $this->input->post('fiscal_year'),
                        'equipment_record_type' => '8',
                        'equipment_record_from' => '1',
                        'equipment_record_name' => '',
                        'equipment_record_num' => '',
                        'equipment_record_style' => '-',
                        'equipment_record_serial' => '-',
                        'equipment_record_subunit' => '1',
                        'equipment_record_date_register' => date('Y-m-d H:i:s'),
                        'equipment_record_date_collect' => date('Y-m-d H:i:s'),
                        'equipment_record_amount' => '',
                        'equipment_record_price' => '',
                        'equipment_record_sum_price' => '',
                        'equipment_record_brand' => '1',
                        'equipment_record_model' => '1',
                        'equipment_record_color' => '1',
                        'equipment_record_size' => '1',
                        'equipment_record_origin' => '1',
                        'equipment_record_typebuy' => $this->input->post('typebuy'),
                        'equipment_record_typemoney' => $this->input->post('typemoney'),
                        'equipment_record_typeequipment' => '1',
                        'equipment_record_typereturn' => $this->input->post('typereturn'),
                        'equipment_record_department_sub' => $this->input->post('department_withdraw'),
                        'equipment_record_dealer' => '1',
                        'equipment_record_num_file_relevant' => $this->input->post('department_sub_number_file'),
                        'equipment_record_department_center' => $this->input->post('department_center'),
                        'status_return' => '1',
                        'equipment_record_transfer' => '1',
                        'id_person_add' => $this->input->post('id_person'),
                        'date_time_add' => date('Y-m-d H:i:s'),
                        'equipment_record_file_relevant' => $filename

                              );
                            //   die(print_r($data));

			//file 
                $this->db->insert('equipment_record', $data);
        }
        public function insert_transfer_step1()
        {
                $filename = $this->upload->file_name;
                $data = array(
                        'equipment_record_year' => $this->input->post('fiscal_year'),
                        'equipment_record_type' => '9',
                        'equipment_record_from' => '1',
                        'equipment_record_name' => '',
                        'equipment_record_num' => '',
                        'equipment_record_style' => '-',
                        'equipment_record_serial' => '-',
                        'equipment_record_subunit' => '1',
                        'equipment_record_date_register' => date('Y-m-d H:i:s'),
                        'equipment_record_date_collect' => date('Y-m-d H:i:s'),
                        'equipment_record_amount' => '',
                        'equipment_record_price' => '',
                        'equipment_record_sum_price' => '',
                        'equipment_record_brand' => '1',
                        'equipment_record_model' => '1',
                        'equipment_record_color' => '1',
                        'equipment_record_size' => '1',
                        'equipment_record_origin' => '1',
                        'equipment_record_typebuy' => $this->input->post('typebuy'),
                        'equipment_record_typemoney' => $this->input->post('typemoney'),
                        'equipment_record_typeequipment' => '1',
                        'equipment_record_typereturn' => $this->input->post('typereturn'),
                        'equipment_record_department_sub' => '1',
                        'equipment_record_transfer' => $this->input->post('department_withdraw'),
                        'equipment_record_dealer' => '1',
                        'equipment_record_num_file_relevant' => $this->input->post('department_sub_number_file'),
                        'equipment_record_department_center' => $this->input->post('department_center'),
                        'status_transfer' => '1',
                        'id_person_add' => $this->input->post('id_person'),
                        'date_time_add' => date('Y-m-d H:i:s'),
                        'equipment_record_file_relevant' => $filename

                              );
                        //       die(print_r($data));

			//file 
                $this->db->insert('equipment_record', $data);
        }
        public function update_transfer_step1()
        {
                $data = array(
                        'equipment_record_year' => $this->input->post('fiscal_year'),
                        'equipment_record_type' => '9',
                        'equipment_record_from' => '1',
                        'equipment_record_name' => '',
                        'equipment_record_num' => '',
                        'equipment_record_style' => '-',
                        'equipment_record_serial' => '-',
                        'equipment_record_subunit' => '1',
                        'equipment_record_date_register' => date('Y-m-d H:i:s'),
                        'equipment_record_date_collect' => date('Y-m-d H:i:s'),
                        'equipment_record_amount' => '',
                        'equipment_record_price' => '',
                        'equipment_record_sum_price' => '',
                        'equipment_record_brand' => '1',
                        'equipment_record_model' => '1',
                        'equipment_record_color' => '1',
                        'equipment_record_size' => '1',
                        'equipment_record_origin' => '1',
                        'equipment_record_typebuy' => $this->input->post('typebuy'),
                        'equipment_record_typemoney' => $this->input->post('typemoney'),
                        'equipment_record_typeequipment' => '1',
                        'equipment_record_typereturn' => $this->input->post('typereturn'),
                        'equipment_record_department_sub' => '1',
                        'equipment_record_transfer' => $this->input->post('department_withdraw'),
                        'equipment_record_dealer' => '1',
                        'equipment_record_num_file_relevant' => $this->input->post('department_sub_number_file'),
                        'equipment_record_department_center' => $this->input->post('department_center'),
                        'status_transfer' => '1',
                        'id_person_update' => $this->input->post('id_person'),
                        'date_time_update' => date('Y-m-d H:i:s')

                              );
                        //       die(print_r($data));

			//file 
                $this->db->where('equipment_record_id', $this->input->post('equipment_record_id'));
                $this->db->update('equipment_record', $data);
        }
        public function data_equipment_record($equipment_record_id)
        {
                $this->db->select('equipment_record.*,h.equipment_typemoney_name,j.*,k.department_sub_name,kk.department_sub_name department_center,
                ert.*,g.equipment_typebuy_id,g.equipment_typebuy_name');
                // $this->db->join('equipment_subunit a', 'a.equipment_subunit_id=equipment_sub.equipment_sub_unit');
                // $this->db->join('equipment_brand b', 'b.equipment_brand_id=equipment_sub.equipment_sub_brand');
                // $this->db->join('equipment_model c', 'c.equipment_model_id=equipment_sub.equipment_sub_model');
                // $this->db->join('equipment_color d', 'd.equipment_color_id=equipment_sub.equipment_sub_color');
                // $this->db->join('equipment_size e', 'e.equipment_size_id=equipment_sub.equipment_sub_size');
                // $this->db->join('equipment_origin f', 'f.equipment_origin_id=equipment_sub.equipment_sub_origin');
                $this->db->join('equipment_typebuy g', 'g.equipment_typebuy_id=equipment_record.equipment_record_typebuy');
                $this->db->join('equipment_typemoney h', 'h.equipment_typemoney_id=equipment_record.equipment_record_typemoney');
                // $this->db->join('equipment_typereturn i', 'i.equipment_typereturn_id=equipment_record.equipment_record_typereturn');
                $this->db->join('equipment_dealer j', 'j.equipment_dealer_id=equipment_record.equipment_record_from');
                $this->db->join('department_sub k', 'k.department_sub_id=equipment_record.equipment_record_department_sub');
                $this->db->join('department_sub kk', 'kk.department_sub_id=equipment_record.equipment_record_department_center');
                // $this->db->join('building l', 'l.building_id=equipment_sub.equipment_sub_building');
                // $this->db->join('building_floor m', 'm.building_floor_id=equipment_sub.equipment_sub_floor');
                // $this->db->join('equipment_status n', 'n.equipment_status_id=equipment_sub.equipment_sub_status');
                $this->db->join('equipment_record_type ert', 'ert.equipment_record_type_id=equipment_record.equipment_record_type');
                $this->db->where('equipment_record_id', $equipment_record_id);
                $query = $this->db->get('equipment_record');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function data_equipment_record_return($equipment_record_id)
        {
                $this->db->select('equipment_record.*,h.equipment_typemoney_name,j.*,k.department_sub_name,kk.department_sub_name department_center,
                ert.*,i.equipment_typereturn_id,i.equipment_typereturn_name');
                // $this->db->join('equipment_subunit a', 'a.equipment_subunit_id=equipment_sub.equipment_sub_unit');
                // $this->db->join('equipment_brand b', 'b.equipment_brand_id=equipment_sub.equipment_sub_brand');
                // $this->db->join('equipment_model c', 'c.equipment_model_id=equipment_sub.equipment_sub_model');
                // $this->db->join('equipment_color d', 'd.equipment_color_id=equipment_sub.equipment_sub_color');
                // $this->db->join('equipment_size e', 'e.equipment_size_id=equipment_sub.equipment_sub_size');
                // $this->db->join('equipment_origin f', 'f.equipment_origin_id=equipment_sub.equipment_sub_origin');
                // $this->db->join('equipment_typebuy g', 'g.equipment_typebuy_id=equipment_sub.equipment_sub_typebuy');
                $this->db->join('equipment_typemoney h', 'h.equipment_typemoney_id=equipment_record.equipment_record_typemoney');
                $this->db->join('equipment_typereturn i', 'i.equipment_typereturn_id=equipment_record.equipment_record_typereturn');
                $this->db->join('equipment_dealer j', 'j.equipment_dealer_id=equipment_record.equipment_record_from');
                $this->db->join('department_sub k', 'k.department_sub_id=equipment_record.equipment_record_department_sub');
                $this->db->join('department_sub kk', 'kk.department_sub_id=equipment_record.equipment_record_department_center');
                // $this->db->join('building l', 'l.building_id=equipment_sub.equipment_sub_building');
                // $this->db->join('building_floor m', 'm.building_floor_id=equipment_sub.equipment_sub_floor');
                // $this->db->join('equipment_status n', 'n.equipment_status_id=equipment_sub.equipment_sub_status');
                $this->db->join('equipment_record_type ert', 'ert.equipment_record_type_id=equipment_record.equipment_record_type');
                $this->db->where('equipment_record_id', $equipment_record_id);
                $query = $this->db->get('equipment_record');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function data_equipment_record_transfer($equipment_record_id)
        {
                $this->db->select('equipment_record.*,h.equipment_typemoney_name,j.*,k.department_sub_name,kk.department_sub_name department_center,
                ert.*,g.*');
                // $this->db->join('equipment_subunit a', 'a.equipment_subunit_id=equipment_sub.equipment_sub_unit');
                // $this->db->join('equipment_brand b', 'b.equipment_brand_id=equipment_sub.equipment_sub_brand');
                // $this->db->join('equipment_model c', 'c.equipment_model_id=equipment_sub.equipment_sub_model');
                // $this->db->join('equipment_color d', 'd.equipment_color_id=equipment_sub.equipment_sub_color');
                // $this->db->join('equipment_size e', 'e.equipment_size_id=equipment_sub.equipment_sub_size');
                // $this->db->join('equipment_origin f', 'f.equipment_origin_id=equipment_sub.equipment_sub_origin');
                $this->db->join('equipment_typebuy g', 'g.equipment_typebuy_id=equipment_record.equipment_record_typebuy');
                $this->db->join('equipment_typemoney h', 'h.equipment_typemoney_id=equipment_record.equipment_record_typemoney');
                // $this->db->join('equipment_typereturn i', 'i.equipment_typereturn_id=equipment_record.equipment_record_typereturn');
                $this->db->join('equipment_depart_transfer j', 'j.equipment_depart_transfer_id=equipment_record.equipment_record_transfer');
                $this->db->join('department_sub k', 'k.department_sub_id=equipment_record.equipment_record_department_sub');
                $this->db->join('department_sub kk', 'kk.department_sub_id=equipment_record.equipment_record_department_center');
                // $this->db->join('building l', 'l.building_id=equipment_sub.equipment_sub_building');
                // $this->db->join('building_floor m', 'm.building_floor_id=equipment_sub.equipment_sub_floor');
                // $this->db->join('equipment_status n', 'n.equipment_status_id=equipment_sub.equipment_sub_status');
                $this->db->join('equipment_record_type ert', 'ert.equipment_record_type_id=equipment_record.equipment_record_type');
                $this->db->where('equipment_record_id', $equipment_record_id);
                $query = $this->db->get('equipment_record');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function insert_withdraw_step2()
        {
                $data = array(
                    
                    'id_person_update' => $this->input->post('id_person'),
                    'equipment_record_num' => $this->input->post('addmore[0][equipment_num]'),
                    'equipment_record_name' => $this->input->post('addmore[0][equipment_name]'),
                    'equipment_record_amount' => $this->input->post('addmore[0][amount]'),
                    'equipment_record_price' => $this->input->post('addmore[0][price]'),
                    'equipment_record_sum_price' => $this->input->post('addmore[0][sum_price]'),
                    'status_withdraw' => '2'
                );
                        //       die(print_r($data));

                $this->db->where('equipment_record_id', $this->input->post('addmore[0][equipment_record_id]'));
                $this->db->update('equipment_record',$data);

                if(!empty($this->input->post('addmore'))){

           		 foreach ($this->input->post('addmore') as $key => $value)
           		  {
                
                $this->db->insert('equipment_log',$value);
            		}
            
        			} //form vali
        			$data = array(
                    
                    'date_time' => date('Y-m-d H:i:s')
                );
                $this->db->where('equipment_record_id', $this->input->post('addmore[0][equipment_record_id]'));
                $query=$this->db->update('equipment_log',$data);

        }
        public function insert_withdraw_step3()
        {
                $data = array(
                    
                    'id_person_update' => $this->input->post('id_person'),
                    'status_withdraw' => '3'
                );
                        //       die(print_r($data));
               
                $this->db->where('equipment_record_id', $this->input->post('equipment_record_id'));
                $query=$this->db->update('equipment_record',$data);

        }
        public function insert_return_step2()
        {
                $data = array(
                    
                    'id_person_update' => $this->input->post('id_person'),
                    'equipment_record_num' => $this->input->post('addmore[0][equipment_num]'),
                    'equipment_record_name' => $this->input->post('addmore[0][equipment_name]'),
                    'equipment_record_amount' => $this->input->post('addmore[0][amount]'),
                    'equipment_record_price' => $this->input->post('addmore[0][price]'),
                    'equipment_record_sum_price' => $this->input->post('addmore[0][sum_price]'),
                    'status_return' => '2'
                );
                        //       die(print_r($data));

                $this->db->where('equipment_record_id', $this->input->post('addmore[0][equipment_record_id]'));
                $this->db->update('equipment_record',$data);

                if(!empty($this->input->post('addmore'))){

           		 foreach ($this->input->post('addmore') as $key => $value)
           		  {
                
                $this->db->insert('equipment_log',$value);
            		}
            
        			} //form vali
        			$data = array(
                    
                    'date_time' => date('Y-m-d H:i:s')
                );
                $this->db->where('equipment_record_id', $this->input->post('addmore[0][equipment_record_id]'));
                $query=$this->db->update('equipment_log',$data);

        }
        public function insert_return_step3()
        {
                $data = array(
                    
                    'id_person_update' => $this->input->post('id_person'),
                    'status_return' => '3'
                );
                        //       die(print_r($data));
               
                $this->db->where('equipment_record_id', $this->input->post('equipment_record_id'));
                $query=$this->db->update('equipment_record',$data);

        }
        public function insert_transfer_step2()
        {
                $data = array(
                    
                    'id_person_update' => $this->input->post('id_person'),
                    'equipment_record_num' => $this->input->post('addmore[0][equipment_num]'),
                    'equipment_record_name' => $this->input->post('addmore[0][equipment_name]'),
                    'equipment_record_amount' => $this->input->post('addmore[0][amount]'),
                    'equipment_record_price' => $this->input->post('addmore[0][price]'),
                    'equipment_record_sum_price' => $this->input->post('addmore[0][sum_price]'),
                    'status_transfer' => '2'
                );
                        //       die(print_r($data));

                $this->db->where('equipment_record_id', $this->input->post('addmore[0][equipment_record_id]'));
                $this->db->update('equipment_record',$data);

                if(!empty($this->input->post('addmore'))){

           		 foreach ($this->input->post('addmore') as $key => $value)
           		  {
                
                $this->db->insert('equipment_log',$value);
            		}
            
        			} //form vali
        			$data = array(
                    
                    'date_time' => date('Y-m-d H:i:s')
                );
                $this->db->where('equipment_record_id', $this->input->post('addmore[0][equipment_record_id]'));
                $query=$this->db->update('equipment_log',$data);

        }
        public function insert_transfer_step3()
        {
                $data = array(
                    
                    'id_person_update' => $this->input->post('id_person'),
                    'status_transfer' => '3'
                );
                        //       die(print_r($data));
               
                $this->db->where('equipment_record_id', $this->input->post('equipment_record_id'));
                $query=$this->db->update('equipment_record',$data);

        }
        public function data_print($equipment_record_id)
        {
                $this->db->select('equipment_record.*,k.department_sub_name,kk.department_sub_name AS department_center_name,h.equipment_typemoney_name');
                // $this->db->join('equipment_subunit a', 'a.equipment_subunit_id=equipment_sub.equipment_sub_unit');
                // $this->db->join('equipment_brand b', 'b.equipment_brand_id=equipment_sub.equipment_sub_brand');
                // $this->db->join('equipment_model c', 'c.equipment_model_id=equipment_sub.equipment_sub_model');
                // $this->db->join('equipment_color d', 'd.equipment_color_id=equipment_sub.equipment_sub_color');
                // $this->db->join('equipment_size e', 'e.equipment_size_id=equipment_sub.equipment_sub_size');
                // $this->db->join('equipment_origin f', 'f.equipment_origin_id=equipment_record.equipment_record_origin');
                // $this->db->join('equipment_typebuy g', 'g.equipment_typebuy_id=equipment_sub.equipment_sub_typebuy');
                $this->db->join('equipment_typemoney h', 'h.equipment_typemoney_id=equipment_record.equipment_record_typemoney');
                // $this->db->join('equipment_type i', 'i.equipment_type_id=equipment_sub.equipment_sub_type');
                // $this->db->join('equipment_dealer j', 'j.equipment_dealer_id=equipment_sub.equipment_sub_dealer');
                $this->db->join('department_sub k', 'k.department_sub_id=equipment_record.equipment_record_department_sub');
                $this->db->join('department_sub kk', 'kk.department_sub_id=equipment_record.equipment_record_department_center');
                // $this->db->join('equipment_withdraw wd', 'wd.equipment_record_id=equipment_record.equipment_record_id');
                // $this->db->join('building l', 'l.building_id=equipment_sub.equipment_sub_building');
                // $this->db->join('building_floor m', 'm.building_floor_id=equipment_sub.equipment_sub_floor');
                // $this->db->join('equipment_status n', 'n.equipment_status_id=equipment_sub.equipment_sub_status');
                $this->db->where('equipment_record_id', $equipment_record_id);
                $query = $this->db->get('equipment_record');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function sum($equipment_record_id)
        {
                $this->db->select('SUM(el.sum_price) AS Total');
                $this->db->join('equipment_log el', 'el.equipment_record_id=rs.equipment_record_id');
                $this->db->where('rs.equipment_record_id', $equipment_record_id);
                $query = $this->db->get('equipment_record rs');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function query_equipment_record($equipment_record_id)
        {
                $this->db->select('*');
                $this->db->join('department_sub ds', 'ds.department_sub_id=rs.equipment_record_department_sub');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=rs.equipment_record_typemoney');
                $this->db->where('rs.equipment_record_id', $equipment_record_id);
                $query = $this->db->get('equipment_record rs');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function query_equipment_record_edit_withdraw($equipment_record_id)
        {
                $this->db->select('*');
                $this->db->join('department_sub ds', 'ds.department_sub_id=rs.equipment_record_department_sub');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=rs.equipment_record_typemoney');
                $this->db->join('equipment_typewithdraw tw', 'tw.equipment_typewithdraw_id=rs.equipment_record_typewithdraw');
                $this->db->where('rs.equipment_record_id', $equipment_record_id);
                $query = $this->db->get('equipment_record rs');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function query_equipment_record_edit_return($equipment_record_id)
        {
                $this->db->select('rs.*,ds.department_sub_name,tm.equipment_typemoney_name,tb.equipment_typebuy_name,trn.equipment_typereturn_name');
                $this->db->join('department_sub ds', 'ds.department_sub_id=rs.equipment_record_department_sub');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=rs.equipment_record_typemoney');
                $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=rs.equipment_record_typebuy');
                $this->db->join('equipment_typereturn trn', 'trn.equipment_typereturn_id=rs.equipment_record_typereturn');
                $this->db->where('rs.equipment_record_id', $equipment_record_id);
                $query = $this->db->get('equipment_record rs');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function query_equipment_record_edit_transfer($equipment_record_id)
        {
                $this->db->select('rs.*,a.equipment_depart_transfer_name,tm.equipment_typemoney_name,tb.equipment_typebuy_name');
                $this->db->join('equipment_depart_transfer a', 'a.equipment_depart_transfer_id=rs.equipment_record_transfer');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=rs.equipment_record_typemoney');
                $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=rs.equipment_record_typebuy');
                $this->db->where('rs.equipment_record_id', $equipment_record_id);
                $query = $this->db->get('equipment_record rs');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function query_equipment_record_edit($equipment_record_id)
        {
                $this->db->select('*');
                $this->db->join('department_sub ds', 'ds.department_sub_id=rs.equipment_record_department_sub');
                $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=rs.equipment_record_typemoney');
                $this->db->join('equipment_dealer ed', 'ed.equipment_dealer_id=rs.equipment_record_dealer');
                $this->db->join('equipment_record_type ert', 'ert.equipment_record_type_id=rs.equipment_record_type');
                $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=rs.equipment_record_typebuy');
                $this->db->where('rs.equipment_record_id', $equipment_record_id);
                $query = $this->db->get('equipment_record rs');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
        public function receive_list($equipment_record_id)
        {
                $this->db->select('es.*,ds.*,est.*');
                $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
                // $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                // $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=es.equipment_sub_typebuy');
                $this->db->join('equipment_status est', 'est.equipment_status_id=es.equipment_sub_status');
                $this->db->where('es.equipment_record_id', $equipment_record_id);
                // $this->db->order_by('esl.equipment_sub_num', 'ASC');
                $query = $this->db->get('equipment_sub es');
                return $query->result();
        }
        public function withdraw_list($equipment_record_id)
        {
                $this->db->select('*');
                // $this->db->join('department_sub ds', 'ds.department_sub_id=es.equipment_sub_location');
                // $this->db->join('equipment_typemoney tm', 'tm.equipment_typemoney_id=es.equipment_sub_typemoney');
                // $this->db->join('equipment_typebuy tb', 'tb.equipment_typebuy_id=es.equipment_sub_typebuy');
                // $this->db->join('equipment_status est', 'est.equipment_status_id=es.equipment_sub_status');
                $this->db->where('esl.equipment_record_id', $equipment_record_id);
                // $this->db->order_by('esl.equipment_sub_num', 'ASC');
                $query = $this->db->get('equipment_sub_log esl');
                return $query->result();
        }
}
