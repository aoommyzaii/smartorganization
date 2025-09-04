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
 * @property Autocomplete_model $Autocomplete_model // ถ้าคุณมี Model ที่โหลดใน Login Controller
 */
class Autocomplete extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Autocomplete_model');
        // $this->output->set_content_type('application/json'); // Set output to JSON
    }

    public function dynamic_autocomplete()
    {
        $this->load->view('home/header');
        $this->load->view('backend/inventory/form_inventory/test2');
        $this->load->view('home/footer');
    }

    public function get_suggestions_two_fields()
    {
        $term = $this->input->get('term');

        if (isset($term) && strlen($term) > 0) {
            $suggestions = $this->Autocomplete_model->get_suggestions($term);
            echo json_encode($suggestions);
        } else {
            echo json_encode([]); // Return empty array for short terms
        }
    }
}