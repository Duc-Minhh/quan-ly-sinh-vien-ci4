<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Thùng rác — Giảng viên</h4>
    <a href="<?= site_url('giang-vien') ?>" class="btn btn-outline-secondary">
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
                        <th>Mã GV</th>
                        <th>Họ và tên</th>
                        <th>Liên hệ</th>
                        <th>Khoa</th>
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
                        <?php foreach ($dsDaXoa as $index => $gv): ?>
                            <tr>
                                <td class="ps-3"><?= $index + 1 ?></td>
                                <td><span class="fw-semibold text-primary"><?= esc($gv['ma_giang_vien']) ?></span></td>
                                <td class="fw-semibold"><?= esc($gv['hoc_vi'] . ' ' . $gv['ho_ten']) ?></td>
                                <td>
                                    <div><?= esc($gv['email']) ?></div>
                                    <small class="text-muted"><?= esc($gv['so_dien_thoai'] ?? '—') ?></small>
                                </td>
                                <td><?= esc($gv['khoa']) ?></td>
                                <td class="small text-muted">
                                    <?= !empty($gv['deleted_at']) ? date('d/m/Y H:i', strtotime($gv['deleted_at'])) : '—' ?>
                                </td>
                                <td class="text-end pe-3">
                                    <form method="post" action="<?= site_url('giang-vien/khoi-phuc/' . $gv['id']) ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            Khôi phục
                                        </button>
                                    </form>
                                    <form method="post" action="<?= site_url('giang-vien/xoa-vinh-vien/' . $gv['id']) ?>" class="d-inline" data-confirm="Xóa vĩnh viễn giảng viên này khỏi database? Hành động này không thể hoàn tác!">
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
