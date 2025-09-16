<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHargaTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true], // Siapa yang membuat
            'nomenklatur' => ['type' => 'VARCHAR', 'constraint' => 255],
            'satuan' => ['type' => 'VARCHAR', 'constraint' => 50],
            'harga_satuan' => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'sumber_data_harga' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'bulan' => ['type' => 'VARCHAR', 'constraint' => 20],
            'tahun' => ['type' => 'YEAR', 'constraint' => 4],
            'unit' => ['type' => 'VARCHAR', 'constraint' => 100], // Unit/OPD dari user
            'status_approval' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'approved', 'rejected'],
                'default' => 'pending',
            ],
            'approved_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE'); // Menghubungkan ke tabel users
        $this->forge->createTable('harga');
    }

    public function down()
    {
        $this->forge->dropTable('harga');
    }
}
