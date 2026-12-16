<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class MonHoc extends Migration
{
    public function up()
    {
         $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ma_mon_hoc' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'ten_mon_hoc' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'so_tin_chi' => [
                'type'     => 'TINYINT',
                'unsigned' => true,
                'default'  => 3,
            ],
            'khoa' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'ngay_tao' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('ma_mon_hoc', 'uq_mon_hoc_ma');
        $this->forge->addKey('khoa', false, false, 'idx_mon_hoc_khoa');
        $this->forge->createTable('mon_hoc', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('mon_hoc', true);
    }
}
