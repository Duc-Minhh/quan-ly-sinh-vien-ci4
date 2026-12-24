<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return session()->get('da_dang_nhap')
            ? redirect()->to('sinh-vien')
            : redirect()->to('login');
    }
}
