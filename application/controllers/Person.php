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
 * @property Person_model $Person_model // ถ้าคุณมี Model ที่โหลดใน Login Controller
 */
class Person extends CI_Controller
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
        } elseif ($this->session->userdata('menu_1') != 1) {
            redirect('login/logout', 'refresh');
        }
		$this->load->model('User_model');		
		$this->load->model('Person_model');		
	}     
     public function setting_person()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Person_model->data_person_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/setting_list', $data);
        $this->load->view('home/footer');
    }

//CRUD บุคลากร -----------------------------------------------------------------------------------------------------
    public function index()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Person_model->data_person_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/person_list', $data);
        $this->load->view('home/footer');
    }
    public function add_person()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['person_sex']=$this->db->query("SELECT person_sex_id,person_sex_name FROM `person_sex` WHERE `status` = 'ON'")->result_array();
		$data['person_prefix']=$this->db->query("SELECT person_prefix_id,person_prefix_name FROM `person_prefix` WHERE `status` = 'ON'")->result_array();
		$data['person_position']=$this->db->query("SELECT person_position_id,person_position_name FROM `person_position` WHERE `status` = 'ON'")->result_array();
		$data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/form_person/add_person', $data);
        $this->load->view('home/footer');
    }
    public function add_person1()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['person_sex']=$this->db->query("SELECT person_sex_id,person_sex_name FROM `person_sex` WHERE `status` = 'ON'")->result_array();
		$data['person_prefix']=$this->db->query("SELECT person_prefix_id,person_prefix_name FROM `person_prefix` WHERE `status` = 'ON'")->result_array();
		$data['person_position']=$this->db->query("SELECT person_position_id,person_position_name FROM `person_position` WHERE `status` = 'ON'")->result_array();
		$data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/form_person/add_person_copy', $data);
        $this->load->view('home/footer');
    }
    public function save_add_person()
    {
    //    echo '<pre>';
    //     print_r($_POST);
    //     echo '</pre>';
    //     exit;

            //check duplicate admin_email
            $username = $this->input->post('person_email');
            $this->db->select('username');
            $this->db->where('username', $username);
            $query = $this->db->get('person');
            $num = $query->num_rows();
            if ($num > 0) {
                $this->session->set_flashdata('check_duplicate', TRUE);
                redirect('person/add_person', 'refresh');
            } else {
                $this->Person_model->insert_person();
                $this->Person_model->insert_person_menu();
                $this->session->set_flashdata('register_success', TRUE);
                redirect('person', 'refresh');
            } //check duplicate
         //form vali
    }
    public function edit_profile($id_person_edit)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['userdata_edit'] = $this->User_model->userdata($id_person_edit);
        $data['usermenu_edit'] = $this->User_model->usermenu($id_person_edit);
        $data['query'] = $this->Person_model->data_person_list();
		$data['person_sex']=$this->db->query("SELECT person_sex_id,person_sex_name FROM `person_sex` WHERE `status` = 'ON'")->result_array();
		$data['person_prefix']=$this->db->query("SELECT person_prefix_id,person_prefix_name FROM `person_prefix` WHERE `status` = 'ON'")->result_array();
		$data['person_position']=$this->db->query("SELECT person_position_id,person_position_name FROM `person_position` WHERE `status` = 'ON'")->result_array();
		$data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        

        // echo '<pre>';
        // print_r($data['usermenu_edit']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/person_profile', $data);
        $this->load->view('home/footer');
    }
    public function edit_profile_mani($id_person)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['userdata_edit'] = $this->User_model->userdata($id_person);
        $data['usermenu_edit'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Person_model->data_person_list();
		$data['person_sex']=$this->db->query("SELECT person_sex_id,person_sex_name FROM `person_sex` WHERE `status` = 'ON'")->result_array();
		$data['person_prefix']=$this->db->query("SELECT person_prefix_id,person_prefix_name FROM `person_prefix` WHERE `status` = 'ON'")->result_array();
		$data['person_position']=$this->db->query("SELECT person_position_id,person_position_name FROM `person_position` WHERE `status` = 'ON'")->result_array();
		$data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        

        // echo '<pre>';
        // print_r($data['usermenu_edit']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/person_profile_main', $data);
        $this->load->view('home/footer');
    }
    public function save_edit_profile()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Person_model->update_profile();
        $this->Person_model->update_menu();
		$this->session->set_flashdata('save_success', TRUE);
	    redirect('person', 'refresh');
    }
    public function save_edit_profile_main()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Person_model->update_profile();
        $this->Person_model->update_menu();
		$this->session->set_flashdata('save_success', TRUE);
	    redirect('person', 'refresh');
    }

