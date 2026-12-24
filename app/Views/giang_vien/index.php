<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold">Quản lý Giảng viên</h4>
        <p class="text-muted mb-0">Danh sách giảng viên, cố vấn lớp hành chính và phân công giảng dạy</p>
    </div>
    <?php if (session('vai_tro') === 'admin'): ?>
        <div class="d-flex gap-2">
            <a href="<?= site_url('giang-vien/thung-rac') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-trash me-1"></i> Thùng rác
                <?php if (!empty($soDaXoa)): ?>
                    <span class="badge bg-danger ms-1"><?= (int) $soDaXoa ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= site_url('giang-vien/them') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Thêm giảng viên
            </a>
        </div>
    <?php endif; ?>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form id="form-loc-giang-vien" method="get" action="<?= site_url('giang-vien') ?>" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Tìm theo mã GV, họ tên, email, khoa..."
                    value="<?= esc($tuKhoa) ?>"
                >
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-search me-1"></i> Tìm kiếm
                </button>
                <button type="button" id="btn-xoa-loc" class="btn btn-outline-secondary <?= $tuKhoa === '' ? 'd-none' : '' ?>">
                    Xóa lọc
                </button>
            </div>
            <div class="col-12">
                <small id="trang-thai-loc" class="text-muted">
                    Hiển thị <strong><?= count($dsGiangVien) ?></strong> giảng viên
                </small>
            </div>
        </form>
    </div>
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
                        <th>Giới tính</th>
                        <th>Liên hệ</th>
                        <th>Khoa / Chuyên môn</th>
                        <th class="text-center">Phân công</th>
                        <th>Trạng thái</th>
                        <?php if (session('vai_tro') === 'admin'): ?>
                            <th class="text-end pe-3">Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody id="tbody-giang-vien">
                    <?php if (empty($dsGiangVien)): ?>
                        <tr>
                            <td colspan="<?= session('vai_tro') === 'admin' ? 9 : 8 ?>" class="text-center text-muted py-4">
                                Không tìm thấy giảng viên nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dsGiangVien as $index => $gv): ?>
                            <?php
                            $badgeClass = match ($gv['trang_thai']) {
                                'Đang công tác' => 'bg-success',
                                'Nghỉ phép'     => 'bg-warning text-dark',
                                default         => 'bg-secondary',
                            };
                            ?>
                            <tr>
                                <td class="ps-3"><?= $index + 1 ?></td>
                                <td><span class="fw-semibold text-primary"><?= esc($gv['ma_giang_vien']) ?></span></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($gv['hoc_vi'] . ' ' . $gv['ho_ten']) ?></div>
                                </td>
                                <td><?= esc($gv['gioi_tinh']) ?></td>
                                <td>
                                    <div><?= esc($gv['email']) ?></div>
                                    <small class="text-muted"><?= esc($gv['so_dien_thoai'] ?? '—') ?></small>
                                </td>
                                <td>
                                    <div><?= esc($gv['khoa']) ?></div>
                                    <small class="text-muted"><?= esc($gv['chuyen_mon'] ?? '—') ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info text-dark"><?= (int) $gv['so_lop_co_van'] ?> lớp HC</span>
                                    <span class="badge bg-primary"><?= (int) $gv['so_lop_hoc_phan'] ?> lớp HP</span>
                                </td>
                                <td>
                                    <span class="badge <?= $badgeClass ?>"><?= esc($gv['trang_thai']) ?></span>
                                </td>
                                <?php if (session('vai_tro') === 'admin'): ?>
                                    <td class="text-end pe-3">
                                        <a href="<?= site_url('giang-vien/sua/' . $gv['id']) ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i> Sửa
                                        </a>
                                        <form method="post" action="<?= site_url('giang-vien/xoa/' . $gv['id']) ?>" class="d-inline" data-confirm="Chuyển giảng viên này vào thùng rác? Bạn vẫn có thể khôi phục lại sau.">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Xóa
                                            </button>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const suaBaseUrl = <?= json_encode(site_url('giang-vien/sua/')) ?>;
    const xoaBaseUrl = <?= json_encode(site_url('giang-vien/xoa/')) ?>;
    const isAdminInit = <?= session('vai_tro') === 'admin' ? 'true' : 'false' ?>;

    khoiTaoLocAjax({
        formId: 'form-loc-giang-vien',
        tbodyId: 'tbody-giang-vien',
        clearBtnId: 'btn-xoa-loc',
        statusId: 'trang-thai-loc',
        apiUrl: <?= json_encode(site_url('giang-vien/tim-kiem')) ?>,
        colCount: isAdminInit ? 9 : 8,
        emptyText: 'Không tìm thấy giảng viên nào.',
        unitLabel: 'giảng viên',
        renderRow: (gv, index, res) => {
            const badgeClass = gv.trang_thai === 'Đang công tác'
                ? 'bg-success'
                : (gv.trang_thai === 'Nghỉ phép' ? 'bg-warning text-dark' : 'bg-secondary');

            const thaoTacHtml = res.isAdmin
                ? `<td class="text-end pe-3">
                       <a href="${suaBaseUrl + gv.id}" class="btn btn-sm btn-outline-warning">
                           <i class="bi bi-pencil"></i> Sửa
                       </a>
                       ${taoFormXoa(xoaBaseUrl + gv.id, 'Chuyển giảng viên này vào thùng rác? Bạn vẫn có thể khôi phục lại sau.')}
                   </td>`
                : '';

            return `
                <tr>
                    <td class="ps-3">${index + 1}</td>
                    <td><span class="fw-semibold text-primary">${escapeHtml(gv.ma_giang_vien)}</span></td>
                    <td><div class="fw-semibold">${escapeHtml((gv.hoc_vi || '') + ' ' + gv.ho_ten)}</div></td>
                    <td>${escapeHtml(gv.gioi_tinh)}</td>
                    <td>
                        <div>${escapeHtml(gv.email)}</div>
                        <small class="text-muted">${escapeHtml(gv.so_dien_thoai || '—')}</small>
                    </td>
                    <td>
                        <div>${escapeHtml(gv.khoa)}</div>
                        <small class="text-muted">${escapeHtml(gv.chuyen_mon || '—')}</small>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-info text-dark">${Number(gv.so_lop_co_van || 0)} lớp HC</span>
                        <span class="badge bg-primary">${Number(gv.so_lop_hoc_phan || 0)} lớp HP</span>
                    </td>
                    <td><span class="badge ${badgeClass}">${escapeHtml(gv.trang_thai)}</span></td>
                    ${thaoTacHtml}
                </tr>
            `;
        }
    });
});
</script>
<?= $this->endSection() ?>