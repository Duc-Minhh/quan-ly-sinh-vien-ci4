<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold">Bảng điểm & Đăng ký học phần</h4>
        <p class="text-muted mb-0">Công thức: Chuyên cần 10% + Giữa kỳ 30% + Cuối kỳ 60% (tự động cập nhật GPA hệ 4.0)</p>
    </div>
    <?php if (session('vai_tro') === 'admin'): ?>
        <a href="<?= site_url('bang-diem/them') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Đăng ký / Nhập điểm
        </a>
    <?php endif; ?>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form id="form-loc-bang-diem" method="get" action="<?= site_url('bang-diem') ?>" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Mã SV, tên SV, mã lớp HP, môn..."
                    value="<?= esc($boLoc['q'] ?? '') ?>"
                >
            </div>

            <div class="col-md-3">
                <select name="id_lop_hoc_phan" class="form-select">
                    <option value="">-- Tất cả lớp học phần --</option>
                    <?php foreach ($dsLopHp as $lhp): ?>
                        <option value="<?= $lhp['id'] ?>" <?= (string) ($boLoc['id_lop_hoc_phan'] ?? '') === (string) $lhp['id'] ? 'selected' : '' ?>>
                            <?= esc($lhp['ma_lop_hp'] . ' — ' . $lhp['ten_mon_hoc']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <select name="hoc_ky" class="form-select">
                    <option value="">-- Học kỳ --</option>
                    <?php foreach ($dsHocKy as $hk): ?>
                        <option value="<?= esc($hk) ?>" <?= ($boLoc['hoc_ky'] ?? '') === $hk ? 'selected' : '' ?>>
                            <?= esc($hk) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <select name="trang_thai" class="form-select">
                    <option value="">-- Trạng thái --</option>
                    <?php foreach (['Đang học', 'Đạt', 'Không đạt', 'Đã hủy'] as $tt): ?>
                        <option value="<?= $tt ?>" <?= ($boLoc['trang_thai'] ?? '') === $tt ? 'selected' : '' ?>>
                            <?= $tt ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-funnel me-1"></i> Lọc
                </button>
                <button type="button" id="btn-xoa-loc" class="btn btn-outline-secondary <?= (($boLoc['q'] ?? '') === '' && ($boLoc['id_lop_hoc_phan'] ?? '') === '' && ($boLoc['hoc_ky'] ?? '') === '' && ($boLoc['trang_thai'] ?? '') === '') ? 'd-none' : '' ?>">
                    Xóa lọc
                </button>
            </div>

            <div class="col-12">
                <small id="trang-thai-loc" class="text-muted">
                    Hiển thị <strong><?= count($dsBangDiem) ?></strong> bản ghi điểm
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
                        <th>Sinh viên</th>
                        <th>Lớp học phần / Môn</th>
                        <th class="text-center">CC (10%)</th>
                        <th class="text-center">GK (30%)</th>
                        <th class="text-center">CK (60%)</th>
                        <th class="text-center">Tổng kết</th>
                        <th class="text-center">Chữ / Hệ 4</th>
                        <th>Trạng thái</th>
                        <?php if (session('vai_tro') === 'admin'): ?>
                            <th class="text-end pe-3">Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody id="tbody-bang-diem">
                    <?php if (empty($dsBangDiem)): ?>
                        <tr>
                            <td colspan="<?= session('vai_tro') === 'admin' ? 10 : 9 ?>" class="text-center text-muted py-4">
                                Chưa có bản ghi điểm nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dsBangDiem as $index => $bd): ?>
                            <?php
                            $statusBadge = match ($bd['trang_thai']) {
                                'Đạt'       => 'bg-success',
                                'Đang học'  => 'bg-primary',
                                'Không đạt' => 'bg-danger',
                                default     => 'bg-secondary',
                            };
                            ?>
                            <tr>
                                <td class="ps-3"><?= $index + 1 ?></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($bd['ten_sinh_vien']) ?></div>
                                    <small class="text-muted">
                                        <?= esc($bd['ma_sinh_vien']) ?>
                                        <?= !empty($bd['ma_lop_hc']) ? ' • ' . esc($bd['ma_lop_hc']) : '' ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="fw-semibold">
                                        <span class="text-primary"><?= esc($bd['ma_lop_hp']) ?></span> — <?= esc($bd['ten_mon_hoc']) ?>
                                    </div>
                                    <small class="text-muted">
                                        <?= esc($bd['hoc_ky']) ?> • <?= (int) $bd['so_tin_chi'] ?> TC
                                        <?= !empty($bd['ten_giang_vien']) ? ' • ' . esc($bd['hoc_vi_gv'] . ' ' . $bd['ten_giang_vien']) : '' ?>
                                    </small>
                                </td>
                                <td class="text-center"><?= $bd['diem_chuyen_can'] !== null ? number_format((float) $bd['diem_chuyen_can'], 2) : '—' ?></td>
                                <td class="text-center"><?= $bd['diem_giua_ky'] !== null ? number_format((float) $bd['diem_giua_ky'], 2) : '—' ?></td>
                                <td class="text-center"><?= $bd['diem_cuoi_ky'] !== null ? number_format((float) $bd['diem_cuoi_ky'], 2) : '—' ?></td>
                                <td class="text-center fw-bold">
                                    <?= $bd['diem_tong_ket'] !== null ? number_format((float) $bd['diem_tong_ket'], 2) : '—' ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($bd['diem_chu'] !== null): ?>
                                        <span class="badge bg-dark"><?= esc($bd['diem_chu']) ?></span>
                                        <div class="small text-muted"><?= number_format((float) $bd['diem_he_4'], 2) ?></div>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= $statusBadge ?>"><?= esc($bd['trang_thai']) ?></span>
                                </td>
                                <?php if (session('vai_tro') === 'admin'): ?>
                                    <td class="text-end pe-3">
                                        <a href="<?= site_url('bang-diem/sua/' . $bd['id']) ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i> Điểm
                                        </a>
                                        <form method="post" action="<?= site_url('bang-diem/xoa/' . $bd['id']) ?>" class="d-inline" data-confirm="Xóa bản ghi này sẽ tự tính lại GPA của sinh viên. Bạn chắc chắn?">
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
    const suaBaseUrl = <?= json_encode(site_url('bang-diem/sua/')) ?>;
    const xoaBaseUrl = <?= json_encode(site_url('bang-diem/xoa/')) ?>;
    const isAdminInit = <?= session('vai_tro') === 'admin' ? 'true' : 'false' ?>;

    const fmtScore = (val) => (val !== null && val !== undefined && val !== '') ? Number(val).toFixed(2) : '—';

    khoiTaoLocAjax({
        formId: 'form-loc-bang-diem',
        tbodyId: 'tbody-bang-diem',
        clearBtnId: 'btn-xoa-loc',
        statusId: 'trang-thai-loc',
        apiUrl: <?= json_encode(site_url('bang-diem/tim-kiem')) ?>,
        colCount: isAdminInit ? 10 : 9,
        emptyText: 'Chưa có bản ghi điểm nào.',
        unitLabel: 'bản ghi điểm',
        renderRow: (bd, index, res) => {
            const statusMap = {
                'Đạt': 'bg-success',
                'Đang học': 'bg-primary',
                'Không đạt': 'bg-danger',
            };
            const statusBadge = statusMap[bd.trang_thai] || 'bg-secondary';

            const chuHe4Html = bd.diem_chu !== null && bd.diem_chu !== ''
                ? `<span class="badge bg-dark">${escapeHtml(bd.diem_chu)}</span>
                   <div class="small text-muted">${Number(bd.diem_he_4 || 0).toFixed(2)}</div>`
                : `<span class="text-muted">—</span>`;

            const thaoTacHtml = res.isAdmin
                ? `<td class="text-end pe-3">
                       <a href="${suaBaseUrl + bd.id}" class="btn btn-sm btn-outline-warning">
                           <i class="bi bi-pencil"></i> Điểm
                       </a>
                       ${taoFormXoa(xoaBaseUrl + bd.id, 'Xóa bản ghi này sẽ tự tính lại GPA của sinh viên. Bạn chắc chắn?')}
                   </td>`
                : '';

            return `
                <tr>
                    <td class="ps-3">${index + 1}</td>
                    <td>
                        <div class="fw-semibold">${escapeHtml(bd.ten_sinh_vien)}</div>
                        <small class="text-muted">
                            ${escapeHtml(bd.ma_sinh_vien)}${bd.ma_lop_hc ? ' • ' + escapeHtml(bd.ma_lop_hc) : ''}
                        </small>
                    </td>
                    <td>
                        <div class="fw-semibold">
                            <span class="text-primary">${escapeHtml(bd.ma_lop_hp)}</span> — ${escapeHtml(bd.ten_mon_hoc)}
                        </div>
                        <small class="text-muted">
                            ${escapeHtml(bd.hoc_ky)} • ${Number(bd.so_tin_chi || 0)} TC${bd.ten_giang_vien ? ' • ' + escapeHtml((bd.hoc_vi_gv || '') + ' ' + bd.ten_giang_vien) : ''}
                        </small>
                    </td>
                    <td class="text-center">${fmtScore(bd.diem_chuyen_can)}</td>
                    <td class="text-center">${fmtScore(bd.diem_giua_ky)}</td>
                    <td class="text-center">${fmtScore(bd.diem_cuoi_ky)}</td>
                    <td class="text-center fw-bold">${fmtScore(bd.diem_tong_ket)}</td>
                    <td class="text-center">${chuHe4Html}</td>
                    <td><span class="badge ${statusBadge}">${escapeHtml(bd.trang_thai)}</span></td>
                    ${thaoTacHtml}
                </tr>
            `;
        }
    });
});
</script>
<?= $this->endSection() ?>