<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Print_model extends CI_Model
{
        public function __construct()
        {
                parent::__construct();
        }
        public function print_data($equipment_num)
        {
                $mpdf = new \Mpdf\Mpdf([]);

                $this->db->select('equipment_sub.*,k.department_sub_name');
                $this->db->join('department_sub k', 'k.department_sub_id=equipment_sub.equipment_sub_location');
                $this->db->where('equipment_num', $equipment_num);
                $this->db->order_by('equipment_sub_id', 'DESC');
                $query = $this->db->get('equipment_sub');
                return $query->result();
        }
        public function print_p3105_where_year($year)
        {
                $mpdf = new \Mpdf\Mpdf([]);

                if ($year == '-') {
                        $this->db->select("rc.*, RIGHT(rc.equipment_record_year, 2) AS last_two_characters_year,rct.equipment_record_type_name,
        dl.equipment_dealer_name,department_sub_name,edt.equipment_depart_transfer_name");
                        $this->db->join('equipment_record_type rct', 'rct.equipment_record_type_id=rc.equipment_record_type');
                        $this->db->join('equipment_dealer dl', 'dl.equipment_dealer_id=rc.equipment_record_from');
                        $this->db->join('department_sub ds', 'ds.department_sub_id=rc.equipment_record_department_sub');
                        $this->db->join('equipment_depart_transfer edt', 'edt.equipment_depart_transfer_id=rc.equipment_record_transfer');
                        $this->db->where('status_del', 1);
                        $this->db->group_start();
                        $this->db->or_where('status_withdraw', 3);
                        $this->db->or_where('status_receive', 3);
                        $this->db->or_where('status_return', 3);
                        $this->db->or_where('status_transfer', 3);
                        $this->db->group_end();
                        $this->db->order_by('rc.equipment_record_id', 'ASC');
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
                $this->db->where('status_del', 1);
                $this->db->group_start();
                $this->db->or_where('status_withdraw', 3);
                $this->db->or_where('status_receive', 3);
                $this->db->or_where('status_return', 3);
                $this->db->or_where('status_transfer', 3);
                $this->db->group_end();
                $this->db->order_by('rc.equipment_record_id', 'ASC');
                $query = $this->db->get('equipment_record rc');
                return $query->result();
        }

        public function print_withdraw($equipment_record_id)
        {
                $mpdf = new \Mpdf\Mpdf([]);

                $this->db->select("RIGHT(rc.equipment_record_year, 2) AS last_two_characters_year,dl.equipment_dealer_name,ds.department_sub_name,
        dss.department_sub_name AS department_center,su.equipment_subunit_name,el.*");
                $this->db->join('equipment_log el', 'rc.equipment_record_id=el.equipment_record_id');
                $this->db->join('equipment_dealer dl', 'rc.equipment_record_from=dl.equipment_dealer_id');
                $this->db->join('department_sub ds', 'rc.equipment_record_department_sub=ds.department_sub_id');
                $this->db->join('department_sub dss', 'rc.equipment_record_department_center=dss.department_sub_id');
                $this->db->join('equipment_subunit su', 'el.subunit=su.equipment_subunit_id');
                $this->db->where('rc.equipment_record_id', $equipment_record_id);
                // $this->db->group_start();
                // $this->db->or_where('equipment_record_year', $year);
                // // $this->db->or_where('member_tech2',$id_member);
                // // $this->db->or_where('member_tech3',$id_member);
                // $this->db->group_end();
                // $this->db->order_by('rc.equipment_record_id', 'ASC');
                $query = $this->db->get('equipment_record rc');
                return $query->result();
        }

        public function print_68($id)
        {
                $mpdf = new \Mpdf\Mpdf([]);


                $this->db->where('id', $id);
                $query = $this->db->get('tbl_cases');
                return $query->result();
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
        public function query_equipment_control_account2($equipment_num)
        {
                $this->db->select('esl.*,RIGHT(esl.equipment_num, 7) AS last_two_characters_num,er.*');
                $this->db->join('equipment_typebuy etb', 'etb.equipment_typebuy_id=er.equipment_record_typebuy');
                $this->db->join('equipment_typemoney etm', 'etm.equipment_typemoney_id=er.equipment_record_typemoney');
                $this->db->join('department_sub ds', 'ds.department_sub_id=er.equipment_record_department_sub');
                $this->db->join('equipment_dealer ed', 'ed.equipment_dealer_id=er.equipment_record_dealer');
                $this->db->join('equipment_record_type ert', 'ert.equipment_record_type_id=er.equipment_record_type');
                $this->db->join('equipment_record er', 'er.equipment_record_id=esl.equipment_record_id', 'left');
                $this->db->where('esl.equipment_front_num', $equipment_num);
                $query = $this->db->get('equipment_sub_log esl');
                return $query->result();
        }
        public function query_equipment_control_account3($equipment_num)
        {
                $this->db->select('es.*,RIGHT(er.equipment_record_year, 2) AS last_two_characters_year,er.*,ert.equipment_record_type_name,
                ed.equipment_dealer_name,ds.department_sub_name,etb.equipment_typebuy_name,etm.equipment_typemoney_name');
                $this->db->join('equipment_typebuy etb', 'etb.equipment_typebuy_id=er.equipment_record_typebuy');
                $this->db->join('equipment_typemoney etm', 'etm.equipment_typemoney_id=er.equipment_record_typemoney');
                $this->db->join('department_sub ds', 'ds.department_sub_id=er.equipment_record_department_sub');
                $this->db->join('equipment_dealer ed', 'ed.equipment_dealer_id=er.equipment_record_dealer');
                $this->db->join('equipment_record_type ert', 'ert.equipment_record_type_id=er.equipment_record_type');
                $this->db->join('equipment_sub es', 'es.equipment_record_id=er.equipment_record_id', 'left');
                $this->db->where('es.equipment_num', $equipment_num);
                // $this->db->where('er.equipment_record_type !=', 7);
                $query = $this->db->get('equipment_record er');
                return $query->result();
        }
        public function query_equipment_control_account($equipment_num)
        {
                $this->db->select('er.equipment_record_id, er.equipment_record_type, esl.equipment_num, eslw.equipment_record_id AS aa , 
                eslw.equipment_record_type AS asaa ,ert.equipment_record_type_name AS sda ,ert2.equipment_record_type_name AS sda2 ,
                eslw.equipment_department_sub AS department_sub ,ds.department_sub_name AS department_sub_name ,ed.equipment_dealer_name AS equipment_dealer_name');
                $this->db->join('equipment_sub_log esl', 'esl.equipment_record_id=er.equipment_record_id', 'left');
                $this->db->join('equipment_sub_log_withdraw eslw', 'eslw.equipment_num=esl.equipment_num', 'left');
                $this->db->join('equipment_record_type ert', 'ert.equipment_record_type_id=er.equipment_record_type', 'left');
                $this->db->join('equipment_record_type ert2', 'ert2.equipment_record_type_id=eslw.equipment_record_type', 'left');
                $this->db->join('department_sub ds', 'ds.department_sub_id=eslw.equipment_department_sub', 'left');
                $this->db->join('equipment_dealer ed', 'ed.equipment_dealer_id=er.equipment_record_from', 'left');
                $this->db->where('er.equipment_record_num', $equipment_num);
                $this->db->where('er.equipment_record_id !=', 7);
                $this->db->order_by('er.date_time_add');
                $query = $this->db->get('equipment_record er');
                return $query->result();
        }
        public function query_equipment_control_account4($equipment_num)
        {
                $query = $this->db->query("SELECT RIGHT(a.equipment_num,7)AS num7,a.equipment_name,a.equipment_record_type,RIGHT(a.equipment_record_year,2) AS year2,a.equipment_record_id,a.doc_num_receive,a.depart_receive,a.equipment_back_num,ert.equipment_record_type_name
,(select b.doc_num_withdraw from equipment_sub_log b inner join equipment_record c on b.equipment_record_id=c.equipment_record_id where b.equipment_num=a.equipment_num and c.equipment_record_type='7') as doc_num_withdraw
,(select c.equipment_record_amount from equipment_sub_log b inner join equipment_record c on b.equipment_record_id=c.equipment_record_id where b.equipment_num=a.equipment_num and c.equipment_record_type='7') as amount_withdraw
,(select b.equipment_record_id from equipment_sub_log b inner join equipment_record c on b.equipment_record_id=c.equipment_record_id where b.equipment_num=a.equipment_num and c.equipment_record_type='7') as equipment_record_id_withdraw
,(select RIGHT(b.equipment_record_year,2) from equipment_sub_log b inner join equipment_record c on b.equipment_record_id=c.equipment_record_id where b.equipment_num=a.equipment_num and c.equipment_record_type='7') as year2_withdraw
,(select ert.equipment_record_type_name from equipment_sub_log b inner join equipment_record c on b.equipment_record_id=c.equipment_record_id INNER JOIN equipment_record_type ert on b.equipment_record_type=ert.equipment_record_type_id where b.equipment_num=a.equipment_num and c.equipment_record_type='7') as typename_withdraw
,(select ds.department_sub_name from equipment_sub_log b inner join equipment_record c on b.equipment_record_id=c.equipment_record_id INNER JOIN department_sub ds ON b.depart_withdraw=ds.department_sub_id where b.equipment_num=a.equipment_num and c.equipment_record_type='7') as depart_withdraw
,(select b.doc_num_transfer from equipment_sub_log b inner join equipment_record c on b.equipment_record_id=c.equipment_record_id where b.equipment_num=a.equipment_num and c.equipment_record_type='9') as doc_num_transfer
,(select edt.equipment_depart_transfer_name from equipment_sub_log b inner join equipment_record c on b.equipment_record_id=c.equipment_record_id INNER JOIN equipment_depart_transfer edt on b.depart_transfer=edt.equipment_depart_transfer_id where b.equipment_num=a.equipment_num and c.equipment_record_type='9') as depart_transfer
,(select ert.equipment_record_type_name from equipment_sub_log b inner join equipment_record c on b.equipment_record_id=c.equipment_record_id INNER JOIN equipment_record_type ert on b.equipment_record_type=ert.equipment_record_type_id where b.equipment_num=a.equipment_num and c.equipment_record_type='9') as type_name
FROM equipment_sub_log a
INNER JOIN equipment_record_type ert on a.equipment_record_type=ert.equipment_record_type_id
where LEFT(a.equipment_num,13) ='$equipment_num' and NOT a.equipment_record_type='7' and NOT a.equipment_record_type='9'
ORDER BY a.equipment_record_id desc");
                return $query->result();
        }
        public function query_equipment_hist($equipment_full_num)
        {
                $this->db->select('a.equipment_full_num as full,b.*,RIGHT(a.equipment_full_num,7) AS sub_num');
                $this->db->join('equipment_hist b', 'b.equipment_full_num=a.equipment_full_num', 'left');
                $this->db->where('a.equipment_full_num', $equipment_full_num);
                // $this->db->order_by('rc.equipment_sub_num', 'ASC');
                $query = $this->db->get('equipment_sub a');
                return $query->result();
        }
        public function query_equipment_hist_date_received($equipment_full_num)
        {
                $this->db->select('equipment_sub.date_received,equipment_sub.equipment_sub_serial');
                $this->db->where('equipment_full_num', $equipment_full_num);
                $query = $this->db->get('equipment_sub');
                if ($query->num_rows() > 0) {
                        $data = $query->row();
                        return $data;
                }
                return FALSE;
        }
}
