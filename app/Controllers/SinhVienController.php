<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SinhVienModel;
use App\Models\LopHanhChinhModel;
use CodeIgniter\HTTP\ResponseInterface;

class SinhVienController extends BaseController
{
    protected SinhVienModel $sinhVienModel;
    protected LopHanhChinhModel $lopModel;

    public function __construct()
    {
        $this->sinhVienModel = new SinhVienModel();
        $this->lopModel      = new LopHanhChinhModel();
    }

    /**
     * Danh sách sinh viên + lọc theo từ khóa, lớp hành chính và trạng thái.
     */
    public function index()
    {
        $boLoc = [
            'q'                 => trim((string) $this->request->getGet('q')),
            'id_lop_hanh_chinh' => trim((string) $this->request->getGet('id_lop_hanh_chinh')),
            'trang_thai'        => trim((string) $this->request->getGet('trang_thai')),
        ];

        return view('sinh_vien/index', [
            'title'      => 'Danh sách Sinh viên',
            'boLoc'      => $boLoc,
            'dsLop'      => $this->lopModel->orderBy('ma_lop', 'ASC')->findAll(),
            'dsSinhVien' => $this->sinhVienModel->layDanhSach($boLoc),
        ]);
    }

    /**
     * Mở form thêm sinh viên.
     */
    public function them()
    {
        return view('sinh_vien/form', [
            'title'  => 'Thêm Sinh viên',
            'sv'     => null,
            'dsLop'  => $this->lopModel->orderBy('ma_lop', 'ASC')->findAll(),
            'action' => site_url('sinh-vien/luu'),
        ]);
    }

    /**
     * Lưu sinh viên mới.
     */
    public function luu()
    {
        $duLieu = $this->layDuLieuForm();

        if ($this->sinhVienModel->insert($duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->sinhVienModel->errors());
        }

        return redirect()->to('sinh-vien')
            ->with('success', 'Thêm sinh viên thành công!');
    }

    /**
     * Mở form sửa sinh viên.
     */
    public function sua(int $id)
    {
        $sv = $this->sinhVienModel->find($id);

        if (!$sv) {
            return redirect()->to('sinh-vien')
                ->with('error', 'Không tìm thấy sinh viên cần sửa.');
        }

        return view('sinh_vien/form', [
            'title'  => 'Cập nhật Sinh viên',
            'sv'     => $sv,
            'dsLop'  => $this->lopModel->orderBy('ma_lop', 'ASC')->findAll(),
            'action' => site_url('sinh-vien/cap-nhat/' . $id),
        ]);
    }

    /**
     * Cập nhật sinh viên.
     */
    public function capNhat(int $id)
    {
        if (!$this->sinhVienModel->find($id)) {
            return redirect()->to('sinh-vien')
                ->with('error', 'Không tìm thấy sinh viên cần cập nhật.');
        }

        $duLieu       = $this->layDuLieuForm();
        $duLieu['id'] = $id;

        if ($this->sinhVienModel->update($id, $duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->sinhVienModel->errors());
        }

        return redirect()->to('sinh-vien')
            ->with('success', 'Cập nhật sinh viên thành công!');
    }

    /**
     * Xóa sinh viên.
     */
    public function xoa(int $id)
    {
        if (!$this->sinhVienModel->find($id)) {
            return redirect()->to('sinh-vien')
                ->with('error', 'Không tìm thấy sinh viên cần xóa.');
        }

        $this->sinhVienModel->delete($id);

        return redirect()->to('sinh-vien')
            ->with('success', 'Đã xóa sinh viên thành công!');
    }

    /**
     * Gom dữ liệu từ form POST.
     */
    private function layDuLieuForm(): array
    {
        $sdt    = trim((string) $this->request->getPost('so_dien_thoai'));
        $diaChi = trim((string) $this->request->getPost('dia_chi'));
        $idLop  = trim((string) $this->request->getPost('id_lop_hanh_chinh'));

        return [
            'ma_sinh_vien'      => trim((string) $this->request->getPost('ma_sinh_vien')),
            'ho_ten'            => trim((string) $this->request->getPost('ho_ten')),
            'gioi_tinh'         => (string) $this->request->getPost('gioi_tinh'),
            'ngay_sinh'         => (string) $this->request->getPost('ngay_sinh'),
            'email'             => trim((string) $this->request->getPost('email')),
            'so_dien_thoai'     => $sdt !== '' ? $sdt : null,
            'dia_chi'           => $diaChi !== '' ? $diaChi : null,
            'id_lop_hanh_chinh' => $idLop !== '' ? (int) $idLop : null,
            'trang_thai'        => (string) $this->request->getPost('trang_thai'),
        ];
    }
}
