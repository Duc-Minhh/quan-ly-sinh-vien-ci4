<?php
/**
 * @var string     $title
 * @var string     $action
 * @var array|null $lop
 * @var array      $dsGiangVien
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><?= esc($title) ?></h4>
    <a href="<?= site_url('lop-hanh-chinh') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form method="post" action="<?= esc($action) ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mã lớp <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="ma_lop"
                        class="form-control"
                        placeholder="VD: CNTT-K23A"
                        value="<?= esc(old('ma_lop', $lop['ma_lop'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-8">
                    <label class="form-label fw-semibold">Tên lớp <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="ten_lop"
                        class="form-control"
                        placeholder="VD: Công nghệ thông tin K23A"
                        value="<?= esc(old('ten_lop', $lop['ten_lop'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Khoa <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="khoa"
                        class="form-control"
                        placeholder="VD: Khoa Công nghệ thông tin"
                        value="<?= esc(old('khoa', $lop['khoa'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Niên khóa <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="nien_khoa"
                        class="form-control"
                        placeholder="VD: 2026-2030"
                        value="<?= esc(old('nien_khoa', $lop['nien_khoa'] ?? '2026-2030')) ?>"
                        required
                    >
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Giảng viên cố vấn học tập</label>
                    <?php $coVanChon = (string) old('id_co_van', $lop['id_co_van'] ?? ''); ?>
                    <select name="id_co_van" class="form-select">
                        <option value="">-- Chưa phân công cố vấn --</option>
                        <?php foreach ($dsGiangVien as $gv): ?>
                            <option value="<?= $gv['id'] ?>" <?= $coVanChon === (string) $gv['id'] ? 'selected' : '' ?>>
                                <?= esc($gv['ma_giang_vien'] . ' — ' . $gv['hoc_vi'] . ' ' . $gv['ho_ten'] . ' (' . $gv['khoa'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> <?= $lop ? 'Cập nhật' : 'Lưu lớp hành chính' ?>
                </button>
                <a href="<?= site_url('lop-hanh-chinh') ?>" class="btn btn-light border">Hủy</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>