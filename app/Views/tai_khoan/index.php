<?php
$currentUserId = (int) session('user_id');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold">Quản lý Tài khoản</h4>
        <p class="text-muted mb-0">Quản lý người dùng hệ thống, phân quyền Admin / User và trạng thái hoạt động</p>
    </div>
    <a href="<?= site_url('tai-khoan/them') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Thêm tài khoản
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form id="form-loc-tai-khoan" method="get" action="<?= site_url('tai-khoan') ?>" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Tìm theo tên đăng nhập, họ tên..."
                    value="<?= esc($boLoc['q'] ?? '') ?>"
                >
            </div>

            <div class="col-md-3">
                <select name="vai_tro" class="form-select">
                    <option value="">-- Tất cả vai trò --</option>
                    <option value="admin" <?= ($boLoc['vai_tro'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="user" <?= ($boLoc['vai_tro'] ?? '') === 'user' ? 'selected' : '' ?>>User</option>
                </select>
            </div>

            <div class="col-md-3">
                <select name="trang_thai" class="form-select">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="1" <?= ($boLoc['trang_thai'] ?? '') === '1' ? 'selected' : '' ?>>Đang hoạt động</option>
                    <option value="0" <?= ($boLoc['trang_thai'] ?? '') === '0' ? 'selected' : '' ?>>Đã khóa</option>
                </select>
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-funnel me-1"></i> Lọc
                </button>
                <button type="button" id="btn-xoa-loc" class="btn btn-outline-secondary <?= (($boLoc['q'] ?? '') === '' && ($boLoc['vai_tro'] ?? '') === '' && ($boLoc['trang_thai'] ?? '') === '') ? 'd-none' : '' ?>">
                    Xóa lọc
                </button>
            </div>

            <div class="col-12">
                <small id="trang-thai-loc" class="text-muted">
                    Hiển thị <strong><?= count($dsTaiKhoan) ?></strong> tài khoản
                </small>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Tài khoản</th>
                        <th>Tên đăng nhập</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th class="text-end pe-3">Thao tác</th>
                    </tr>
                </thead>
                <tbody id="tbody-tai-khoan">
                    <?php if (empty($dsTaiKhoan)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Không tìm thấy tài khoản nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dsTaiKhoan as $index => $tk): ?>
                            <?php $laChinhMinh = (int) $tk['id'] === $currentUserId; ?>
                            <tr>
                                <td class="ps-3"><?= $index + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (!empty($tk['anh_dai_dien'])): ?>
                                            <img
                                                src="<?= base_url('uploads/tai_khoan/' . $tk['anh_dai_dien']) ?>"
                                                alt="<?= esc($tk['ho_ten']) ?>"
                                                class="rounded-circle object-fit-cover border"
                                                width="40"
                                                height="40"
                                            >
                                        <?php else: ?>
                                            <div class="rounded-circle bg-secondary-subtle text-secondary fw-bold d-flex align-items-center justify-content-center border"
                                                 style="width: 40px; height: 40px; flex-shrink: 0;">
                                                <i class="bi bi-person-fill"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-semibold">
                                                <?= esc($tk['ho_ten']) ?>
                                                <?php if ($laChinhMinh): ?>
                                                    <span class="badge bg-info text-dark ms-1">Bạn</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td><code class="fw-semibold text-primary"><?= esc($tk['ten_dang_nhap']) ?></code></td>
                                <td>
                                    <span class="badge <?= $tk['vai_tro'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?>">
                                        <?= $tk['vai_tro'] === 'admin' ? 'Admin' : 'User' ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?= (int) $tk['trang_thai'] === 1 ? 'bg-success' : 'bg-dark' ?>">
                                        <?= (int) $tk['trang_thai'] === 1 ? 'Hoạt động' : 'Bị khóa' ?>
                                    </span>
                                </td>
                                <td class="small text-muted">
                                    <?= !empty($tk['ngay_tao']) ? date('d/m/Y H:i', strtotime($tk['ngay_tao'])) : '—' ?>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="<?= site_url('tai-khoan/sua/' . $tk['id']) ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i> Sửa
                                    </a>
                                    <?php if (!$laChinhMinh): ?>
                                        <form method="post" action="<?= site_url('tai-khoan/xoa/' . $tk['id']) ?>" class="d-inline" data-confirm="Bạn chắc chắn muốn xóa tài khoản này?">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Xóa
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Không thể tự xóa tài khoản đang đăng nhập">
                                            <i class="bi bi-trash"></i> Xóa
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const suaBaseUrl = <?= json_encode(site_url('tai-khoan/sua/')) ?>;
    const xoaBaseUrl = <?= json_encode(site_url('tai-khoan/xoa/')) ?>;

    khoiTaoLocAjax({
        formId: 'form-loc-tai-khoan',
        tbodyId: 'tbody-tai-khoan',
        clearBtnId: 'btn-xoa-loc',
        statusId: 'trang-thai-loc',
        apiUrl: <?= json_encode(site_url('tai-khoan/tim-kiem')) ?>,
        colCount: 7,
        emptyText: 'Không tìm thấy tài khoản nào.',
        unitLabel: 'tài khoản',
        renderRow: (tk, index, res) => {
            const laChinhMinh = Number(tk.id) === Number(res.currentUserId);
            const avatarHtml = tk.anh_url
                ? `<img src="${escapeHtml(tk.anh_url)}" alt="${escapeHtml(tk.ho_ten)}" class="rounded-circle object-fit-cover border" width="40" height="40">`
                : `<div class="rounded-circle bg-secondary-subtle text-secondary fw-bold d-flex align-items-center justify-content-center border" style="width: 40px; height: 40px; flex-shrink: 0;"><i class="bi bi-person-fill"></i></div>`;

            const roleBadge = tk.vai_tro === 'admin'
                ? '<span class="badge bg-danger">Admin</span>'
                : '<span class="badge bg-secondary">User</span>';

            const statusBadge = Number(tk.trang_thai) === 1
                ? '<span class="badge bg-success">Hoạt động</span>'
                : '<span class="badge bg-dark">Bị khóa</span>';

            const xoaHtml = laChinhMinh
                ? `<button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Không thể tự xóa tài khoản đang đăng nhập"><i class="bi bi-trash"></i> Xóa</button>`
                : taoFormXoa(xoaBaseUrl + tk.id, 'Bạn chắc chắn muốn xóa tài khoản này?');

            return `
                <tr>
                    <td class="ps-3">${index + 1}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            ${avatarHtml}
                            <div class="fw-semibold">
                                ${escapeHtml(tk.ho_ten)}
                                ${laChinhMinh ? '<span class="badge bg-info text-dark ms-1">Bạn</span>' : ''}
                            </div>
                        </div>
                    </td>
                    <td><code class="fw-semibold text-primary">${escapeHtml(tk.ten_dang_nhap)}</code></td>
                    <td>${roleBadge}</td>
                    <td>${statusBadge}</td>
                    <td class="small text-muted">${formatDateTimeVN(tk.ngay_tao)}</td>
                    <td class="text-end pe-3">
                        <a href="${suaBaseUrl + tk.id}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil"></i> Sửa
                        </a>
                        ${xoaHtml}
                    </td>
                </tr>
            `;
        }
    });
});
</script>
<?= $this->endSection() ?>
