<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Relationship_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Create a parent->child relationship (append-only)
    public function create_relationship($family_id, $parent_person_id, $child_person_id, $agent_id = null, $type = 'biological')
    {
        // create stable relationship row
        $uuid = $this->generate_uuid();
        $this->db->insert('relationships', [
            'uuid' => $uuid,
            'family_id' => $family_id,
        ]);
        $relationship_id = $this->db->insert_id();

        // insert version 1
        $version = [
            'relationship_id' => $relationship_id,
            'version' => 1,
            'parent_person_id' => $parent_person_id,
            'child_person_id' => $child_person_id,
            'relationship_type' => $type,
            'created_by_agent_id' => $agent_id
        ];
        $this->db->insert('relationship_versions', $version);

        // log change
        $this->db->insert('change_log', [
            'entity_type' => 'relationship',
            'entity_id' => $relationship_id,
            'operation' => 'create',
            'payload' => json_encode($version),
            'changed_by_user_id' => $agent_id,
            'changed_by_role' => 'agent'
        ]);

        return $relationship_id;
    }

    private function generate_uuid()
    {
        if (function_exists('com_create_guid')) {
            return trim(com_create_guid(), '{}');
        }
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
