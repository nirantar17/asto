<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../application/models/Relationship_model.php';

class FakeDB2 {
    public $data = [];
    private $last_id = 0;
    public function insert($table, $row) {
        $this->last_id++;
        $row['_id'] = $this->last_id;
        $this->data[$table][] = $row;
    }
    public function insert_id() { return $this->last_id; }
}

final class RelationshipModelTest extends TestCase
{
    public function testCreateRelationshipInsertsRows()
    {
        $model = new Relationship_model();
        $fakeDb = new FakeDB2();
        $model->db = $fakeDb;

        $relId = $model->create_relationship(1, 10, 11, 5, 'biological');

        $this->assertEquals(1, $relId);
        $this->assertArrayHasKey('relationship_versions', $fakeDb->data);
        $this->assertCount(1, $fakeDb->data['relationship_versions']);
        $rv = $fakeDb->data['relationship_versions'][0];
        $this->assertEquals(10, $rv['parent_person_id']);
        $this->assertEquals(11, $rv['child_person_id']);
    }
}
