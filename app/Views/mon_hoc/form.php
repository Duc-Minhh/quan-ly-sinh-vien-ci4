<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><?= esc($title) ?></h4>
    <a href="<?= site_url('mon-hoc') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form method="post" action="<?= esc($action) ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mã môn học <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="ma_mon_hoc"
                        class="form-control"
                        placeholder="VD: IT301"
                        value="<?= esc(old('ma_mon_hoc', $monHoc['ma_mon_hoc'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-8">
                    <label class="form-label fw-semibold">Tên môn học <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="ten_mon_hoc"
                        class="form-control"
                        placeholder="VD: Mạng máy tính"
                        value="<?= esc(old('ten_mon_hoc', $monHoc['ten_mon_hoc'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Số tín chỉ <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        name="so_tin_chi"
                        class="form-control"
                        min="1"
                        max="15"
                        value="<?= esc(old('so_tin_chi', $monHoc['so_tin_chi'] ?? 3)) ?>"
                        required
                    >
                </div>

                <div class="col-md-8">
                    <label class="form-label fw-semibold">Khoa phụ trách <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="khoa"
                        class="form-control"
                        placeholder="VD: Khoa Công nghệ thông tin"
                        value="<?= esc(old('khoa', $monHoc['khoa'] ?? '')) ?>"
                        required
                    >
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> <?= $monHoc ? 'Cập nhật' : 'Lưu môn học' ?>
                </button>
                <a href="<?= site_url('mon-hoc') ?>" class="btn btn-light border">Hủy</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>