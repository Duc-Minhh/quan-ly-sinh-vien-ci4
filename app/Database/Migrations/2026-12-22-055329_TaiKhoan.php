<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TaiKhoan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ten_dang_nhap' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'mat_khau' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'ho_ten' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'vai_tro' => [
                'type'       => 'ENUM',
                'constraint' => ['admin', 'user'],
                'default'    => 'user',
            ],
            'trang_thai' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'unsigned'   => true,
                'default'    => 1,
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
        $this->forge->addUniqueKey('ten_dang_nhap', 'uq_tai_khoan_ten_dang_nhap');
        $this->forge->addKey('vai_tro', false, false, 'idx_tai_khoan_vai_tro');
        $this->forge->createTable('tai_khoan', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('tai_khoan', true);
    }
}