//CRUD คำนำหน้า -----------------------------------------------------------------------------------------------------
    public function prefix_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Person_model->data_prefix_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/prefix_list', $data);
        $this->load->view('home/footer');
    }
    public function add_prefix()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/form_person/add_prefix', $data);
        $this->load->view('home/footer');
    }
    public function save_add_prefix()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Person_model->insert_prefix();
		$this->session->set_flashdata('save_success', TRUE);
	    redirect('person/prefix_list', 'refresh');
    }
    public function edit_prefix($person_prefix_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Person_model->data_prefix($person_prefix_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/form_person/edit_prefix', $data);
        $this->load->view('home/footer');
    }
     public function save_edit_prefix()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Person_model->update_prefix();
		$this->session->set_flashdata('save_success', TRUE);
	    redirect('person/prefix_list', 'refresh');
    }

//CRUD เพศ ---------------------------------------------------------------------------------------------------------
     public function sex_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Person_model->data_sex_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/sex_list', $data);
        $this->load->view('home/footer');
    }
    public function add_sex()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/form_person/add_sex', $data);
        $this->load->view('home/footer');
    }
    public function save_add_sex()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Person_model->insert_sex();
		$this->session->set_flashdata('save_success', TRUE);
	    redirect('person/sex_list', 'refresh');
    }
    public function edit_sex($person_sex_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Person_model->data_sex($person_sex_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/form_person/edit_sex', $data);
        $this->load->view('home/footer');
    }
     public function save_edit_sex()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Person_model->update_sex();
		$this->session->set_flashdata('save_success', TRUE);
	    redirect('person/sex_list', 'refresh');
    }

//CRUD ตำแหน่ง ------------------------------------------------------------------------------------------------------
    public function position_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Person_model->data_position_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/position_list', $data);
        $this->load->view('home/footer');
    }
    public function add_position()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/form_person/add_position', $data);
        $this->load->view('home/footer');
    }
    public function save_add_position()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Person_model->insert_position();
		$this->session->set_flashdata('save_success', TRUE);
	    redirect('person/position_list', 'refresh');
    }
    public function edit_position($person_position_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Person_model->data_position($person_position_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/form_person/edit_position', $data);
        $this->load->view('home/footer');
    }
     public function save_edit_position()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Person_model->update_position();
		$this->session->set_flashdata('save_success', TRUE);
	    redirect('person/position_list', 'refresh');
    }

//CRUD หน่วยงาน / แผนก ----------------------------------------------------------------------------------------------
    public function department_sub_list()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Person_model->data_department_sub_list();

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/department_sub_list', $data);
        $this->load->view('home/footer');
    }
    public function add_department_sub()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/form_person/add_department_sub', $data);
        $this->load->view('home/footer');
    }
    public function save_add_department_sub()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Person_model->insert_department_sub();
		$this->session->set_flashdata('save_success', TRUE);
	    redirect('person/department_sub_list', 'refresh');
    }
    public function edit_department_sub($department_sub_id)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        $data['query'] = $this->Person_model->data_department_sub($department_sub_id);

        // echo '<pre>';
        // print_r($data['query']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/form_person/edit_department_sub', $data);
        $this->load->view('home/footer');
    }
     public function save_edit_department_sub()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        $this->Person_model->update_department_sub();
		$this->session->set_flashdata('save_success', TRUE);
	    redirect('person/department_sub_list', 'refresh');
    }
    
}