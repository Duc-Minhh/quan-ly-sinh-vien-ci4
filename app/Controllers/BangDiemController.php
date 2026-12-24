<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BangDiemModel;
use App\Models\SinhVienModel;
use App\Models\LopHocPhanModel;

class BangDiemController extends BaseController
{
    protected BangDiemModel $bangDiemModel;
    protected SinhVienModel $sinhVienModel;
    protected LopHocPhanModel $lopHpModel;

    public function __construct()
    {
        $this->bangDiemModel = new BangDiemModel();
        $this->sinhVienModel = new SinhVienModel();
        $this->lopHpModel    = new LopHocPhanModel();
    }

    public function index()
    {
        $boLoc = [
            'q'               => trim((string) $this->request->getGet('q')),
            'id_lop_hoc_phan' => trim((string) $this->request->getGet('id_lop_hoc_phan')),
            'hoc_ky'          => trim((string) $this->request->getGet('hoc_ky')),
            'trang_thai'      => trim((string) $this->request->getGet('trang_thai')),
        ];

        return view('bang_diem/index', [
            'title'      => 'Bảng điểm & Đăng ký học phần',
            'boLoc'      => $boLoc,
            'dsLopHp'    => $this->lopHpModel->layTatCaChoSelect(),
            'dsHocKy'    => $this->lopHpModel->layDanhSachHocKy(),
            'dsBangDiem' => $this->bangDiemModel->layDanhSach($boLoc),
        ]);
    }

    public function timKiemJson()
    {
        $boLoc = [
            'q'               => trim((string) $this->request->getGet('q')),
            'id_lop_hoc_phan' => trim((string) $this->request->getGet('id_lop_hoc_phan')),
            'hoc_ky'          => trim((string) $this->request->getGet('hoc_ky')),
            'trang_thai'      => trim((string) $this->request->getGet('trang_thai')),
        ];

        $dsBangDiem = $this->bangDiemModel->layDanhSach($boLoc);

        return $this->response->setJSON([
            'status'  => 'success',
            'total'   => count($dsBangDiem),
            'isAdmin' => session('vai_tro') === 'admin',
            'data'    => $dsBangDiem,
        ]);
    }

    public function them()
    {
        return view('bang_diem/form', [
            'title'      => 'Đăng ký lớp học phần / Nhập điểm',
            'bd'         => null,
            'dsSinhVien' => $this->sinhVienModel->orderBy('ma_sinh_vien', 'ASC')->findAll(),
            'dsLopHp'    => $this->lopHpModel->layTatCaChoSelect(),
            'action'     => site_url('bang-diem/luu'),
        ]);
    }

    public function luu()
    {
        $duLieu = $this->layDuLieuForm();

        if (!empty($duLieu['id_sinh_vien']) && !empty($duLieu['id_lop_hoc_phan'])) {
            if ($this->bangDiemModel->daTonTai((int) $duLieu['id_sinh_vien'], (int) $duLieu['id_lop_hoc_phan'])) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Sinh viên này đã đăng ký lớp học phần này rồi!');
            }
        }

        if ($this->bangDiemModel->insert($duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->bangDiemModel->errors());
        }

        $gpaMoi = $this->bangDiemModel->capNhatGpaTichLuy((int) $duLieu['id_sinh_vien']);

