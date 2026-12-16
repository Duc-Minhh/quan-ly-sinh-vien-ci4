<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class LopHanhChinh extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ma_lop' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'ten_lop' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'khoa' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'id_co_van' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'nien_khoa' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => '2026-2030',
            ],
            'ngay_tao' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('ma_lop', 'uq_lop_hanh_chinh_ma');
        $this->forge->addKey('id_co_van', false, false, 'idx_lop_hanh_chinh_co_van');
        $this->forge->addForeignKey('id_co_van', 'giang_vien', 'id', 'CASCADE', 'SET NULL', 'fk_lop_hanh_chinh_co_van');
        $this->forge->createTable('lop_hanh_chinh', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('lop_hanh_chinh', true);
    }
}
