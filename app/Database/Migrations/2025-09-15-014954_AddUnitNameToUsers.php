<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUnitNameToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'unit_name' => [
                'type' => 'VARCHAR',
                'constraint' => '150',
                'null' => true,
                'after' => 'role', 
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'unit_name');
    }
}
