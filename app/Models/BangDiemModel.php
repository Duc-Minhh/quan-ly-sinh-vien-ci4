<?php

namespace App\Models;

use CodeIgniter\Model;

class BangDiemModel extends Model
{
    protected $table            = 'bang_diem';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_sinh_vien',
        'id_lop_hoc_phan',
        'diem_chuyen_can',
        'diem_giua_ky',
        'diem_cuoi_ky',
        'diem_tong_ket',
        'diem_chu',
        'diem_he_4',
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
        'id'              => 'permit_empty|is_natural_no_zero',
        'id_sinh_vien'    => 'required|is_natural_no_zero|is_not_unique[sinh_vien.id]',
        'id_lop_hoc_phan' => 'required|is_natural_no_zero|is_not_unique[lop_hoc_phan.id]',
        'diem_chuyen_can' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[10]',
        'diem_giua_ky'    => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[10]',
        'diem_cuoi_ky'    => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[10]',
        'trang_thai'      => 'required|in_list[Đang học,Đạt,Không đạt,Đã hủy]',
    ];
    protected $validationMessages   = [
        'id_sinh_vien' => [
            'required'      => 'Vui lòng chọn sinh viên.',
            'is_not_unique' => 'Sinh viên được chọn không tồn tại.',
        ],
        'id_lop_hoc_phan' => [
            'required'      => 'Vui lòng chọn lớp học phần.',
            'is_not_unique' => 'Lớp học phần được chọn không tồn tại.',
        ],
        'diem_chuyen_can' => [
            'numeric'               => 'Điểm chuyên cần phải là số.',
            'greater_than_equal_to' => 'Điểm chuyên cần phải từ 0 đến 10.',
            'less_than_equal_to'    => 'Điểm chuyên cần phải từ 0 đến 10.',
        ],
        'diem_giua_ky' => [
            'numeric'               => 'Điểm giữa kỳ phải là số.',
            'greater_than_equal_to' => 'Điểm giữa kỳ phải từ 0 đến 10.',
            'less_than_equal_to'    => 'Điểm giữa kỳ phải từ 0 đến 10.',
        ],
        'diem_cuoi_ky' => [
            'numeric'               => 'Điểm cuối kỳ phải là số.',
            'greater_than_equal_to' => 'Điểm cuối kỳ phải từ 0 đến 10.',
            'less_than_equal_to'    => 'Điểm cuối kỳ phải từ 0 đến 10.',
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
        $builder = $this->db->table('bang_diem bd')
            ->select(
                'bd.*, '
                . 'sv.ma_sinh_vien, sv.ho_ten AS ten_sinh_vien, '
                . 'lhc.ma_lop AS ma_lop_hc, '
                . 'lhp.ma_lop_hp, lhp.hoc_ky, '
                . 'mh.ma_mon_hoc, mh.ten_mon_hoc, mh.so_tin_chi, '
                . 'gv.hoc_vi AS hoc_vi_gv, gv.ho_ten AS ten_giang_vien'
            )
            ->join('sinh_vien sv', 'sv.id = bd.id_sinh_vien')
            ->join('lop_hanh_chinh lhc', 'lhc.id = sv.id_lop_hanh_chinh', 'left')
            ->join('lop_hoc_phan lhp', 'lhp.id = bd.id_lop_hoc_phan')
            ->join('mon_hoc mh', 'mh.id = lhp.id_mon_hoc')
            ->join('giang_vien gv', 'gv.id = lhp.id_giang_vien AND gv.deleted_at IS NULL', 'left')
            ->where('sv.deleted_at', null);

        if (!empty($boLoc['q'])) {
            $tuKhoa = $boLoc['q'];
            $builder->groupStart()
                ->like('sv.ma_sinh_vien', $tuKhoa)
                ->orLike('sv.ho_ten', $tuKhoa)
                ->orLike('lhp.ma_lop_hp', $tuKhoa)
                ->orLike('mh.ma_mon_hoc', $tuKhoa)
                ->orLike('mh.ten_mon_hoc', $tuKhoa)
                ->groupEnd();
        }

        if (!empty($boLoc['id_lop_hoc_phan'])) {
            $builder->where('bd.id_lop_hoc_phan', (int) $boLoc['id_lop_hoc_phan']);
        }

        if (!empty($boLoc['hoc_ky'])) {
            $builder->where('lhp.hoc_ky', $boLoc['hoc_ky']);
        }

        if (!empty($boLoc['trang_thai'])) {
            $builder->where('bd.trang_thai', $boLoc['trang_thai']);
        }

        return $builder
            ->orderBy('lhp.hoc_ky', 'DESC')
            ->orderBy('lhp.ma_lop_hp', 'ASC')
            ->orderBy('sv.ma_sinh_vien', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function daTonTai(int $idSinhVien, int $idLopHp, ?int $boQuaId = null): bool
    {
        $builder = $this->db->table('bang_diem')
            ->where('id_sinh_vien', $idSinhVien)
            ->where('id_lop_hoc_phan', $idLopHp);

        if ($boQuaId !== null) {
            $builder->where('id !=', $boQuaId);
        }

        return $builder->countAllResults() > 0;
    }

    public function capNhatGpaTichLuy(int $idSinhVien): float
    {
        $row = $this->db->query("
            SELECT
                ROUND(SUM(tot_nhat.diem_cao_nhat * mh.so_tin_chi) / NULLIF(SUM(mh.so_tin_chi), 0), 2) AS gpa_moi
            FROM (
                SELECT lhp.id_mon_hoc, MAX(bd.diem_he_4) AS diem_cao_nhat
                FROM bang_diem bd
                JOIN lop_hoc_phan lhp ON lhp.id = bd.id_lop_hoc_phan
                WHERE bd.id_sinh_vien = ?
                  AND bd.diem_he_4 IS NOT NULL
                  AND bd.trang_thai != 'Đã hủy'
                GROUP BY lhp.id_mon_hoc
            ) tot_nhat
            JOIN mon_hoc mh ON mh.id = tot_nhat.id_mon_hoc
        ", [$idSinhVien])->getRowArray();

        $gpaMoi = round((float) ($row['gpa_moi'] ?? 0.00), 2);

        $this->db->table('sinh_vien')
            ->where('id', $idSinhVien)
            ->update(['diem_tb_tich_luy' => $gpaMoi]);

        return $gpaMoi;
    }
}
