<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class LopHoc extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ma_lop_hp' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'id_mon_hoc' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'id_giang_vien' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'hoc_ky' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'HK1 2024-2025',
            ],
            'phong_hoc' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'lich_hoc' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'si_so_toi_da' => [
                'type'     => 'SMALLINT',
                'unsigned' => true,
                'default'  => 60,
            ],
            'trang_thai' => [
                'type'       => 'ENUM',
                'constraint' => ['Đang mở', 'Đang học', 'Đã kết thúc', 'Hủy'],
                'default'    => 'Đang mở',
            ],
            'ngay_tao' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'ngay_cap_nhat' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('ma_lop_hp', 'uq_lop_hoc_phan_ma');
        $this->forge->addKey('id_mon_hoc', false, false, 'idx_lop_hp_mon_hoc');
        $this->forge->addKey('id_giang_vien', false, false, 'idx_lop_hp_giang_vien');
        $this->forge->addKey('hoc_ky', false, false, 'idx_lop_hp_hoc_ky');
        $this->forge->addForeignKey('id_mon_hoc', 'mon_hoc', 'id', 'CASCADE', 'RESTRICT', 'fk_lop_hoc_phan_mon_hoc');
        $this->forge->addForeignKey('id_giang_vien', 'giang_vien', 'id', 'CASCADE', 'SET NULL', 'fk_lop_hoc_phan_giang_vien');
        $this->forge->createTable('lop_hoc_phan', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('lop_hoc_phan', true);
    }
}
