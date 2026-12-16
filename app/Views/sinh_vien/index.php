<?php
/**
 * @var array $boLoc
 * @var array $dsLop
 * @var array $dsSinhVien
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold">Quản lý Sinh viên</h4>
        <p class="text-muted mb-0">Hồ sơ sinh viên, lớp hành chính, cố vấn học tập và GPA tích lũy</p>
    </div>
    <a href="<?= site_url('sinh-vien/them') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Thêm sinh viên
    </a>
</div>

<!-- Thanh tìm kiếm & lọc nhiều tiêu chí -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="get" action="<?= site_url('sinh-vien') ?>" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Tìm theo mã SV, họ tên, email, SĐT..."
                    value="<?= esc($boLoc['q'] ?? '') ?>"
                >
            </div>

            <div class="col-md-3">
                <select name="id_lop_hanh_chinh" class="form-select">
                    <option value="">-- Tất cả lớp hành chính --</option>
                    <?php foreach ($dsLop as $lop): ?>
                        <option value="<?= $lop['id'] ?>" <?= (string) ($boLoc['id_lop_hanh_chinh'] ?? '') === (string) $lop['id'] ? 'selected' : '' ?>>
                            <?= esc($lop['ma_lop'] . ' — ' . $lop['ten_lop']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <select name="trang_thai" class="form-select">
                    <option value="">-- Trạng thái --</option>
                    <?php foreach (['Đang học', 'Bảo lưu', 'Đã tốt nghiệp', 'Thôi học'] as $tt): ?>
                        <option value="<?= $tt ?>" <?= ($boLoc['trang_thai'] ?? '') === $tt ? 'selected' : '' ?>>
                            <?= $tt ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-funnel me-1"></i> Lọc
                </button>
                <?php if (($boLoc['q'] ?? '') !== '' || ($boLoc['id_lop_hanh_chinh'] ?? '') !== '' || ($boLoc['trang_thai'] ?? '') !== ''): ?>
                    <a href="<?= site_url('sinh-vien') ?>" class="btn btn-outline-secondary">Xóa lọc</a>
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
                        <th>Mã SV</th>
                        <th>Họ và tên</th>
                        <th>Liên hệ</th>
                        <th>Lớp hành chính / Cố vấn</th>
                        <th class="text-center">GPA (Hệ 4)</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-3">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dsSinhVien)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Không tìm thấy sinh viên nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dsSinhVien as $index => $sv): ?>
                            <?php
                            $gpa = (float) $sv['diem_tb_tich_luy'];
                            $gpaBadge = $gpa >= 3.20 ? 'bg-success' : ($gpa >= 2.00 ? 'bg-primary' : 'bg-danger');
                            $statusBadge = match ($sv['trang_thai']) {
                                'Đang học'      => 'bg-success',
                                'Bảo lưu'       => 'bg-warning text-dark',
                                'Đã tốt nghiệp' => 'bg-primary',
                                default         => 'bg-danger',
                            };
                            ?>
                            <tr>
                                <td class="ps-3"><?= $index + 1 ?></td>
                                <td><span class="fw-semibold text-primary"><?= esc($sv['ma_sinh_vien']) ?></span></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($sv['ho_ten']) ?></div>
                                    <small class="text-muted">
                                        <?= esc($sv['gioi_tinh']) ?> •
                                        <?= !empty($sv['ngay_sinh']) ? date('d/m/Y', strtotime($sv['ngay_sinh'])) : '—' ?>
                                    </small>
                                </td>
                                <td>
                                    <div><?= esc($sv['email']) ?></div>
                                    <small class="text-muted"><?= esc($sv['so_dien_thoai'] ?? '—') ?></small>
                                </td>
                                <td>
                                    <?php if (!empty($sv['ma_lop'])): ?>
                                        <span class="badge bg-light text-dark border fw-semibold"><?= esc($sv['ma_lop']) ?></span>
                                        <div class="small text-muted mt-1">
                                            CVHT: <?= !empty($sv['ten_co_van']) ? esc($sv['hoc_vi_co_van'] . ' ' . $sv['ten_co_van']) : 'Chưa phân công' ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">Chưa xếp lớp</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= $gpaBadge ?> fs-6"><?= number_format($gpa, 2) ?></span>
                                </td>
                                <td>
                                    <span class="badge <?= $statusBadge ?>"><?= esc($sv['trang_thai']) ?></span>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="<?= site_url('sinh-vien/sua/' . $sv['id']) ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i> Sửa
                                    </a>
                                    <form method="post" action="<?= site_url('sinh-vien/xoa/' . $sv['id']) ?>" class="d-inline" onsubmit="return confirm('Xóa sinh viên sẽ xóa luôn toàn bộ bảng điểm của sinh viên này. Bạn chắc chắn?')">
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