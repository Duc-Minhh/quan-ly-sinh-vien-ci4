<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><?= esc($title) ?></h4>
    <a href="<?= site_url('lop-hoc-phan') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form method="post" action="<?= esc($action) ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mã lớp học phần <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="ma_lop_hp"
                        class="form-control"
                        placeholder="VD: IT102-HK224-N03"
                        value="<?= esc(old('ma_lop_hp', $lopHp['ma_lop_hp'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Học kỳ <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="hoc_ky"
                        class="form-control"
                        placeholder="VD: HK2 2024-2025"
                        value="<?= esc(old('hoc_ky', $lopHp['hoc_ky'] ?? 'HK1 2024-2025')) ?>"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                    <?php $trangThai = old('trang_thai', $lopHp['trang_thai'] ?? 'Đang mở'); ?>
                    <select name="trang_thai" class="form-select" required>
                        <?php foreach (['Đang mở', 'Đang học', 'Đã kết thúc', 'Hủy'] as $item): ?>
                            <option value="<?= $item ?>" <?= $trangThai === $item ? 'selected' : '' ?>>
                                <?= $item ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Môn học <span class="text-danger">*</span></label>
                    <?php $monChon = (string) old('id_mon_hoc', $lopHp['id_mon_hoc'] ?? ''); ?>
                    <select name="id_mon_hoc" class="form-select" required>
                        <option value="">-- Chọn môn học --</option>
                        <?php foreach ($dsMonHoc as $mh): ?>
                            <option value="<?= $mh['id'] ?>" <?= $monChon === (string) $mh['id'] ? 'selected' : '' ?>>
                                <?= esc($mh['ma_mon_hoc'] . ' — ' . $mh['ten_mon_hoc'] . ' (' . $mh['so_tin_chi'] . ' TC)') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Giảng viên giảng dạy</label>
                    <?php $gvChon = (string) old('id_giang_vien', $lopHp['id_giang_vien'] ?? ''); ?>
                    <select name="id_giang_vien" class="form-select">
                        <option value="">-- Chưa phân công giảng viên --</option>
                        <?php foreach ($dsGiangVien as $gv): ?>
                            <option value="<?= $gv['id'] ?>" <?= $gvChon === (string) $gv['id'] ? 'selected' : '' ?>>
                                <?= esc($gv['ma_giang_vien'] . ' — ' . $gv['hoc_vi'] . ' ' . $gv['ho_ten']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Phòng học</label>
                    <input
                        type="text"
                        name="phong_hoc"
                        class="form-control"
                        placeholder="VD: A201"
                        value="<?= esc(old('phong_hoc', $lopHp['phong_hoc'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">Lịch học</label>
                    <input
                        type="text"
                        name="lich_hoc"
                        class="form-control"
                        placeholder="VD: Thứ 2 (Tiết 1-3)"
                        value="<?= esc(old('lich_hoc', $lopHp['lich_hoc'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Sĩ số tối đa <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        name="si_so_toi_da"
                        class="form-control"
                        min="1"
                        max="500"
                        value="<?= esc(old('si_so_toi_da', $lopHp['si_so_toi_da'] ?? 60)) ?>"
                        required
                    >
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> <?= $lopHp ? 'Cập nhật' : 'Lưu lớp học phần' ?>
                </button>
                <a href="<?= site_url('lop-hoc-phan') ?>" class="btn btn-light border">Hủy</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>