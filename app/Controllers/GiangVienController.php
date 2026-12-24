<?php
namespace App\Controllers;

use App\Models\GiangVienModel;

class GiangVienController extends BaseController
{
    protected GiangVienModel $giangVienModel;

    public function __construct()
    {
        $this->giangVienModel = new GiangVienModel();
    }

    public function index()
    {
        $tuKhoa = trim((string) $this->request->getGet('q'));

        return view('giang_vien/index', [
            'title'       => 'Danh sách Giảng viên',
            'tuKhoa'      => $tuKhoa,
            'dsGiangVien' => $this->giangVienModel->layDanhSach($tuKhoa),
            'soDaXoa'     => $this->giangVienModel->demDaXoa(),
        ]);
    }

    public function timKiemJson()
    {
        $tuKhoa      = trim((string) $this->request->getGet('q'));
        $dsGiangVien = $this->giangVienModel->layDanhSach($tuKhoa);

        return $this->response->setJSON([
            'status'  => 'success',
            'total'   => count($dsGiangVien),
            'isAdmin' => session('vai_tro') === 'admin',
            'data'    => $dsGiangVien,
        ]);
    }

    public function them()
    {
        return view('giang_vien/form', [
            'title'  => 'Thêm Giảng viên',
            'gv'     => null,
            'action' => site_url('giang-vien/luu'),
        ]);
    }

    public function luu()
    {
        $duLieu = $this->layDuLieuForm();

        if ($this->giangVienModel->insert($duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->giangVienModel->errors());
        }

        return redirect()->to('giang-vien')
            ->with('success', 'Thêm giảng viên thành công!');
    }

    public function sua(int $id)
    {
        $gv = $this->giangVienModel->find($id);

        if (!$gv) {
            return redirect()->to('giang-vien')
                ->with('error', 'Không tìm thấy giảng viên cần sửa.');
        }

        return view('giang_vien/form', [
            'title'  => 'Cập nhật Giảng viên',
            'gv'     => $gv,
            'action' => site_url('giang-vien/cap-nhat/' . $id),
        ]);
    }

    public function capNhat(int $id)
    {
        if (!$this->giangVienModel->find($id)) {
            return redirect()->to('giang-vien')
                ->with('error', 'Không tìm thấy giảng viên cần cập nhật.');
        }

        $duLieu       = $this->layDuLieuForm();
        $duLieu['id'] = $id;

        if ($this->giangVienModel->update($id, $duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->giangVienModel->errors());
        }

        return redirect()->to('giang-vien')
            ->with('success', 'Cập nhật giảng viên thành công!');
    }

    public function xoa(int $id)
    {
        if (!$this->giangVienModel->find($id)) {
            return redirect()->to('giang-vien')
                ->with('error', 'Không tìm thấy giảng viên cần xóa.');
        }

        $this->giangVienModel->delete($id);

        return redirect()->to('giang-vien')
            ->with('success', 'Đã chuyển giảng viên vào thùng rác!');
    }

    public function thungRac()
    {
        return view('giang_vien/thung_rac', [
            'title'   => 'Thùng rác - Giảng viên',
            'dsDaXoa' => $this->giangVienModel->layDanhSachDaXoa(),
        ]);
    }

    public function khoiPhuc(int $id)
    {
        if (!$this->giangVienModel->onlyDeleted()->find($id)) {
            return redirect()->to('giang-vien/thung-rac')
                ->with('error', 'Không tìm thấy giảng viên trong thùng rác.');
        }

        $this->giangVienModel->khoiPhuc($id);

        return redirect()->to('giang-vien/thung-rac')
            ->with('success', 'Đã khôi phục giảng viên thành công!');
    }

    public function xoaVinhVien(int $id)
    {
        if (!$this->giangVienModel->onlyDeleted()->find($id)) {
            return redirect()->to('giang-vien/thung-rac')
                ->with('error', 'Không tìm thấy giảng viên trong thùng rác.');
        }

        $this->giangVienModel->delete($id, true);

        return redirect()->to('giang-vien/thung-rac')
            ->with('success', 'Đã xóa vĩnh viễn giảng viên khỏi hệ thống!');
    }

    private function layDuLieuForm(): array
    {
        $sdt       = trim((string) $this->request->getPost('so_dien_thoai'));
        $chuyenMon = trim((string) $this->request->getPost('chuyen_mon'));

        return [
            'ma_giang_vien' => trim((string) $this->request->getPost('ma_giang_vien')),
            'ho_ten'        => trim((string) $this->request->getPost('ho_ten')),
            'hoc_vi'        => (string) $this->request->getPost('hoc_vi'),
            'gioi_tinh'     => (string) $this->request->getPost('gioi_tinh'),
            'email'         => trim((string) $this->request->getPost('email')),
            'so_dien_thoai' => $sdt !== '' ? $sdt : null,
            'khoa'          => trim((string) $this->request->getPost('khoa')),
            'chuyen_mon'    => $chuyenMon !== '' ? $chuyenMon : null,
            'trang_thai'    => (string) $this->request->getPost('trang_thai'),
        ];
    }
}