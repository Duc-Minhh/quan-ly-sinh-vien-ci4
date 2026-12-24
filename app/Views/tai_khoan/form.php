<?php
$laChinhMinh = $tk && (int) $tk['id'] === (int) session('user_id');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><?= esc($title) ?></h4>
    <a href="<?= site_url('tai-khoan') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tên đăng nhập <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="ten_dang_nhap"
                        class="form-control"
                        placeholder="VD: admin02, user_xem"
                        value="<?= esc(old('ten_dang_nhap', $tk['ten_dang_nhap'] ?? '')) ?>"
                        required
                    >
                    <div class="form-text">Chỉ gồm chữ cái, số, dấu <code>_</code> hoặc <code>-</code> (tối thiểu 3 ký tự).</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="ho_ten"
                        class="form-control"
                        placeholder="VD: Nguyễn Văn An"
                        value="<?= esc(old('ho_ten', $tk['ho_ten'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        <?= $tk ? 'Mật khẩu mới (để trống nếu không đổi)' : 'Mật khẩu' ?>
                        <?php if (!$tk): ?><span class="text-danger">*</span><?php endif; ?>
                    </label>
                    <input
                        type="password"
                        name="mat_khau"
                        class="form-control"
                        placeholder="<?= $tk ? 'Nhập mật khẩu mới nếu muốn đổi...' : 'Ít nhất 6 ký tự' ?>"
                        <?= $tk ? '' : 'required' ?>
                        minlength="6"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Xác nhận mật khẩu
                        <?php if (!$tk): ?><span class="text-danger">*</span><?php endif; ?>
                    </label>
                    <input
                        type="password"
                        name="xac_nhan_mat_khau"
                        class="form-control"
                        placeholder="Nhập lại mật khẩu"
                        <?= $tk ? '' : 'required' ?>
                        minlength="6"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Vai trò <span class="text-danger">*</span></label>
                    <?php $vaiTro = old('vai_tro', $tk['vai_tro'] ?? 'user'); ?>
                    <select name="vai_tro" class="form-select" required>
                        <option value="admin" <?= $vaiTro === 'admin' ? 'selected' : '' ?>>Admin (Toàn quyền)</option>
                        <option value="user" <?= $vaiTro === 'user' ? 'selected' : '' ?> <?= $laChinhMinh ? 'disabled' : '' ?>>User (Chỉ xem)</option>
                    </select>
                    <?php if ($laChinhMinh): ?>
                        <div class="form-text text-warning">Không thể tự hạ quyền tài khoản đang đăng nhập.</div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                    <?php $trangThai = (string) old('trang_thai', isset($tk['trang_thai']) ? (string) $tk['trang_thai'] : '1'); ?>
                    <select name="trang_thai" class="form-select" required>
                        <option value="1" <?= $trangThai === '1' ? 'selected' : '' ?>>Hoạt động</option>
                        <option value="0" <?= $trangThai === '0' ? 'selected' : '' ?> <?= $laChinhMinh ? 'disabled' : '' ?>>Bị khóa</option>
                    </select>
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Ảnh đại diện</label>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <img
                            id="preview-anh"
                            src="<?= !empty($tk['anh_dai_dien']) ? base_url('uploads/tai_khoan/' . $tk['anh_dai_dien']) : '' ?>"
                            alt="Xem trước ảnh đại diện"
                            class="rounded-circle object-fit-cover border <?= empty($tk['anh_dai_dien']) ? 'd-none' : '' ?>"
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
                            <?php if (!empty($tk['anh_dai_dien'])): ?>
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
                    <i class="bi bi-save me-1"></i> <?= $tk ? 'Cập nhật' : 'Lưu tài khoản' ?>
                </button>
                <a href="<?= site_url('tai-khoan') ?>" class="btn btn-light border">Hủy</a>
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
