<?php

namespace App\Models;

use CodeIgniter\Model;

class GiangVienModel extends Model
{
    protected $table            = 'giang_vien';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'ma_giang_vien',
        'ho_ten',
        'hoc_vi',
        'gioi_tinh',
        'email',
        'so_dien_thoai',
        'khoa',
        'chuyen_mon',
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
        'id'            => 'permit_empty|is_natural_no_zero',
        'ma_giang_vien' => 'required|max_length[20]|is_unique[giang_vien.ma_giang_vien,id,{id}]',
        'ho_ten'        => 'required|max_length[120]',
        'hoc_vi'        => 'required|in_list[ThS.,TS.,PGS.TS.,GS.TS.]',
        'gioi_tinh'     => 'required|in_list[Nam,Nữ,Khác]',
        'email'         => 'required|valid_email|max_length[150]|is_unique[giang_vien.email,id,{id}]',
        'so_dien_thoai' => 'permit_empty|max_length[20]',
        'khoa'          => 'required|max_length[100]',
        'chuyen_mon'    => 'permit_empty|max_length[150]',
        'trang_thai'    => 'required|in_list[Đang công tác,Nghỉ phép,Đã nghỉ việc]',
    ];
    protected $validationMessages   = [
        'ma_giang_vien' => [
        'required'  => 'Vui lòng nhập mã giảng viên.',
        'is_unique' => 'Mã giảng viên này đã tồn tại.',
        ],
        'ho_ten' => [
            'required' => 'Vui lòng nhập họ tên giảng viên.',
        ],
        'email' => [
            'required'    => 'Vui lòng nhập email.',
            'valid_email' => 'Định dạng email không hợp lệ.',
            'is_unique'   => 'Email này đã được sử dụng.',
        ],
        'khoa' => [
            'required' => 'Vui lòng nhập tên khoa.',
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
        $builder = $this->db->table('giang_vien gv')
            ->select(
                'gv.*, '
                . '(SELECT COUNT(*) FROM lop_hanh_chinh lhc WHERE lhc.id_co_van = gv.id) AS so_lop_co_van, '
                . '(SELECT COUNT(*) FROM lop_hoc_phan lhp WHERE lhp.id_giang_vien = gv.id) AS so_lop_hoc_phan',
                false
            )
            ->where('gv.deleted_at', null);

        if (!empty($tuKhoa)) {
            $builder->groupStart()
                ->like('gv.ma_giang_vien', $tuKhoa)
                ->orLike('gv.ho_ten', $tuKhoa)
                ->orLike('gv.email', $tuKhoa)
                ->orLike('gv.khoa', $tuKhoa)
                ->groupEnd();
        }

        return $builder->orderBy('gv.ma_giang_vien', 'ASC')->get()->getResultArray();
    }

    public function layDanhSachDaXoa(): array
    {
        return $this->db->table('giang_vien gv')
            ->select(
                'gv.*, '
                . '(SELECT COUNT(*) FROM lop_hanh_chinh lhc WHERE lhc.id_co_van = gv.id) AS so_lop_co_van, '
                . '(SELECT COUNT(*) FROM lop_hoc_phan lhp WHERE lhp.id_giang_vien = gv.id) AS so_lop_hoc_phan',
                false
            )
            ->where('gv.deleted_at IS NOT NULL', null, false)
            ->orderBy('gv.deleted_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function demDaXoa(): int
    {
        return $this->db->table('giang_vien')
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
