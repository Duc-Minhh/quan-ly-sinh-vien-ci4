<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><?= esc($title) ?></h4>
    <a href="<?= site_url('giang-vien') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form method="post" action="<?= esc($action) ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mã giảng viên <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="ma_giang_vien"
                        class="form-control"
                        placeholder="VD: GV004"
                        value="<?= esc(old('ma_giang_vien', $gv['ma_giang_vien'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="ho_ten"
                        class="form-control"
                        placeholder="VD: Nguyễn Văn A"
                        value="<?= esc(old('ho_ten', $gv['ho_ten'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Học vị <span class="text-danger">*</span></label>
                    <?php $hocVi = old('hoc_vi', $gv['hoc_vi'] ?? 'ThS.'); ?>
                    <select name="hoc_vi" class="form-select" required>
                        <?php foreach (['ThS.', 'TS.', 'PGS.TS.', 'GS.TS.'] as $item): ?>
                            <option value="<?= $item ?>" <?= $hocVi === $item ? 'selected' : '' ?>>
                                <?= $item ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Giới tính <span class="text-danger">*</span></label>
                    <?php $gioiTinh = old('gioi_tinh', $gv['gioi_tinh'] ?? 'Nam'); ?>
                    <select name="gioi_tinh" class="form-select" required>
                        <?php foreach (['Nam', 'Nữ', 'Khác'] as $item): ?>
                            <option value="<?= $item ?>" <?= $gioiTinh === $item ? 'selected' : '' ?>>
                                <?= $item ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="VD: ten.gv@edu.vn"
                        value="<?= esc(old('email', $gv['email'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Số điện thoại</label>
                    <input
                        type="text"
                        name="so_dien_thoai"
                        class="form-control"
                        placeholder="VD: 0901234567"
                        value="<?= esc(old('so_dien_thoai', $gv['so_dien_thoai'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">Khoa <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="khoa"
                        class="form-control"
                        placeholder="VD: Khoa Công nghệ thông tin"
                        value="<?= esc(old('khoa', $gv['khoa'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Chuyên môn</label>
                    <input
                        type="text"
                        name="chuyen_mon"
                        class="form-control"
                        placeholder="VD: Trí tuệ nhân tạo"
                        value="<?= esc(old('chuyen_mon', $gv['chuyen_mon'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                    <?php $trangThai = old('trang_thai', $gv['trang_thai'] ?? 'Đang công tác'); ?>
                    <select name="trang_thai" class="form-select" required>
                        <?php foreach (['Đang công tác', 'Nghỉ phép', 'Đã nghỉ việc'] as $item): ?>
                            <option value="<?= $item ?>" <?= $trangThai === $item ? 'selected' : '' ?>>
                                <?= $item ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> <?= $gv ? 'Cập nhật' : 'Lưu giảng viên' ?>
                </button>
                <a href="<?= site_url('giang-vien') ?>" class="btn btn-light border">Hủy</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>