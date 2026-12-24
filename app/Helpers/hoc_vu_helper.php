<?php

if (!function_exists('tinhKetQuaMonHoc')) {
    function tinhKetQuaMonHoc(float $chuyenCan, float $giuaKy, float $cuoiKy): array
    {
        $tongKet = round($chuyenCan * 0.10 + $giuaKy * 0.30 + $cuoiKy * 0.60, 2);

        if ($tongKet >= 8.5) {
            return ['diem_tong_ket' => $tongKet, 'diem_chu' => 'A',  'diem_he_4' => 4.00, 'trang_thai' => 'Đạt'];
        }
        if ($tongKet >= 8.0) {
            return ['diem_tong_ket' => $tongKet, 'diem_chu' => 'B+', 'diem_he_4' => 3.50, 'trang_thai' => 'Đạt'];
        }
        if ($tongKet >= 7.0) {
            return ['diem_tong_ket' => $tongKet, 'diem_chu' => 'B',  'diem_he_4' => 3.00, 'trang_thai' => 'Đạt'];
        }
        if ($tongKet >= 6.5) {
            return ['diem_tong_ket' => $tongKet, 'diem_chu' => 'C+', 'diem_he_4' => 2.50, 'trang_thai' => 'Đạt'];
        }
        if ($tongKet >= 5.5) {
            return ['diem_tong_ket' => $tongKet, 'diem_chu' => 'C',  'diem_he_4' => 2.00, 'trang_thai' => 'Đạt'];
        }
        if ($tongKet >= 5.0) {
            return ['diem_tong_ket' => $tongKet, 'diem_chu' => 'D+', 'diem_he_4' => 1.50, 'trang_thai' => 'Đạt'];
        }
        if ($tongKet >= 4.0) {
            return ['diem_tong_ket' => $tongKet, 'diem_chu' => 'D',  'diem_he_4' => 1.00, 'trang_thai' => 'Đạt'];
        }

        return ['diem_tong_ket' => $tongKet, 'diem_chu' => 'F', 'diem_he_4' => 0.00, 'trang_thai' => 'Không đạt'];
    }
}

if (!function_exists('xepLoaiHocLuc')) {
    function xepLoaiHocLuc(float $gpa): string
    {
        if ($gpa >= 3.60) {
            return 'Xuất sắc';
        }
        if ($gpa >= 3.20) {
            return 'Giỏi';
        }
        if ($gpa >= 2.50) {
            return 'Khá';
        }
        if ($gpa >= 2.00) {
            return 'Trung bình';
        }

        return 'Yếu';
    }
}