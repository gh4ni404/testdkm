<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePasienTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'no_rekam_medis' => [
                'type'           => 'VARCHAR',
                'constraint'     => '20',
            ],
            'nama_pasien' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'NIK' => [
                'type'       => 'VARCHAR',
                'constraint' => '16',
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
        
        $this->forge->addKey('no_rekam_medis', true);
        $this->forge->createTable('pasien');
    }

    public function down()
    {
        $this->forge->dropTable('pasien');
    }
}
