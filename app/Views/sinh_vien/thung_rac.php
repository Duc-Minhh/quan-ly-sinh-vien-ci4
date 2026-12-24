<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Thùng rác — Sinh viên</h4>
    <a href="<?= site_url('sinh-vien') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
    </a>
</div>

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
                        <th>Lớp hành chính</th>
                        <th>Thời gian xóa</th>
                        <th class="text-end pe-3">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dsDaXoa)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Thùng rác trống.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dsDaXoa as $index => $sv): ?>
                            <tr>
                                <td class="ps-3"><?= $index + 1 ?></td>
                                <td><span class="fw-semibold text-primary"><?= esc($sv['ma_sinh_vien']) ?></span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (!empty($sv['anh_dai_dien'])): ?>
                                            <img
                                                src="<?= base_url('uploads/sinh_vien/' . $sv['anh_dai_dien']) ?>"
                                                alt="<?= esc($sv['ho_ten']) ?>"
                                                class="rounded-circle object-fit-cover border"
                                                width="38"
                                                height="38"
                                            >
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-semibold"><?= esc($sv['ho_ten']) ?></div>
                                            <small class="text-muted"><?= esc($sv['gioi_tinh']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div><?= esc($sv['email']) ?></div>
                                    <small class="text-muted"><?= esc($sv['so_dien_thoai'] ?? '—') ?></small>
                                </td>
                                <td>
                                    <?php if (!empty($sv['ma_lop'])): ?>
                                        <span class="badge bg-light text-dark border"><?= esc($sv['ma_lop']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">Chưa xếp lớp</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small text-muted">
                                    <?= !empty($sv['deleted_at']) ? date('d/m/Y H:i', strtotime($sv['deleted_at'])) : '—' ?>
                                </td>
                                <td class="text-end pe-3">
                                    <form method="post" action="<?= site_url('sinh-vien/khoi-phuc/' . $sv['id']) ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            Khôi phục
                                        </button>
                                    </form>
                                    <form method="post" action="<?= site_url('sinh-vien/xoa-vinh-vien/' . $sv['id']) ?>" class="d-inline" data-confirm="Xóa vĩnh viễn sinh viên này sẽ xóa luôn ảnh đại diện và toàn bộ bảng điểm của sinh viên. Hành động này không thể hoàn tác!">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Xóa vĩnh viễn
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
