<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Autocomplete_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_suggestions($term)
    {
        $this->db->like('equipment_num', $term); // Adjust 'name' to your database column
        $query = $this->db->get('equipment_num'); // Adjust 'items' to your database table

        $results = [];
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $results[] = [
                    'label' => $row->equipment_num, // Text displayed in the suggestion
                    'value' => $row->equipment_num,   // Value associated with the suggestion
                    'id' => $row->equipment_id,      // The ID field
                    'subunit' => $row->equipment_subunit,      // The ID field
                    'code' => $row->equipment_name    // The second field you want to display
                ];
            }
        }
        return $results;
    }
}