<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SinhVienModel;
use App\Models\LopHanhChinhModel;
use CodeIgniter\HTTP\ResponseInterface;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings as WordSettings;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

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

    public function xuatExcel()
    {
        $boLoc      = $this->layBoLoc();
        $dsSinhVien = $this->sinhVienModel->layDanhSach($boLoc);

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Danh sách sinh viên');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Arial')->setSize(11);

        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'DANH SÁCH SINH VIÊN');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 15, 'color' => ['rgb' => '1E293B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue('A2', 'Ngày xuất: ' . date('d/m/Y H:i') . ' — Tổng số: ' . count($dsSinhVien) . ' sinh viên');
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '64748B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $headers = [
            'A' => 'STT',
            'B' => 'Mã SV',
            'C' => 'Họ và tên',
            'D' => 'Giới tính',
            'E' => 'Ngày sinh',
            'F' => 'Email',
            'G' => 'Số điện thoại',
            'H' => 'Lớp hành chính',
            'I' => 'Cố vấn học tập',
            'J' => 'GPA (Hệ 4)',
            'K' => 'Trạng thái',
        ];

        $headerRow = 4;
        foreach ($headers as $col => $label) {
            $sheet->setCellValue($col . $headerRow, $label);
        }

        $sheet->getStyle("A{$headerRow}:K{$headerRow}")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(24);

        $row = $headerRow + 1;
        foreach ($dsSinhVien as $index => $sv) {
            $ngaySinh = !empty($sv['ngay_sinh']) ? date('d/m/Y', strtotime($sv['ngay_sinh'])) : '';
            $lopHc    = !empty($sv['ma_lop']) ? $sv['ma_lop'] . ' - ' . $sv['ten_lop'] : 'Chưa xếp lớp';
            $coVan    = !empty($sv['ten_co_van']) ? trim(($sv['hoc_vi_co_van'] ?? '') . ' ' . $sv['ten_co_van']) : 'Chưa phân công';

            $sheet->setCellValue("A{$row}", $index + 1);
            $sheet->setCellValueExplicit("B{$row}", (string) $sv['ma_sinh_vien'], DataType::TYPE_STRING);
            $sheet->setCellValue("C{$row}", $sv['ho_ten']);
            $sheet->setCellValue("D{$row}", $sv['gioi_tinh']);
            $sheet->setCellValue("E{$row}", $ngaySinh);
            $sheet->setCellValue("F{$row}", $sv['email']);
            $sheet->setCellValueExplicit("G{$row}", (string) ($sv['so_dien_thoai'] ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValue("H{$row}", $lopHc);
            $sheet->setCellValue("I{$row}", $coVan);
            $sheet->setCellValue("J{$row}", round((float) $sv['diem_tb_tich_luy'], 2));
            $sheet->setCellValue("K{$row}", $sv['trang_thai']);

            $sheet->getStyle("J{$row}")->getNumberFormat()->setFormatCode('0.00');
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("D{$row}:E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("J{$row}:K{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $row++;
        }

        $lastRow = max($headerRow, $row - 1);
        $sheet->getStyle("A{$headerRow}:K{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'CBD5E1'],
                ],
            ],
        ]);

        foreach (array_keys($headers) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $stream = fopen('php://temp', 'r+');
        $writer = new Xlsx($spreadsheet);
        $writer->save($stream);
        rewind($stream);
        $content = stream_get_contents($stream);
        fclose($stream);
        $spreadsheet->disconnectWorksheets();

        $fileName = 'danh-sach-sinh-vien-' . date('Ymd-His') . '.xlsx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($content);
    }

    public function xuatWord()
    {
        $boLoc      = $this->layBoLoc();
        $dsSinhVien = $this->sinhVienModel->layDanhSach($boLoc);

        WordSettings::setOutputEscapingEnabled(true);

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(11);

        $section = $phpWord->addSection([
            'orientation'  => 'landscape',
            'marginTop'    => 720,
            'marginBottom' => 720,
            'marginLeft'   => 720,
            'marginRight'  => 720,
        ]);

        $section->addText(
            'DANH SÁCH SINH VIÊN',
            ['bold' => true, 'size' => 16, 'color' => '1E293B'],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 80]
        );
        $section->addText(
            'Ngày xuất: ' . date('d/m/Y H:i') . ' — Tổng số: ' . count($dsSinhVien) . ' sinh viên',
            ['italic' => true, 'size' => 10, 'color' => '64748B'],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 240]
        );

        $phpWord->addTableStyle('BangSinhVien', [
            'borderSize'  => 6,
            'borderColor' => 'CBD5E1',
            'cellMargin'  => 80,
            'alignment'   => JcTable::CENTER,
            'width'       => 100 * 50,
            'unit'        => TblWidth::PERCENT,
        ], [
            'bgColor' => '2563EB',
        ]);

        $table = $section->addTable('BangSinhVien');

        $columns = [
            ['STT', 600],
            ['Mã SV', 1200],
            ['Họ và tên', 2300],
            ['Giới tính', 900],
            ['Ngày sinh', 1250],
            ['Email', 2500],
            ['SĐT', 1350],
            ['Lớp HC', 1500],
            ['GPA', 800],
            ['Trạng thái', 1400],
        ];

        $headerFont = ['bold' => true, 'size' => 10, 'color' => 'FFFFFF'];
        $centerPara = ['alignment' => Jc::CENTER, 'spaceAfter' => 0];
        $leftPara   = ['alignment' => Jc::START, 'spaceAfter' => 0];
        $cellStyle  = ['valign' => 'center'];

        $table->addRow(420, ['tblHeader' => true]);
        foreach ($columns as [$label, $width]) {
            $table->addCell($width, ['bgColor' => '2563EB', 'valign' => 'center'])
                ->addText($label, $headerFont, $centerPara);
        }

        $bodyFont = ['size' => 10];
        if (empty($dsSinhVien)) {
            $table->addRow();
            $table->addCell(13800, ['gridSpan' => 10, 'valign' => 'center'])
                ->addText('Không có sinh viên nào phù hợp.', ['italic' => true, 'size' => 10, 'color' => '64748B'], $centerPara);
        } else {
            foreach ($dsSinhVien as $index => $sv) {
                $ngaySinh = !empty($sv['ngay_sinh']) ? date('d/m/Y', strtotime($sv['ngay_sinh'])) : '—';
                $lopHc    = !empty($sv['ma_lop']) ? $sv['ma_lop'] : 'Chưa xếp lớp';
                $gpa      = number_format((float) $sv['diem_tb_tich_luy'], 2);

                $table->addRow();
                $table->addCell(600, $cellStyle)->addText((string) ($index + 1), $bodyFont, $centerPara);
                $table->addCell(1200, $cellStyle)->addText((string) $sv['ma_sinh_vien'], ['bold' => true, 'size' => 10], $centerPara);
                $table->addCell(2300, $cellStyle)->addText((string) $sv['ho_ten'], $bodyFont, $leftPara);
                $table->addCell(900, $cellStyle)->addText((string) $sv['gioi_tinh'], $bodyFont, $centerPara);
                $table->addCell(1250, $cellStyle)->addText($ngaySinh, $bodyFont, $centerPara);
                $table->addCell(2500, $cellStyle)->addText((string) $sv['email'], $bodyFont, $leftPara);
                $table->addCell(1350, $cellStyle)->addText((string) ($sv['so_dien_thoai'] ?: '—'), $bodyFont, $centerPara);
                $table->addCell(1500, $cellStyle)->addText($lopHc, $bodyFont, $centerPara);
                $table->addCell(800, $cellStyle)->addText($gpa, ['bold' => true, 'size' => 10], $centerPara);
                $table->addCell(1400, $cellStyle)->addText((string) $sv['trang_thai'], $bodyFont, $centerPara);
            }
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'sv_word_');
        $writer   = WordIOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);
        $content = file_get_contents($tempFile);
        @unlink($tempFile);

        $fileName = 'danh-sach-sinh-vien-' . date('Ymd-His') . '.docx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($content);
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
