<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAnhDaiDienColumns extends Migration
{
    public function up()
    {
        if (!$this->db->fieldExists('anh_dai_dien', 'sinh_vien')) {
            $this->forge->addColumn('sinh_vien', [
                'anh_dai_dien' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'ho_ten',
                ],
            ]);
        }

        if (!$this->db->fieldExists('anh_dai_dien', 'tai_khoan')) {
            $this->forge->addColumn('tai_khoan', [
                'anh_dai_dien' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'ho_ten',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('anh_dai_dien', 'sinh_vien')) {
            $this->forge->dropColumn('sinh_vien', 'anh_dai_dien');
        }

        if ($this->db->fieldExists('anh_dai_dien', 'tai_khoan')) {
            $this->forge->dropColumn('tai_khoan', 'anh_dai_dien');
        }
    }
}
