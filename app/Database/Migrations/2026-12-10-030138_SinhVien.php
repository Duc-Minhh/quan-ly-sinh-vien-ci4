<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class SinhVien extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'auto_increment' => true
            ],
            'ma_sv' => [
                'type' => 'VARCHAR',
                'constraint' => 20
            ],
            'ho_ten' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],
            'lop' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'ngay_sinh' => [
                'type' => 'DATE'
            ],
            'ngay_tao' => [
                'type' => 'TIMESTAMP',
                new RawSql('CURRENT_TIMESTAMP')
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('ma_sv');
        $this->forge->createTable('sinh_vien');
    }

    public function down()
    {
        $this->forge->dropTable('sinh_vien');
    }
}
