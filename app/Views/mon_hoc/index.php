<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold">Quản lý Môn học</h4>
        <p class="text-muted mb-0">Danh mục học phần, số tín chỉ và số lớp học phần đã mở</p>
    </div>
    <?php if (session('vai_tro') === 'admin'): ?>
        <a href="<?= site_url('mon-hoc/them') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Thêm môn học
        </a>
    <?php endif; ?>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form id="form-loc-mon-hoc" method="get" action="<?= site_url('mon-hoc') ?>" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Tìm theo mã môn, tên môn học, khoa..."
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
                    Hiển thị <strong><?= count($dsMonHoc) ?></strong> môn học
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
                        <th>Mã môn</th>
                        <th>Tên môn học</th>
                        <th class="text-center">Số tín chỉ</th>
                        <th>Khoa phụ trách</th>
                        <th class="text-center">Lớp học phần</th>
                        <?php if (session('vai_tro') === 'admin'): ?>
                            <th class="text-end pe-3">Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody id="tbody-mon-hoc">
                    <?php if (empty($dsMonHoc)): ?>
                        <tr>
                            <td colspan="<?= session('vai_tro') === 'admin' ? 7 : 6 ?>" class="text-center text-muted py-4">
                                Không tìm thấy môn học nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dsMonHoc as $index => $mh): ?>
                            <tr>
                                <td class="ps-3"><?= $index + 1 ?></td>
                                <td><span class="fw-semibold text-primary"><?= esc($mh['ma_mon_hoc']) ?></span></td>
                                <td class="fw-semibold"><?= esc($mh['ten_mon_hoc']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-info text-dark"><?= (int) $mh['so_tin_chi'] ?> TC</span>
                                </td>
                                <td><?= esc($mh['khoa']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-primary"><?= (int) $mh['so_lop_hoc_phan'] ?> lớp HP</span>
                                </td>
                                <?php if (session('vai_tro') === 'admin'): ?>
                                    <td class="text-end pe-3">
                                        <a href="<?= site_url('mon-hoc/sua/' . $mh['id']) ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i> Sửa
                                        </a>
                                        <form method="post" action="<?= site_url('mon-hoc/xoa/' . $mh['id']) ?>" class="d-inline" data-confirm="Bạn chắc chắn muốn xóa môn học này?">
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
    const suaBaseUrl = <?= json_encode(site_url('mon-hoc/sua/')) ?>;
    const xoaBaseUrl = <?= json_encode(site_url('mon-hoc/xoa/')) ?>;
    const isAdminInit = <?= session('vai_tro') === 'admin' ? 'true' : 'false' ?>;

    khoiTaoLocAjax({
        formId: 'form-loc-mon-hoc',
        tbodyId: 'tbody-mon-hoc',
        clearBtnId: 'btn-xoa-loc',
        statusId: 'trang-thai-loc',
        apiUrl: <?= json_encode(site_url('mon-hoc/tim-kiem')) ?>,
        colCount: isAdminInit ? 7 : 6,
        emptyText: 'Không tìm thấy môn học nào.',
        unitLabel: 'môn học',
        renderRow: (mh, index, res) => {
            const thaoTacHtml = res.isAdmin
                ? `<td class="text-end pe-3">
                       <a href="${suaBaseUrl + mh.id}" class="btn btn-sm btn-outline-warning">
                           <i class="bi bi-pencil"></i> Sửa
                       </a>
                       ${taoFormXoa(xoaBaseUrl + mh.id, 'Bạn chắc chắn muốn xóa môn học này?')}
                   </td>`
                : '';

            return `
                <tr>
                    <td class="ps-3">${index + 1}</td>
                    <td><span class="fw-semibold text-primary">${escapeHtml(mh.ma_mon_hoc)}</span></td>
                    <td class="fw-semibold">${escapeHtml(mh.ten_mon_hoc)}</td>
                    <td class="text-center">
                        <span class="badge bg-info text-dark">${Number(mh.so_tin_chi || 0)} TC</span>
                    </td>
                    <td>${escapeHtml(mh.khoa)}</td>
                    <td class="text-center">
                        <span class="badge bg-primary">${Number(mh.so_lop_hoc_phan || 0)} lớp HP</span>
                    </td>
                    ${thaoTacHtml}
                </tr>
            `;
        }
    });
});
</script>
<?= $this->endSection() ?>