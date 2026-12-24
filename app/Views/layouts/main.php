<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-name" content="<?= esc(csrf_token()) ?>">
    <meta name="csrf-hash" content="<?= esc(csrf_hash()) ?>">
    <meta name="login-url" content="<?= esc(site_url('login')) ?>">
    <title><?= esc($title ?? 'Quản lý sinh viên') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #1e293b;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 4px;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }
        .sidebar .nav-link.active {
            background-color: #3b82f6;
            color: #ffffff;
            font-weight: 500;
        }
        .main-content {
            flex: 1;
            min-width: 0;
        }
    </style>
</head>
<body>
    <div class="d-flex">
    <aside class="sidebar p-3 text-white d-flex flex-column">
        <a href="<?= site_url('giang-vien') ?>" class="text-white text-decoration-none mb-4 d-flex align-items-center gap-2">
            <i class="bi bi-mortarboard-fill fs-4 text-primary"></i>
            <span class="fs-5 fw-bold">Quản lý</span>
        </a>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= url_is('giang-vien*') ? 'active' : '' ?>" href="<?= site_url('giang-vien') ?>">
                    <i class="bi bi-person-badge me-2"></i> Giảng viên
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('lop-hanh-chinh*') ? 'active' : '' ?>" href="<?= site_url('lop-hanh-chinh') ?>">
                    <i class="bi bi-building me-2"></i> Lớp hành chính
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('sinh-vien*') ? 'active' : '' ?>" href="<?= site_url('sinh-vien') ?>">
                    <i class="bi bi-people me-2"></i> Sinh viên
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('mon-hoc*') ? 'active' : '' ?>" href="<?= site_url('mon-hoc') ?>">
                    <i class="bi bi-book me-2"></i> Môn học
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('lop-hoc-phan*') ? 'active' : '' ?>" href="<?= site_url('lop-hoc-phan') ?>">
                    <i class="bi bi-easel me-2"></i> Lớp học phần
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('bang-diem*') ? 'active' : '' ?>" href="<?= site_url('bang-diem') ?>">
                    <i class="bi bi-card-checklist me-2"></i> Bảng điểm
                </a>
            </li>
            <?php if (session('vai_tro') === 'admin'): ?>
                <li class="nav-item mt-2 pt-2 border-top border-secondary">
                    <a class="nav-link <?= url_is('tai-khoan*') ? 'active' : '' ?>" href="<?= site_url('tai-khoan') ?>">
                        <i class="bi bi-person-gear me-2"></i> Tài khoản
                    </a>
                </li>
            <?php endif; ?>
        </ul>
        <div class="mt-auto pt-3 border-top border-secondary">
            <div class="d-flex align-items-center gap-2 mb-2">
                <?php if (session('anh_dai_dien')): ?>
                    <img
                        src="<?= base_url('uploads/tai_khoan/' . session('anh_dai_dien')) ?>"
                        alt="<?= esc(session('ho_ten')) ?>"
                        class="rounded-circle object-fit-cover border border-secondary"
                        width="38"
                        height="38"
                    >
                <?php else: ?>
                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                         style="width: 38px; height: 38px; flex-shrink: 0;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                <?php endif; ?>
                <div class="min-w-0">
                    <div class="small text-light fw-semibold text-truncate"><?= esc(session('ho_ten')) ?></div>
                    <span class="badge <?= session('vai_tro') === 'admin' ? 'bg-danger' : 'bg-secondary' ?>">
                        <?= session('vai_tro') === 'admin' ? 'Admin' : 'User' ?>
                    </span>
                </div>
            </div>
            <form method="post" action="<?= site_url('logout') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-light w-100">
                    <i class="bi bi-box-arrow-left me-1"></i> Đăng xuất
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content p-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i>
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php $errors = session()->getFlashdata('errors'); ?>
        <?php if (!empty($errors) && is_array($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Vui lòng kiểm tra lại:</strong>
                <ul class="mb-0 mt-1">
                    <?php foreach ($errors as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>
</div>

<div class="modal fade" id="modalXacNhanXoa" tabindex="-1" aria-labelledby="modalXacNhanXoaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5m.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                        </svg>
                    </span>
                    <h5 class="modal-title fw-bold mb-0" id="modalXacNhanXoaLabel">Xác nhận xóa</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body pt-3">
                <p id="noi-dung-xac-nhan-xoa" class="mb-0 text-secondary">
                    Bạn có chắc chắn muốn xóa dữ liệu này không?
                </p>
            </div>
            <div class="modal-footer border-0 pt-2">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
                <button type="button" id="btn-xac-nhan-xoa" class="btn btn-danger">Xác nhận xóa</button>
            </div>
        </div>
    </div>
</div>

    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/ajax-filter.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>