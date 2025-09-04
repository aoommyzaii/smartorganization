<?php
defined('BASEPATH') OR exit('No direct script access allowed');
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
 */
class Home extends CI_Controller {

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
}