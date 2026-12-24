<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TaiKhoanModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('da_dang_nhap')) {
            return redirect()->to('sinh-vien');
        }

        return view('auth/login');
    }

    public function xuLyDangNhap()
    {
        $tenDangNhap = trim((string) $this->request->getPost('ten_dang_nhap'));
        $matKhau     = (string) $this->request->getPost('mat_khau');

        if ($tenDangNhap === '' || $matKhau === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.');
        }

        $taiKhoanModel = new TaiKhoanModel();
        $tk = $taiKhoanModel->timTheoTenDangNhap($tenDangNhap);

        if (!$tk || !password_verify($matKhau, $tk['mat_khau'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tên đăng nhập hoặc mật khẩu không đúng.');
        }

        if ((int) $tk['trang_thai'] !== 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tài khoản này đang bị khóa.');
        }

        session()->regenerate();
        session()->set([
            'da_dang_nhap'  => true,
            'user_id'       => $tk['id'],
            'ten_dang_nhap' => $tk['ten_dang_nhap'],
            'ho_ten'        => $tk['ho_ten'],
            'anh_dai_dien'  => $tk['anh_dai_dien'] ?? null,
            'vai_tro'       => $tk['vai_tro'],
        ]);

        return redirect()->to('sinh-vien')
            ->with('success', 'Đăng nhập thành công! Xin chào ' . $tk['ho_ten'] . '.');
    }

    public function logout()
    {
        session()->remove([
            'da_dang_nhap',
            'user_id',
            'ten_dang_nhap',
            'ho_ten',
            'anh_dai_dien',
            'vai_tro',
        ]);
        session()->regenerate(true);

        return redirect()->to('login')
            ->with('success', 'Bạn đã đăng xuất.');
    }
}
