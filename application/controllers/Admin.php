<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	// public function __construct()
    //     {
    //         parent::__construct();
    //         //chk admin status
    //     //     echo '<pre>';
    //     //     print_r($_POST);
    //     //     echo '</pre>';
    //     //     exit;
    //     //    $admin_status = $this->input->post('admin_status');
    //     //     if($admin_status !=1){
    //     //             redirect('login/logout','refresh');
    //     //     }
    //         $this->load->model('admin_model');
    //     }

    // public function chk_admin()
    // {
    //     // echo '<pre>';
    //     // print_r($data);
    //     // echo '</pre>';
    //     // exit;
    //     $admin_status = $this->input->post('admin_status');
    //         if($admin_status !=1){
    //                 redirect('home/logout','refresh');
    //         }
	// 	$data['query'] = $this->admin_model->query();
    //     $this->load->view('home/header');
    //     $this->load->view('backend/slide_menu');
    //     $this->load->view('backend/index',$data);
    //     $this->load->view('home/footer');
    // }
    // public function chk_admin2($admin_status)
    // {
    //     // echo '<pre>';
    //     // print_r($admin_status);
    //     // echo '</pre>';
    //     // exit;
    //     // $admin_status = $this->input->post('admin_status');
    //         if($admin_status !=1){
    //                 redirect('home/logout','refresh');
    //         }
	// 	$data['query'] = $this->admin_model->query();
    //     $this->load->view('home/header');
    //     $this->load->view('backend/slide_menu');
    //     $this->load->view('backend/index',$data);
    //     $this->load->view('home/footer');
    // }
    // public function update_reserve($id_table,$admin_status)
    // {
    //     // echo '<pre>';
    //     // print_r($admin_status);
    //     // echo '</pre>';
    //     // exit;
	// 	$admin_status = $admin_status;
    //     if($admin_status !=1){
    //         redirect('home/logout','refresh');
    //     }
        
        
    //     $data['rsedit'] = $this->admin_model->read($id_table);
	// 	$this->load->view('home/header');
    //     $this->load->view('backend/slide_menu');
    //     $this->load->view('backend/index2',$data);
	// 	$this->load->view('home/footer');
    // }
	// public function save()
    // {
	// 	// echo '<pre>';

	// 	// print_r($_POST);
	// 	// echo '</pre>';
	// 	// exit;
		
		

	// 	$status = $this->input->post('status');
	// 	// $rsedit = $this->home_model->read($id_table);
	// 	// echo '<pre>';

	// 	// print_r($status);
	// 	// echo '</pre>';
	// 	// exit;

	// 	if ($status ==0)
    //             {
	// 				$this->admin_model->update2();
	// 				$this->session->set_flashdata('save_success', TRUE);
	// 				redirect('admin/chk_admin2/'.$admin_status=1,'refresh');
	// 			 }else{
	// 				$this->admin_model->update();
	// 				$this->session->set_flashdata('save_success', TRUE);
	// 				redirect('admin/chk_admin2/'.$admin_status=1,'refresh');
	//             }
    // }
    
}