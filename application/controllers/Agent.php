<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Agent extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Person_model');
        $this->load->model('Relationship_model');
    }

    // Show agent entry form for a family
    public function index($family_id = null)
    {
        $data['family_id'] = $family_id;
        $this->load->view('agent_entry', $data);
    }

    // Handle form submission
    public function submit()
    {
        // TODO: enforce agent authentication
        $family_id = $this->input->post('family_id');
        $parent_id = $this->input->post('parent_id');
        $agent_id = $this->input->post('agent_id') ?: null;

        $personData = [
            'full_name_en' => $this->input->post('full_name_en'),
            'display_name_local' => $this->input->post('display_name_local'),
            'gender' => $this->input->post('gender'),
            'father_name_text' => $this->input->post('father_name_text'),
            'generation' => $this->input->post('generation') ?: null,
            'birth_year' => $this->input->post('birth_year') ?: null,
            'birth_year_approx' => $this->input->post('birth_year_approx') ? 1 : 0,
            'status' => $this->input->post('status') ?: 'Unknown',
            'notes' => $this->input->post('notes') ?: null,
            'gotra' => $this->input->post('gotra') ?: null,
            'kuldevta' => $this->input->post('kuldevta') ?: null,
        ];

        $person_id = $this->Person_model->create_person($family_id, $personData, $agent_id);

        if ($parent_id) {
            $this->Relationship_model->create_relationship($family_id, intval($parent_id), $person_id, $agent_id);
        }

        // Simple success view
        echo "Saved person id: " . intval($person_id);
    }
}
