<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeletedAtToGiangVienAndSinhVien extends Migration
{
    public function up()
    {
        if (!$this->db->fieldExists('deleted_at', 'giang_vien')) {
            $this->forge->addColumn('giang_vien', [
                'deleted_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'default' => null,
                ],
            ]);
        }

        if (!$this->db->fieldExists('deleted_at', 'sinh_vien')) {
            $this->forge->addColumn('sinh_vien', [
                'deleted_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'default' => null,
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('deleted_at', 'giang_vien')) {
            $this->forge->dropColumn('giang_vien', 'deleted_at');
        }

        if ($this->db->fieldExists('deleted_at', 'sinh_vien')) {
            $this->forge->dropColumn('sinh_vien', 'deleted_at');
        }
    }
}
