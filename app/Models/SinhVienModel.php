<?php

namespace App\Models;

use CodeIgniter\Model;

class SinhVienModel extends Model
{
    protected $table         = 'sinh_vien';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['ma_sv', 'ho_ten', 'email', 'lop', 'ngay_sinh'];
    protected $useTimestamps = false;

    
}
