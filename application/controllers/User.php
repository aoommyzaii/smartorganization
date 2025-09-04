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
class User extends CI_Controller
{

    public function __construct()
	{
		parent::__construct();
        if ($this->session->userdata('status') != 2) {
			redirect('login/logout', 'refresh');
		}
		$this->load->model('User_model');		
	}
    public function index()
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
        // echo '<pre>';
        // print_r($data['usermenu']);
        // echo '</pre>';
        // exit;
        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/home_menu', $data);
        $this->load->view('home/footer');
    }
    public function profile_main($id_person)
    {
        $id_person = $_SESSION['id_person'];
        $data['userdata'] = $this->User_model->userdata($id_person);
        $data['usermenu'] = $this->User_model->usermenu($id_person);
		$data['person_sex']=$this->db->query("SELECT person_sex_id,person_sex_name FROM `person_sex` WHERE `status` = 'ON'")->result_array();
		$data['person_prefix']=$this->db->query("SELECT person_prefix_id,person_prefix_name FROM `person_prefix` WHERE `status` = 'ON'")->result_array();
		$data['person_position']=$this->db->query("SELECT person_position_id,person_position_name FROM `person_position` WHERE `status` = 'ON'")->result_array();
		$data['department_sub']=$this->db->query("SELECT department_sub_id,department_sub_name FROM `department_sub` WHERE `status` = 'ON'")->result_array();
        

        // echo '<pre>';
        // print_r($data['userdata']);
        // echo '</pre>';
        // exit;

        $this->load->view('home/header');
        $this->load->view('backend/template/slide_bar',$data);
        $this->load->view('backend/person/profile_main', $data);
        $this->load->view('home/footer');
    }
    public function save_changProf()
    {
        $id_person = $_SESSION['id_person'];

        //check duplicate admin_email
            $username = $this->input->post('person_email');
            $this->db->select('username');
            $this->db->where('username', $username);
            $query = $this->db->get('person');
            $num = $query->num_rows();
            if ($num > 0) {
                $this->session->set_flashdata('check_duplicate', TRUE);
                redirect('user/profile_main/'.$id_person, 'refresh');
            } else {
                $this->User_model->update_profile($id_person);
                $this->session->set_flashdata('save_success', TRUE);
                redirect('user', 'refresh');
            } //check duplicate
         //form vali

        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

		// $this->session->set_flashdata('save_success', TRUE);
	    // redirect('user', 'refresh');
    }
}