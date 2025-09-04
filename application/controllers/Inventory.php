<?php
defined('BASEPATH') or exit('No direct script access allowed');
/**
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_Email $email
 * @property CI_DB_query_builder $db
 * @property CI_URI $uri
 * @property CI_Loader $load
 * @property CI_Config $config
 * @property CI_Upload $upload
 * @property User_model $User_model // ถ้าคุณมี Model ที่โหลดใน Login Controller
 * @property Inventory_model $Inventory_model // ถ้าคุณมี Model ที่โหลดใน Login Controller
 * @property Print_model $Print_model // ถ้าคุณมี Model ที่โหลดใน Login Controller
 */
class Inventory extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('status') != 2) {
            redirect('login/logout', 'refresh');
        }
        $this->load->model('User_model');
        $this->load->model('Inventory_model');
        $this->load->model('Print_model');
    }

    public function test()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['equipment_list'] = $this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        // $data['query'] = $this->Inventory_model->query_equipment_sub1($equipment_record_id,$equipment_num);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        // $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/inventory/form_inventory/test', $data);
        $this->load->view('home/footer');
    }
    public function test2()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['equipment_list'] = $this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        // $data['query'] = $this->Inventory_model->query_equipment_sub1($equipment_record_id,$equipment_num);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        // $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/inventory/form_inventory/test2', $data);
        $this->load->view('home/footer');
    }
    public function save_test()
    {
        echo '<pre>';

        print_r($_POST);
        echo '</pre>';
        exit;
    }

    // เรียกรายชื่อช่างโยธา auto
    public function auto_equipment1()
    {
        // POST data
        $postData = $this->input->post();

        // Get data
        $data = $this->Inventory_model->getequipment1($postData);

        echo json_encode($data);
    }
    //

    public function index()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['allequipment_sub'] = $this->Inventory_model->all_equipment_sub();
        $data['equipment_sub_low'] = $this->Inventory_model->equipment_sub_low();
        $data['equipment_sub_high'] = $this->Inventory_model->equipment_sub_high();
        $data['sum_equipment_sub'] = $this->Inventory_model->sum_equipment_sub();
        // echo '<pre>';
        // print_r($data['sum_equipment_sub']);
        // echo '</pre>';
        // exit;
        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/home_inventory', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_num()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        // $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['equipment_group'] = $this->db->query("SELECT equipment_group_id,equipment_group_name FROM `equipment_group` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_subunit'] = $this->db->query("SELECT equipment_subunit_id,equipment_subunit_name FROM `equipment_subunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_packingunit'] = $this->db->query("SELECT equipment_packingunit_id,equipment_packingunit_name FROM `equipment_packingunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_num_type'] = $this->db->query("SELECT equipment_num_type_id,equipment_num_type_name,equipment_num_type_value FROM `equipment_num_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_num_subtype'] = $this->db->query("SELECT equipment_num_subtype_id,equipment_num_subtype_name,equipment_num_subtype_value FROM `equipment_num_subtype` WHERE `status` = 'ON'")->result_array();
        $data['equipment_num_detailtype'] = $this->db->query("SELECT equipment_num_detailtype_id,equipment_num_detailtype_name,equipment_num_detailtype_value FROM `equipment_num_detailtype` WHERE `status` = 'ON'")->result_array();



        // echo '<pre>';
        // print_r($data['userdata']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        // $this->load->view('backend/inventory/form_inventory/form_add_equipment_num', $data);
        $this->load->view('backend/inventory/form_inventory/form_add_equipment_num_v2', $data);
        $this->load->view('home/footer');
    }
    public function edit_equipment_num($equipment_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Inventory_model->get_dataequipment($equipment_id);
        $data['equipment_group'] = $this->db->query("SELECT equipment_group_id,equipment_group_name FROM `equipment_group` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_subunit'] = $this->db->query("SELECT equipment_subunit_id,equipment_subunit_name FROM `equipment_subunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_packingunit'] = $this->db->query("SELECT equipment_packingunit_id,equipment_packingunit_name FROM `equipment_packingunit` WHERE `status` = 'ON'")->result_array();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_edit_equipment', $data);
        $this->load->view('home/footer');
    }
    public function edit_equipment_sub($equipment_sub_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Inventory_model->data_equipment_sub($equipment_sub_id);
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['equipment_packingunit'] = $this->db->query("SELECT equipment_packingunit_id,equipment_packingunit_name FROM `equipment_packingunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_brand'] = $this->db->query("SELECT equipment_brand_id,equipment_brand_name FROM `equipment_brand` WHERE `status` = 'ON'")->result_array();
        $data['equipment_model'] = $this->db->query("SELECT equipment_model_id,equipment_model_name FROM `equipment_model` WHERE `status` = 'ON'")->result_array();
        $data['equipment_color'] = $this->db->query("SELECT equipment_color_id,equipment_color_name FROM `equipment_color` WHERE `status` = 'ON'")->result_array();
        $data['equipment_size'] = $this->db->query("SELECT equipment_size_id,equipment_size_name FROM `equipment_size` WHERE `status` = 'ON'")->result_array();
        $data['equipment_origin'] = $this->db->query("SELECT equipment_origin_id,equipment_origin_name FROM `equipment_origin` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['building'] = $this->db->query("SELECT building_id,building_name FROM `building` WHERE `status` = 'ON'")->result_array();
        $data['building_floor'] = $this->db->query("SELECT building_floor_id,building_floor_name FROM `building_floor` WHERE `status` = 'ON'")->result_array();
        $data['equipment_status'] = $this->db->query("SELECT equipment_status_id,equipment_status_name FROM `equipment_status` WHERE `status` = 'ON'")->result_array();
        $data['equipment_depart_transfer'] = $this->db->query("SELECT equipment_depart_transfer_id,equipment_depart_transfer_name FROM `equipment_depart_transfer` WHERE `status` = 'ON'")->result_array();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_edit_equipment_sub', $data);
        $this->load->view('home/footer');
    }
    public function edit_equipment_sub_for_withdraw($equipment_sub_id, $department, $equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        $data['query'] = $this->Inventory_model->data_equipment_sub($equipment_sub_id);
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['equipment_packingunit'] = $this->db->query("SELECT equipment_packingunit_id,equipment_packingunit_name FROM `equipment_packingunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_brand'] = $this->db->query("SELECT equipment_brand_id,equipment_brand_name FROM `equipment_brand` WHERE `status` = 'ON'")->result_array();
        $data['equipment_model'] = $this->db->query("SELECT equipment_model_id,equipment_model_name FROM `equipment_model` WHERE `status` = 'ON'")->result_array();
        $data['equipment_color'] = $this->db->query("SELECT equipment_color_id,equipment_color_name FROM `equipment_color` WHERE `status` = 'ON'")->result_array();
        $data['equipment_size'] = $this->db->query("SELECT equipment_size_id,equipment_size_name FROM `equipment_size` WHERE `status` = 'ON'")->result_array();
        $data['equipment_origin'] = $this->db->query("SELECT equipment_origin_id,equipment_origin_name FROM `equipment_origin` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['building'] = $this->db->query("SELECT building_id,building_name FROM `building` WHERE `status` = 'ON'")->result_array();
        $data['building_floor'] = $this->db->query("SELECT building_floor_id,building_floor_name FROM `building_floor` WHERE `status` = 'ON'")->result_array();
        $data['equipment_status'] = $this->db->query("SELECT equipment_status_id,equipment_status_name FROM `equipment_status` WHERE `status` = 'ON'")->result_array();
        $data['department'] = $this->Inventory_model->dataequipment($department);
        $data['equipment_record_id'] = $this->Inventory_model->equipment_record_id($equipment_record_id);

        // echo '<pre>';
        // print_r($data['equipment_record_id']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_edit_equipment_sub_for_withdraw', $data);
        $this->load->view('home/footer');
    }
    public function edit_equipment_sub_for_return($equipment_sub_id, $department, $equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Inventory_model->data_equipment_sub($equipment_sub_id);
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['equipment_packingunit'] = $this->db->query("SELECT equipment_packingunit_id,equipment_packingunit_name FROM `equipment_packingunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_brand'] = $this->db->query("SELECT equipment_brand_id,equipment_brand_name FROM `equipment_brand` WHERE `status` = 'ON'")->result_array();
        $data['equipment_model'] = $this->db->query("SELECT equipment_model_id,equipment_model_name FROM `equipment_model` WHERE `status` = 'ON'")->result_array();
        $data['equipment_color'] = $this->db->query("SELECT equipment_color_id,equipment_color_name FROM `equipment_color` WHERE `status` = 'ON'")->result_array();
        $data['equipment_size'] = $this->db->query("SELECT equipment_size_id,equipment_size_name FROM `equipment_size` WHERE `status` = 'ON'")->result_array();
        $data['equipment_origin'] = $this->db->query("SELECT equipment_origin_id,equipment_origin_name FROM `equipment_origin` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['building'] = $this->db->query("SELECT building_id,building_name FROM `building` WHERE `status` = 'ON'")->result_array();
        $data['building_floor'] = $this->db->query("SELECT building_floor_id,building_floor_name FROM `building_floor` WHERE `status` = 'ON'")->result_array();
        $data['equipment_status'] = $this->db->query("SELECT equipment_status_id,equipment_status_name FROM `equipment_status` WHERE `status` = 'ON'")->result_array();
        $data['department'] = $this->Inventory_model->dataequipment($department);
        $data['equipment_record_id'] = $this->Inventory_model->equipment_record_id($equipment_record_id);

        // echo '<pre>';
        // print_r($data['equipment_record_id']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_edit_equipment_sub_for_return', $data);
        $this->load->view('home/footer');
    }
    public function edit_equipment_sub_for_transfer($equipment_sub_id, $department, $equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Inventory_model->data_equipment_sub($equipment_sub_id);
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['equipment_packingunit'] = $this->db->query("SELECT equipment_packingunit_id,equipment_packingunit_name FROM `equipment_packingunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_brand'] = $this->db->query("SELECT equipment_brand_id,equipment_brand_name FROM `equipment_brand` WHERE `status` = 'ON'")->result_array();
        $data['equipment_model'] = $this->db->query("SELECT equipment_model_id,equipment_model_name FROM `equipment_model` WHERE `status` = 'ON'")->result_array();
        $data['equipment_color'] = $this->db->query("SELECT equipment_color_id,equipment_color_name FROM `equipment_color` WHERE `status` = 'ON'")->result_array();
        $data['equipment_size'] = $this->db->query("SELECT equipment_size_id,equipment_size_name FROM `equipment_size` WHERE `status` = 'ON'")->result_array();
        $data['equipment_origin'] = $this->db->query("SELECT equipment_origin_id,equipment_origin_name FROM `equipment_origin` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['building'] = $this->db->query("SELECT building_id,building_name FROM `building` WHERE `status` = 'ON'")->result_array();
        $data['building_floor'] = $this->db->query("SELECT building_floor_id,building_floor_name FROM `building_floor` WHERE `status` = 'ON'")->result_array();
        $data['equipment_status'] = $this->db->query("SELECT equipment_status_id,equipment_status_name FROM `equipment_status` WHERE `status` = 'ON'")->result_array();
        $data['equipment_depart_transfer'] = $this->db->query("SELECT equipment_depart_transfer_id,equipment_depart_transfer_name FROM `equipment_depart_transfer` WHERE `status` = 'ON'")->result_array();
        $data['department'] = $this->Inventory_model->dataequipment($department);
        $data['equipment_record_id'] = $this->Inventory_model->equipment_record_id($equipment_record_id);

        // echo '<pre>';
        // print_r($data['equipment_record_id']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_edit_equipment_sub_for_transfer', $data);
        $this->load->view('home/footer');
    }
    public function update_equipment_num()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;
        // $equipment_num = $this->input->post('equipment_num');
        // $this->db->select('equipment_num');
        // $this->db->where('equipment_num', $equipment_num);
        // $query = $this->db->get('equipment_num');
        // $num = $query->num_rows();
        // if ($num > 0) {
        //     $this->session->set_flashdata('check_duplicate_equipment_num', TRUE);
        //     redirect('inventory/add_equipment_num', 'refresh');
        // } else {
        //file 
        $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
        $config['allowed_types'] = 'png|jpg|jpeg';
        $config['encrypt_name'] = TRUE;
        $this->load->library('upload', $config); //--อัพรูป
        $this->upload->do_upload('equipment_imag'); //---ถ้าไม่อัพรูป
        //file
        $this->Inventory_model->update_equipment_num();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory/equipment_num_list', 'refresh');
        // }
    }
    public function save_equipment_num()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $equipment_num = $this->input->post('equipment_num');
        $this->db->select('equipment_num');
        $this->db->where('equipment_num', $equipment_num);
        $query = $this->db->get('equipment_num');
        $num = $query->num_rows();
        if ($num > 0) {
            $this->session->set_flashdata('check_duplicate_equipment_num', TRUE);
            redirect('inventory/add_equipment_num', 'refresh');
        } else {
            //file 
            $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
            $config['allowed_types'] = 'png|jpg|jpeg';
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config); //--อัพรูป
            $this->upload->do_upload('equipment_imag'); //---ถ้าไม่อัพรูป
            //file
            $this->Inventory_model->insert_equipment_num();
            $this->session->set_flashdata('save_success', TRUE);
            // $this->load->view('line_notify/pr/line_notify_register_pr', true);
            redirect('inventory/equipment_num_list', 'refresh');
        } //check duplicate
    }
    public function save_equipment_num_v2()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $equipment_num_type = $this->input->post('equipment_num_type');
        $equipment_num_subtype = $this->input->post('equipment_num_subtype');
        $equipment_subnum = $this->input->post('equipment_subnum');
        $equipment_num = $equipment_num_type . '-' . $equipment_num_subtype . '-' . $equipment_subnum;
        // echo '<pre>';
        // print_r($equipment_num);
        // echo '</pre>';
        // exit;
        $this->db->select('equipment_num');
        $this->db->where('equipment_num', $equipment_num);
        $query = $this->db->get('equipment_num');
        $num = $query->num_rows();
        if ($num > 0) {
            $this->session->set_flashdata('check_duplicate_equipment_num', TRUE);
            redirect('inventory/add_equipment_num', 'refresh');
        } else {
            //file 
            $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
            $config['allowed_types'] = 'png|jpg|jpeg';
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config); //--อัพรูป
            $this->upload->do_upload('equipment_imag'); //---ถ้าไม่อัพรูป
            //file
            $this->Inventory_model->insert_equipment_num($equipment_num);
            $this->session->set_flashdata('save_success', TRUE);
            // $this->load->view('line_notify/pr/line_notify_register_pr', true);
            redirect('inventory/equipment_num_list', 'refresh');
        } //check duplicate
    }
    public function equipment_num_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Inventory_model->all_equipment_num();

        // $data['type'] = $type;
        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/equipment_num_list', $data);
        $this->load->view('home/footer');
    }
    public function equipment_sub_group($equipment_num)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['dataequipment'] = $this->Inventory_model->data_equipment_num($equipment_num);
        $data['query'] = $this->Inventory_model->query_equipment_sub($equipment_num);

        // echo '<pre>';
        // print_r($data['dataequipment']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/equipment_sub_list', $data);
        $this->load->view('home/footer');
    }
    public function equipment_sub_for_receive($equipment_num, $equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['dataequipment'] = $this->Inventory_model->data_equipment_num($equipment_num);
        // $data['query'] = $this->Inventory_model->query_equipment_sub_for_receive($equipment_num);
        $data['datarecord'] = $this->Inventory_model->data_equipment_record($equipment_record_id);
        $data['query'] = $this->Inventory_model->data_equipment_record_for_receive2($equipment_num);
        $data['maxnum'] = $this->Inventory_model->query_maxnum_full($equipment_num);
        $data['maxnum1'] = $this->Inventory_model->query_maxnum($equipment_num);
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['equipment_subunit'] = $this->db->query("SELECT equipment_subunit_id,equipment_subunit_name FROM `equipment_subunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_brand'] = $this->db->query("SELECT equipment_brand_id,equipment_brand_name FROM `equipment_brand` WHERE `status` = 'ON'")->result_array();
        $data['equipment_model'] = $this->db->query("SELECT equipment_model_id,equipment_model_name FROM `equipment_model` WHERE `status` = 'ON'")->result_array();
        $data['equipment_color'] = $this->db->query("SELECT equipment_color_id,equipment_color_name FROM `equipment_color` WHERE `status` = 'ON'")->result_array();
        $data['equipment_size'] = $this->db->query("SELECT equipment_size_id,equipment_size_name FROM `equipment_size` WHERE `status` = 'ON'")->result_array();
        $data['equipment_origin'] = $this->db->query("SELECT equipment_origin_id,equipment_origin_name FROM `equipment_origin` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['building'] = $this->db->query("SELECT building_id,building_name FROM `building` WHERE `status` = 'ON'")->result_array();
        $data['building_floor'] = $this->db->query("SELECT building_floor_id,building_floor_name FROM `building_floor` WHERE `status` = 'ON'")->result_array();
        $data['equipment_status'] = $this->db->query("SELECT equipment_status_id,equipment_status_name FROM `equipment_status` WHERE `status` = 'ON'")->result_array();
        $data['equipment_record_type'] = $this->db->query("SELECT equipment_record_type_id,equipment_record_type_name FROM `equipment_record_type` WHERE `status` = 'ON'")->result_array();


        // echo '<pre>';
        // print_r($data['datarecord']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_add_equipment_receive', $data);
        $this->load->view('home/footer');
    }
    public function equipment_sub_for_receive_data($equipment_num, $sub_num, $equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $equipment_full_num = $equipment_num . '/' . $sub_num;
        // $data['dataequipment'] = $this->Inventory_model->data_equipment_num($equipment_num);
        // $data['query'] = $this->Inventory_model->query_equipment_sub_for_receive($equipment_num);
        $data['datarecord'] = $this->Inventory_model->data_equipment_record($equipment_record_id);
        $data['query'] = $this->Inventory_model->data_equipment_record_for_receive2_full($equipment_full_num);
        $data['maxnum'] = $this->Inventory_model->query_maxnum_full($equipment_num);
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['equipment_subunit'] = $this->db->query("SELECT equipment_subunit_id,equipment_subunit_name FROM `equipment_subunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_brand'] = $this->db->query("SELECT equipment_brand_id,equipment_brand_name FROM `equipment_brand` WHERE `status` = 'ON'")->result_array();
        $data['equipment_model'] = $this->db->query("SELECT equipment_model_id,equipment_model_name FROM `equipment_model` WHERE `status` = 'ON'")->result_array();
        $data['equipment_color'] = $this->db->query("SELECT equipment_color_id,equipment_color_name FROM `equipment_color` WHERE `status` = 'ON'")->result_array();
        $data['equipment_size'] = $this->db->query("SELECT equipment_size_id,equipment_size_name FROM `equipment_size` WHERE `status` = 'ON'")->result_array();
        $data['equipment_origin'] = $this->db->query("SELECT equipment_origin_id,equipment_origin_name FROM `equipment_origin` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['building'] = $this->db->query("SELECT building_id,building_name FROM `building` WHERE `status` = 'ON'")->result_array();
        $data['building_floor'] = $this->db->query("SELECT building_floor_id,building_floor_name FROM `building_floor` WHERE `status` = 'ON'")->result_array();
        $data['equipment_status'] = $this->db->query("SELECT equipment_status_id,equipment_status_name FROM `equipment_status` WHERE `status` = 'ON'")->result_array();
        $data['equipment_record_type'] = $this->db->query("SELECT equipment_record_type_id,equipment_record_type_name FROM `equipment_record_type` WHERE `status` = 'ON'")->result_array();


        // echo '<pre>';
        // print_r($data['datarecord']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_add_equipment_receive_data', $data);
        $this->load->view('home/footer');
    }
    public function equipment_sub_for_withdraw($equipment_num, $equipment_record_department_sub, $equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['dataequipment'] = $this->Inventory_model->data_equipment_num($equipment_num);
        $data['query'] = $this->Inventory_model->query_equipment_sub_for_withdraw($equipment_num);
        $data['department'] = $equipment_record_department_sub;
        $data['equipment_record_id'] = $equipment_record_id;

        // echo '<pre>';
        // print_r($data['department']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/equipment_sub_list_for_withdraw', $data);
        $this->load->view('home/footer');
    }
    public function equipment_sub_for_return($equipment_num, $equipment_record_department_sub, $equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['dataequipment'] = $this->Inventory_model->data_equipment_num($equipment_num);
        // $data['query'] = $this->Inventory_model->query_equipment_sub_for_withdraw($equipment_num);
        $data['query'] = $this->Inventory_model->query_equipment_sub_for_return($equipment_num, $equipment_record_department_sub);
        $data['department'] = $equipment_record_department_sub;
        $data['equipment_record_id'] = $equipment_record_id;

        // echo '<pre>';
        // print_r($data['department']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/equipment_sub_list_for_return', $data);
        $this->load->view('home/footer');
    }
    public function equipment_sub_for_transfer($equipment_num, $equipment_record_department_sub, $equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['dataequipment'] = $this->Inventory_model->data_equipment_num($equipment_num);
        // $data['query'] = $this->Inventory_model->query_equipment_sub_for_withdraw($equipment_num);
        $data['query'] = $this->Inventory_model->query_equipment_sub_for_transfer($equipment_num, $equipment_record_department_sub);
        $data['department'] = $equipment_record_department_sub;
        $data['equipment_record_id'] = $equipment_record_id;

        // echo '<pre>';
        // print_r($data['department']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/equipment_sub_list_for_transfer', $data);
        $this->load->view('home/footer');
    }
    public function equipment_sub_group1($equipment_record_id, $equipment_num)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id);
        $data['query'] = $this->Inventory_model->query_equipment_sub1($equipment_record_id, $equipment_num);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/equipment_sub_list1', $data);
        $this->load->view('home/footer');
    }
    public function equipment_register_p3105($equipment_num)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['data_equipment'] = $this->Inventory_model->data_equipment_num($equipment_num);
        $data['query'] = $this->Inventory_model->query_equipment_p3105_where($equipment_num);
        $data['equipment_subunit'] = $this->db->query("SELECT equipment_subunit_id,equipment_subunit_name FROM `equipment_subunit` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['equipment_packingunit'] = $this->db->query("SELECT equipment_packingunit_id,equipment_packingunit_name FROM `equipment_packingunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_brand'] = $this->db->query("SELECT equipment_brand_id,equipment_brand_name FROM `equipment_brand` WHERE `status` = 'ON'")->result_array();
        $data['equipment_model'] = $this->db->query("SELECT equipment_model_id,equipment_model_name FROM `equipment_model` WHERE `status` = 'ON'")->result_array();
        $data['equipment_color'] = $this->db->query("SELECT equipment_color_id,equipment_color_name FROM `equipment_color` WHERE `status` = 'ON'")->result_array();
        $data['equipment_size'] = $this->db->query("SELECT equipment_size_id,equipment_size_name FROM `equipment_size` WHERE `status` = 'ON'")->result_array();
        $data['equipment_origin'] = $this->db->query("SELECT equipment_origin_id,equipment_origin_name FROM `equipment_origin` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['building'] = $this->db->query("SELECT building_id,building_name FROM `building` WHERE `status` = 'ON'")->result_array();
        $data['building_floor'] = $this->db->query("SELECT building_floor_id,building_floor_name FROM `building_floor` WHERE `status` = 'ON'")->result_array();
        $data['equipment_status'] = $this->db->query("SELECT equipment_status_id,equipment_status_name FROM `equipment_status` WHERE `status` = 'ON'")->result_array();
        $data['equipment_record_type'] = $this->db->query("SELECT equipment_record_type_id,equipment_record_type_name FROM `equipment_record_type` WHERE `status` = 'ON'")->result_array();

        // echo '<pre>';
        // print_r($data['data_equipment']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_add_equipment_p3105', $data);
        $this->load->view('home/footer');
    }
    public function equipment_edit_p3105($equipment_record_id, $equipment_record_num)
    {
        // echo '<pre>';
        // print_r($equipment_record_num);
        // echo '</pre>';
        // exit;

        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['data_equipment'] = $this->Inventory_model->data_equipment_num($equipment_record_num);
        $data['data_record'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id);
        $data['equipment_subunit'] = $this->db->query("SELECT equipment_subunit_id,equipment_subunit_name FROM `equipment_subunit` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['equipment_packingunit'] = $this->db->query("SELECT equipment_packingunit_id,equipment_packingunit_name FROM `equipment_packingunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_brand'] = $this->db->query("SELECT equipment_brand_id,equipment_brand_name FROM `equipment_brand` WHERE `status` = 'ON'")->result_array();
        $data['equipment_model'] = $this->db->query("SELECT equipment_model_id,equipment_model_name FROM `equipment_model` WHERE `status` = 'ON'")->result_array();
        $data['equipment_color'] = $this->db->query("SELECT equipment_color_id,equipment_color_name FROM `equipment_color` WHERE `status` = 'ON'")->result_array();
        $data['equipment_size'] = $this->db->query("SELECT equipment_size_id,equipment_size_name FROM `equipment_size` WHERE `status` = 'ON'")->result_array();
        $data['equipment_origin'] = $this->db->query("SELECT equipment_origin_id,equipment_origin_name FROM `equipment_origin` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['building'] = $this->db->query("SELECT building_id,building_name FROM `building` WHERE `status` = 'ON'")->result_array();
        $data['building_floor'] = $this->db->query("SELECT building_floor_id,building_floor_name FROM `building_floor` WHERE `status` = 'ON'")->result_array();
        $data['equipment_status'] = $this->db->query("SELECT equipment_status_id,equipment_status_name FROM `equipment_status` WHERE `status` = 'ON'")->result_array();
        $data['equipment_record_type'] = $this->db->query("SELECT equipment_record_type_id,equipment_record_type_name FROM `equipment_record_type` WHERE `status` = 'ON'")->result_array();

        // echo '<pre>';
        // print_r($data['data_record']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_edit_equipment_p3105', $data);
        $this->load->view('home/footer');
    }
    public function equipment_p3105($equipment_num)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['data_equipment'] = $this->Inventory_model->data_equipment_num($equipment_num);
        $data['query'] = $this->Inventory_model->query_equipment_p3105_where($equipment_num);

        // echo '<pre>';
        // print_r($data['data_equipment']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/equipment_p3105_list', $data);
        $this->load->view('home/footer');
    }
    public function equipment_sub_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Inventory_model->query_equipment_sub_all();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();


        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/equipment_sub_all', $data);
        $this->load->view('home/footer');
    }
    public function equipment_sub_where()
    {
        $department_sub_id = $this->input->post('department_sub');
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Inventory_model->query_equipment_sub_where($department_sub_id);
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();


        // echo '<pre>';
        // print_r($data);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/equipment_sub_all', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_sub($equipment_num)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Inventory_model->data_equipment_for_add($equipment_num);
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['equipment_subunit'] = $this->db->query("SELECT equipment_subunit_id,equipment_subunit_name FROM `equipment_subunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_brand'] = $this->db->query("SELECT equipment_brand_id,equipment_brand_name FROM `equipment_brand` WHERE `status` = 'ON'")->result_array();
        $data['equipment_model'] = $this->db->query("SELECT equipment_model_id,equipment_model_name FROM `equipment_model` WHERE `status` = 'ON'")->result_array();
        $data['equipment_color'] = $this->db->query("SELECT equipment_color_id,equipment_color_name FROM `equipment_color` WHERE `status` = 'ON'")->result_array();
        $data['equipment_size'] = $this->db->query("SELECT equipment_size_id,equipment_size_name FROM `equipment_size` WHERE `status` = 'ON'")->result_array();
        $data['equipment_origin'] = $this->db->query("SELECT equipment_origin_id,equipment_origin_name FROM `equipment_origin` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['building'] = $this->db->query("SELECT building_id,building_name FROM `building` WHERE `status` = 'ON'")->result_array();
        $data['building_floor'] = $this->db->query("SELECT building_floor_id,building_floor_name FROM `building_floor` WHERE `status` = 'ON'")->result_array();
        $data['equipment_status'] = $this->db->query("SELECT equipment_status_id,equipment_status_name FROM `equipment_status` WHERE `status` = 'ON'")->result_array();
        $data['equipment_record_type'] = $this->db->query("SELECT equipment_record_type_id,equipment_record_type_name FROM `equipment_record_type` WHERE `status` = 'ON'")->result_array();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;
        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_add_equipment_sub', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_sub1($equipment_num)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Inventory_model->data_equipment_p3105_where1($equipment_num);
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['equipment_subunit'] = $this->db->query("SELECT equipment_subunit_id,equipment_subunit_name FROM `equipment_subunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_brand'] = $this->db->query("SELECT equipment_brand_id,equipment_brand_name FROM `equipment_brand` WHERE `status` = 'ON'")->result_array();
        $data['equipment_model'] = $this->db->query("SELECT equipment_model_id,equipment_model_name FROM `equipment_model` WHERE `status` = 'ON'")->result_array();
        $data['equipment_color'] = $this->db->query("SELECT equipment_color_id,equipment_color_name FROM `equipment_color` WHERE `status` = 'ON'")->result_array();
        $data['equipment_size'] = $this->db->query("SELECT equipment_size_id,equipment_size_name FROM `equipment_size` WHERE `status` = 'ON'")->result_array();
        $data['equipment_origin'] = $this->db->query("SELECT equipment_origin_id,equipment_origin_name FROM `equipment_origin` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['building'] = $this->db->query("SELECT building_id,building_name FROM `building` WHERE `status` = 'ON'")->result_array();
        $data['building_floor'] = $this->db->query("SELECT building_floor_id,building_floor_name FROM `building_floor` WHERE `status` = 'ON'")->result_array();
        $data['equipment_status'] = $this->db->query("SELECT equipment_status_id,equipment_status_name FROM `equipment_status` WHERE `status` = 'ON'")->result_array();
        $data['equipment_record_type'] = $this->db->query("SELECT equipment_record_type_id,equipment_record_type_name FROM `equipment_record_type` WHERE `status` = 'ON'")->result_array();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_add_equipment_sub1', $data);
        $this->load->view('home/footer');
    }
    public function save_equipment_sub()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;
        $equipment_id = $this->input->post('equipment_id');
        $equipment_num = $this->input->post('equipment_num');
        $equipment_sub_num = $this->input->post('equipment_sub_num');
        $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;
        $this->db->select('equipment_full_num');
        $this->db->where('equipment_full_num', $equipment_full_num);
        $query = $this->db->get('equipment_sub');
        $num = $query->num_rows();
        if ($num > 0) {
            $this->session->set_flashdata('check_duplicate_equipment_num', TRUE);
            redirect('inventory/add_equipment_sub/' . $equipment_num, 'refresh');
        } else {
            $data = array();
            $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            //img1
            if (!$this->upload->do_upload('equipment_record_file')) {
                $equipment_record_file = '';
            } else {
                $fileData1 = $this->upload->data();
                $equipment_record_file = $data['equipment_record_file'] = $fileData1['file_name'];
            }

            //img2
            if (!$this->upload->do_upload('equipment_sub_imag')) {
                $equipment_sub_imag = '';
            } else {
                $fileData2 = $this->upload->data();
                $equipment_sub_imag = $data['equipment_sub_imag'] = $fileData2['file_name'];
            }

            //insert to table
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
                'equipment_sub_origin' => $this->input->post('equipment_usb_origin'),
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
                'equipment_record_id' => $this->input->post('equipment_record_id'),
                'equipment_num_relevant' => $this->input->post('equipment_num_relevant'),
                'equipment_record_type' => $this->input->post('equipment_record_type'),
                'id_person_add' => $this->input->post('id_person'),
                'date_time_add' => date('Y-m-d H:i:s'),
                'equipment_sub_imag' => $equipment_sub_imag
            );
            //   die(print_r($data));  

            //file 
            $this->db->insert('equipment_sub', $data);

            // $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
            // $config['allowed_types'] = 'png|jpg|jpeg';
            // $config['encrypt_name'] = TRUE;
            // $this->load->library('upload', $config); //--อัพรูป
            // $this->upload->do_upload('equipment_sub_imag'); //---ถ้าไม่อัพรูป
            // //file
            // $this->Inventory_model->insert_equipment_sub($equipment_num,$equipment_sub_num);
            // $data2 = array(
            //     // 'equipment_full_num' => $equipment_full_num,
            //     'equipment_record_year' => $this->input->post('equipment_sub_year'),
            //     'equipment_record_type' => $this->input->post('equipment_record_type'),
            //     'equipment_record_from' => $this->input->post('equipment_sub_dealer'),
            //     'equipment_record_name' => $this->input->post('equipment_sub_name'),
            //     'equipment_record_num' => $this->input->post('equipment_num'),
            //     'equipment_record_date_register' => $this->input->post('date_received'),
            //     'equipment_record_date_collect' => $this->input->post('equipment_num_relevant'),
            //     'id_person_add' => $this->input->post('id_person'),
            //     'date_time_add' => date('Y-m-d H:i:s'),
            //      'file_upload' => $equipment_record_file
            //             );
            // die(print_r($data2));  

            //file 
            //   $this->db->insert('equipment_record', $data2);


            // $this->Inventory_model->insert_to_equipment_record($equipment_num);
            $this->session->set_flashdata('save_success', TRUE);
            // $this->load->view('line_notify/pr/line_notify_register_pr', true);
            // redirect('inventory/equipment_sub_group/'.$equipment_num, 'refresh');
            redirect('inventory/user', 'refresh');
        } //check duplicate
    }
    public function save_equipment_receive()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $equipment_record_id = $this->input->post('equipment_record_id');
        $equipment_num = $this->input->post('equipment_record_num');
        $equipment_sub_num = $this->input->post('equipment_sub_num');
        $maxnum = $this->input->post('maxnum');
        $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;
        $this->db->select('equipment_full_num');
        $this->db->where('equipment_full_num', $equipment_full_num);
        $query = $this->db->get('equipment_sub');
        $num = $query->num_rows();
        if ($num > 0) {
            $this->session->set_flashdata('check_duplicate_equipment_num', TRUE);
            redirect('inventory/equipment_sub_for_receive_data/' . $equipment_num . '/' . $equipment_sub_num . '/' . $equipment_record_id, 'refresh');
        } else {
            //     $data = array();
            //     $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
            //     $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
            //     $config['encrypt_name'] = TRUE;

            //     $this->load->library('upload', $config);

            //   //img1
            //     if (!$this->upload->do_upload('equipment_record_file')) {
            //         $equipment_record_file='';
            //     } else {
            //       $fileData1 = $this->upload->data();
            //       $equipment_record_file= $data['equipment_record_file'] = $fileData1['file_name'];
            //     }

            //   //img2
            //     if (!$this->upload->do_upload('equipment_sub_imag')) {
            //        $equipment_sub_imag='';
            //     } else {
            //       $fileData2 = $this->upload->data();
            //       $equipment_sub_imag= $data['equipment_sub_imag'] = $fileData2['file_name'];
            //     }

            //insert to table
            $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;
            $data = array(
                'equipment_full_num' => $equipment_full_num,
                'equipment_year_id' => $this->input->post('equipment_sub_year'),
                'equipment_num' => $this->input->post('equipment_record_num'),
                'equipment_sub_num' => $this->input->post('equipment_sub_num'),
                'equipment_sub_name' => $this->input->post('equipment_sub_name'),
                'equipment_sub_style' => $this->input->post('equipment_sub_style'),
                'equipment_sub_serial' => $this->input->post('equipment_sub_serial'),
                'equipment_sub_unit' => $this->input->post('equipment_sub_unit'),
                'equipment_sub_brand' => $this->input->post('equipment_sub_brand'),
                'equipment_sub_model' => $this->input->post('equipment_sub_modle'),
                'equipment_sub_color' => $this->input->post('equipment_sub_color'),
                'equipment_sub_size' => $this->input->post('equipment_sub_size'),
                'equipment_sub_price' => $this->input->post('equipment_price'),
                'date_received' => $this->input->post('date_received'),
                'equipment_sub_origin' => $this->input->post('equipment_sub_origin'),
                'equipment_sub_typebuy' => $this->input->post('equipment_sub_typebuy'),
                'equipment_sub_typemoney' => $this->input->post('equipment_sub_typemoney'),
                'equipment_sub_type' => $this->input->post('equipment_sub_type'),
                'equipment_sub_risk' => $this->input->post('equipment_sub_risk'),
                'equipment_sub_dealer' => $this->input->post('equipment_sub_dealer'),
                //   'equipment_sub_location' => $this->input->post('equipment_sub_location'),
                //   'equipment_sub_building' => $this->input->post('equipment_sub_building'),
                //   'equipment_sub_floor' => $this->input->post('equipment_sub_floor'),
                //   'equipment_sub_room' => $this->input->post('equipment_sub_room'),
                //   'equipment_sub_note' => $this->input->post('equipment_sub_note'),
                //   'equipment_sub_status' => $this->input->post('equipment_sub_status'),
                'equipment_sub_life' => $this->input->post('equipment_sub_life'),
                'equipment_sub_endlife' => $this->input->post('equipment_sub_endlife'),
                'equipment_record_id' => $this->input->post('equipment_record_id'),
                'equipment_num_relevant' => $this->input->post('equipment_num_relevant'),
                'equipment_record_type' => $this->input->post('equipment_record_type'),
                'id_person_add' => $this->input->post('id_person'),
                'date_time_add' => date('Y-m-d H:i:s')
                //    'equipment_sub_imag' => $equipment_sub_imag
            );
            //   die(print_r($data));  

            //file 
            $this->db->insert('equipment_sub', $data);


            $data2 = array(
                'equipment_num' => $equipment_full_num,
                'equipment_back_num' => $this->input->post('equipment_sub_num'),
                'equipment_name' => $this->input->post('equipment_sub_name'),
                'amount' => '1',
                'subunit' => $this->input->post('equipment_sub_unit'),
                'price' => $this->input->post('equipment_price'),
                'sum_price' => $this->input->post('equipment_price'),
                'date_time' => date('Y-m-d H:i:s'),
                'equipment_record_id' => $this->input->post('equipment_record_id'),
                'equipment_department_sub' => '1',
                'equipment_record_year' => $this->input->post('equipment_sub_year'),
                'doc_num_receive' => $this->input->post('doc_num'),
                'depart_receive' => $this->input->post('depart_id'),
                'equipment_record_type' => $this->input->post('equipment_record_type')
            );
            // die(print_r($data2));  

            $this->db->insert('equipment_sub_log', $data2);


            // $this->Inventory_model->insert_to_equipment_record($equipment_num);
            $this->session->set_flashdata('save_success', TRUE);
            // $this->load->view('line_notify/pr/line_notify_register_pr', true);
            // redirect('inventory/equipment_sub_group/'.$equipment_num, 'refresh');
            redirect('inventory_p3105/p3105_receive_step3/' . $equipment_record_id, 'refresh');
        } //check duplicate
    }
    public function save_equipment_sub1()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;
        $equipment_record_id = $this->input->post('equipment_record_id');
        $equipment_num = $this->input->post('equipment_record_num');
        $equipment_sub_num = $this->input->post('equipment_sub_num');
        $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;
        $this->db->select('equipment_full_num');
        $this->db->where('equipment_full_num', $equipment_full_num);
        $query = $this->db->get('equipment_sub');
        $num = $query->num_rows();
        if ($num > 0) {
            $this->session->set_flashdata('check_duplicate_equipment_num', TRUE);
            redirect('inventory/add_equipment_sub1/' . $equipment_record_id, 'refresh');
        } else {
            $data = array();
            $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            //img1
            if (!$this->upload->do_upload('equipment_record_file')) {
                $equipment_record_file = '';
            } else {
                $fileData1 = $this->upload->data();
                $equipment_record_file = $data['equipment_record_file'] = $fileData1['file_name'];
            }

            //img2
            if (!$this->upload->do_upload('equipment_sub_imag')) {
                $equipment_sub_imag = '';
            } else {
                $fileData2 = $this->upload->data();
                $equipment_sub_imag = $data['equipment_sub_imag'] = $fileData2['file_name'];
            }

            //insert to table
            $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;
            $data = array(
                'equipment_full_num' => $equipment_full_num,
                'equipment_year_id' => $this->input->post('equipment_sub_year'),
                'equipment_num' => $this->input->post('equipment_record_num'),
                'equipment_sub_num' => $this->input->post('equipment_sub_num'),
                'equipment_sub_name' => $this->input->post('equipment_sub_name'),
                'equipment_sub_style' => $this->input->post('equipment_sub_style'),
                'equipment_sub_serial' => $this->input->post('equipment_sub_serial'),
                'equipment_sub_unit' => $this->input->post('equipment_sub_unit'),
                'equipment_sub_brand' => $this->input->post('equipment_sub_brand'),
                'equipment_sub_model' => $this->input->post('equipment_sub_modle'),
                'equipment_sub_color' => $this->input->post('equipment_sub_color'),
                'equipment_sub_size' => $this->input->post('equipment_sub_size'),
                'equipment_sub_price' => $this->input->post('equipment_price'),
                'date_received' => $this->input->post('date_received'),
                'equipment_sub_origin' => $this->input->post('equipment_sub_origin'),
                'equipment_sub_typebuy' => $this->input->post('equipment_sub_typebuy'),
                'equipment_sub_typemoney' => $this->input->post('equipment_sub_typemoney'),
                'equipment_sub_type' => $this->input->post('equipment_sub_type'),
                'equipment_sub_risk' => $this->input->post('equipment_sub_risk'),
                'equipment_sub_dealer' => $this->input->post('equipment_sub_dealer'),
                //   'equipment_sub_location' => $this->input->post('equipment_sub_location'),
                //   'equipment_sub_building' => $this->input->post('equipment_sub_building'),
                //   'equipment_sub_floor' => $this->input->post('equipment_sub_floor'),
                //   'equipment_sub_room' => $this->input->post('equipment_sub_room'),
                //   'equipment_sub_note' => $this->input->post('equipment_sub_note'),
                //   'equipment_sub_status' => $this->input->post('equipment_sub_status'),
                //   'equipment_sub_life' => $this->input->post('equipment_sub_life'),
                //   'equipment_sub_endlife' => $this->input->post('equipment_sub_endlife'),
                'equipment_record_id' => $this->input->post('equipment_record_id'),
                'equipment_num_relevant' => $this->input->post('equipment_num_relevant'),
                'equipment_record_type' => $this->input->post('equipment_record_type'),
                'id_person_add' => $this->input->post('id_person'),
                'date_time_add' => date('Y-m-d H:i:s'),
                'equipment_sub_imag' => $equipment_sub_imag
            );
            //   die(print_r($data));  

            //file 
            $this->db->insert('equipment_sub', $data);

            // $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
            // $config['allowed_types'] = 'png|jpg|jpeg';
            // $config['encrypt_name'] = TRUE;
            // $this->load->library('upload', $config); //--อัพรูป
            // $this->upload->do_upload('equipment_sub_imag'); //---ถ้าไม่อัพรูป
            // //file
            // $this->Inventory_model->insert_equipment_sub($equipment_num,$equipment_sub_num);
            // $data2 = array(
            //     // 'equipment_full_num' => $equipment_full_num,
            //     'equipment_record_year' => $this->input->post('equipment_sub_year'),
            //     'equipment_record_type' => $this->input->post('equipment_record_type'),
            //     'equipment_record_from' => $this->input->post('equipment_sub_dealer'),
            //     'equipment_record_name' => $this->input->post('equipment_sub_name'),
            //     'equipment_record_num' => $this->input->post('equipment_num'),
            //     'equipment_record_date_register' => $this->input->post('date_received'),
            //     'equipment_record_date_collect' => $this->input->post('equipment_num_relevant'),
            //     'id_person_add' => $this->input->post('id_person'),
            //     'date_time_add' => date('Y-m-d H:i:s'),
            //      'file_upload' => $equipment_record_file
            //             );
            // die(print_r($data2));  

            //file 
            //   $this->db->insert('equipment_record', $data2);


            // $this->Inventory_model->insert_to_equipment_record($equipment_num);
            $this->session->set_flashdata('save_success', TRUE);
            // $this->load->view('line_notify/pr/line_notify_register_pr', true);
            // redirect('inventory/equipment_sub_group/'.$equipment_num, 'refresh');
            redirect('inventory/equipment_sub_group1/' . $equipment_record_id . '/' . $equipment_num, 'refresh');
        } //check duplicate
    }
    public function save_equipment_p3105()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        // $equipment_id = $this->input->post('equipment_id');
        $equipment_num = $this->input->post('equipment_num');
        $equipment_record_num_file_relevant = $this->input->post('equipment_record_num_file_relevant');
        $this->db->select('equipment_record_num_file_relevant');
        $this->db->where('equipment_record_num_file_relevant', $equipment_record_num_file_relevant);
        $query = $this->db->get('equipment_record');
        $num = $query->num_rows();
        if ($num > 0) {
            $this->session->set_flashdata('check_duplicate_equipment_num', TRUE);
            redirect('inventory/equipment_register_p3105/' . $equipment_num, 'refresh');
        } else {
            $data = array();
            $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            //img1
            if (!$this->upload->do_upload('equipment_record_file')) {
                $equipment_record_file = '';
            } else {
                $fileData1 = $this->upload->data();
                $equipment_record_file = $data['equipment_record_file'] = $fileData1['file_name'];
            }

            //img2
            if (!$this->upload->do_upload('equipment_imag')) {
                $equipment_imag = '';
            } else {
                $fileData2 = $this->upload->data();
                $equipment_imag = $data['equipment_imag'] = $fileData2['file_name'];
            }

            //insert to table
            $data = array(
                'equipment_record_year' => $this->input->post('equipment_year'),
                'equipment_record_type' => $this->input->post('equipment_record_type'),
                'equipment_record_from' => $this->input->post('equipment_sub_dealer'),
                'equipment_record_name' => $this->input->post('equipment_name'),
                'equipment_record_num' => $this->input->post('equipment_num'),
                'equipment_record_style' => $this->input->post('equipment_style'),
                'equipment_record_serial' => $this->input->post('equipment_serial'),
                'equipment_record_subunit' => $this->input->post('equipment_subunit'),
                'equipment_record_date_register' => date('Y-m-d H:i:s'),
                'equipment_record_date_collect' => date('Y-m-d H:i:s'),
                'equipment_record_amount' => $this->input->post('equipment_amount'),
                'equipment_record_price' => $this->input->post('equipment_price'),
                'equipment_record_sum_price' => $this->input->post('equipment_sum_price'),
                'equipment_record_brand' => $this->input->post('equipment_brand'),
                'equipment_record_model' => $this->input->post('equipment_model'),
                'equipment_record_color' => $this->input->post('equipment_color'),
                'equipment_record_size' => $this->input->post('equipment_size'),
                'equipment_record_origin' => $this->input->post('equipment_sub_origin'),
                'equipment_record_typebuy' => $this->input->post('equipment_sub_typebuy'),
                'equipment_record_typemoney' => $this->input->post('equipment_sub_typemoney'),
                'equipment_record_typeequipment' => $this->input->post('equipment_sub_type'),
                'equipment_record_department_sub' => $this->input->post('equipment_sub_dealer'),
                'equipment_record_dealer' => $this->input->post('equipment_sub_dealer'),
                'equipment_record_num_file_relevant' => $this->input->post('equipment_record_num_file_relevant'),
                'id_person_add' => $this->input->post('id_person'),
                'date_time_add' => date('Y-m-d H:i:s'),
                'file_upload_img' => $equipment_imag,
                'equipment_record_file_relevant' => $equipment_record_file

            );
            //   die(print_r($data));

            //file 
            $this->db->insert('equipment_record', $data);

            // $this->Inventory_model->insert_to_equipment_record($equipment_num);
            $this->session->set_flashdata('save_success', TRUE);
            // $this->load->view('line_notify/pr/line_notify_register_pr', true);
            redirect('inventory/equipment_p3105/' . $equipment_num, 'refresh');
        } //check duplicate
    }
    public function update_equipment_p3105()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;
        $equipment_num = $this->input->post('equipment_num');
        $file_upload_img = $this->input->post('equipment_imag');
        $equipment_record_file_relevant = $this->input->post('equipment_record_file');

        $data = array();
        $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
        $config['encrypt_name'] = TRUE;

        $this->load->library('upload', $config);

        //img1
        if (!$this->upload->do_upload('equipment_record_file')) {
            $equipment_record_file = $equipment_record_file_relevant;
        } else {
            $fileData1 = $this->upload->data();
            $equipment_record_file = $data['equipment_record_file'] = $fileData1['file_name'];
        }

        //img2
        if (!$this->upload->do_upload('equipment_imag')) {
            $equipment_imag = $file_upload_img;
        } else {
            $fileData2 = $this->upload->data();
            $equipment_imag = $data['equipment_imag'] = $fileData2['file_name'];
        }

        //insert to table
        $data = array(
            'equipment_record_year' => $this->input->post('equipment_year'),
            'equipment_record_type' => $this->input->post('equipment_record_type'),
            'equipment_record_from' => $this->input->post('equipment_sub_dealer'),
            'equipment_record_name' => $this->input->post('equipment_name'),
            'equipment_record_num' => $this->input->post('equipment_num'),
            'equipment_record_style' => $this->input->post('equipment_style'),
            'equipment_record_serial' => $this->input->post('equipment_serial'),
            'equipment_record_subunit' => $this->input->post('equipment_subunit'),
            'equipment_record_date_register' => date('Y-m-d H:i:s'),
            'equipment_record_date_collect' => date('Y-m-d H:i:s'),
            'equipment_record_amount' => $this->input->post('equipment_amount'),
            'equipment_record_price' => $this->input->post('equipment_price'),
            'equipment_record_sum_price' => $this->input->post('equipment_sum_price'),
            'equipment_record_brand' => $this->input->post('equipment_brand'),
            'equipment_record_model' => $this->input->post('equipment_model'),
            'equipment_record_color' => $this->input->post('equipment_color'),
            'equipment_record_size' => $this->input->post('equipment_size'),
            'equipment_record_origin' => $this->input->post('equipment_sub_origin'),
            'equipment_record_typebuy' => $this->input->post('equipment_sub_typebuy'),
            'equipment_record_typemoney' => $this->input->post('equipment_sub_typemoney'),
            'equipment_record_typeequipment' => $this->input->post('equipment_sub_type'),
            'equipment_record_department_sub' => $this->input->post('equipment_sub_location'),
            'equipment_record_dealer' => $this->input->post('equipment_sub_dealer'),
            'equipment_record_num_file_relevant' => $this->input->post('equipment_record_num_file_relevant'),
            'id_person_add' => $this->input->post('id_person'),
            'date_time_add' => date('Y-m-d H:i:s'),
            'file_upload_img' => $equipment_imag,
            'equipment_record_file_relevant' => $equipment_record_file
        );
        //   die(print_r($data));

        //file 
        $this->db->where('equipment_record_id', $this->input->post('equipment_record_id'));
        $this->db->update('equipment_record', $data);
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory/equipment_p3105/' . $equipment_num, 'refresh');
    }
    public function update_equipment_sub()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;
        $equipment_id = $this->input->post('equipment_id');
        $equipment_num = $this->input->post('equipment_num');
        $equipment_sub_num = $this->input->post('equipment_sub_num');
        $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;

        //file 
        $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
        $config['allowed_types'] = 'png|jpg|jpeg';
        $config['encrypt_name'] = TRUE;
        $this->load->library('upload', $config); //--อัพรูป
        $this->upload->do_upload('equipment_sub_imag'); //---ถ้าไม่อัพรูป
        //file
        $this->Inventory_model->update_equipment_sub($equipment_id);
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory/equipment_sub_group/' . $equipment_num, 'refresh');
        //check duplicate
    }
    public function update_equipment_sub_withdraw()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;
        $equipment_id = $this->input->post('equipment_id');
        $equipment_num = $this->input->post('equipment_num');
        $equipment_sub_num = $this->input->post('equipment_sub_num');
        $equipment_sub_location = $this->input->post('equipment_sub_location');
        $equipment_record_id = $this->input->post('equipment_record_id');
        $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;

        //file 
        $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
        $config['allowed_types'] = 'png|jpg|jpeg';
        $config['encrypt_name'] = TRUE;
        $this->load->library('upload', $config); //--อัพรูป
        $this->upload->do_upload('equipment_sub_imag'); //---ถ้าไม่อัพรูป
        //file
        $this->Inventory_model->update_equipment_sub_withdraw($equipment_id);
        $this->Inventory_model->insert_equipment_sub_withdraw_log();
        // $this->Inventory_model->insert_equipment_sub_withdraw_log($equipment_id);
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/p3105_withdraw_step4/' . $equipment_record_id, 'refresh');
        //check duplicate
    }
    public function update_equipment_sub_return()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;
        $equipment_id = $this->input->post('equipment_id');
        $equipment_num = $this->input->post('equipment_num');
        $equipment_sub_num = $this->input->post('equipment_sub_num');
        $equipment_sub_location = $this->input->post('equipment_sub_location');
        $equipment_record_id = $this->input->post('equipment_record_id');
        $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;

        //file 
        $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
        $config['allowed_types'] = 'png|jpg|jpeg';
        $config['encrypt_name'] = TRUE;
        $this->load->library('upload', $config); //--อัพรูป
        $this->upload->do_upload('equipment_sub_imag'); //---ถ้าไม่อัพรูป
        //file
        $this->Inventory_model->update_equipment_sub_withdraw($equipment_id);
        $this->Inventory_model->insert_equipment_sub_return_log();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/return_equipment_step4/' . $equipment_record_id, 'refresh');
        //check duplicate
    }
    public function update_equipment_sub_transfer()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;
        $equipment_id = $this->input->post('equipment_id');
        $equipment_num = $this->input->post('equipment_num');
        $equipment_sub_num = $this->input->post('equipment_sub_num');
        $equipment_sub_location = $this->input->post('equipment_sub_location');
        $equipment_record_id = $this->input->post('equipment_record_id');
        $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;

        //file 
        $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
        $config['allowed_types'] = 'png|jpg|jpeg';
        $config['encrypt_name'] = TRUE;
        $this->load->library('upload', $config); //--อัพรูป
        $this->upload->do_upload('equipment_sub_imag'); //---ถ้าไม่อัพรูป
        //file
        $this->Inventory_model->update_equipment_sub_transfer($equipment_id);
        // $this->Inventory_model->insert_equipment_sub_transfer_log($equipment_id);
        $this->Inventory_model->insert_equipment_sub_transfer_log();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/transfer_equipment_step4/' . $equipment_record_id, 'refresh');
        //check duplicate
    }
    public function select_type()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // echo '<pre>';
        // print_r($data['usermenu']);
        // echo '</pre>';
        // exit;
        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/type_menu', $data);
        $this->load->view('home/footer');
    }
    public function data_list($type)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Inventory_model->all_equipment($type);
        $data['type'] = $type;
        // echo '<pre>';
        // print_r($data['type']);
        // echo '</pre>';
        // exit;
        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/data_list', $data);
        $this->load->view('home/footer');
    }
    public function get_print($equipment_num)
    {
        $data["print"] = $this->Print_model->print_data($equipment_num);

        // $id_person = $_SESSION['id_person'];
        // $data['userdata'] = $this->User_model->userdata($id_person);
        // $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['query'] = $this->Inventory_model->all_equipment($type);
        // $data['type'] = $type;
        // echo '<pre>';
        // print_r($data['type']);
        // echo '</pre>';
        // exit;
        // $this->load->view('home/header');
        // $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/inventory/form_inventory/form_printsticker', $data);
        // $this->load->view('home/footer');
    }
    public function get_printt($equipment_num)
    {

        $data["print"] = $this->Print_model->print_data($equipment_num);

        // echo '<pre>';
        // print_r($data['print']);
        // echo '</pre>';
        // exit;

        /*$this->load->view('welcome_message');*/

        /*require_once __DIR__ . '/vendor/autoload.php';*/

        $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'format' => 'A4',
            // 'margin_top'=>20,
            'margin_right' => 7,
            'margin_left' => 7,
            // 'margin_bottom'=>-100,


            'fontDir' => array_merge($fontDirs, [
                __DIR__ . '/tmp',
            ]),
            'fontdata' => $fontData + [
                'sarabun' => [
                    'R' => 'THSarabunNew.ttf',
                    'I' => 'THSarabunNew Italic.ttf',
                    'B' => 'THSarabunNew Bold.ttf',
                    'BI' => 'THSarabunNew BoldItalic.ttf'
                ]
            ],
            'default_font' => 'sarabun'
        ]);
        $mpdf->showWatermarkText = true;

        $mpdf->WriteHTML('');

        // $mpdf->SetFooter('NAN HOSPITAL');
        // $html=$this->load->view('backend/inventory/form_inventory/form_printsticker',$data,true);
        $html = $this->load->view('backend/inventory/form_inventory/test_print', $data, true);
        // $html=file_get_contents("http://127.0.0.1:8080/smart_organization/inventory/test");
        $mpdf->WriteHTML($html);
        $mpdf->Output();
    }
    public function get_print_p3105($year)
    {

        $data["print"] = $this->Print_model->print_p3105_where_year($year);
        $data["year"] = $year;
        // $year = $year; // This line is redundant and can be removed or commented out

        // echo '<pre>';
        // print_r($data['year']);
        // echo '</pre>';
        // exit;

        /*$this->load->view('welcome_message');*/

        /*require_once __DIR__ . '/vendor/autoload.php';*/

        $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'format' => 'A4',
            // 'margin_top'=>20,
            'margin_right' => 7,
            'margin_left' => 7,
            // 'margin_bottom'=>-100,
            'orientation' => 'L', // Changed 'L' to 'L' as a string

            'fontDir' => array_merge($fontDirs, [
                __DIR__ . '/tmp',
            ]),
            'fontdata' => $fontData + [
                'sarabun' => [
                    'R' => 'THSarabunNew.ttf',
                    'I' => 'THSarabunNew Italic.ttf',
                    'B' => 'THSarabunNew Bold.ttf',
                    'BI' => 'THSarabunNew BoldItalic.ttf'
                ]
            ],
            'default_font' => 'sarabun'
        ]);
        $mpdf->showWatermarkText = true;

        $mpdf->WriteHTML('');
        $mpdf->SetFooter('เอกสารนี้พิมพ์เมื่อ ' . date('Y-m-d H:i:s'));

        // $mpdf->SetFooter('NAN HOSPITAL');
        // $html=$this->load->view('backend/inventory/form_inventory/form_printsticker',$data,true);
        $html = $this->load->view('backend/inventory/form_inventory/form_print_p3105', $data, true);
        $mpdf->WriteHTML($html);
        // $mpdf->Output('แบบ_พ_3105.pdf','I');
        $mpdf->Output('แบบ_พ_3105_' . $year . '.pdf', 'I');
    }
    public function get_print_withdraw($equipment_record_num_file_relevant)
    {

        $data["print"] = $this->Print_model->print_withdraw($equipment_record_num_file_relevant);

        // echo '<pre>';
        // print_r($data['print']);
        // echo '</pre>';
        // exit;

        /*$this->load->view('welcome_message');*/

        /*require_once __DIR__ . '/vendor/autoload.php';*/

        $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'format' => 'A4',
            // 'margin_top'=>20,
            'margin_right' => 7,
            'margin_left' => 7,
            // 'margin_bottom'=>-100,
            // 'orientation'=>L,


            'fontDir' => array_merge($fontDirs, [
                __DIR__ . '/tmp',
            ]),
            'fontdata' => $fontData + [
                'sarabun' => [
                    'R' => 'THSarabunNew.ttf',
                    'I' => 'THSarabunNew Italic.ttf',
                    'B' => 'THSarabunNew Bold.ttf',
                    'BI' => 'THSarabunNew BoldItalic.ttf'
                ]
            ],
            'default_font' => 'sarabun'
        ]);
        $mpdf->showWatermarkText = true;

        $mpdf->WriteHTML('');

        // $mpdf->SetFooter('NAN HOSPITAL');
        // $html=$this->load->view('backend/inventory/form_inventory/form_printsticker',$data,true);
        $html = $this->load->view('backend/inventory/form_inventory/form_print_p3105', $data, true);
        $mpdf->WriteHTML($html);
        $mpdf->Output();
    }

    public function get_print_controlled_account($equipment_num)
    {

        $data['dataequipment'] = $this->Print_model->data_equipment_num($equipment_num);
        $data['query'] = $this->Print_model->query_equipment_record1($equipment_num);
        // $equipment_num = $equipment_num; // This line is redundant and can be removed or commented out

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        /*$this->load->view('welcome_message');*/

        /*require_once __DIR__ . '/vendor/autoload.php';*/

        $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'format' => 'A4',
            'margin_right' => 7,
            'margin_left' => 7,
            'orientation' => 'L',

            // *** ย้ายการกำหนดค่าเหล่านี้เข้ามาใน constructor array ***
            'fontDir' => array_merge($fontDirs, [
                __DIR__ . '/tmp',
            ]),
            'fontdata' => $fontData + [
                'sarabun' => [
                    'R' => 'THSarabunNew.ttf',
                    'I' => 'THSarabunNew Italic.ttf',
                    'B' => 'THSarabunNew Bold.ttf',
                    'BI' => 'THSarabunNew BoldItalic.ttf'
                ]
            ],
            'default_font' => 'sarabun'
        ]);

        $mpdf->showWatermarkText = true;
        $mpdf->WriteHTML('');
        $mpdf->SetFooter('เอกสารนี้พิมพ์เมื่อ ' . date('Y-m-d H:i:s'));

        $html = $this->load->view('backend/inventory/form_inventory/form_print_controlled_account', $data, true);
        $mpdf->WriteHTML($html);
        $mpdf->Output('แบบ_พ_3102-8_' . $equipment_num . '.pdf', 'I');
    }
    public function get_print_equipment_control_account($equipment_num)
    {

        $data['dataequipment'] = $this->Print_model->data_equipment_num($equipment_num);
        $data['query'] = $this->Print_model->query_equipment_control_account3($equipment_num);
        $data['query2'] = $this->Print_model->query_equipment_control_account4($equipment_num);
        // $equipment_num = $equipment_num; // This line is redundant and can be removed or commented out

        // echo '<pre>';
        // print_r($data['query2']);
        // echo '</pre>';
        // exit;

        /*$this->load->view('welcome_message');*/

        /*require_once __DIR__ . '/vendor/autoload.php';*/

        $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'format' => 'A4',
            'margin_right' => 7,
            'margin_left' => 7,
            // 'orientation'=>'L',

            // *** ย้ายการกำหนดค่าเหล่านี้เข้ามาใน constructor array ***
            'fontDir' => array_merge($fontDirs, [
                __DIR__ . '/tmp',
            ]),
            'fontdata' => $fontData + [
                'sarabun' => [
                    'R' => 'THSarabunNew.ttf',
                    'I' => 'THSarabunNew Italic.ttf',
                    'B' => 'THSarabunNew Bold.ttf',
                    'BI' => 'THSarabunNew BoldItalic.ttf'
                ]
            ],
            'default_font' => 'sarabun'
        ]);

        $mpdf->showWatermarkText = true;

        $mpdf->WriteHTML('');
        $mpdf->SetFooter('เอกสารนี้พิมพ์เมื่อ ' . date('Y-m-d H:i:s'));

        // $mpdf->SetFooter('NAN HOSPITAL');
        // $html=$this->load->view('backend/inventory/form_inventory/form_printsticker',$data,true);
        $html = $this->load->view('backend/inventory/form_inventory/form_print_equipment_control_account', $data, true);
        $mpdf->WriteHTML($html);
        $mpdf->Output('แบบ_พ_3107_' . $equipment_num . '.pdf', 'I');
    }
    public function get_print_equipment_depart_account($equipment_num)
    {

        $data['dataequipment'] = $this->Print_model->data_equipment_num($equipment_num);
        $data['query'] = $this->Print_model->query_equipment_control_account3($equipment_num);
        $data['query2'] = $this->Print_model->query_equipment_control_account4($equipment_num);
        // $equipment_num = $equipment_num; // This line is redundant and can be removed or commented out

        // echo '<pre>';
        // print_r($data['query2']);
        // echo '</pre>';
        // exit;

        /*$this->load->view('welcome_message');*/

        /*require_once __DIR__ . '/vendor/autoload.php';*/

        $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'format' => 'A4',
            'margin_right' => 7,
            'margin_left' => 7,
            // 'orientation'=>'L',

            // *** ย้ายการกำหนดค่าเหล่านี้เข้ามาใน constructor array ***
            'fontDir' => array_merge($fontDirs, [
                __DIR__ . '/tmp',
            ]),
            'fontdata' => $fontData + [
                'sarabun' => [
                    'R' => 'THSarabunNew.ttf',
                    'I' => 'THSarabunNew Italic.ttf',
                    'B' => 'THSarabunNew Bold.ttf',
                    'BI' => 'THSarabunNew BoldItalic.ttf'
                ]
            ],
            'default_font' => 'sarabun'
        ]);

        $mpdf->showWatermarkText = true;

        $mpdf->WriteHTML('');
        $mpdf->SetFooter('เอกสารนี้พิมพ์เมื่อ ' . date('Y-m-d H:i:s'));

        // $mpdf->SetFooter('NAN HOSPITAL');
        // $html=$this->load->view('backend/inventory/form_inventory/form_printsticker',$data,true);
        $html = $this->load->view('backend/inventory/form_inventory/form_print_equipment_depart_account', $data, true);
        $mpdf->WriteHTML($html);
        $mpdf->Output('แบบ_พ_3108_' . $equipment_num . '.pdf', 'I');
    }
    public function equipment_sub_hist($equipment_num, $equipment_sub_num)
    {
        $equipment_full_num = $equipment_num . '/' . $equipment_sub_num;
        $data['dataequipment'] = $this->Print_model->data_equipment_num($equipment_num);
        $data['query'] = $this->Print_model->query_equipment_hist($equipment_full_num);
        $data['date_received'] = $this->Print_model->query_equipment_hist_date_received($equipment_full_num);
        $data['sub_num'] = $equipment_sub_num;


        // echo '<pre>';
        // print_r($data['date_received']);
        // echo '</pre>';
        // exit;

        /*$this->load->view('welcome_message');*/

        /*require_once __DIR__ . '/vendor/autoload.php';*/

        $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'format' => 'A4',
            // 'margin_top'=>20,
            'margin_right' => 7,
            'margin_left' => 7,
            // 'margin_bottom'=>-100,
            // 'orientation'=>L,


            'fontDir' => array_merge($fontDirs, [
                __DIR__ . '/tmp',
            ]),
            'fontdata' => $fontData + [
                'sarabun' => [
                    'R' => 'THSarabunNew.ttf',
                    'I' => 'THSarabunNew Italic.ttf',
                    'B' => 'THSarabunNew Bold.ttf',
                    'BI' => 'THSarabunNew BoldItalic.ttf'
                ]
            ],
            'default_font' => 'sarabun'
        ]);
        $mpdf->showWatermarkText = true;

        $mpdf->WriteHTML('');
        $mpdf->SetFooter('เอกสารนี้พิมพ์เมื่อ ' . date('Y-m-d H:i:s'));

        // $mpdf->SetFooter('NAN HOSPITAL');
        // $html=$this->load->view('backend/inventory/form_inventory/form_printsticker',$data,true);
        $html = $this->load->view('backend/inventory/form_inventory/form_print_hist', $data, true);
        $mpdf->WriteHTML($html);
        $mpdf->Output('แบบ_พ_3109' . $equipment_num . '.pdf', 'I');
    }
    public function withdraw_equipment($equipment_record_id, $equipment_num)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id);
        $data['query'] = $this->Inventory_model->query_equipment_sub1($equipment_record_id, $equipment_num);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/equipment_sub_list1', $data);
        $this->load->view('home/footer');
    }
    public function withdraw()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['equipment_list'] = $this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        // $data['query'] = $this->Inventory_model->query_equipment_sub1($equipment_record_id,$equipment_num);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_withdraw', $data);
        $this->load->view('home/footer');
    }
    public function add_sub_hist($equipment_full_num1, $equipment_full_num2)
    {
        $equipment_full_num = $equipment_full_num1 . '/' . $equipment_full_num2;
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['query'] = $this->Inventory_model->data_equipment_full($equipment_full_num);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_add_hist', $data);
        $this->load->view('home/footer');
    }
    public function withdraw_equipment_sub($equipment_sub_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Inventory_model->data_equipment_sub($equipment_sub_id);
        $data['equipment_record_type'] = $this->db->query("SELECT equipment_record_type_id,equipment_record_type_name FROM `equipment_record_type` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['equipment_packingunit'] = $this->db->query("SELECT equipment_packingunit_id,equipment_packingunit_name FROM `equipment_packingunit` WHERE `status` = 'ON'")->result_array();
        $data['equipment_brand'] = $this->db->query("SELECT equipment_brand_id,equipment_brand_name FROM `equipment_brand` WHERE `status` = 'ON'")->result_array();
        $data['equipment_model'] = $this->db->query("SELECT equipment_model_id,equipment_model_name FROM `equipment_model` WHERE `status` = 'ON'")->result_array();
        $data['equipment_color'] = $this->db->query("SELECT equipment_color_id,equipment_color_name FROM `equipment_color` WHERE `status` = 'ON'")->result_array();
        $data['equipment_size'] = $this->db->query("SELECT equipment_size_id,equipment_size_name FROM `equipment_size` WHERE `status` = 'ON'")->result_array();
        $data['equipment_origin'] = $this->db->query("SELECT equipment_origin_id,equipment_origin_name FROM `equipment_origin` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['equipment_typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_type'] = $this->db->query("SELECT equipment_type_id,equipment_type_name FROM `equipment_type` WHERE `status` = 'ON'")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['building'] = $this->db->query("SELECT building_id,building_name FROM `building` WHERE `status` = 'ON'")->result_array();
        $data['building_floor'] = $this->db->query("SELECT building_floor_id,building_floor_name FROM `building_floor` WHERE `status` = 'ON'")->result_array();
        $data['equipment_status'] = $this->db->query("SELECT equipment_status_id,equipment_status_name FROM `equipment_status` WHERE `status` = 'ON'")->result_array();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_withdraw_equipment_sub', $data);
        $this->load->view('home/footer');
    }
    public function save_withdraw_equipment()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        // $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
        // $config['allowed_types'] = 'png|jpg|jpeg';
        // $config['encrypt_name'] = TRUE;
        // $this->load->library('upload', $config); //--อัพรูป
        // $this->upload->do_upload('equipment_record_file'); //---ถ้าไม่อัพรูป
        //file
        // $this->Inventory_model->withdraw_update_equipment_sub();
        // $this->Inventory_model->withdraw_insert_equipment_sub();
        $this->Inventory_model->withdraw_insert();
        $this->Inventory_model->withdraw_insert2();
        $this->Inventory_model->withdraw_update();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('user', 'refresh');
    }
    public function controlled_account_equipment($equipment_num)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['dataequipment'] = $this->Inventory_model->data_equipment_num($equipment_num);
        $data['query'] = $this->Inventory_model->query_equipment_record1($equipment_num);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/controlled_account_equipment_list', $data);
        $this->load->view('home/footer');
    }

    //Hist การซ่อมบำรุง
    public function save_equipment_hist()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Inventory_model->insert_equipment_hist();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory/equipment_sub_list', 'refresh');
    }
}
