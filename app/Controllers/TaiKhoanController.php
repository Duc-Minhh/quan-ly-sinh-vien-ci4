<?php

namespace App\Controllers;

use App\Models\TaiKhoanModel;

class TaiKhoanController extends BaseController
{
    protected TaiKhoanModel $taiKhoanModel;

    public function __construct()
    {
        $this->taiKhoanModel = new TaiKhoanModel();
    }

    public function index()
    {
        $boLoc = $this->layBoLoc();

        return view('tai_khoan/index', [
            'title'      => 'Quản lý Tài khoản',
            'boLoc'      => $boLoc,
            'dsTaiKhoan' => $this->taiKhoanModel->layDanhSach($boLoc),
        ]);
    }

    public function timKiemJson()
    {
        $boLoc      = $this->layBoLoc();
        $dsTaiKhoan = $this->taiKhoanModel->layDanhSach($boLoc);

        foreach ($dsTaiKhoan as &$tk) {
            $tk['anh_url'] = !empty($tk['anh_dai_dien'])
                ? base_url('uploads/tai_khoan/' . $tk['anh_dai_dien'])
                : null;
        }
        unset($tk);

        return $this->response->setJSON([
            'status'        => 'success',
            'total'         => count($dsTaiKhoan),
            'isAdmin'       => true,
            'currentUserId' => (int) session('user_id'),
            'data'          => $dsTaiKhoan,
        ]);
    }

    public function them()
    {
        return view('tai_khoan/form', [
            'title'  => 'Thêm Tài khoản',
            'tk'     => null,
            'action' => site_url('tai-khoan/luu'),
        ]);
    }

    public function luu()
    {
        $matKhau        = (string) $this->request->getPost('mat_khau');
        $xacNhanMatKhau = (string) $this->request->getPost('xac_nhan_mat_khau');

        $loiBoSung = [];
        if ($matKhau === '') {
            $loiBoSung['mat_khau'] = 'Vui lòng nhập mật khẩu.';
        } elseif (strlen($matKhau) < 6) {
            $loiBoSung['mat_khau'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
        } elseif ($matKhau !== $xacNhanMatKhau) {
            $loiBoSung['xac_nhan_mat_khau'] = 'Mật khẩu xác nhận không khớp.';
        }

        $upload = $this->xuLyUploadAnh('anh_dai_dien', 'tai_khoan');
        if (!$upload['ok']) {
            $loiBoSung['anh_dai_dien'] = $upload['loi'];
        }

        if (!empty($loiBoSung)) {
            if ($upload['da_upload']) {
                $this->xoaFileAnh('tai_khoan', $upload['ten_file']);
            }
            return redirect()->back()
                ->withInput()
                ->with('errors', $loiBoSung);
        }

        $duLieu = [
            'ten_dang_nhap' => trim((string) $this->request->getPost('ten_dang_nhap')),
            'mat_khau'      => password_hash($matKhau, PASSWORD_DEFAULT),
            'ho_ten'        => trim((string) $this->request->getPost('ho_ten')),
            'anh_dai_dien'  => $upload['ten_file'],
            'vai_tro'       => (string) $this->request->getPost('vai_tro'),
            'trang_thai'    => (string) $this->request->getPost('trang_thai'),
        ];

        if ($this->taiKhoanModel->insert($duLieu) === false) {
            if ($upload['da_upload']) {
                $this->xoaFileAnh('tai_khoan', $upload['ten_file']);
            }
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->taiKhoanModel->errors());
        }

        return redirect()->to('tai-khoan')
            ->with('success', 'Thêm tài khoản thành công!');
    }

    public function sua(int $id)
    {
        $tk = $this->taiKhoanModel->find($id);

        if (!$tk) {
            return redirect()->to('tai-khoan')
                ->with('error', 'Không tìm thấy tài khoản cần sửa.');
        }

        return view('tai_khoan/form', [
            'title'  => 'Cập nhật Tài khoản',
            'tk'     => $tk,
            'action' => site_url('tai-khoan/cap-nhat/' . $id),
        ]);
    }

