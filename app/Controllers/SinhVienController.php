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

    public function index()
    {
        $boLoc = $this->layBoLoc();

        return view('sinh_vien/index', [
            'title'      => 'Danh sách Sinh viên',
            'boLoc'      => $boLoc,
            'dsLop'      => $this->lopModel->orderBy('ma_lop', 'ASC')->findAll(),
            'dsSinhVien' => $this->sinhVienModel->layDanhSach($boLoc),
            'soDaXoa'    => $this->sinhVienModel->demDaXoa(),
        ]);
    }

    public function timKiemJson()
    {
        $boLoc      = $this->layBoLoc();
        $dsSinhVien = $this->sinhVienModel->layDanhSach($boLoc);

        foreach ($dsSinhVien as &$sv) {
            $sv['anh_url'] = !empty($sv['anh_dai_dien'])
                ? base_url('uploads/sinh_vien/' . $sv['anh_dai_dien'])
                : null;
        }
        unset($sv);

        return $this->response->setJSON([
            'status'  => 'success',
            'total'   => count($dsSinhVien),
            'isAdmin' => session('vai_tro') === 'admin',
            'data'    => $dsSinhVien,
        ]);
    }

    public function them()
    {
        return view('sinh_vien/form', [
            'title'  => 'Thêm Sinh viên',
            'sv'     => null,
            'dsLop'  => $this->lopModel->orderBy('ma_lop', 'ASC')->findAll(),
            'action' => site_url('sinh-vien/luu'),
        ]);
    }

    public function luu()
    {
        $upload = $this->xuLyUploadAnh('anh_dai_dien', 'sinh_vien');
        if (!$upload['ok']) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['anh_dai_dien' => $upload['loi']]);
        }

        $duLieu                 = $this->layDuLieuForm();
        $duLieu['anh_dai_dien'] = $upload['ten_file'];

        if ($this->sinhVienModel->insert($duLieu) === false) {
            if ($upload['da_upload']) {
                $this->xoaFileAnh('sinh_vien', $upload['ten_file']);
            }
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->sinhVienModel->errors());
        }

        return redirect()->to('sinh-vien')
            ->with('success', 'Thêm sinh viên thành công!');
    }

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

    public function capNhat(int $id)
    {
        $svCu = $this->sinhVienModel->find($id);

        if (!$svCu) {
            return redirect()->to('sinh-vien')
                ->with('error', 'Không tìm thấy sinh viên cần cập nhật.');
        }

        $upload = $this->xuLyUploadAnh('anh_dai_dien', 'sinh_vien');
        if (!$upload['ok']) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['anh_dai_dien' => $upload['loi']]);
        }

        $xoaAnh       = (bool) $this->request->getPost('xoa_anh');
        $duLieu       = $this->layDuLieuForm();
        $duLieu['id'] = $id;

        if ($upload['da_upload']) {
            $duLieu['anh_dai_dien'] = $upload['ten_file'];
        } elseif ($xoaAnh) {
            $duLieu['anh_dai_dien'] = null;
        }

        if ($this->sinhVienModel->update($id, $duLieu) === false) {
            if ($upload['da_upload']) {
                $this->xoaFileAnh('sinh_vien', $upload['ten_file']);
            }
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->sinhVienModel->errors());
        }

        if ($upload['da_upload'] || $xoaAnh) {
            $this->xoaFileAnh('sinh_vien', $svCu['anh_dai_dien'] ?? null);
        }

        return redirect()->to('sinh-vien')
            ->with('success', 'Cập nhật sinh viên thành công!');
    }

    public function xoa(int $id)
    {
        $sv = $this->sinhVienModel->find($id);

        if (!$sv) {
            return redirect()->to('sinh-vien')
                ->with('error', 'Không tìm thấy sinh viên cần xóa.');
        }

        $this->sinhVienModel->delete($id);

        return redirect()->to('sinh-vien')
            ->with('success', 'Đã chuyển sinh viên vào thùng rác!');
    }

    public function thungRac()
    {
        return view('sinh_vien/thung_rac', [
            'title'   => 'Thùng rác - Sinh viên',
            'dsDaXoa' => $this->sinhVienModel->layDanhSachDaXoa(),
        ]);
    }

    public function khoiPhuc(int $id)
    {
        if (!$this->sinhVienModel->onlyDeleted()->find($id)) {
            return redirect()->to('sinh-vien/thung-rac')
                ->with('error', 'Không tìm thấy sinh viên trong thùng rác.');
        }

        $this->sinhVienModel->khoiPhuc($id);

        return redirect()->to('sinh-vien/thung-rac')
            ->with('success', 'Đã khôi phục sinh viên thành công!');
    }

    public function xoaVinhVien(int $id)
    {
        $sv = $this->sinhVienModel->onlyDeleted()->find($id);

        if (!$sv) {
            return redirect()->to('sinh-vien/thung-rac')
                ->with('error', 'Không tìm thấy sinh viên trong thùng rác.');
        }

        $this->sinhVienModel->delete($id, true);
        $this->xoaFileAnh('sinh_vien', $sv['anh_dai_dien'] ?? null);

        return redirect()->to('sinh-vien/thung-rac')
            ->with('success', 'Đã xóa vĩnh viễn sinh viên khỏi hệ thống!');
    }

    private function layBoLoc(): array
    {
        return [
            'q'                 => trim((string) $this->request->getGet('q')),
            'id_lop_hanh_chinh' => trim((string) $this->request->getGet('id_lop_hanh_chinh')),
            'trang_thai'        => trim((string) $this->request->getGet('trang_thai')),
        ];
    }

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
