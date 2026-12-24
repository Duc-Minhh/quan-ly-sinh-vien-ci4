<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><?= esc($title) ?></h4>
    <a href="<?= site_url('sinh-vien') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mã sinh viên <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="ma_sinh_vien"
                        class="form-control"
                        placeholder="VD: SV210004"
                        value="<?= esc(old('ma_sinh_vien', $sv['ma_sinh_vien'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="ho_ten"
                        class="form-control"
                        placeholder="VD: Phạm Thị Mai"
                        value="<?= esc(old('ho_ten', $sv['ho_ten'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Giới tính <span class="text-danger">*</span></label>
                    <?php $gioiTinh = old('gioi_tinh', $sv['gioi_tinh'] ?? 'Nam'); ?>
                    <select name="gioi_tinh" class="form-select" required>
                        <?php foreach (['Nam', 'Nữ', 'Khác'] as $item): ?>
                            <option value="<?= $item ?>" <?= $gioiTinh === $item ? 'selected' : '' ?>>
                                <?= $item ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Ngày sinh <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        name="ngay_sinh"
                        class="form-control"
                        value="<?= esc(old('ngay_sinh', $sv['ngay_sinh'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="VD: mai.pt@sv.edu.vn"
                        value="<?= esc(old('email', $sv['email'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Số điện thoại</label>
                    <input
                        type="text"
                        name="so_dien_thoai"
                        class="form-control"
                        placeholder="VD: 0912345678"
                        value="<?= esc(old('so_dien_thoai', $sv['so_dien_thoai'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Lớp hành chính</label>
                    <?php $lopChon = (string) old('id_lop_hanh_chinh', $sv['id_lop_hanh_chinh'] ?? ''); ?>
                    <select name="id_lop_hanh_chinh" class="form-select">
                        <option value="">-- Chưa xếp lớp --</option>
                        <?php foreach ($dsLop as $lop): ?>
                            <option value="<?= $lop['id'] ?>" <?= $lopChon === (string) $lop['id'] ? 'selected' : '' ?>>
                                <?= esc($lop['ma_lop'] . ' — ' . $lop['ten_lop']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Trạng thái học tập <span class="text-danger">*</span></label>
                    <?php $trangThai = old('trang_thai', $sv['trang_thai'] ?? 'Đang học'); ?>
                    <select name="trang_thai" class="form-select" required>
                        <?php foreach (['Đang học', 'Bảo lưu', 'Đã tốt nghiệp', 'Thôi học'] as $item): ?>
                            <option value="<?= $item ?>" <?= $trangThai === $item ? 'selected' : '' ?>>
                                <?= $item ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Địa chỉ</label>
                    <input
                        type="text"
                        name="dia_chi"
                        class="form-control"
                        placeholder="VD: Cầu Giấy, Hà Nội"
                        value="<?= esc(old('dia_chi', $sv['dia_chi'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Ảnh đại diện</label>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <img
                            id="preview-anh"
                            src="<?= !empty($sv['anh_dai_dien']) ? base_url('uploads/sinh_vien/' . $sv['anh_dai_dien']) : '' ?>"
                            alt="Ảnh đại diện sinh viên"
                            class="rounded-circle object-fit-cover border <?= empty($sv['anh_dai_dien']) ? 'd-none' : '' ?>"
                            width="72"
                            height="72"
                        >
                        <div class="flex-grow-1">
                            <input
                                type="file"
                                id="input-anh"
                                name="anh_dai_dien"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            >
                            <div class="form-text">Chấp nhận định dạng JPG, JPEG, PNG, WEBP. Dung lượng tối đa 2 MB.</div>
                            <?php if (!empty($sv['anh_dai_dien'])): ?>
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="xoa_anh" value="1" id="xoa_anh">
                                    <label class="form-check-label small text-danger" for="xoa_anh">
                                        Xóa ảnh đại diện hiện tại
                                    </label>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> <?= $sv ? 'Cập nhật' : 'Lưu sinh viên' ?>
                </button>
                <a href="<?= site_url('sinh-vien') ?>" class="btn btn-light border">Hủy</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('input-anh')?.addEventListener('change', function (e) {
    const file = e.target.files?.[0];
    const preview = document.getElementById('preview-anh');
    if (!file || !preview) return;
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('d-none');
});
</script>
<?= $this->endSection() ?>