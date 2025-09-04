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
 * @property Admin_model $Admin_model // ถ้าคุณมี Model ที่โหลดใน Login Controller
 */
class Login extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_model');
    }

    public function index()
    {
        $this->load->view('home/header');
        $this->load->view('home/login_home');
        $this->load->view('home/footer');
    }
    // public function register()
    // {
    //     $this->load->view('home/header');
    //     $this->load->view('home/register');
    //     $this->load->view('home/footer');
    // }
    public function adding()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

            //check duplicate admin_email
            $username = $this->input->post('username');
            $this->db->select('username');
            $this->db->where('username', $username);
            $query = $this->db->get('person');
            $num = $query->num_rows();
            if ($num > 0) {
                $this->session->set_flashdata('check_duplicate', TRUE);
                redirect('login/register', 'refresh');
            } else {
                $this->Admin_model->insert_admin();
                $this->session->set_flashdata('register_success', TRUE);
                redirect('login', 'refresh');
            } //check duplicate
         //form vali
    }

    public function authen()
    {
        // echo '<pre>';
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        if ($this->input->post('username') == '') {
            $this->session->set_flashdata('login_error', TRUE);
            redirect('login', 'refresh');
        } else {
            $result = $this->Admin_model->fetch_user_login(
                $this->input->post('username'),
                sha1($this->input->post('password'))
            );

            if (!empty($result)) {
                //create session var & value
                $sess = array(
                    'id_person'            => $result->id_person,
                    'person_name'            => $result->person_name,
                    'menu_1'            => $result->menu_1,
                    'menu_2'            => $result->menu_2,
                    'status'            => $result->status
                );

                $this->session->set_userdata($sess);
                //admin status
                $status = $_SESSION['status'];

                // echo '<pre>';
                // print_r($_SESSION);
                // echo '</pre>';
                // exit();

                if ($status == 1) {
                    // echo 'r u admin1';
                    redirect('Login/login_error', 'refresh');
                } elseif ($status == 2) {
                    // echo 'r u admin2';
                    redirect('Home', 'refresh');
                } else {
                    //u not admin
                    $this->session->set_flashdata('login_error', TRUE);
                    $this->session->unset_userdata(array(
                        'id_person',
                        'person_name',
                        'menu_1',
                        'menu_2',
                        'status'
                    ));
                    redirect('login', 'refresh');
                }
            }else{
				$this->session->set_flashdata('login_error', TRUE);
				$this->session->unset_userdata(array(
                    'id_person',
                    'person_name',
                    'menu_1',
                    'menu_2',
                    'status'
                ));
                redirect('login', 'refresh');
				
			}
		}
	}
    public function login_error()
    {
        $this->session->set_flashdata('login_error', TRUE);
        redirect('', 'refresh');
    }
    public function logout()
    {
        $this->session->set_flashdata('logout_success', TRUE);
        $this->session->unset_userdata(array(
            'id_person',
            'person_name',
            'menu_1',
            'menu_2',
            'status'
        ));
        redirect('', 'refresh');
    }
}
