<?php

namespace App\Models;

use CodeIgniter\Model;

class LopHocPhanModel extends Model
{
    protected $table            = 'lop_hoc_phan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'ma_lop_hp',
        'id_mon_hoc',
        'id_giang_vien',
        'hoc_ky',
        'phong_hoc',
        'lich_hoc',
        'si_so_toi_da',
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
        'ma_lop_hp'     => 'required|max_length[30]|is_unique[lop_hoc_phan.ma_lop_hp,id,{id}]',
        'id_mon_hoc'    => 'required|is_natural_no_zero|is_not_unique[mon_hoc.id]',
        'id_giang_vien' => 'permit_empty|is_natural_no_zero|is_not_unique[giang_vien.id]',
        'hoc_ky'        => 'required|max_length[30]',
        'phong_hoc'     => 'permit_empty|max_length[50]',
        'lich_hoc'      => 'permit_empty|max_length[100]',
        'si_so_toi_da'  => 'required|is_natural_no_zero|less_than_equal_to[500]',
        'trang_thai'    => 'required|in_list[Đang mở,Đang học,Đã kết thúc,Hủy]',
    ];
    protected $validationMessages   = [
        'ma_lop_hp' => [
            'required'  => 'Vui lòng nhập mã lớp học phần.',
            'is_unique' => 'Mã lớp học phần này đã tồn tại.',
        ],
        'id_mon_hoc' => [
            'required'      => 'Vui lòng chọn môn học.',
            'is_not_unique' => 'Môn học được chọn không tồn tại.',
        ],
        'id_giang_vien' => [
            'is_not_unique' => 'Giảng viên giảng dạy được chọn không tồn tại.',
        ],
        'hoc_ky' => [
            'required' => 'Vui lòng nhập học kỳ (VD: HK1 2024-2025).',
        ],
        'si_so_toi_da' => [
            'required'           => 'Vui lòng nhập sĩ số tối đa.',
            'is_natural_no_zero' => 'Sĩ số tối đa phải là số nguyên lớn hơn 0.',
            'less_than_equal_to' => 'Sĩ số tối đa không được vượt quá 500.',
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
        $builder = $this->db->table('lop_hoc_phan lhp')
            ->select(
                'lhp.*, '
                . 'mh.ma_mon_hoc, mh.ten_mon_hoc, mh.so_tin_chi, '
                . 'gv.ma_giang_vien, gv.hoc_vi AS hoc_vi_gv, gv.ho_ten AS ten_giang_vien, '
                . "(SELECT COUNT(*) FROM bang_diem bd JOIN sinh_vien sv ON sv.id = bd.id_sinh_vien WHERE bd.id_lop_hoc_phan = lhp.id AND bd.trang_thai != 'Đã hủy' AND sv.deleted_at IS NULL) AS so_sv_dang_ky",
                false
            )
            ->join('mon_hoc mh', 'mh.id = lhp.id_mon_hoc')
            ->join('giang_vien gv', 'gv.id = lhp.id_giang_vien AND gv.deleted_at IS NULL', 'left');

        if (!empty($boLoc['q'])) {
            $tuKhoa = $boLoc['q'];
            $builder->groupStart()
                ->like('lhp.ma_lop_hp', $tuKhoa)
                ->orLike('mh.ma_mon_hoc', $tuKhoa)
                ->orLike('mh.ten_mon_hoc', $tuKhoa)
                ->orLike('gv.ho_ten', $tuKhoa)
                ->orLike('lhp.phong_hoc', $tuKhoa)
                ->groupEnd();
        }

        if (!empty($boLoc['id_mon_hoc'])) {
            $builder->where('lhp.id_mon_hoc', (int) $boLoc['id_mon_hoc']);
        }

        if (!empty($boLoc['id_giang_vien'])) {
            $builder->where('lhp.id_giang_vien', (int) $boLoc['id_giang_vien']);
        }

        if (!empty($boLoc['hoc_ky'])) {
            $builder->where('lhp.hoc_ky', $boLoc['hoc_ky']);
        }

        return $builder
            ->orderBy('lhp.hoc_ky', 'DESC')
            ->orderBy('lhp.ma_lop_hp', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function layDanhSachHocKy(): array
    {
        $rows = $this->db->table('lop_hoc_phan')
            ->select('hoc_ky')
            ->distinct()
            ->orderBy('hoc_ky', 'DESC')
            ->get()
            ->getResultArray();

        return array_column($rows, 'hoc_ky');
    }

    public function layTatCaChoSelect(): array
    {
        return $this->db->table('lop_hoc_phan lhp')
            ->select(
                'lhp.id, lhp.ma_lop_hp, lhp.hoc_ky, lhp.si_so_toi_da, '
                . 'mh.ma_mon_hoc, mh.ten_mon_hoc, '
                . 'gv.hoc_vi AS hoc_vi_gv, gv.ho_ten AS ten_giang_vien'
            )
            ->join('mon_hoc mh', 'mh.id = lhp.id_mon_hoc')
            ->join('giang_vien gv', 'gv.id = lhp.id_giang_vien AND gv.deleted_at IS NULL', 'left')
            ->orderBy('lhp.hoc_ky', 'DESC')
            ->orderBy('lhp.ma_lop_hp', 'ASC')
            ->get()
            ->getResultArray();
    }
}
