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
 * @property Inventory_p3105_model $Inventory_p3105_model // ถ้าคุณมี Model ที่โหลดใน Login Controller
 */
class Inventory_p3105 extends CI_Controller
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
        $this->load->model('Inventory_p3105_model');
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
        $this->load->view('backend/template/slide_bar', $data);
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

    public function p3105_register()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['typewithdraw'] = $this->db->query("SELECT equipment_typewithdraw_id,equipment_typewithdraw_name FROM `equipment_typewithdraw` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        // $data['query'] = $this->Inventory_model->query_equipment_sub1($equipment_record_id,$equipment_num);

        // echo '<pre>';
        // print_r($data['userdata']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_withdraw_step1', $data);
        $this->load->view('home/footer');
    }
    public function edit_receive_step1($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['equipment_record_type'] = $this->db->query("SELECT equipment_record_type_id,equipment_record_type_name FROM `equipment_record_type` WHERE `status` = 'ON'")->result_array();
        $data['typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->query_equipment_record_edit($equipment_record_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_edit_receive_step1', $data);
        $this->load->view('home/footer');
    }
    public function edit_withdraw_step1($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['typewithdraw'] = $this->db->query("SELECT equipment_typewithdraw_id,equipment_typewithdraw_name FROM `equipment_typewithdraw` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->query_equipment_record_edit_withdraw($equipment_record_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_edit_withdraw_step1', $data);
        $this->load->view('home/footer');
    }
    public function edit_return_step1($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['typereturn'] = $this->db->query("SELECT equipment_typereturn_id,equipment_typereturn_name FROM `equipment_typereturn` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['query'] = $this->Inventory_p3105_model->query_equipment_record_edit_return($equipment_record_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_edit_return_step1', $data);
        $this->load->view('home/footer');
    }
    public function edit_transfer_step1($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['depart_transfer'] = $this->db->query("SELECT equipment_depart_transfer_id,equipment_depart_transfer_name FROM `equipment_depart_transfer` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['typereturn'] = $this->db->query("SELECT equipment_typereturn_id,equipment_typereturn_name FROM `equipment_typereturn` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        $data['query'] = $this->Inventory_p3105_model->query_equipment_record_edit_transfer($equipment_record_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_edit_transfer_step1', $data);
        $this->load->view('home/footer');
    }
    public function p3105_receive_step1()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['equipment_dealer'] = $this->db->query("SELECT equipment_dealer_id,equipment_dealer_name FROM `equipment_dealer` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['equipment_record_type'] = $this->db->query("SELECT equipment_record_type_id,equipment_record_type_name FROM `equipment_record_type` WHERE `status` = 'ON'")->result_array();
        $data['typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        // $data['query'] = $this->Inventory_model->query_equipment_sub1($equipment_record_id,$equipment_num);

        // echo '<pre>';
        // print_r($data['equipment_dealer']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_receive_step1', $data);
        $this->load->view('home/footer');
    }
    public function p3105_receive_step2($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        // $data['query'] = $this->Inventory_model->query_equipment_sub1($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->data_equipment_record($equipment_record_id);


        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_receive_step2', $data);
        $this->load->view('home/footer');
    }
    public function p3105_receive_step3($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        // $data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['fiscal_year']=$this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->data_equipment_record($equipment_record_id);
        $data["print"] = $this->Print_model->print_withdraw($equipment_record_id);
        $data['receive_list'] = $this->Inventory_p3105_model->receive_list($equipment_record_id);
        // $data['withdraw_list'] = $this->Inventory_p3105_model->withdraw_list($equipment_record_id);


        // echo '<pre>';
        // print_r($data['receive_list']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_receive_step3', $data);
        $this->load->view('home/footer');
    }
    public function p3105_withdraw_step1()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['typewithdraw'] = $this->db->query("SELECT equipment_typewithdraw_id,equipment_typewithdraw_name FROM `equipment_typewithdraw` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        // $data['query'] = $this->Inventory_model->query_equipment_sub1($equipment_record_id,$equipment_num);

        // echo '<pre>';
        // print_r($data['userdata']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_withdraw_step1', $data);
        $this->load->view('home/footer');
    }
    public function p3105_withdraw_step2($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        // $data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['fiscal_year']=$this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->data_equipment_record($equipment_record_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_withdraw_step2', $data);
        $this->load->view('home/footer');
    }
    public function p3105_withdraw_step3($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        // $data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['fiscal_year']=$this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->data_equipment_record($equipment_record_id);
        $data["print"] = $this->Print_model->print_withdraw($equipment_record_id);
        $data['withdraw_list'] = $this->Inventory_p3105_model->withdraw_list($equipment_record_id);


        // echo '<pre>';
        // print_r($data['print']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_withdraw_step3', $data);
        $this->load->view('home/footer');
    }
    public function p3105_withdraw_step4($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        // $data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['fiscal_year']=$this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->data_equipment_record($equipment_record_id);
        $data["print"] = $this->Print_model->print_withdraw($equipment_record_id);
        $data['withdraw_list'] = $this->Inventory_p3105_model->withdraw_list($equipment_record_id);


        // echo '<pre>';
        // print_r($data['print']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_withdraw_step4', $data);
        $this->load->view('home/footer');
    }
    public function return_equipment_step1()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['typereturn'] = $this->db->query("SELECT equipment_typereturn_id,equipment_typereturn_name FROM `equipment_typereturn` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        // $data['query'] = $this->Inventory_model->query_equipment_sub1($equipment_record_id,$equipment_num);

        // echo '<pre>';
        // print_r($data['userdata']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_return_step1', $data);
        $this->load->view('home/footer');
    }
    public function return_equipment_step2($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        // $data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['fiscal_year']=$this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->data_equipment_record_return($equipment_record_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_return_step2', $data);
        $this->load->view('home/footer');
    }
    public function return_equipment_step3($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        // $data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['fiscal_year']=$this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->data_equipment_record($equipment_record_id);
        $data["print"] = $this->Print_model->print_withdraw($equipment_record_id);
        $data['withdraw_list'] = $this->Inventory_p3105_model->withdraw_list($equipment_record_id);


        // echo '<pre>';
        // print_r($data['withdraw_list']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_return_step3', $data);
        $this->load->view('home/footer');
    }
    public function return_equipment_step4($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        // $data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['fiscal_year']=$this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->data_equipment_record($equipment_record_id);
        $data["print"] = $this->Print_model->print_withdraw($equipment_record_id);
        $data['withdraw_list'] = $this->Inventory_p3105_model->withdraw_list($equipment_record_id);


        // echo '<pre>';
        // print_r($data['withdraw_list']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_return_step4', $data);
        $this->load->view('home/footer');
    }
    public function transfer_equipment_step1()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        $data['department_sub'] = $this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        $data['depart_transfer'] = $this->db->query("SELECT equipment_depart_transfer_id,equipment_depart_transfer_name FROM `equipment_depart_transfer` WHERE `status` = 'ON'")->result_array();
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        $data['typemoney'] = $this->db->query("SELECT equipment_typemoney_id,equipment_typemoney_name FROM `equipment_typemoney` WHERE `status` = 'ON'")->result_array();
        $data['typereturn'] = $this->db->query("SELECT equipment_typereturn_id,equipment_typereturn_name FROM `equipment_typereturn` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['typebuy'] = $this->db->query("SELECT equipment_typebuy_id,equipment_typebuy_name FROM `equipment_typebuy` WHERE `status` = 'ON'")->result_array();
        // $data['query'] = $this->Inventory_model->query_equipment_sub1($equipment_record_id,$equipment_num);

        // echo '<pre>';
        // print_r($data['userdata']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_transfer_step1', $data);
        $this->load->view('home/footer');
    }
    public function transfer_equipment_step2($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        // $data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['fiscal_year']=$this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->data_equipment_record_transfer($equipment_record_id);


        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_transfer_step2', $data);
        $this->load->view('home/footer');
    }
    public function transfer_equipment_step3($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        // $data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['fiscal_year']=$this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->data_equipment_record_transfer($equipment_record_id);
        $data["print"] = $this->Print_model->print_withdraw($equipment_record_id);
        $data['withdraw_list'] = $this->Inventory_p3105_model->withdraw_list($equipment_record_id);


        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_transfer_step3', $data);
        $this->load->view('home/footer');
    }
    public function transfer_equipment_step4($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        // $data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['fiscal_year']=$this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->data_equipment_record_transfer($equipment_record_id);
        $data["print"] = $this->Print_model->print_withdraw($equipment_record_id);
        $data['withdraw_list'] = $this->Inventory_p3105_model->withdraw_list($equipment_record_id);


        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_transfer_step4', $data);
        $this->load->view('home/footer');
    }
    public function p3105_list()
    {
        $id_person = $_SESSION['id_person'];
        // $fiscal_year = $this->input->post('fiscal_year');
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['query'] = $this->Inventory_model->query_equipment_for_p3105($fiscal_year);
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();


        // echo '<pre>';
        // print_r($fiscal_year);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/equipment_for_p3105', $data);
        $this->load->view('home/footer');
    }
    public function p3105_year()
    {
        $id_person = $_SESSION['id_person'];
        $fiscal_year = $this->input->post('fiscal_year');
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['year'] = $this->input->post('fiscal_year');
        $data['query'] = $this->Inventory_model->query_equipment_for_p3105($fiscal_year);
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();


        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/equipment_for_p31051', $data, $fiscal_year);
        $this->load->view('home/footer');
    }
    public function home_p3105()
    {
        $id_person = $_SESSION['id_person'];
        // $fiscal_year = $this->input->post('fiscal_year');
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['query'] = $this->Inventory_model->query_equipment_for_p3105($fiscal_year);
        $data['fiscal_year'] = $this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();


        // echo '<pre>';
        // print_r($fiscal_year);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/home_p3105', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_withdraw_step1()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;


        $config['upload_path'] = 'asset/uploads/file_relevant/';
        $config['allowed_types'] = 'png|jpg|jpeg|pdf';
        $config['encrypt_name'] = TRUE;
        $this->load->library('upload', $config); //--อัพรูป
        $this->upload->do_upload('file_relevant'); //---ถ้าไม่อัพรูป
        //file
        $fileData2 = $this->upload->data();
        $file_relevant = $data['file_relevant'] = $fileData2['file_name'];

        if ($file_relevant == '') {


            $data = array(
                'equipment_record_year' => $this->input->post('fiscal_year'),
                'equipment_record_typemoney' => $this->input->post('typemoney'),
                'equipment_record_department_sub' => $this->input->post('department_withdraw'),
                'equipment_record_num_file_relevant' => $this->input->post('department_sub_number_file'),
                'equipment_record_department_center' => $this->input->post('department_center'),
                'equipment_record_typewithdraw' => $this->input->post('typewithdraw'),
                'status_withdraw' => '1',
                'id_person_update' => $this->input->post('id_person'),
                'date_time_update' => date('Y-m-d H:i:s')
            );
            // die(print_r($data));

        } else {

            $data = array(
                'equipment_record_year' => $this->input->post('fiscal_year'),
                'equipment_record_typemoney' => $this->input->post('typemoney'),
                'equipment_record_department_sub' => $this->input->post('department_withdraw'),
                'equipment_record_num_file_relevant' => $this->input->post('department_sub_number_file'),
                'equipment_record_department_center' => $this->input->post('department_center'),
                'equipment_record_typewithdraw' => $this->input->post('typewithdraw'),
                'status_withdraw' => '1',
                'id_person_update' => $this->input->post('id_person'),
                'date_time_update' => date('Y-m-d H:i:s'),
                'equipment_record_file_relevant' => $file_relevant
            );
            // die(print_r($data));
        }

        $this->db->where('equipment_record_id', $this->input->post('equipment_record_id'));
        $query = $this->db->update('equipment_record', $data);
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/p3105_year', 'refresh');
    }
    public function save_receive_step1()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $department_sub_number_file = $this->input->post('department_sub_number_file');
        $this->db->select('equipment_record_num_file_relevant');
        $this->db->where('equipment_record_num_file_relevant', $department_sub_number_file);
        $query = $this->db->get('equipment_record');
        $num = $query->num_rows();
        if ($num > 0) {
            $this->session->set_flashdata('check_duplicate_equipment_num', TRUE);
            redirect('inventory_p3105/p3105_receive_step1', 'refresh');
        } else {
            //file 
            $config['upload_path'] = 'asset/uploads/file_receive/';
            $config['allowed_types'] = 'png|jpg|jpeg|pdf';
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config); //--อัพรูป
            $this->upload->do_upload('file_receive'); //---ถ้าไม่อัพรูป
            //file
            // $this->Inventory_p3105_model->insert_withdraw_step1();
            $this->Inventory_p3105_model->insert_receive_step1();
            $this->session->set_flashdata('save_success', TRUE);
            // $this->load->view('line_notify/pr/line_notify_register_pr', true);
            redirect('inventory_p3105/p3105_year', 'refresh');
        } //check duplicate
    }
    public function save_edit_receive()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $department_sub_number_file = $this->input->post('department_sub_number_file');
        $this->db->select('equipment_record_num_file_relevant');
        $this->db->where('equipment_record_num_file_relevant', $department_sub_number_file);
        $query = $this->db->get('equipment_record');
        $num = $query->num_rows();
        if ($num > 0) {
            $this->session->set_flashdata('check_duplicate_equipment_num', TRUE);
            redirect('inventory_p3105/p3105_register', 'refresh');
        } else {
            //file 
            $config['upload_path'] = 'asset/uploads/file_relevant/';
            $config['allowed_types'] = 'png|jpg|jpeg|pdf';
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config); //--อัพรูป
            $this->upload->do_upload('file_relevant'); //---ถ้าไม่อัพรูป
            //file
            $this->Inventory_p3105_model->update_receive_step1();
            $this->session->set_flashdata('save_success', TRUE);
            // $this->load->view('line_notify/pr/line_notify_register_pr', true);
            redirect('inventory_p3105/p3105_year', 'refresh');
        } //check duplicate
    }
    public function save_receive_step2()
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
        // $this->Inventory_p3105_model->insert_withdraw_step2();
        $this->Inventory_p3105_model->insert_receive_step2();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/p3105_year', 'refresh');
    }
    public function save_receive_step3()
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
        // $this->Inventory_p3105_model->insert__step3();
        $this->Inventory_p3105_model->insert_receive_step3();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/p3105_year', 'refresh');
    }
    public function save_withdraw_step1()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $department_sub_number_file = $this->input->post('department_sub_number_file');
        $this->db->select('equipment_record_num_file_relevant');
        $this->db->where('equipment_record_num_file_relevant', $department_sub_number_file);
        $query = $this->db->get('equipment_record');
        $num = $query->num_rows();
        if ($num > 0) {
            $this->session->set_flashdata('check_duplicate_equipment_num', TRUE);
            redirect('inventory_p3105/p3105_withdraw_step1', 'refresh');
        } else {
            //file 
            $config['upload_path'] = 'asset/uploads/file_withdraw/';
            $config['allowed_types'] = 'png|jpg|jpeg|pdf';
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config); //--อัพรูป
            $this->upload->do_upload('file_withdraw'); //---ถ้าไม่อัพรูป
            //file
            $this->Inventory_p3105_model->insert_withdraw_step1();
            $this->session->set_flashdata('save_success', TRUE);
            // $this->load->view('line_notify/pr/line_notify_register_pr', true);
            redirect('inventory_p3105/p3105_year', 'refresh');
        } //check duplicate
    }
    public function save_withdraw_step2()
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
        $this->Inventory_p3105_model->insert_withdraw_step2();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/p3105_year', 'refresh');
    }
    public function save_withdraw_step3()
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
        $this->Inventory_p3105_model->insert_withdraw_step3();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/p3105_year', 'refresh');
    }
    public function save_edit_return()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;


        $this->Inventory_p3105_model->update_return_step1();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/p3105_year', 'refresh');
    }
    public function save_return_step1()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $department_sub_number_file = $this->input->post('department_sub_number_file');
        $this->db->select('equipment_record_num_file_relevant');
        $this->db->where('equipment_record_num_file_relevant', $department_sub_number_file);
        $query = $this->db->get('equipment_record');
        $num = $query->num_rows();
        if ($num > 0) {
            $this->session->set_flashdata('check_duplicate_equipment_num', TRUE);
            redirect('inventory_p3105/return_equipment_step1', 'refresh');
        } else {
            //file 
            $config['upload_path'] = 'asset/uploads/file_return/';
            $config['allowed_types'] = 'png|jpg|jpeg|pdf';
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config); //--อัพรูป
            $this->upload->do_upload('file_return'); //---ถ้าไม่อัพรูป
            //file
            $this->Inventory_p3105_model->insert_return_step1();
            $this->session->set_flashdata('save_success', TRUE);
            // $this->load->view('line_notify/pr/line_notify_register_pr', true);
            redirect('inventory_p3105/p3105_year', 'refresh');
        } //check duplicate
    }
    public function save_return_step2()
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
        $this->Inventory_p3105_model->insert_return_step2();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/p3105_year', 'refresh');
    }
    public function save_return_step3()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $fiscal_year = $this->input->post('fiscal_year');
        // $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
        // $config['allowed_types'] = 'png|jpg|jpeg';
        // $config['encrypt_name'] = TRUE;
        // $this->load->library('upload', $config); //--อัพรูป
        // $this->upload->do_upload('equipment_record_file'); //---ถ้าไม่อัพรูป
        //file
        // $this->Inventory_model->withdraw_update_equipment_sub();
        // $this->Inventory_model->withdraw_insert_equipment_sub();
        $this->Inventory_p3105_model->insert_return_step3();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/p3105_year/' . $fiscal_year, 'refresh');
    }
    public function save_edit_transfer()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;


        $this->Inventory_p3105_model->update_transfer_step1();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/p3105_year', 'refresh');
    }
    public function save_transfer_step1()
    {
        // echo '<pre>';

        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $department_sub_number_file = $this->input->post('department_sub_number_file');
        $this->db->select('equipment_record_num_file_relevant');
        $this->db->where('equipment_record_num_file_relevant', $department_sub_number_file);
        $query = $this->db->get('equipment_record');
        $num = $query->num_rows();
        if ($num > 0) {
            $this->session->set_flashdata('check_duplicate_equipment_num', TRUE);
            redirect('inventory_p3105/p3105_withdraw_step1', 'refresh');
        } else {
            //file 
            $config['upload_path'] = 'asset/uploads/file_transfer/';
            $config['allowed_types'] = 'png|jpg|jpeg|pdf';
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config); //--อัพรูป
            $this->upload->do_upload('file_transfer'); //---ถ้าไม่อัพรูป
            //file
            $this->Inventory_p3105_model->insert_transfer_step1();
            $this->session->set_flashdata('save_success', TRUE);
            // $this->load->view('line_notify/pr/line_notify_register_pr', true);
            redirect('inventory_p3105/p3105_year', 'refresh');
        } //check duplicate
    }
    public function save_transfer_step2()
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
        $this->Inventory_p3105_model->insert_transfer_step2();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/p3105_year', 'refresh');
    }
    public function save_transfer_step3()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $fiscal_year = $this->input->post('fiscal_year');
        // $config['upload_path'] = 'asset/uploads/file_imag_equipment/';
        // $config['allowed_types'] = 'png|jpg|jpeg';
        // $config['encrypt_name'] = TRUE;
        // $this->load->library('upload', $config); //--อัพรูป
        // $this->upload->do_upload('equipment_record_file'); //---ถ้าไม่อัพรูป
        //file
        // $this->Inventory_model->withdraw_update_equipment_sub();
        // $this->Inventory_model->withdraw_insert_equipment_sub();
        $this->Inventory_p3105_model->insert_transfer_step3();
        $this->session->set_flashdata('save_success', TRUE);
        // $this->load->view('line_notify/pr/line_notify_register_pr', true);
        redirect('inventory_p3105/p3105_year/' . $fiscal_year, 'refresh');
    }
    public function get_print_withdraw($equipment_record_id)
    {

        $data["print"] = $this->Print_model->print_withdraw($equipment_record_id);
        $data["query"] = $this->Inventory_p3105_model->data_print($equipment_record_id);
        $data["sum"] = $this->Inventory_p3105_model->sum($equipment_record_id);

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
        $html = $this->load->view('backend/inventory/form_inventory/form_print_p3101', $data, true);
        $mpdf->WriteHTML($html);
        $mpdf->Output();
    }
    public function get_print_return($equipment_record_id)
    {

        $data["print"] = $this->Print_model->print_withdraw($equipment_record_id);
        $data["query"] = $this->Inventory_p3105_model->data_print($equipment_record_id);
        $data["sum"] = $this->Inventory_p3105_model->sum($equipment_record_id);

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
        $html = $this->load->view('backend/inventory/form_inventory/form_print_p3101_return', $data, true);
        $mpdf->WriteHTML($html);
        $mpdf->Output();
    }
    public function get_print_test($equipment_record_id)
    {

        $data["print"] = $this->Print_model->print_withdraw($equipment_record_id);
        $data["query"] = $this->Inventory_p3105_model->data_print($equipment_record_id);
        $data["sum"] = $this->Inventory_p3105_model->sum($equipment_record_id);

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
        foreach ($data["query"] as $product) {
            $html = '<tr>';
            $html = '<td>' . htmlspecialchars($product['equipment_record_id']) . '</td>';
            $html = '<td>' . htmlspecialchars($product['equipment_record_id']) . '</td>';
            // $html = '<td>' . htmlspecialchars(number_format($product['equipment_record_id'], 2)) . '</td>';
            $html = '<td>'($product['equipment_record_id']) . '</td>';
            $html = '</tr>';
        }
        for ($i = 0; $i < 100; $i++) {
            $html .= '<tr><td>Row ' . $i . '</td></tr>';
        }

        $html .= '</tbody><tfoot><tr><td>Total: Some Value</td></tr></tfoot></table>';

        $mpdf->SetHTMLFooter('<div style="text-align: right; font-size: 8pt;">Page {PAGENO} of {nb} - Summary Value: Some Value</div>');

        $mpdf->WriteHTML($html);
        $mpdf->Output();
    }
    public function withdraw_list($equipment_record_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['equipment_list']=$this->db->query("SELECT equipment_sub_id,equipment_num,equipment_sub_num FROM `equipment_sub`")->result_array();
        // $data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        // $data['fiscal_year']=$this->db->query("SELECT fiscal_year_id,fiscal_year_name FROM `fiscal_year` WHERE `status` = 'ON'")->result_array();
        // $data['data'] = $this->Inventory_model->data_equipment_p3105_where($equipment_record_id,$equipment_num);
        $data['query'] = $this->Inventory_p3105_model->data_equipment_record($equipment_record_id);
        $data['withdraw_list'] = $this->Inventory_p3105_model->withdraw_list($equipment_record_id);
        $data["print"] = $this->Print_model->print_withdraw($equipment_record_id);

        // echo '<pre>';
        // print_r($data['withdraw_list']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/inventory/form_inventory/form_withdraw_list', $data);
        $this->load->view('home/footer');
    }
}
