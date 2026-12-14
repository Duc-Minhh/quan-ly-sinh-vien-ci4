<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SinhVienSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'ma_sv'     => '24A1001D0003',
                'ho_ten'    => 'Lê Hoàng Cường',
                'email'     => 'cuong.lh@example.com',
                'lop'       => 'CNTT-K24A',
                'ngay_sinh' => '2006-01-15',
            ],
            [
                'ma_sv'     => '24A1001D0004',
                'ho_ten'    => 'Phạm Minh Dũng',
                'email'     => 'dung.pm@example.com',
                'lop'       => 'CNTT-K24C',
                'ngay_sinh' => '2006-03-22',
            ],
            [
                'ma_sv'     => '24A1001D0005',
                'ho_ten'    => 'Hoàng Thị Dung',
                'email'     => 'dung.ht@example.com',
                'lop'       => 'CNTT-K24B',
                'ngay_sinh' => '2006-11-04',
            ],
            [
                'ma_sv'     => '24A1001D0006',
                'ho_ten'    => 'Vũ Đức Em',
                'email'     => 'em.vd@example.com',
                'lop'       => 'CNTT-K24A',
                'ngay_sinh' => '2006-07-19',
            ],
            [
                'ma_sv'     => '24A1001D0007',
                'ho_ten'    => 'Đặng Thị Giang',
                'email'     => 'giang.dt@example.com',
                'lop'       => 'CNTT-K24C',
                'ngay_sinh' => '2006-09-30',
            ],
            [
                'ma_sv'     => '24A1001D0008',
                'ho_ten'    => 'Bùi Quang Hải',
                'email'     => 'hai.bq@example.com',
                'lop'       => 'CNTT-K24B',
                'ngay_sinh' => '2006-02-14',
            ],
            [
                'ma_sv'     => '24A1001D0009',
                'ho_ten'    => 'Đỗ Thu Hằng',
                'email'     => 'hang.dt@example.com',
                'lop'       => 'CNTT-K24A',
                'ngay_sinh' => '2006-12-01',
            ],
            [
                'ma_sv'     => '24A1001D0010',
                'ho_ten'    => 'Hồ Văn Hùng',
                'email'     => 'hung.hv@example.com',
                'lop'       => 'CNTT-K24C',
                'ngay_sinh' => '2006-04-18',
            ],
            [
                'ma_sv'     => '24A1001D0011',
                'ho_ten'    => 'Ngô Thị Hương',
                'email'     => 'huong.nt@example.com',
                'lop'       => 'CNTT-K24B',
                'ngay_sinh' => '2006-06-25',
            ],
            [
                'ma_sv'     => '24A1001D0012',
                'ho_ten'    => 'Dương Tuấn Kiệt',
                'email'     => 'kiet.dt@example.com',
                'lop'       => 'CNTT-K24A',
                'ngay_sinh' => '2006-10-09',
            ],
            [
                'ma_sv'     => '24A1001D0013',
                'ho_ten'    => 'Lý Ngọc Lan',
                'email'     => 'lan.ln@example.com',
                'lop'       => 'CNTT-K24C',
                'ngay_sinh' => '2006-08-11',
            ],
            [
                'ma_sv'     => '24A1001D0014',
                'ho_ten'    => 'Vương Quốc Minh',
                'email'     => 'minh.vq@example.com',
                'lop'       => 'CNTT-K24B',
                'ngay_sinh' => '2006-03-07',
            ],
            [
                'ma_sv'     => '24A1001D0015',
                'ho_ten'    => 'Trịnh Thị Nga',
                'email'     => 'nga.tt@example.com',
                'lop'       => 'CNTT-K24A',
                'ngay_sinh' => '2006-05-29',
            ],
            [
                'ma_sv'     => '24A1001D0016',
                'ho_ten'    => 'Phan Thanh Phong',
                'email'     => 'phong.pt@example.com',
                'lop'       => 'CNTT-K24C',
                'ngay_sinh' => '2006-11-16',
            ],
            [
                'ma_sv'     => '24A1001D0017',
                'ho_ten'    => 'Tạ Thị Quỳnh',
                'email'     => 'quynh.tt@example.com',
                'lop'       => 'CNTT-K24B',
                'ngay_sinh' => '2006-01-28',
            ],
            [
                'ma_sv'     => '24A1001D0001',
                'ho_ten'    => 'Nguyễn Tài Đức Minh',
                'email'     => 'minhnguyen762006@gmail.com',
                'lop'       => 'CNTT-K24A',
                'ngay_sinh' => '2006-06-07',
            ],
        ];
        $this->db->table('sinh_vien')->insertBatch($data);
    }
}
