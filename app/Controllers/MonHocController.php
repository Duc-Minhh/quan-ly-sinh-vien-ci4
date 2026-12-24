<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\MonHocModel;

class MonHocController extends BaseController
{
   protected MonHocModel $monHocModel;

    public function __construct()
    {
        $this->monHocModel = new MonHocModel();
    }

    public function index()
    {
        $tuKhoa = trim((string) $this->request->getGet('q'));

        return view('mon_hoc/index', [
            'title'    => 'Danh sách Môn học',
            'tuKhoa'   => $tuKhoa,
            'dsMonHoc' => $this->monHocModel->layDanhSach($tuKhoa),
        ]);
    }

    public function timKiemJson()
    {
        $tuKhoa   = trim((string) $this->request->getGet('q'));
        $dsMonHoc = $this->monHocModel->layDanhSach($tuKhoa);

        return $this->response->setJSON([
            'status'  => 'success',
            'total'   => count($dsMonHoc),
            'isAdmin' => session('vai_tro') === 'admin',
            'data'    => $dsMonHoc,
        ]);
    }

    public function them()
    {
        return view('mon_hoc/form', [
            'title'  => 'Thêm Môn học',
            'monHoc' => null,
            'action' => site_url('mon-hoc/luu'),
        ]);
    }

    public function luu()
    {
        $duLieu = $this->layDuLieuForm();

        if ($this->monHocModel->insert($duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->monHocModel->errors());
        }

        return redirect()->to('mon-hoc')
            ->with('success', 'Thêm môn học thành công!');
    }

    public function sua(int $id)
    {
        $monHoc = $this->monHocModel->find($id);

        if (!$monHoc) {
            return redirect()->to('mon-hoc')
                ->with('error', 'Không tìm thấy môn học cần sửa.');
        }

        return view('mon_hoc/form', [
            'title'  => 'Cập nhật Môn học',
            'monHoc' => $monHoc,
            'action' => site_url('mon-hoc/cap-nhat/' . $id),
        ]);
    }

    public function capNhat(int $id)
    {
        if (!$this->monHocModel->find($id)) {
            return redirect()->to('mon-hoc')
                ->with('error', 'Không tìm thấy môn học cần cập nhật.');
        }

        $duLieu       = $this->layDuLieuForm();
        $duLieu['id'] = $id;

        if ($this->monHocModel->update($id, $duLieu) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->monHocModel->errors());
        }

        return redirect()->to('mon-hoc')
            ->with('success', 'Cập nhật môn học thành công!');
    }

    public function xoa(int $id)
    {
        $monHoc = $this->monHocModel->find($id);

        if (!$monHoc) {
            return redirect()->to('mon-hoc')
                ->with('error', 'Không tìm thấy môn học cần xóa.');
        }

        $soLopHp = $this->monHocModel->demLopHocPhan($id);
        if ($soLopHp > 0) {
            return redirect()->to('mon-hoc')
                ->with('error', "Không thể xóa môn \"{$monHoc['ten_mon_hoc']}\" vì đang có {$soLopHp} lớp học phần sử dụng!");
        }

        $this->monHocModel->delete($id);

        return redirect()->to('mon-hoc')
            ->with('success', 'Đã xóa môn học thành công!');
    }

    private function layDuLieuForm(): array
    {
        return [
            'ma_mon_hoc'  => trim((string) $this->request->getPost('ma_mon_hoc')),
            'ten_mon_hoc' => trim((string) $this->request->getPost('ten_mon_hoc')),
            'so_tin_chi'  => trim((string) $this->request->getPost('so_tin_chi')),
            'khoa'        => trim((string) $this->request->getPost('khoa')),
        ];
    }
}
