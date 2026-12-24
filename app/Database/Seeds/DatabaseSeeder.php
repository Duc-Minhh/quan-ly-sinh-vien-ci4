<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('tai_khoan')->countAll() === 0) {
            $taiKhoanData = [
                [
                    'ten_dang_nhap' => 'admin',
                    'mat_khau'      => password_hash('123456', PASSWORD_DEFAULT),
                    'ho_ten'        => 'Quản trị viên',
                    'vai_tro'       => 'admin',
                    'trang_thai'    => 1,
                ],
                [
                    'ten_dang_nhap' => 'user',
                    'mat_khau'      => password_hash('123456', PASSWORD_DEFAULT),
                    'ho_ten'        => 'Người dùng (Xem)',
                    'vai_tro'       => 'user',
                    'trang_thai'    => 1,
                ],
            ];

            $this->db->table('tai_khoan')->insertBatch($taiKhoanData);
            echo "Seed tài khoản mẫu thành công! (admin/123456 và user/123456)\n";
        } else {
            echo "Dữ liệu tài khoản đã tồn tại, bỏ qua.\n";
        }

        if ($this->db->table('giang_vien')->countAll() > 0) {
            echo "Dữ liệu mẫu 6 bảng học vụ đã tồn tại, bỏ qua.\n";
            return;
        }

        $giangVienData = [
            [
                'ma_giang_vien' => 'GV001',
                'ho_ten'        => 'Nguyễn Văn Hùng',
                'hoc_vi'        => 'TS.',
                'gioi_tinh'     => 'Nam',
                'email'         => 'hung.nv@edu.vn',
                'so_dien_thoai' => '0901122301',
                'khoa'          => 'Khoa Công nghệ thông tin',
                'chuyen_mon'    => 'Lập trình Web & Cơ sở dữ liệu',
                'trang_thai'    => 'Đang công tác',
            ],
            [
                'ma_giang_vien' => 'GV002',
                'ho_ten'        => 'Trần Thị Lan Anh',
                'hoc_vi'        => 'ThS.',
                'gioi_tinh'     => 'Nữ',
                'email'         => 'anh.ttl@edu.vn',
                'so_dien_thoai' => '0901122302',
                'khoa'          => 'Khoa Công nghệ phần mềm',
                'chuyen_mon'    => 'Kỹ thuật phần mềm & Giải thuật',
                'trang_thai'    => 'Đang công tác',
            ],
            [
                'ma_giang_vien' => 'GV003',
                'ho_ten'        => 'Phạm Quốc Bảo',
                'hoc_vi'        => 'ThS.',
                'gioi_tinh'     => 'Nam',
                'email'         => 'bao.pq@edu.vn',
                'so_dien_thoai' => '0901122303',
                'khoa'          => 'Khoa Hệ thống thông tin',
                'chuyen_mon'    => 'Cơ sở dữ liệu & Phân tích hệ thống',
                'trang_thai'    => 'Đang công tác',
            ],
        ];

        $gvIds = [];
        foreach ($giangVienData as $row) {
            $this->db->table('giang_vien')->insert($row);
            $gvIds[$row['ma_giang_vien']] = $this->db->insertID();
        }

        $lopHanhChinhData = [
            [
                'ma_lop'    => 'CNTT-K21A',
                'ten_lop'   => 'Công nghệ thông tin K21A',
                'khoa'      => 'Khoa Công nghệ thông tin',
                'id_co_van' => $gvIds['GV001'],
                'nien_khoa' => '2021-2025',
            ],
            [
                'ma_lop'    => 'CNTT-K22A',
                'ten_lop'   => 'Công nghệ thông tin K22A',
                'khoa'      => 'Khoa Công nghệ thông tin',
                'id_co_van' => $gvIds['GV001'],
                'nien_khoa' => '2022-2026',
            ],
            [
                'ma_lop'    => 'KTPM-K21B',
                'ten_lop'   => 'Kỹ thuật phần mềm K21B',
                'khoa'      => 'Khoa Công nghệ phần mềm',
                'id_co_van' => $gvIds['GV002'],
                'nien_khoa' => '2021-2025',
            ],
        ];

        $lopHcIds = [];
        foreach ($lopHanhChinhData as $row) {
            $this->db->table('lop_hanh_chinh')->insert($row);
            $lopHcIds[$row['ma_lop']] = $this->db->insertID();
        }

        $sinhVienData = [
            [
                'ma_sinh_vien'      => 'SV210001',
                'ho_ten'            => 'Nguyễn Minh Tuấn',
                'gioi_tinh'         => 'Nam',
                'ngay_sinh'         => '2003-05-14',
                'email'             => 'tuan.nm@sv.edu.vn',
                'so_dien_thoai'     => '0912345001',
                'dia_chi'           => 'Hà Nội',
                'id_lop_hanh_chinh' => $lopHcIds['CNTT-K21A'],
                'diem_tb_tich_luy'  => 3.43,
                'trang_thai'        => 'Đang học',
            ],
            [
                'ma_sinh_vien'      => 'SV210002',
                'ho_ten'            => 'Lê Thị Hương',
                'gioi_tinh'         => 'Nữ',
                'ngay_sinh'         => '2003-09-20',
                'email'             => 'huong.lt@sv.edu.vn',
                'so_dien_thoai'     => '0912345002',
                'dia_chi'           => 'Hải Phòng',
                'id_lop_hanh_chinh' => $lopHcIds['CNTT-K21A'],
                'diem_tb_tich_luy'  => 3.00,
                'trang_thai'        => 'Đang học',
            ],
            [
                'ma_sinh_vien'      => 'SV210003',
                'ho_ten'            => 'Trần Văn Nam',
                'gioi_tinh'         => 'Nam',
                'ngay_sinh'         => '2003-02-10',
                'email'             => 'nam.tv@sv.edu.vn',
                'so_dien_thoai'     => '0912345003',
                'dia_chi'           => 'Đà Nẵng',
                'id_lop_hanh_chinh' => $lopHcIds['KTPM-K21B'],
                'diem_tb_tich_luy'  => 0.00,
                'trang_thai'        => 'Đang học',
            ],
        ];

        $svIds = [];
        foreach ($sinhVienData as $row) {
            $this->db->table('sinh_vien')->insert($row);
            $svIds[$row['ma_sinh_vien']] = $this->db->insertID();
        }

        $monHocData = [
            [
                'ma_mon_hoc'  => 'IT101',
                'ten_mon_hoc' => 'Lập trình Web với PHP & CodeIgniter 4',
                'so_tin_chi'  => 4,
                'khoa'        => 'Khoa Công nghệ thông tin',
            ],
            [
                'ma_mon_hoc'  => 'IT102',
                'ten_mon_hoc' => 'Cơ sở dữ liệu',
                'so_tin_chi'  => 3,
                'khoa'        => 'Khoa Hệ thống thông tin',
            ],
            [
                'ma_mon_hoc'  => 'IT201',
                'ten_mon_hoc' => 'Cấu trúc dữ liệu & Giải thuật',
                'so_tin_chi'  => 4,
                'khoa'        => 'Khoa Công nghệ phần mềm',
            ],
        ];

        $mhIds = [];
        foreach ($monHocData as $row) {
            $this->db->table('mon_hoc')->insert($row);
            $mhIds[$row['ma_mon_hoc']] = $this->db->insertID();
        }

        $lopHocPhanData = [
            [
                'ma_lop_hp'     => 'IT102-HK124-N01',
                'id_mon_hoc'    => $mhIds['IT102'],
                'id_giang_vien' => $gvIds['GV001'],
                'hoc_ky'        => 'HK1 2024-2025',
                'phong_hoc'     => 'A201',
                'lich_hoc'      => 'Thứ 2 (Tiết 1-3)',
                'si_so_toi_da'  => 50,
                'trang_thai'    => 'Đã kết thúc',
            ],
            [
                'ma_lop_hp'     => 'IT102-HK124-N02',
                'id_mon_hoc'    => $mhIds['IT102'],
                'id_giang_vien' => $gvIds['GV003'],
                'hoc_ky'        => 'HK1 2024-2025',
                'phong_hoc'     => 'A205',
                'lich_hoc'      => 'Thứ 4 (Tiết 4-6)',
                'si_so_toi_da'  => 50,
                'trang_thai'    => 'Đã kết thúc',
            ],
            [
                'ma_lop_hp'     => 'IT101-HK124-N01',
                'id_mon_hoc'    => $mhIds['IT101'],
                'id_giang_vien' => $gvIds['GV001'],
                'hoc_ky'        => 'HK1 2024-2025',
                'phong_hoc'     => 'C301',
                'lich_hoc'      => 'Thứ 3 (Tiết 7-10)',
                'si_so_toi_da'  => 45,
                'trang_thai'    => 'Đã kết thúc',
            ],
            [
                'ma_lop_hp'     => 'IT201-HK224-N01',
                'id_mon_hoc'    => $mhIds['IT201'],
                'id_giang_vien' => $gvIds['GV002'],
                'hoc_ky'        => 'HK2 2024-2025',
                'phong_hoc'     => 'B102',
                'lich_hoc'      => 'Thứ 5 (Tiết 1-4)',
                'si_so_toi_da'  => 60,
                'trang_thai'    => 'Đang học',
            ],
        ];

        $lhpIds = [];
        foreach ($lopHocPhanData as $row) {
            $this->db->table('lop_hoc_phan')->insert($row);
            $lhpIds[$row['ma_lop_hp']] = $this->db->insertID();
        }

        $bangDiemData = [
            [
                'id_sinh_vien'    => $svIds['SV210001'],
                'id_lop_hoc_phan' => $lhpIds['IT102-HK124-N01'],
                'diem_chuyen_can' => 9.00,
                'diem_giua_ky'    => 8.50,
                'diem_cuoi_ky'    => 9.00,
                'diem_tong_ket'   => 8.85,
                'diem_chu'        => 'A',
                'diem_he_4'       => 4.00,
                'trang_thai'      => 'Đạt',
            ],
            [
                'id_sinh_vien'    => $svIds['SV210001'],
                'id_lop_hoc_phan' => $lhpIds['IT101-HK124-N01'],
                'diem_chuyen_can' => 8.00,
                'diem_giua_ky'    => 7.50,
                'diem_cuoi_ky'    => 8.00,
                'diem_tong_ket'   => 7.85,
                'diem_chu'        => 'B',
                'diem_he_4'       => 3.00,
                'trang_thai'      => 'Đạt',
            ],
            [
                'id_sinh_vien'    => $svIds['SV210001'],
                'id_lop_hoc_phan' => $lhpIds['IT201-HK224-N01'],
                'diem_chuyen_can' => null,
                'diem_giua_ky'    => null,
                'diem_cuoi_ky'    => null,
                'diem_tong_ket'   => null,
                'diem_chu'        => null,
                'diem_he_4'       => null,
                'trang_thai'      => 'Đang học',
            ],
            [
                'id_sinh_vien'    => $svIds['SV210002'],
                'id_lop_hoc_phan' => $lhpIds['IT102-HK124-N02'],
                'diem_chuyen_can' => 7.00,
                'diem_giua_ky'    => 6.50,
                'diem_cuoi_ky'    => 7.50,
                'diem_tong_ket'   => 7.15,
                'diem_chu'        => 'B',
                'diem_he_4'       => 3.00,
                'trang_thai'      => 'Đạt',
            ],
            [
                'id_sinh_vien'    => $svIds['SV210003'],
                'id_lop_hoc_phan' => $lhpIds['IT102-HK124-N01'],
                'diem_chuyen_can' => 5.00,
                'diem_giua_ky'    => 3.00,
                'diem_cuoi_ky'    => 3.50,
                'diem_tong_ket'   => 3.50,
                'diem_chu'        => 'F',
                'diem_he_4'       => 0.00,
                'trang_thai'      => 'Không đạt',
            ],
        ];

        $this->db->table('bang_diem')->insertBatch($bangDiemData);
        echo "Seed dữ liệu mẫu thành công cho các bảng!\n";
    }
}
