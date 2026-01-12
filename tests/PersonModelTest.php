<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../application/models/Person_model.php';

class FakeDB {
    public $data = [];
    private $last_id = 0;
    public function insert($table, $row) {
        $this->last_id++;
        $row['_id'] = $this->last_id;
        $this->data[$table][] = $row;
    }
    public function insert_id() { return $this->last_id; }
}

final class PersonModelTest extends TestCase
{
    public function testCreatePersonInsertsRows()
    {
        $model = new Person_model();
        $fakeDb = new FakeDB();
        $model->db = $fakeDb;

        $data = [
            'full_name_en' => 'Ram Kumar',
            'gender' => 'Male',
            'generation' => 2,
            'birth_year' => 1970,
            'status' => 'Alive'
        ];

        $personId = $model->create_person(1, $data, 5);

        // person id should be 1 (first insert)
        $this->assertEquals(1, $personId);
        // person_versions inserted
        $this->assertArrayHasKey('person_versions', $fakeDb->data);
        $this->assertCount(1, $fakeDb->data['person_versions']);
        $pv = $fakeDb->data['person_versions'][0];
        $this->assertEquals('Ram Kumar', $pv['full_name_en']);
        // change_log inserted
        $this->assertArrayHasKey('change_log', $fakeDb->data);
        $this->assertCount(1, $fakeDb->data['change_log']);
    }
}
