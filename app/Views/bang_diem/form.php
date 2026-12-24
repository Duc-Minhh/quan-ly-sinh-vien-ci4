<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><?= esc($title) ?></h4>
    <a href="<?= site_url('bang-diem') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Quay lại bảng điểm
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form method="post" action="<?= esc($action) ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Sinh viên <span class="text-danger">*</span></label>
                    <?php $svChon = (string) old('id_sinh_vien', $bd['id_sinh_vien'] ?? ''); ?>
                    <select name="id_sinh_vien" class="form-select" required>
                        <option value="">-- Chọn sinh viên --</option>
                        <?php foreach ($dsSinhVien as $sv): ?>
                            <option value="<?= $sv['id'] ?>" <?= $svChon === (string) $sv['id'] ? 'selected' : '' ?>>
                                <?= esc($sv['ma_sinh_vien'] . ' — ' . $sv['ho_ten']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Lớp học phần <span class="text-danger">*</span></label>
                    <?php $lhpChon = (string) old('id_lop_hoc_phan', $bd['id_lop_hoc_phan'] ?? ''); ?>
                    <select name="id_lop_hoc_phan" class="form-select" required>
                        <option value="">-- Chọn lớp học phần --</option>
                        <?php foreach ($dsLopHp as $lhp): ?>
                            <option value="<?= $lhp['id'] ?>" <?= $lhpChon === (string) $lhp['id'] ? 'selected' : '' ?>>
                                <?= esc($lhp['ma_lop_hp'] . ' — ' . $lhp['ten_mon_hoc'] . ' (' . $lhp['hoc_ky'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <div class="alert alert-info py-2 mb-0 small">
                        <i class="bi bi-info-circle me-1"></i>
                        Nếu chỉ mới <strong>đăng ký học phần</strong>, bạn có thể để trống 3 ô điểm.
                        Khi nhập đủ cả 3 điểm (0–10), hệ thống sẽ <strong>tự tính Tổng kết (10% – 30% – 60%), Điểm chữ, Hệ 4.0, Trạng thái Đạt/Không đạt và cập nhật GPA tích lũy</strong>.
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Điểm chuyên cần (10%)</label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        max="10"
                        name="diem_chuyen_can"
                        class="form-control"
                        placeholder="0.00 - 10.00"
                        value="<?= esc(old('diem_chuyen_can', $bd['diem_chuyen_can'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Điểm giữa kỳ (30%)</label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        max="10"
                        name="diem_giua_ky"
                        class="form-control"
                        placeholder="0.00 - 10.00"
                        value="<?= esc(old('diem_giua_ky', $bd['diem_giua_ky'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Điểm cuối kỳ (60%)</label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        max="10"
                        name="diem_cuoi_ky"
                        class="form-control"
                        placeholder="0.00 - 10.00"
                        value="<?= esc(old('diem_cuoi_ky', $bd['diem_cuoi_ky'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tình trạng đăng ký</label>
                    <?php $trangThai = old('trang_thai', $bd['trang_thai'] ?? 'Đang học'); ?>
                    <select name="trang_thai" class="form-select">
                        <option value="Đang học" <?= $trangThai !== 'Đã hủy' ? 'selected' : '' ?>>
                            Bình thường (tự tính Đạt/Không đạt)
                        </option>
                        <option value="Đã hủy" <?= $trangThai === 'Đã hủy' ? 'selected' : '' ?>>
                            Đã hủy học phần
                        </option>
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> <?= $bd ? 'Cập nhật điểm' : 'Lưu đăng ký / điểm' ?>
                </button>
                <a href="<?= site_url('bang-diem') ?>" class="btn btn-light border">Hủy</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>