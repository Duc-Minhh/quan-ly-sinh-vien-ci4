<?php

namespace App\Models;

use CodeIgniter\Model;

class MonHocModel extends Model
{
    protected $table            = 'mon_hoc';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'ma_mon_hoc',
        'ten_mon_hoc',
        'so_tin_chi',
        'khoa',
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
        'id'          => 'permit_empty|is_natural_no_zero',
        'ma_mon_hoc'  => 'required|max_length[20]|is_unique[mon_hoc.ma_mon_hoc,id,{id}]',
        'ten_mon_hoc' => 'required|max_length[120]',
        'so_tin_chi'  => 'required|is_natural_no_zero|less_than_equal_to[15]',
        'khoa'        => 'required|max_length[100]',
    ];
    protected $validationMessages   = [
        'ma_mon_hoc' => [
            'required'  => 'Vui lòng nhập mã môn học.',
            'is_unique' => 'Mã môn học này đã tồn tại.',
        ],
        'ten_mon_hoc' => [
            'required' => 'Vui lòng nhập tên môn học.',
        ],
        'so_tin_chi' => [
            'required'           => 'Vui lòng nhập số tín chỉ.',
            'is_natural_no_zero' => 'Số tín chỉ phải là số nguyên lớn hơn 0.',
            'less_than_equal_to' => 'Số tín chỉ không được vượt quá 15.',
        ],
        'khoa' => [
            'required' => 'Vui lòng nhập khoa phụ trách.',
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
        $builder = $this->db->table('mon_hoc mh')
            ->select(
                'mh.*, '
                . '(SELECT COUNT(*) FROM lop_hoc_phan lhp WHERE lhp.id_mon_hoc = mh.id) AS so_lop_hoc_phan',
                false
            );

        if (!empty($tuKhoa)) {
            $builder->groupStart()
                ->like('mh.ma_mon_hoc', $tuKhoa)
                ->orLike('mh.ten_mon_hoc', $tuKhoa)
                ->orLike('mh.khoa', $tuKhoa)
                ->groupEnd();
        }

        return $builder->orderBy('mh.ma_mon_hoc', 'ASC')->get()->getResultArray();
    }

    public function demLopHocPhan(int $idMonHoc): int
    {
        return $this->db->table('lop_hoc_phan')
            ->where('id_mon_hoc', $idMonHoc)
            ->countAllResults();
    }
}
