<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateElectricUsageTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'record_date' => [
                'type' => 'DATE',
            ],
            'reading_value' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'usage_kwh' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('electric_usage');
    }

    public function down()
    {
        $this->forge->dropTable('electric_usage');
    }
}