        return redirect()->to('bang-diem')
            ->with('success', 'Lưu thành công! GPA tích lũy hiện tại của sinh viên: ' . number_format($gpaMoi, 2));
    }

    public function sua(int $id)
    {
        $bd = $this->bangDiemModel->find($id);

        if (!$bd) {
            return redirect()->to('bang-diem')
                ->with('error', 'Không tìm thấy bản ghi điểm cần sửa.');
        }

        return view('bang_diem/form', [
            'title'      => 'Nhập / Cập nhật điểm học phần',
            'bd'         => $bd,
            'dsSinhVien' => $this->sinhVienModel->orderBy('ma_sinh_vien', 'ASC')->findAll(),
            'dsLopHp'    => $this->lopHpModel->layTatCaChoSelect(),
            'action'     => site_url('bang-diem/cap-nhat/' . $id),
        ]);
    }

    public function capNhat(int $id)
    {
        $banGhiCu = $this->bangDiemModel->find($id);

        if (!$banGhiCu) {
            return redirect()->to('bang-diem')
                ->with('error', 'Không tìm thấy bản ghi điểm cần cập nhật.');
        }

        $duLieu       = $this->layDuLieuForm();
        $duLieu['id'] = $id;

        if (!empty($duLieu['id_sinh_vien']) && !empty($duLieu['id_lop_hoc_phan'])) {
            if ($this->bangDiemModel->daTonTai((int) $duLieu['id_sinh_vien'], (int) $duLieu['id_lop_hoc_phan'], $id)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Sinh viên này đã có bản ghi ở lớp học phần được chọn!');
            }
        }

        if ($this->bangDiemModel->update($id, $duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->bangDiemModel->errors());
        }

        $gpaMoi = $this->bangDiemModel->capNhatGpaTichLuy((int) $duLieu['id_sinh_vien']);

        if ((int) $banGhiCu['id_sinh_vien'] !== (int) $duLieu['id_sinh_vien']) {
            $this->bangDiemModel->capNhatGpaTichLuy((int) $banGhiCu['id_sinh_vien']);
        }

        return redirect()->to('bang-diem')
            ->with('success', 'Cập nhật điểm thành công! GPA tích lũy mới: ' . number_format($gpaMoi, 2));
    }

    public function xoa(int $id)
    {
        $bd = $this->bangDiemModel->find($id);

        if (!$bd) {
            return redirect()->to('bang-diem')
                ->with('error', 'Không tìm thấy bản ghi điểm cần xóa.');
        }

        $idSinhVien = (int) $bd['id_sinh_vien'];
        $this->bangDiemModel->delete($id);

        $gpaMoi = $this->bangDiemModel->capNhatGpaTichLuy($idSinhVien);

        return redirect()->to('bang-diem')
            ->with('success', 'Đã xóa bản ghi điểm! GPA tích lũy cập nhật lại: ' . number_format($gpaMoi, 2));
    }

    private function layDuLieuForm(): array
    {
        $idSinhVien = trim((string) $this->request->getPost('id_sinh_vien'));
        $idLopHp    = trim((string) $this->request->getPost('id_lop_hoc_phan'));
        $cc         = trim((string) $this->request->getPost('diem_chuyen_can'));
        $gk         = trim((string) $this->request->getPost('diem_giua_ky'));
        $ck         = trim((string) $this->request->getPost('diem_cuoi_ky'));
        $trangThai  = (string) $this->request->getPost('trang_thai');

        $duLieu = [
            'id_sinh_vien'    => $idSinhVien !== '' ? (int) $idSinhVien : '',
            'id_lop_hoc_phan' => $idLopHp !== '' ? (int) $idLopHp : '',
            'diem_chuyen_can' => $cc !== '' ? $cc : null,
            'diem_giua_ky'    => $gk !== '' ? $gk : null,
            'diem_cuoi_ky'    => $ck !== '' ? $ck : null,
            'diem_tong_ket'   => null,
            'diem_chu'        => null,
            'diem_he_4'       => null,
            'trang_thai'      => $trangThai === 'Đã hủy' ? 'Đã hủy' : 'Đang học',
        ];

        $du3Diem = $cc !== '' && $gk !== '' && $ck !== ''
            && is_numeric($cc) && is_numeric($gk) && is_numeric($ck);

        if ($duLieu['trang_thai'] !== 'Đã hủy' && $du3Diem) {
            $ketQua = tinhKetQuaMonHoc((float) $cc, (float) $gk, (float) $ck);
            $duLieu['diem_tong_ket'] = $ketQua['diem_tong_ket'];
            $duLieu['diem_chu']      = $ketQua['diem_chu'];
            $duLieu['diem_he_4']     = $ketQua['diem_he_4'];
            $duLieu['trang_thai']    = $ketQua['trang_thai'];
        }

        return $duLieu;
    }
}
