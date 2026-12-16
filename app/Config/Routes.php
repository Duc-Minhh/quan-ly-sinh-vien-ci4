<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('giang-vien', 'GiangVienController::index');
$routes->get('giang-vien/them', 'GiangVienController::them');
$routes->post('giang-vien/luu', 'GiangVienController::luu');
$routes->get('giang-vien/sua/(:num)', 'GiangVienController::sua/$1');
$routes->post('giang-vien/cap-nhat/(:num)', 'GiangVienController::capNhat/$1');
$routes->post('giang-vien/xoa/(:num)', 'GiangVienController::xoa/$1');

// Quản lý Lớp hành chính
$routes->get('lop-hanh-chinh', 'LopHanhChinhController::index');
$routes->get('lop-hanh-chinh/them', 'LopHanhChinhController::them');
$routes->post('lop-hanh-chinh/luu', 'LopHanhChinhController::luu');
$routes->get('lop-hanh-chinh/sua/(:num)', 'LopHanhChinhController::sua/$1');
$routes->post('lop-hanh-chinh/cap-nhat/(:num)', 'LopHanhChinhController::capNhat/$1');
$routes->post('lop-hanh-chinh/xoa/(:num)', 'LopHanhChinhController::xoa/$1');

// Quản lý Sinh viên
$routes->get('sinh-vien', 'SinhVienController::index');
$routes->get('sinh-vien/them', 'SinhVienController::them');
$routes->post('sinh-vien/luu', 'SinhVienController::luu');
$routes->get('sinh-vien/sua/(:num)', 'SinhVienController::sua/$1');
$routes->post('sinh-vien/cap-nhat/(:num)', 'SinhVienController::capNhat/$1');
$routes->post('sinh-vien/xoa/(:num)', 'SinhVienController::xoa/$1');