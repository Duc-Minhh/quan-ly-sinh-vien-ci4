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
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ma_sinh_vien' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'ho_ten' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'gioi_tinh' => [
                'type'       => 'ENUM',
                'constraint' => ['Nam', 'Nữ', 'Khác'],
                'default'    => 'Nam',
            ],
            'ngay_sinh' => [
                'type' => 'DATE',
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'so_dien_thoai' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'dia_chi' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'id_lop_hanh_chinh' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'diem_tb_tich_luy' => [
                'type'       => 'DECIMAL',
                'constraint' => '3,2',
                'default'    => 0.00,
            ],
            'trang_thai' => [
                'type'       => 'ENUM',
                'constraint' => ['Đang học', 'Bảo lưu', 'Đã tốt nghiệp', 'Thôi học'],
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
        $this->forge->addUniqueKey('ma_sinh_vien', 'uq_sinh_vien_ma');
        $this->forge->addUniqueKey('email', 'uq_sinh_vien_email');
        $this->forge->addKey('id_lop_hanh_chinh', false, false, 'idx_sinh_vien_lop_hc');
        $this->forge->addKey('trang_thai', false, false, 'idx_sinh_vien_trang_thai');
        $this->forge->addForeignKey('id_lop_hanh_chinh', 'lop_hanh_chinh', 'id', 'CASCADE', 'SET NULL', 'fk_sinh_vien_lop_hanh_chinh');
        $this->forge->createTable('sinh_vien', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('sinh_vien');
    }
}