    public function capNhat(int $id)
    {
        $tkCu = $this->taiKhoanModel->find($id);

        if (!$tkCu) {
            return redirect()->to('tai-khoan')
                ->with('error', 'Không tìm thấy tài khoản cần cập nhật.');
        }

        $vaiTro         = (string) $this->request->getPost('vai_tro');
        $trangThai      = (string) $this->request->getPost('trang_thai');
        $matKhauMoi     = (string) $this->request->getPost('mat_khau');
        $xacNhanMatKhau = (string) $this->request->getPost('xac_nhan_mat_khau');
        $xoaAnh         = (bool) $this->request->getPost('xoa_anh');
        $laChinhMinh    = (int) session('user_id') === $id;

        if ($laChinhMinh && $vaiTro !== 'admin') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Bạn không thể tự hạ quyền tài khoản Admin đang đăng nhập.');
        }

        if ($laChinhMinh && (int) $trangThai !== 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Bạn không thể tự khóa tài khoản đang đăng nhập.');
        }

        $loiBoSung = [];
        if ($matKhauMoi !== '') {
            if (strlen($matKhauMoi) < 6) {
                $loiBoSung['mat_khau'] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
            } elseif ($matKhauMoi !== $xacNhanMatKhau) {
                $loiBoSung['xac_nhan_mat_khau'] = 'Mật khẩu xác nhận không khớp.';
            }
        }

        $upload = $this->xuLyUploadAnh('anh_dai_dien', 'tai_khoan');
        if (!$upload['ok']) {
            $loiBoSung['anh_dai_dien'] = $upload['loi'];
        }

        if (!empty($loiBoSung)) {
            if ($upload['da_upload']) {
                $this->xoaFileAnh('tai_khoan', $upload['ten_file']);
            }
            return redirect()->back()
                ->withInput()
                ->with('errors', $loiBoSung);
        }

        $duLieu = [
            'id'            => $id,
            'ten_dang_nhap' => trim((string) $this->request->getPost('ten_dang_nhap')),
            'ho_ten'        => trim((string) $this->request->getPost('ho_ten')),
            'vai_tro'       => $vaiTro,
            'trang_thai'    => $trangThai,
        ];

        if ($matKhauMoi !== '') {
            $duLieu['mat_khau'] = password_hash($matKhauMoi, PASSWORD_DEFAULT);
        }

        if ($upload['da_upload']) {
            $duLieu['anh_dai_dien'] = $upload['ten_file'];
        } elseif ($xoaAnh) {
            $duLieu['anh_dai_dien'] = null;
        }

        if ($this->taiKhoanModel->update($id, $duLieu) === false) {
            if ($upload['da_upload']) {
                $this->xoaFileAnh('tai_khoan', $upload['ten_file']);
            }
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->taiKhoanModel->errors());
        }

        if ($upload['da_upload'] || $xoaAnh) {
            $this->xoaFileAnh('tai_khoan', $tkCu['anh_dai_dien'] ?? null);
        }

        if ($laChinhMinh) {
            session()->set([
                'ten_dang_nhap' => $duLieu['ten_dang_nhap'],
                'ho_ten'        => $duLieu['ho_ten'],
                'anh_dai_dien'  => array_key_exists('anh_dai_dien', $duLieu)
                    ? $duLieu['anh_dai_dien']
                    : ($tkCu['anh_dai_dien'] ?? null),
            ]);
        }

        return redirect()->to('tai-khoan')
            ->with('success', 'Cập nhật tài khoản thành công!');
    }

    public function xoa(int $id)
    {
        $tk = $this->taiKhoanModel->find($id);

        if (!$tk) {
            return redirect()->to('tai-khoan')
                ->with('error', 'Không tìm thấy tài khoản cần xóa.');
        }

        if ((int) session('user_id') === $id) {
            return redirect()->to('tai-khoan')
                ->with('error', 'Bạn không thể tự xóa tài khoản đang đăng nhập.');
        }

        if ($tk['vai_tro'] === 'admin' && $this->taiKhoanModel->demAdminHoatDong($id) === 0) {
            return redirect()->to('tai-khoan')
                ->with('error', 'Không thể xóa tài khoản Admin hoạt động cuối cùng của hệ thống.');
        }

        $this->taiKhoanModel->delete($id);
        $this->xoaFileAnh('tai_khoan', $tk['anh_dai_dien'] ?? null);

        return redirect()->to('tai-khoan')
            ->with('success', 'Đã xóa tài khoản thành công!');
    }

    private function layBoLoc(): array
    {
        return [
            'q'          => trim((string) $this->request->getGet('q')),
            'vai_tro'    => trim((string) $this->request->getGet('vai_tro')),
            'trang_thai' => trim((string) $this->request->getGet('trang_thai')),
        ];
    }
}
