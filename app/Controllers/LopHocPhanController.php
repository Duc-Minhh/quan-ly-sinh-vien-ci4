<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\LopHocPhanModel;
use App\Models\MonHocModel;
use App\Models\GiangVienModel;

class LopHocPhanController extends BaseController
{
    protected LopHocPhanModel $lopHpModel;
    protected MonHocModel $monHocModel;
    protected GiangVienModel $giangVienModel;

    public function __construct()
    {
        $this->lopHpModel     = new LopHocPhanModel();
        $this->monHocModel    = new MonHocModel();
        $this->giangVienModel = new GiangVienModel();
    }

    public function index()
    {
        $boLoc = [
            'q'             => trim((string) $this->request->getGet('q')),
            'id_mon_hoc'    => trim((string) $this->request->getGet('id_mon_hoc')),
            'id_giang_vien' => trim((string) $this->request->getGet('id_giang_vien')),
            'hoc_ky'        => trim((string) $this->request->getGet('hoc_ky')),
        ];

        return view('lop_hoc_phan/index', [
            'title'       => 'Danh sách Lớp học phần',
            'boLoc'       => $boLoc,
            'dsMonHoc'    => $this->monHocModel->orderBy('ma_mon_hoc', 'ASC')->findAll(),
            'dsGiangVien' => $this->giangVienModel->orderBy('ho_ten', 'ASC')->findAll(),
            'dsHocKy'     => $this->lopHpModel->layDanhSachHocKy(),
            'dsLopHp'     => $this->lopHpModel->layDanhSach($boLoc),
        ]);
    }

    public function timKiemJson()
    {
        $boLoc = [
            'q'             => trim((string) $this->request->getGet('q')),
            'id_mon_hoc'    => trim((string) $this->request->getGet('id_mon_hoc')),
            'id_giang_vien' => trim((string) $this->request->getGet('id_giang_vien')),
            'hoc_ky'        => trim((string) $this->request->getGet('hoc_ky')),
        ];

        $dsLopHp = $this->lopHpModel->layDanhSach($boLoc);

        return $this->response->setJSON([
            'status'  => 'success',
            'total'   => count($dsLopHp),
            'isAdmin' => session('vai_tro') === 'admin',
            'data'    => $dsLopHp,
        ]);
    }

    public function them()
    {
        return view('lop_hoc_phan/form', [
            'title'       => 'Mở Lớp học phần mới',
            'lopHp'       => null,
            'dsMonHoc'    => $this->monHocModel->orderBy('ma_mon_hoc', 'ASC')->findAll(),
            'dsGiangVien' => $this->giangVienModel->orderBy('ho_ten', 'ASC')->findAll(),
            'action'      => site_url('lop-hoc-phan/luu'),
        ]);
    }

    public function luu()
    {
        $duLieu = $this->layDuLieuForm();

        if ($this->lopHpModel->insert($duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->lopHpModel->errors());
        }

        return redirect()->to('lop-hoc-phan')
            ->with('success', 'Mở lớp học phần thành công!');
    }

    public function sua(int $id)
    {
        $lopHp = $this->lopHpModel->find($id);

        if (!$lopHp) {
            return redirect()->to('lop-hoc-phan')
                ->with('error', 'Không tìm thấy lớp học phần cần sửa.');
        }

        return view('lop_hoc_phan/form', [
            'title'       => 'Cập nhật Lớp học phần',
            'lopHp'       => $lopHp,
            'dsMonHoc'    => $this->monHocModel->orderBy('ma_mon_hoc', 'ASC')->findAll(),
            'dsGiangVien' => $this->giangVienModel->orderBy('ho_ten', 'ASC')->findAll(),
            'action'      => site_url('lop-hoc-phan/cap-nhat/' . $id),
        ]);
    }

    public function capNhat(int $id)
    {
        if (!$this->lopHpModel->find($id)) {
            return redirect()->to('lop-hoc-phan')
                ->with('error', 'Không tìm thấy lớp học phần cần cập nhật.');
        }

        $duLieu       = $this->layDuLieuForm();
        $duLieu['id'] = $id;

        if ($this->lopHpModel->update($id, $duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->lopHpModel->errors());
        }

        return redirect()->to('lop-hoc-phan')
            ->with('success', 'Cập nhật lớp học phần thành công!');
    }

    public function xoa(int $id)
    {
        if (!$this->lopHpModel->find($id)) {
            return redirect()->to('lop-hoc-phan')
                ->with('error', 'Không tìm thấy lớp học phần cần xóa.');
        }

        $this->lopHpModel->delete($id);

        return redirect()->to('lop-hoc-phan')
            ->with('success', 'Đã xóa lớp học phần thành công!');
    }

    private function layDuLieuForm(): array
    {
        $idMonHoc    = trim((string) $this->request->getPost('id_mon_hoc'));
        $idGiangVien = trim((string) $this->request->getPost('id_giang_vien'));
        $phongHoc    = trim((string) $this->request->getPost('phong_hoc'));
        $lichHoc     = trim((string) $this->request->getPost('lich_hoc'));

        return [
            'ma_lop_hp'     => trim((string) $this->request->getPost('ma_lop_hp')),
            'id_mon_hoc'    => $idMonHoc !== '' ? (int) $idMonHoc : '',
            'id_giang_vien' => $idGiangVien !== '' ? (int) $idGiangVien : null,
            'hoc_ky'        => trim((string) $this->request->getPost('hoc_ky')),
            'phong_hoc'     => $phongHoc !== '' ? $phongHoc : null,
            'lich_hoc'      => $lichHoc !== '' ? $lichHoc : null,
            'si_so_toi_da'  => trim((string) $this->request->getPost('si_so_toi_da')),
            'trang_thai'    => (string) $this->request->getPost('trang_thai'),
        ];
    }
}
