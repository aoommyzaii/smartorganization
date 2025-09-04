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
 * @property User_model $User_model // ถ้าคุณมี Model ที่โหลดใน Login Controller
 * @property Supply_setting_model $Supply_setting_model // ถ้าคุณมี Model ที่โหลดใน Login Controller
 */
class Supply_setting extends CI_Controller
{

    // public function __construct()
    // {
    // 	parent::__construct();
    //     if ($this->session->userdata('status') != 2) {
    // 		redirect('login/logout', 'refresh');
    // 	}
    // 	$this->load->model('User_model');		
    // }
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('status') != 2) {
            redirect('login/logout', 'refresh');
        } elseif ($this->session->userdata('menu_2') != 1) {
            redirect('login/logout', 'refresh');
        }
        $this->load->model('User_model');
        $this->load->model('Supply_setting_model');
    }
    // public function index()
    // {
    //     $id_person = $_SESSION['id_person'];
    //     $data['userdata'] = $this->User_model->userdata($id_person);
    //     $data['usermenu'] = $this->User_model->usermenu($id_person);
    //     $data['query'] = $this->Supply_setting_model->data_person_list();

    //     // echo '<pre>';
    //     // print_r($data['query']);
    //     // echo '</pre>';
    //     // exit;

    //     $this->load->view('home/header');
    //     $this->load->view('backend/template/slide_bar',$data);
    //     $this->load->view('backend/person/person_list', $data);
    //     $this->load->view('home/footer');
    // }
    // public function edit_profile($id_person_edit)
    // {
    //     $id_person = $_SESSION['id_person'];
    //     $data['userdata'] = $this->User_model->userdata($id_person);
    //     $data['usermenu'] = $this->User_model->usermenu($id_person);
    //     $data['userdata_edit'] = $this->User_model->userdata($id_person_edit);
    //     $data['usermenu_edit'] = $this->User_model->usermenu($id_person_edit);
    //     $data['query'] = $this->Supply_setting_model->data_person_list();
    // 	$data['person_sex']=$this->db->query("SELECT person_sex_id,person_sex_name FROM `person_sex` WHERE `status` = 'ON'")->result_array();
    // 	$data['person_prefix']=$this->db->query("SELECT person_prefix_id,person_prefix_name FROM `person_prefix` WHERE `status` = 'ON'")->result_array();
    // 	$data['person_position']=$this->db->query("SELECT person_position_id,person_position_name FROM `person_position` WHERE `status` = 'ON'")->result_array();
    // 	$data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();


    //     // echo '<pre>';
    //     // print_r($data['usermenu_edit']);
    //     // echo '</pre>';
    //     // exit;

    //     $this->load->view('home/header');
    //     $this->load->view('backend/template/slide_bar',$data);
    //     $this->load->view('backend/person/person_profile', $data);
    //     $this->load->view('home/footer');
    // }
    // public function save_edit_profile()
    // {
    //     // echo '<pre>';
    //     // print_r($_POST);
    //     // echo '</pre>';
    //     // exit;

    //     $this->Supply_setting_model->update_profile();
    //     $this->Supply_setting_model->update_menu();
    // 	$this->session->set_flashdata('save_success', TRUE);
    //     redirect('person', 'refresh');
    // }

    //HOME PAGE DATALIST
    public function supply_setting_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // $data['query'] = $this->Supply_setting_model->data_person_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/setting_list', $data);
        $this->load->view('home/footer');
    }

    //CRUD อาคาร -----------------------------------------------------------------------------------------------------
    public function building_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_building_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/building_list', $data);
        $this->load->view('home/footer');
    }
    public function add_building()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_building', $data);
        $this->load->view('home/footer');
    }
    public function save_add_building()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_building();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/building_list', 'refresh');
    }
    public function edit_building($building_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_building($building_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_building', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_building()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_building();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/building_list', 'refresh');
    }

    //CRUD ชั้น ---------------------------------------------------------------------------------------------------------
    public function building_floor_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_building_floor_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/building_floor_list', $data);
        $this->load->view('home/footer');
    }
    public function add_building_floor()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_building_floor', $data);
        $this->load->view('home/footer');
    }
    public function save_add_building_floor()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_building_floor();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/building_floor_list', 'refresh');
    }
    public function edit_building_floor($building_floor_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_building_floor($building_floor_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_building_floor', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_building_floor()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_building_floor();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/building_floor_list', 'refresh');
    }

    //CRUD ปีงบประมาณ ------------------------------------------------------------------------------------------------------
    public function fiscal_year_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_fiscal_year_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/fiscal_year_list', $data);
        $this->load->view('home/footer');
    }
    public function add_fiscal_year()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_fiscal_year', $data);
        $this->load->view('home/footer');
    }
    public function save_add_fiscal_year()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_fiscal_year();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/fiscal_year_list', 'refresh');
    }
    public function edit_fiscal_year($fiscal_year_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_fiscal_year($fiscal_year_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_fiscal_year', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_fiscal_year()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_fiscal_year();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/fiscal_year_list', 'refresh');
    }

    //CRUD ขนาด ----------------------------------------------------------------------------------------------
    public function equipment_size_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_size_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_size_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_size()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_size', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_size()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_size();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_size_list', 'refresh');
    }
    public function edit_equipment_size($equipment_size_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_size($equipment_size_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_size', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_size()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_size();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_size_list', 'refresh');
    }

    //CRUD ยี่ห้อ / แบรนด์ -----------------------------------------------------------------------------------------------------
    public function equipment_brand_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_brand_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_brand_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_brand()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_brand', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_brand()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_brand();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_brand_list', 'refresh');
    }
    public function edit_equipment_brand($equipment_brand_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_brand($equipment_brand_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_brand', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_brand()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_brand();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_brand_list', 'refresh');
    }

    //CRUD รุ่น -----------------------------------------------------------------------------------------------------
    public function equipment_model_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_model_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_model_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_model()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_model', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_model()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_model();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_model_list', 'refresh');
    }
    public function edit_equipment_model($equipment_model_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_model($equipment_model_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_model', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_model()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_model();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_model_list', 'refresh');
    }

    //CRUD สี -----------------------------------------------------------------------------------------------------
    public function equipment_color_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_color_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_color_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_color()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_color', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_color()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_color();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_color_list', 'refresh');
    }
    public function edit_equipment_color($equipment_color_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_color($equipment_color_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_color', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_color()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_color();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_color_list', 'refresh');
    }

    //CRUD ผู้จำหน่าย -----------------------------------------------------------------------------------------------------
    public function equipment_dealer_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_dealer_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_dealer_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_dealer()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_dealer', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_dealer()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_dealer();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_dealer_list', 'refresh');
    }
    public function edit_equipment_dealer($equipment_dealer_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_dealer($equipment_dealer_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_dealer', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_dealer()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_dealer();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_dealer_list', 'refresh');
    }

    //CRUD หน่วยนับ / หน่วยบรรจุ -----------------------------------------------------------------------------------------------------
    public function equipment_packingunit_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_packing_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_packing_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_packingunit()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_packing', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_packingunit()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_packing();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_packingunit_list', 'refresh');
    }
    public function edit_equipment_packingunit($equipment_packing_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_packing($equipment_packing_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_packing', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_packingunit()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_packing();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_packingunit_list', 'refresh');
    }

    //CRUD หน่วยย่อย -----------------------------------------------------------------------------------------------------
    public function equipment_subunit_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_subunit_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_subunit_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_subunit()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_subunit', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_subunit()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_subunit();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_subunit_list', 'refresh');
    }
    public function edit_equipment_subunit($equipment_subunit_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_subunit($equipment_subunit_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_subunit', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_subunit()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_subunit();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_subunit_list', 'refresh');
    }

    //CRUD หน่วยงานที่รับโอน -----------------------------------------------------------------------------------------------------
    public function equipment_depart_transfer_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_departtransfer_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_departtransfer_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_depart_transfer()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_departtransfer', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_depart_transfer()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_departtransfer();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_depart_transfer_list', 'refresh');
    }
    public function edit_equipment_depart_transfer($equipment_departtransfer_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_departtransfer($equipment_departtransfer_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_departtransfer', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_depart_transfer()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_departtransfer();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_depart_transfer_list', 'refresh');
    }

    //CRUD หมวดพัสดุ -----------------------------------------------------------------------------------------------------
    public function equipment_group_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_group_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_group_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_group()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_group', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_group()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_group();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_group_list', 'refresh');
    }
    public function edit_equipment_group($equipment_group_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_group($equipment_group_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_group', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_group()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_group();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_group_list', 'refresh');
    }

    //CRUD วิธีการได้มา -----------------------------------------------------------------------------------------------------
    public function equipment_origin_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_origin_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_origin_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_origin()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_origin', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_origin()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_origin();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_origin_list', 'refresh');
    }
    public function edit_equipment_origin($equipment_origin_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_origin($equipment_origin_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_origin', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_origin()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_origin();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_origin_list', 'refresh');
    }

    //CRUD ประเภทครุภัณฑ์ -----------------------------------------------------------------------------------------------------
    public function equipment_type_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_type_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_type_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_type()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_type', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_type()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_type();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_type_list', 'refresh');
    }
    public function edit_equipment_type($equipment_type_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_type($equipment_type_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_type', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_type()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_type();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_type_list', 'refresh');
    }

    //CRUD การจัดชื้อ -----------------------------------------------------------------------------------------------------
    public function equipment_typebuy_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_typebuy_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_typebuy_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_typebuy()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_typebuy', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_typebuy()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_typebuy();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_typebuy_list', 'refresh');
    }
    public function edit_equipment_typebuy($equipment_typebuy_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_typebuy($equipment_typebuy_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_typebuy', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_typebuy()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_typebuy();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_typebuy_list', 'refresh');
    }

    //CRUD ประเภทเงิน / งบที่ใช้ -----------------------------------------------------------------------------------------------------
    public function equipment_typemoney_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_typemoney_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/equipment_typemoney_list', $data);
        $this->load->view('home/footer');
    }
    public function add_equipment_typemoney()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/add_equipment_typemoney', $data);
        $this->load->view('home/footer');
    }
    public function save_add_equipment_typemoney()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->insert_equipment_typemoney();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_typemoney_list', 'refresh');
    }
    public function edit_equipment_typemoney($equipment_typemoney_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Supply_setting_model->data_equipment_typemoney($equipment_typemoney_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar', $data);
        $this->load->view('backend/supply_setting/form_supply_setting/edit_equipment_typemoney', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_equipment_typemoney()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Supply_setting_model->update_equipment_typemoney();
        $this->session->set_flashdata('save_success', TRUE);
        redirect('supply_setting/equipment_typemoney_list', 'refresh');
    }
}
