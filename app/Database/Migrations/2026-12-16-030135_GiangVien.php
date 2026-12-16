<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class GiangVien extends Migration
{
    public function up()
    {
         $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ma_giang_vien' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'ho_ten' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'hoc_vi' => [
                'type'       => 'ENUM',
                'constraint' => ['ThS.', 'TS.', 'PGS.TS.', 'GS.TS.'],
                'default'    => 'ThS.',
            ],
            'gioi_tinh' => [
                'type'       => 'ENUM',
                'constraint' => ['Nam', 'Nữ', 'Khác'],
                'default'    => 'Nam',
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
            'khoa' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'chuyen_mon' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'trang_thai' => [
                'type'       => 'ENUM',
                'constraint' => ['Đang công tác', 'Nghỉ phép', 'Đã nghỉ việc'],
                'default'    => 'Đang công tác',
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
        $this->forge->addUniqueKey('ma_giang_vien', 'uq_giang_vien_ma');
        $this->forge->addUniqueKey('email', 'uq_giang_vien_email');
        $this->forge->addKey('khoa', false, false, 'idx_giang_vien_khoa');
        $this->forge->createTable('giang_vien', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('giang_vien', true);
    }
}
