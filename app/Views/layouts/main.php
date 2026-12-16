<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sinh viên</title>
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
    <!-- ==================== SIDEBAR (MENU TRÁI) ==================== -->
    <aside class="sidebar p-3 text-white d-flex flex-column">
        <a href="<?= site_url('giang-vien') ?>" class="text-white text-decoration-none mb-4 d-flex align-items-center gap-2">
            <i class="bi bi-mortarboard-fill fs-4 text-primary"></i>
            <span class="fs-5 fw-bold">QL Sinh Viên</span>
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
        </ul>
    </aside>

    <!-- ==================== NỘI DUNG CHÍNH BÊN PHẢI ==================== -->
    <main class="main-content p-4">
        <!-- Vùng hiển thị thông báo thành công -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i>
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Vùng hiển thị thông báo lỗi chung -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Vùng hiển thị danh sách lỗi Validation (nếu nhập form sai) -->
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

        <!-- CHỖ NÀY SẼ NHẬN NỘI DUNG RIÊNG CỦA TỪNG TRANG CON -->
        <?= $this->renderSection('content') ?>
    </main>
</div>
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>