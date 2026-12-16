<?php
/**
 * @var string $tuKhoa
 * @var array  $dsGiangVien
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold">Quản lý Giảng viên</h4>
        <p class="text-muted mb-0">Danh sách giảng viên, cố vấn lớp hành chính và phân công giảng dạy</p>
    </div>
    <a href="<?= site_url('giang-vien/them') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Thêm giảng viên
    </a>
</div>

<!-- Thanh tìm kiếm -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="get" action="<?= site_url('giang-vien') ?>" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Tìm theo mã GV, họ tên, email, khoa..."
                    value="<?= esc($tuKhoa) ?>"
                >
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-search me-1"></i> Tìm kiếm
                </button>
                <?php if ($tuKhoa !== ''): ?>
                    <a href="<?= site_url('giang-vien') ?>" class="btn btn-outline-secondary">Xóa lọc</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Bảng danh sách -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Mã GV</th>
                        <th>Họ và tên</th>
                        <th>Giới tính</th>
                        <th>Liên hệ</th>
                        <th>Khoa / Chuyên môn</th>
                        <th class="text-center">Phân công</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-3">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dsGiangVien)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Không tìm thấy giảng viên nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dsGiangVien as $index => $gv): ?>
                            <?php
                            $badgeClass = match ($gv['trang_thai']) {
                                'Đang công tác' => 'bg-success',
                                'Nghỉ phép'     => 'bg-warning text-dark',
                                default         => 'bg-secondary',
                            };
                            ?>
                            <tr>
                                <td class="ps-3"><?= $index + 1 ?></td>
                                <td><span class="fw-semibold text-primary"><?= esc($gv['ma_giang_vien']) ?></span></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($gv['hoc_vi'] . ' ' . $gv['ho_ten']) ?></div>
                                </td>
                                <td><?= esc($gv['gioi_tinh']) ?></td>
                                <td>
                                    <div><?= esc($gv['email']) ?></div>
                                    <small class="text-muted"><?= esc($gv['so_dien_thoai'] ?? '—') ?></small>
                                </td>
                                <td>
                                    <div><?= esc($gv['khoa']) ?></div>
                                    <small class="text-muted"><?= esc($gv['chuyen_mon'] ?? '—') ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info text-dark"><?= (int) $gv['so_lop_co_van'] ?> lớp HC</span>
                                    <span class="badge bg-primary"><?= (int) $gv['so_lop_hoc_phan'] ?> lớp HP</span>
                                </td>
                                <td>
                                    <span class="badge <?= $badgeClass ?>"><?= esc($gv['trang_thai']) ?></span>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="<?= site_url('giang-vien/sua/' . $gv['id']) ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i> Sửa
                                    </a>
                                    <form method="post" action="<?= site_url('giang-vien/xoa/' . $gv['id']) ?>" class="d-inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa giảng viên này?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Xóa
                                        </button>
                                    </form>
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