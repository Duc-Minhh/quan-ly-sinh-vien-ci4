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

    /**
     * Danh sách giảng viên + tìm kiếm.
     */
    public function index()
    {
        $tuKhoa = trim((string) $this->request->getGet('q'));

        return view('giang_vien/index', [
            'title'       => 'Danh sách Giảng viên',
            'tuKhoa'      => $tuKhoa,
            'dsGiangVien' => $this->giangVienModel->layDanhSach($tuKhoa),
        ]);
    }

    /**
     * Mở form thêm mới giảng viên.
     */
    public function them()
    {
        return view('giang_vien/form', [
            'title'  => 'Thêm Giảng viên',
            'gv'     => null,
            'action' => site_url('giang-vien/luu'),
        ]);
    }

    /**
     * Xử lý lưu giảng viên mới vào database.
     */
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

    /**
     * Mở form sửa giảng viên theo ID.
     */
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

    /**
     * Xử lý cập nhật giảng viên vào database.
     */
    public function capNhat(int $id)
    {
        if (!$this->giangVienModel->find($id)) {
            return redirect()->to('giang-vien')
                ->with('error', 'Không tìm thấy giảng viên cần cập nhật.');
        }

        $duLieu       = $this->layDuLieuForm();
        $duLieu['id'] = $id; // Truyền id để rule is_unique[...,id,{id}] bỏ qua chính bản ghi này

        if ($this->giangVienModel->update($id, $duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->giangVienModel->errors());
        }

        return redirect()->to('giang-vien')
            ->with('success', 'Cập nhật giảng viên thành công!');
    }

    /**
     * Xóa giảng viên theo ID.
     */
    public function xoa(int $id)
    {
        if (!$this->giangVienModel->find($id)) {
            return redirect()->to('giang-vien')
                ->with('error', 'Không tìm thấy giảng viên cần xóa.');
        }

        $this->giangVienModel->delete($id);

        return redirect()->to('giang-vien')
            ->with('success', 'Đã xóa giảng viên thành công!');
    }

    /**
     * Hàm gom dữ liệu gửi từ form POST (dùng chung cho luu và capNhat).
     */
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