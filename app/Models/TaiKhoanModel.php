<?php

namespace App\Models;

use CodeIgniter\Model;

class TaiKhoanModel extends Model
{
    protected $table            = 'tai_khoan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'ten_dang_nhap',
        'mat_khau',
        'ho_ten',
        'anh_dai_dien',
        'vai_tro',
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
        'ten_dang_nhap' => 'required|alpha_dash|min_length[3]|max_length[50]|is_unique[tai_khoan.ten_dang_nhap,id,{id}]',
        'ho_ten'        => 'required|max_length[120]',
        'vai_tro'       => 'required|in_list[admin,user]',
        'trang_thai'    => 'required|in_list[0,1]',
    ];
    protected $validationMessages   = [
        'ten_dang_nhap' => [
            'required'   => 'Vui lòng nhập tên đăng nhập.',
            'alpha_dash' => 'Tên đăng nhập chỉ được gồm chữ cái, số, dấu gạch dưới (_) và gạch ngang (-).',
            'min_length' => 'Tên đăng nhập phải có ít nhất 3 ký tự.',
            'max_length' => 'Tên đăng nhập tối đa 50 ký tự.',
            'is_unique'  => 'Tên đăng nhập này đã tồn tại.',
        ],
        'ho_ten' => [
            'required' => 'Vui lòng nhập họ và tên.',
        ],
        'vai_tro' => [
            'required' => 'Vui lòng chọn vai trò.',
            'in_list'  => 'Vai trò chỉ nhận admin hoặc user.',
        ],
        'trang_thai' => [
            'required' => 'Vui lòng chọn trạng thái tài khoản.',
            'in_list'  => 'Trạng thái không hợp lệ.',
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
    public function timTheoTenDangNhap(string $tenDangNhap): ?array
    {
        return $this->where('ten_dang_nhap', $tenDangNhap)->first();
    }

    public function layDanhSach(array $boLoc = []): array
    {
        $builder = $this->db->table('tai_khoan')
            ->select('id, ten_dang_nhap, ho_ten, anh_dai_dien, vai_tro, trang_thai, ngay_tao, ngay_cap_nhat');

        if (!empty($boLoc['q'])) {
            $tuKhoa = $boLoc['q'];
            $builder->groupStart()
                ->like('ten_dang_nhap', $tuKhoa)
                ->orLike('ho_ten', $tuKhoa)
                ->groupEnd();
        }

        if (!empty($boLoc['vai_tro'])) {
            $builder->where('vai_tro', $boLoc['vai_tro']);
        }

        if (isset($boLoc['trang_thai']) && $boLoc['trang_thai'] !== '') {
            $builder->where('trang_thai', (int) $boLoc['trang_thai']);
        }

        return $builder
            ->orderBy('vai_tro', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function demAdminHoatDong(?int $boQuaId = null): int
    {
        $builder = $this->db->table('tai_khoan')
            ->where('vai_tro', 'admin')
            ->where('trang_thai', 1);

        if ($boQuaId !== null) {
            $builder->where('id !=', $boQuaId);
        }

        return $builder->countAllResults();
    }
}
