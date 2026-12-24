<?php

namespace App\Models;

use CodeIgniter\Model;

class SinhVienModel extends Model
{
    protected $table            = 'sinh_vien';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'ma_sinh_vien',
        'ho_ten',
        'anh_dai_dien',
        'gioi_tinh',
        'ngay_sinh',
        'email',
        'so_dien_thoai',
        'dia_chi',
        'id_lop_hanh_chinh',
        'diem_tb_tich_luy',
        'trang_thai',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules      = [
        'id'                => 'permit_empty|is_natural_no_zero',
        'ma_sinh_vien'      => 'required|max_length[20]|is_unique[sinh_vien.ma_sinh_vien,id,{id}]',
        'ho_ten'            => 'required|max_length[120]',
        'gioi_tinh'         => 'required|in_list[Nam,Nữ,Khác]',
        'ngay_sinh'         => 'required|valid_date[Y-m-d]',
        'email'             => 'required|valid_email|max_length[150]|is_unique[sinh_vien.email,id,{id}]',
        'so_dien_thoai'     => 'permit_empty|max_length[20]',
        'dia_chi'           => 'permit_empty|max_length[255]',
        'id_lop_hanh_chinh' => 'permit_empty|is_natural_no_zero|is_not_unique[lop_hanh_chinh.id]',
        'diem_tb_tich_luy'  => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[4]',
        'trang_thai'        => 'required|in_list[Đang học,Bảo lưu,Đã tốt nghiệp,Thôi học]',
    ];
    protected $validationMessages   = [
        'ma_sinh_vien' => [
            'required'  => 'Vui lòng nhập mã sinh viên.',
            'is_unique' => 'Mã sinh viên này đã tồn tại.',
        ],
        'ho_ten' => [
            'required' => 'Vui lòng nhập họ tên sinh viên.',
        ],
        'ngay_sinh' => [
            'required'   => 'Vui lòng chọn ngày sinh.',
            'valid_date' => 'Ngày sinh không đúng định dạng.',
        ],
        'email' => [
            'required'    => 'Vui lòng nhập email sinh viên.',
            'valid_email' => 'Định dạng email không hợp lệ.',
            'is_unique'   => 'Email sinh viên này đã được sử dụng.',
        ],
        'id_lop_hanh_chinh' => [
            'is_not_unique' => 'Lớp hành chính được chọn không tồn tại.',
        ],
        'diem_tb_tich_luy' => [
            'numeric'               => 'Điểm trung bình tích lũy phải là số.',
            'greater_than_equal_to' => 'Điểm trung bình tích lũy không được nhỏ hơn 0.',
            'less_than_equal_to'    => 'Điểm trung bình tích lũy hệ 4 không được lớn hơn 4.',
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
    public function layDanhSach(array $boLoc = []): array
    {
        $builder = $this->db->table('sinh_vien sv')
            ->select(
                'sv.*, '
                . 'lhc.ma_lop, lhc.ten_lop, '
                . 'gv.hoc_vi AS hoc_vi_co_van, gv.ho_ten AS ten_co_van'
            )
            ->join('lop_hanh_chinh lhc', 'lhc.id = sv.id_lop_hanh_chinh', 'left')
            ->join('giang_vien gv', 'gv.id = lhc.id_co_van AND gv.deleted_at IS NULL', 'left')
            ->where('sv.deleted_at', null);

        if (!empty($boLoc['q'])) {
            $tuKhoa = $boLoc['q'];
            $builder->groupStart()
                ->like('sv.ma_sinh_vien', $tuKhoa)
                ->orLike('sv.ho_ten', $tuKhoa)
                ->orLike('sv.email', $tuKhoa)
                ->orLike('sv.so_dien_thoai', $tuKhoa)
                ->groupEnd();
        }

        if (!empty($boLoc['id_lop_hanh_chinh'])) {
            $builder->where('sv.id_lop_hanh_chinh', (int) $boLoc['id_lop_hanh_chinh']);
        }

        if (!empty($boLoc['trang_thai'])) {
            $builder->where('sv.trang_thai', $boLoc['trang_thai']);
        }

        return $builder->orderBy('sv.ma_sinh_vien', 'ASC')->get()->getResultArray();
    }

    public function layChiTiet(int $id): ?array
    {
        return $this->db->table('sinh_vien sv')
            ->select(
                'sv.*, '
                . 'lhc.ma_lop, lhc.ten_lop, lhc.khoa AS khoa_lop, lhc.nien_khoa, '
                . 'gv.ma_giang_vien AS ma_co_van, gv.hoc_vi AS hoc_vi_co_van, gv.ho_ten AS ten_co_van'
            )
            ->join('lop_hanh_chinh lhc', 'lhc.id = sv.id_lop_hanh_chinh', 'left')
            ->join('giang_vien gv', 'gv.id = lhc.id_co_van AND gv.deleted_at IS NULL', 'left')
            ->where('sv.deleted_at', null)
            ->where('sv.id', $id)
            ->get()
            ->getRowArray();
    }

    public function layDanhSachDaXoa(): array
    {
        return $this->db->table('sinh_vien sv')
            ->select(
                'sv.*, '
                . 'lhc.ma_lop, lhc.ten_lop'
            )
            ->join('lop_hanh_chinh lhc', 'lhc.id = sv.id_lop_hanh_chinh', 'left')
            ->where('sv.deleted_at IS NOT NULL', null, false)
            ->orderBy('sv.deleted_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function demDaXoa(): int
    {
        return $this->db->table('sinh_vien')
            ->where('deleted_at IS NOT NULL', null, false)
            ->countAllResults();
    }

    public function khoiPhuc(int $id): bool
    {
        return $this->db->table($this->table)
            ->where('id', $id)
            ->where('deleted_at IS NOT NULL', null, false)
            ->update(['deleted_at' => null]);
    }
}
