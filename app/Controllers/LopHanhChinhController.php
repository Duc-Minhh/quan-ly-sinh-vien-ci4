<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GiangVienModel;
use App\Models\LopHanhChinhModel;
use CodeIgniter\HTTP\ResponseInterface;

class LopHanhChinhController extends BaseController
{
    protected LopHanhChinhModel $lopModel;
    protected GiangVienModel $giangVienModel;

    public function __construct()
    {
        $this->lopModel       = new LopHanhChinhModel();
        $this->giangVienModel = new GiangVienModel();
    }

    public function index()
    {
        $tuKhoa = trim((string) $this->request->getGet('q'));

        return view('lop_hanh_chinh/index', [
            'title'  => 'Danh sách Lớp hành chính',
            'tuKhoa' => $tuKhoa,
            'dsLop'  => $this->lopModel->layDanhSach($tuKhoa),
        ]);
    }

    public function timKiemJson()
    {
        $tuKhoa = trim((string) $this->request->getGet('q'));
        $dsLop  = $this->lopModel->layDanhSach($tuKhoa);

        return $this->response->setJSON([
            'status'  => 'success',
            'total'   => count($dsLop),
            'isAdmin' => session('vai_tro') === 'admin',
            'data'    => $dsLop,
        ]);
    }

    public function them()
    {
        return view('lop_hanh_chinh/form', [
            'title'       => 'Thêm Lớp hành chính',
            'lop'         => null,
            'dsGiangVien' => $this->giangVienModel->orderBy('ho_ten', 'ASC')->findAll(),
            'action'      => site_url('lop-hanh-chinh/luu'),
        ]);
    }

    public function luu()
    {
        $duLieu = $this->layDuLieuForm();

        if ($this->lopModel->insert($duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->lopModel->errors());
        }

        return redirect()->to('lop-hanh-chinh')
            ->with('success', 'Thêm lớp hành chính thành công!');
    }

    public function sua(int $id)
    {
        $lop = $this->lopModel->find($id);

        if (!$lop) {
            return redirect()->to('lop-hanh-chinh')
                ->with('error', 'Không tìm thấy lớp hành chính cần sửa.');
        }

        return view('lop_hanh_chinh/form', [
            'title'       => 'Cập nhật Lớp hành chính',
            'lop'         => $lop,
            'dsGiangVien' => $this->giangVienModel->orderBy('ho_ten', 'ASC')->findAll(),
            'action'      => site_url('lop-hanh-chinh/cap-nhat/' . $id),
        ]);
    }

    public function capNhat(int $id)
    {
        if (!$this->lopModel->find($id)) {
            return redirect()->to('lop-hanh-chinh')
                ->with('error', 'Không tìm thấy lớp hành chính cần cập nhật.');
        }

        $duLieu       = $this->layDuLieuForm();
        $duLieu['id'] = $id;

        if ($this->lopModel->update($id, $duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->lopModel->errors());
        }

        return redirect()->to('lop-hanh-chinh')
            ->with('success', 'Cập nhật lớp hành chính thành công!');
    }

    public function xoa(int $id)
    {
        if (!$this->lopModel->find($id)) {
            return redirect()->to('lop-hanh-chinh')
                ->with('error', 'Không tìm thấy lớp hành chính cần xóa.');
        }

        $this->lopModel->delete($id);

        return redirect()->to('lop-hanh-chinh')
            ->with('success', 'Đã xóa lớp hành chính thành công!');
    }

    private function layDuLieuForm(): array
    {
        $idCoVan = trim((string) $this->request->getPost('id_co_van'));

        return [
            'ma_lop'    => trim((string) $this->request->getPost('ma_lop')),
            'ten_lop'   => trim((string) $this->request->getPost('ten_lop')),
            'khoa'      => trim((string) $this->request->getPost('khoa')),
            'id_co_van' => $idCoVan !== '' ? (int) $idCoVan : null,
            'nien_khoa' => trim((string) $this->request->getPost('nien_khoa')),
        ];
    }
}
