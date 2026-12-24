<?php

namespace App\Models;

use CodeIgniter\Model;

class LopHanhChinhModel extends Model
{
    protected $table            = 'lop_hanh_chinh';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'ma_lop',
        'ten_lop',
        'khoa',
        'id_co_van',
        'nien_khoa',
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
        'id'        => 'permit_empty|is_natural_no_zero',
        'ma_lop'    => 'required|max_length[20]|is_unique[lop_hanh_chinh.ma_lop,id,{id}]',
        'ten_lop'   => 'required|max_length[100]',
        'khoa'      => 'required|max_length[100]',
        'id_co_van' => 'permit_empty|is_natural_no_zero|is_not_unique[giang_vien.id]',
        'nien_khoa' => 'required|max_length[20]',
    ];
    protected $validationMessages   = [
        'ma_lop' => [
            'required'  => 'Vui lòng nhập mã lớp.',
            'is_unique' => 'Mã lớp hành chính này đã tồn tại.',
        ],
        'ten_lop' => [
            'required' => 'Vui lòng nhập tên lớp.',
        ],
        'khoa' => [
            'required' => 'Vui lòng nhập tên khoa.',
        ],
        'id_co_van' => [
            'is_not_unique' => 'Giảng viên cố vấn được chọn không tồn tại.',
        ],
        'nien_khoa' => [
            'required' => 'Vui lòng nhập niên khóa (VD: 2026-2030).',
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
    public function layDanhSach(?string $tuKhoa = null): array
    {
        $builder = $this->db->table('lop_hanh_chinh lhc')
            ->select(
                'lhc.*, '
                . 'gv.ma_giang_vien AS ma_co_van, '
                . 'gv.hoc_vi AS hoc_vi_co_van, '
                . 'gv.ho_ten AS ten_co_van, '
                . '(SELECT COUNT(*) FROM sinh_vien sv WHERE sv.id_lop_hanh_chinh = lhc.id AND sv.deleted_at IS NULL) AS so_sinh_vien',
                false
            )
            ->join('giang_vien gv', 'gv.id = lhc.id_co_van AND gv.deleted_at IS NULL', 'left');

        if (!empty($tuKhoa)) {
            $builder->groupStart()
                ->like('lhc.ma_lop', $tuKhoa)
                ->orLike('lhc.ten_lop', $tuKhoa)
                ->orLike('lhc.khoa', $tuKhoa)
                ->orLike('lhc.nien_khoa', $tuKhoa)
                ->orLike('gv.ho_ten', $tuKhoa)
                ->groupEnd();
        }

        return $builder->orderBy('lhc.ma_lop', 'ASC')->get()->getResultArray();
    }
}
