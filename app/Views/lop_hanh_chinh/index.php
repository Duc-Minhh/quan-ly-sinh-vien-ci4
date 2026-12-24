<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold">Quản lý Lớp hành chính</h4>
        <p class="text-muted mb-0">Danh sách lớp sinh hoạt, niên khóa và giảng viên cố vấn</p>
    </div>
    <?php if (session('vai_tro') === 'admin'): ?>
        <a href="<?= site_url('lop-hanh-chinh/them') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Thêm lớp hành chính
        </a>
    <?php endif; ?>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form id="form-loc-lop-hc" method="get" action="<?= site_url('lop-hanh-chinh') ?>" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Tìm theo mã lớp, tên lớp, khoa, niên khóa, tên cố vấn..."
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
                    Hiển thị <strong><?= count($dsLop) ?></strong> lớp hành chính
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
                        <th>Mã lớp</th>
                        <th>Tên lớp</th>
                        <th>Khoa</th>
                        <th>Niên khóa</th>
                        <th>Cố vấn học tập</th>
                        <th class="text-center">Sĩ số</th>
                        <?php if (session('vai_tro') === 'admin'): ?>
                            <th class="text-end pe-3">Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody id="tbody-lop-hc">
                    <?php if (empty($dsLop)): ?>
                        <tr>
                            <td colspan="<?= session('vai_tro') === 'admin' ? 8 : 7 ?>" class="text-center text-muted py-4">
                                Không tìm thấy lớp hành chính nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dsLop as $index => $lop): ?>
                            <tr>
                                <td class="ps-3"><?= $index + 1 ?></td>
                                <td><span class="fw-semibold text-primary"><?= esc($lop['ma_lop']) ?></span></td>
                                <td class="fw-semibold"><?= esc($lop['ten_lop']) ?></td>
                                <td><?= esc($lop['khoa']) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= esc($lop['nien_khoa']) ?></span></td>
                                <td>
                                    <?php if (!empty($lop['ten_co_van'])): ?>
                                        <div><?= esc($lop['hoc_vi_co_van'] . ' ' . $lop['ten_co_van']) ?></div>
                                        <small class="text-muted"><?= esc($lop['ma_co_van']) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">Chưa phân công</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info text-dark"><?= (int) $lop['so_sinh_vien'] ?> SV</span>
                                </td>
                                <?php if (session('vai_tro') === 'admin'): ?>
                                    <td class="text-end pe-3">
                                        <a href="<?= site_url('lop-hanh-chinh/sua/' . $lop['id']) ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i> Sửa
                                        </a>
                                        <form method="post" action="<?= site_url('lop-hanh-chinh/xoa/' . $lop['id']) ?>" class="d-inline" data-confirm="Xóa lớp này sẽ chuyển sinh viên thuộc lớp về chưa phân lớp. Bạn chắc chắn?">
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
    const suaBaseUrl = <?= json_encode(site_url('lop-hanh-chinh/sua/')) ?>;
    const xoaBaseUrl = <?= json_encode(site_url('lop-hanh-chinh/xoa/')) ?>;
    const isAdminInit = <?= session('vai_tro') === 'admin' ? 'true' : 'false' ?>;

    khoiTaoLocAjax({
        formId: 'form-loc-lop-hc',
        tbodyId: 'tbody-lop-hc',
        clearBtnId: 'btn-xoa-loc',
        statusId: 'trang-thai-loc',
        apiUrl: <?= json_encode(site_url('lop-hanh-chinh/tim-kiem')) ?>,
        colCount: isAdminInit ? 8 : 7,
        emptyText: 'Không tìm thấy lớp hành chính nào.',
        unitLabel: 'lớp hành chính',
        renderRow: (lop, index, res) => {
            const coVanHtml = lop.ten_co_van
                ? `<div>${escapeHtml((lop.hoc_vi_co_van || '') + ' ' + lop.ten_co_van)}</div>
                   <small class="text-muted">${escapeHtml(lop.ma_co_van || '')}</small>`
                : `<span class="text-muted fst-italic">Chưa phân công</span>`;

            const thaoTacHtml = res.isAdmin
                ? `<td class="text-end pe-3">
                       <a href="${suaBaseUrl + lop.id}" class="btn btn-sm btn-outline-warning">
                           <i class="bi bi-pencil"></i> Sửa
                       </a>
                       ${taoFormXoa(xoaBaseUrl + lop.id, 'Xóa lớp này sẽ chuyển sinh viên thuộc lớp về chưa phân lớp. Bạn chắc chắn?')}
                   </td>`
                : '';

            return `
                <tr>
                    <td class="ps-3">${index + 1}</td>
                    <td><span class="fw-semibold text-primary">${escapeHtml(lop.ma_lop)}</span></td>
                    <td class="fw-semibold">${escapeHtml(lop.ten_lop)}</td>
                    <td>${escapeHtml(lop.khoa)}</td>
                    <td><span class="badge bg-light text-dark border">${escapeHtml(lop.nien_khoa)}</span></td>
                    <td>${coVanHtml}</td>
                    <td class="text-center">
                        <span class="badge bg-info text-dark">${Number(lop.so_sinh_vien || 0)} SV</span>
                    </td>
                    ${thaoTacHtml}
                </tr>
            `;
        }
    });
});
</script>
<?= $this->endSection() ?>