<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::xuLyDangNhap');
$routes->post('logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('giang-vien', 'GiangVienController::index');
    $routes->get('giang-vien/tim-kiem', 'GiangVienController::timKiemJson');

    $routes->get('lop-hanh-chinh', 'LopHanhChinhController::index');
    $routes->get('lop-hanh-chinh/tim-kiem', 'LopHanhChinhController::timKiemJson');

    $routes->get('sinh-vien', 'SinhVienController::index');
    $routes->get('sinh-vien/tim-kiem', 'SinhVienController::timKiemJson');

    $routes->get('mon-hoc', 'MonHocController::index');
    $routes->get('mon-hoc/tim-kiem', 'MonHocController::timKiemJson');

    $routes->get('lop-hoc-phan', 'LopHocPhanController::index');
    $routes->get('lop-hoc-phan/tim-kiem', 'LopHocPhanController::timKiemJson');

    $routes->get('bang-diem', 'BangDiemController::index');
    $routes->get('bang-diem/tim-kiem', 'BangDiemController::timKiemJson');

    $routes->get('sinh-vien/xuat-excel', 'SinhVienController::xuatExcel');
    $routes->get('sinh-vien/xuat-word', 'SinhVienController::xuatWord');
});

$routes->group('', ['filter' => ['auth', 'admin']], static function ($routes) {
    $routes->get('giang-vien/them', 'GiangVienController::them');
    $routes->post('giang-vien/luu', 'GiangVienController::luu');
    $routes->get('giang-vien/sua/(:num)', 'GiangVienController::sua/$1');
    $routes->post('giang-vien/cap-nhat/(:num)', 'GiangVienController::capNhat/$1');
    $routes->post('giang-vien/xoa/(:num)', 'GiangVienController::xoa/$1');
    $routes->get('giang-vien/thung-rac', 'GiangVienController::thungRac');
    $routes->post('giang-vien/khoi-phuc/(:num)', 'GiangVienController::khoiPhuc/$1');
    $routes->post('giang-vien/xoa-vinh-vien/(:num)', 'GiangVienController::xoaVinhVien/$1');

    $routes->get('lop-hanh-chinh/them', 'LopHanhChinhController::them');
    $routes->post('lop-hanh-chinh/luu', 'LopHanhChinhController::luu');
    $routes->get('lop-hanh-chinh/sua/(:num)', 'LopHanhChinhController::sua/$1');
    $routes->post('lop-hanh-chinh/cap-nhat/(:num)', 'LopHanhChinhController::capNhat/$1');
    $routes->post('lop-hanh-chinh/xoa/(:num)', 'LopHanhChinhController::xoa/$1');

    $routes->get('sinh-vien/them', 'SinhVienController::them');
    $routes->post('sinh-vien/luu', 'SinhVienController::luu');
    $routes->get('sinh-vien/sua/(:num)', 'SinhVienController::sua/$1');
    $routes->post('sinh-vien/cap-nhat/(:num)', 'SinhVienController::capNhat/$1');
    $routes->post('sinh-vien/xoa/(:num)', 'SinhVienController::xoa/$1');
    $routes->get('sinh-vien/thung-rac', 'SinhVienController::thungRac');
    $routes->post('sinh-vien/khoi-phuc/(:num)', 'SinhVienController::khoiPhuc/$1');
    $routes->post('sinh-vien/xoa-vinh-vien/(:num)', 'SinhVienController::xoaVinhVien/$1');

    $routes->get('mon-hoc/them', 'MonHocController::them');
    $routes->post('mon-hoc/luu', 'MonHocController::luu');
    $routes->get('mon-hoc/sua/(:num)', 'MonHocController::sua/$1');
    $routes->post('mon-hoc/cap-nhat/(:num)', 'MonHocController::capNhat/$1');
    $routes->post('mon-hoc/xoa/(:num)', 'MonHocController::xoa/$1');

    $routes->get('lop-hoc-phan/them', 'LopHocPhanController::them');
    $routes->post('lop-hoc-phan/luu', 'LopHocPhanController::luu');
    $routes->get('lop-hoc-phan/sua/(:num)', 'LopHocPhanController::sua/$1');
    $routes->post('lop-hoc-phan/cap-nhat/(:num)', 'LopHocPhanController::capNhat/$1');
    $routes->post('lop-hoc-phan/xoa/(:num)', 'LopHocPhanController::xoa/$1');

    $routes->get('bang-diem/them', 'BangDiemController::them');
    $routes->post('bang-diem/luu', 'BangDiemController::luu');
    $routes->get('bang-diem/sua/(:num)', 'BangDiemController::sua/$1');
    $routes->post('bang-diem/cap-nhat/(:num)', 'BangDiemController::capNhat/$1');
    $routes->post('bang-diem/xoa/(:num)', 'BangDiemController::xoa/$1');

    $routes->get('tai-khoan', 'TaiKhoanController::index');
    $routes->get('tai-khoan/tim-kiem', 'TaiKhoanController::timKiemJson');
    $routes->get('tai-khoan/them', 'TaiKhoanController::them');
    $routes->post('tai-khoan/luu', 'TaiKhoanController::luu');
    $routes->get('tai-khoan/sua/(:num)', 'TaiKhoanController::sua/$1');
    $routes->post('tai-khoan/cap-nhat/(:num)', 'TaiKhoanController::capNhat/$1');
    $routes->post('tai-khoan/xoa/(:num)', 'TaiKhoanController::xoa/$1');
});