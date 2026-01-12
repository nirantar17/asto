<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Person_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Create a new person and first version; returns person_id
    public function create_person($family_id, $data, $agent_id = null)
    {
        // Insert stable identity
        $uuid = isset($data['uuid']) ? $data['uuid'] : $this->generate_uuid();
        $this->db->insert('persons', [
            'uuid' => $uuid,
            'family_id' => $family_id,
        ]);
        $person_id = $this->db->insert_id();

        // Insert first version
        $version_row = [
            'person_id' => $person_id,
            'version' => 1,
            'full_name_en' => $data['full_name_en'] ?? '',
            'display_name_local' => $data['display_name_local'] ?? null,
            'gender' => $data['gender'] ?? null,
            'father_name_text' => $data['father_name_text'] ?? null,
            'generation' => isset($data['generation']) ? $data['generation'] : null,
            'birth_year' => $data['birth_year'] ?? null,
            'birth_year_approx' => $data['birth_year_approx'] ?? 0,
            'death_year' => $data['death_year'] ?? null,
            'status' => $data['status'] ?? 'Unknown',
            'notes' => $data['notes'] ?? null,
            'gotra' => $data['gotra'] ?? null,
            'kuldevta' => $data['kuldevta'] ?? null,
            'created_by_agent_id' => $agent_id,
        ];
        $this->db->insert('person_versions', $version_row);

        // Log change
        $this->db->insert('change_log', [
            'entity_type' => 'person',
            'entity_id' => $person_id,
            'operation' => 'create',
            'payload' => json_encode($version_row),
            'changed_by_user_id' => $agent_id,
            'changed_by_role' => 'agent'
        ]);

        return $person_id;
    }

    private function generate_uuid()
    {
        if (function_exists('com_create_guid')) {
            return trim(com_create_guid(), '{}');
        }
        // fallback
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }
}
