<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class BangDiem extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_sinh_vien' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'id_lop_hoc_phan' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'diem_chuyen_can' => [
                'type'       => 'DECIMAL',
                'constraint' => '4,2',
                'null'       => true,
                'default'    => null,
            ],
            'diem_giua_ky' => [
                'type'       => 'DECIMAL',
                'constraint' => '4,2',
                'null'       => true,
                'default'    => null,
            ],
            'diem_cuoi_ky' => [
                'type'       => 'DECIMAL',
                'constraint' => '4,2',
                'null'       => true,
                'default'    => null,
            ],
            'diem_tong_ket' => [
                'type'       => 'DECIMAL',
                'constraint' => '4,2',
                'null'       => true,
                'default'    => null,
            ],
            'diem_chu' => [
                'type'       => 'VARCHAR',
                'constraint' => 3,
                'null'       => true,
                'default'    => null,
            ],
            'diem_he_4' => [
                'type'       => 'DECIMAL',
                'constraint' => '3,2',
                'null'       => true,
                'default'    => null,
            ],
            'trang_thai' => [
                'type'       => 'ENUM',
                'constraint' => ['Đang học', 'Đạt', 'Không đạt', 'Đã hủy'],
                'default'    => 'Đang học',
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
        $this->forge->addUniqueKey(['id_sinh_vien', 'id_lop_hoc_phan'], 'uq_bang_diem_sv_lhp');
        $this->forge->addKey('id_sinh_vien', false, false, 'idx_bang_diem_sinh_vien');
        $this->forge->addKey('id_lop_hoc_phan', false, false, 'idx_bang_diem_lop_hp');
        $this->forge->addForeignKey('id_sinh_vien', 'sinh_vien', 'id', 'CASCADE', 'CASCADE', 'fk_bang_diem_sinh_vien');
        $this->forge->addForeignKey('id_lop_hoc_phan', 'lop_hoc_phan', 'id', 'CASCADE', 'CASCADE', 'fk_bang_diem_lop_hoc_phan');
        $this->forge->createTable('bang_diem', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('bang_diem', true);
    }
}
