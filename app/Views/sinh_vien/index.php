<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1 fw-bold">Quản lý Sinh viên</h4>
        <p class="text-muted mb-0">Hồ sơ sinh viên, lớp hành chính, cố vấn học tập và GPA tích lũy</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= site_url('sinh-vien/xuat-excel') ?>" id="btn-xuat-excel" class="btn btn-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Xuất Excel
        </a>
        <a href="<?= site_url('sinh-vien/xuat-word') ?>" id="btn-xuat-word" class="btn btn-outline-primary">
            <i class="bi bi-file-earmark-word me-1"></i> Xuất Word
        </a>
        <?php if (session('vai_tro') === 'admin'): ?>
            <a href="<?= site_url('sinh-vien/thung-rac') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-trash me-1"></i> Thùng rác
                <?php if (!empty($soDaXoa)): ?>
                    <span class="badge bg-danger ms-1"><?= (int) $soDaXoa ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= site_url('sinh-vien/them') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Thêm sinh viên
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form id="form-loc-sinh-vien" method="get" action="<?= site_url('sinh-vien') ?>" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Tìm theo mã SV, họ tên, email, SĐT..."
                    value="<?= esc($boLoc['q'] ?? '') ?>"
                >
            </div>

            <div class="col-md-3">
                <select name="id_lop_hanh_chinh" class="form-select">
                    <option value="">-- Tất cả lớp hành chính --</option>
                    <?php foreach ($dsLop as $lop): ?>
                        <option value="<?= $lop['id'] ?>" <?= (string) ($boLoc['id_lop_hanh_chinh'] ?? '') === (string) $lop['id'] ? 'selected' : '' ?>>
                            <?= esc($lop['ma_lop'] . ' — ' . $lop['ten_lop']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <select name="trang_thai" class="form-select">
                    <option value="">-- Trạng thái --</option>
                    <?php foreach (['Đang học', 'Bảo lưu', 'Đã tốt nghiệp', 'Thôi học'] as $tt): ?>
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
                <button type="button" id="btn-xoa-loc" class="btn btn-outline-secondary <?= (($boLoc['q'] ?? '') === '' && ($boLoc['id_lop_hanh_chinh'] ?? '') === '' && ($boLoc['trang_thai'] ?? '') === '') ? 'd-none' : '' ?>">
                    Xóa lọc
                </button>
            </div>

            <div class="col-12">
                <small id="trang-thai-loc" class="text-muted">
                    Hiển thị <strong><?= count($dsSinhVien) ?></strong> sinh viên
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
                        <th>Mã SV</th>
                        <th>Họ và tên</th>
                        <th>Liên hệ</th>
                        <th>Lớp hành chính / Cố vấn</th>
                        <th class="text-center">GPA (Hệ 4)</th>
                        <th>Trạng thái</th>
                        <?php if (session('vai_tro') === 'admin'): ?>
                            <th class="text-end pe-3">Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody id="tbody-sinh-vien">
                    <?php if (empty($dsSinhVien)): ?>
                        <tr>
                            <td colspan="<?= session('vai_tro') === 'admin' ? 8 : 7 ?>" class="text-center text-muted py-4">
                                Không tìm thấy sinh viên nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dsSinhVien as $index => $sv): ?>
                            <?php
                            $gpa = (float) $sv['diem_tb_tich_luy'];
                            $gpaBadge = $gpa >= 3.20 ? 'bg-success' : ($gpa >= 2.00 ? 'bg-primary' : 'bg-danger');
                            $statusBadge = match ($sv['trang_thai']) {
                                'Đang học'      => 'bg-success',
                                'Bảo lưu'       => 'bg-warning text-dark',
                                'Đã tốt nghiệp' => 'bg-primary',
                                default         => 'bg-danger',
                            };
                            ?>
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
                                                width="40"
                                                height="40"
                                            >
                                        <?php else: ?>
                                            <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center border"
                                                 style="width: 40px; height: 40px; flex-shrink: 0;">
                                                <i class="bi bi-person-fill"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-semibold"><?= esc($sv['ho_ten']) ?></div>
                                            <small class="text-muted">
                                                <?= esc($sv['gioi_tinh']) ?> •
                                                <?= !empty($sv['ngay_sinh']) ? date('d/m/Y', strtotime($sv['ngay_sinh'])) : '—' ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div><?= esc($sv['email']) ?></div>
                                    <small class="text-muted"><?= esc($sv['so_dien_thoai'] ?? '—') ?></small>
                                </td>
                                <td>
                                    <?php if (!empty($sv['ma_lop'])): ?>
                                        <span class="badge bg-light text-dark border fw-semibold"><?= esc($sv['ma_lop']) ?></span>
                                        <div class="small text-muted mt-1">
                                            CVHT: <?= !empty($sv['ten_co_van']) ? esc($sv['hoc_vi_co_van'] . ' ' . $sv['ten_co_van']) : 'Chưa phân công' ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">Chưa xếp lớp</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= $gpaBadge ?> fs-6"><?= number_format($gpa, 2) ?></span>
                                </td>
                                <td>
                                    <span class="badge <?= $statusBadge ?>"><?= esc($sv['trang_thai']) ?></span>
                                </td>
                                <?php if (session('vai_tro') === 'admin'): ?>
                                    <td class="text-end pe-3">
                                        <a href="<?= site_url('sinh-vien/sua/' . $sv['id']) ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i> Sửa
                                        </a>
                                        <form method="post" action="<?= site_url('sinh-vien/xoa/' . $sv['id']) ?>" class="d-inline" data-confirm="Chuyển sinh viên này vào thùng rác? Hồ sơ, ảnh đại diện và bảng điểm vẫn được giữ lại để khôi phục.">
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
    const suaBaseUrl = <?= json_encode(site_url('sinh-vien/sua/')) ?>;
    const xoaBaseUrl = <?= json_encode(site_url('sinh-vien/xoa/')) ?>;
    const xuatExcelUrl = <?= json_encode(site_url('sinh-vien/xuat-excel')) ?>;
    const xuatWordUrl = <?= json_encode(site_url('sinh-vien/xuat-word')) ?>;
    const isAdminInit = <?= session('vai_tro') === 'admin' ? 'true' : 'false' ?>;

    document.getElementById('btn-xuat-excel')?.addEventListener('click', (e) => {
        e.currentTarget.href = xuatExcelUrl + window.location.search;
    });
    document.getElementById('btn-xuat-word')?.addEventListener('click', (e) => {
        e.currentTarget.href = xuatWordUrl + window.location.search;
    });

    khoiTaoLocAjax({
        formId: 'form-loc-sinh-vien',
        tbodyId: 'tbody-sinh-vien',
        clearBtnId: 'btn-xoa-loc',
        statusId: 'trang-thai-loc',
        apiUrl: <?= json_encode(site_url('sinh-vien/tim-kiem')) ?>,
        colCount: isAdminInit ? 8 : 7,
        emptyText: 'Không tìm thấy sinh viên nào.',
        unitLabel: 'sinh viên',
        renderRow: (sv, index, res) => {
            const gpa = parseFloat(sv.diem_tb_tich_luy || 0);
            const gpaBadge = gpa >= 3.20 ? 'bg-success' : (gpa >= 2.00 ? 'bg-primary' : 'bg-danger');
            const statusMap = {
                'Đang học': 'bg-success',
                'Bảo lưu': 'bg-warning text-dark',
                'Đã tốt nghiệp': 'bg-primary',
            };
            const statusBadge = statusMap[sv.trang_thai] || 'bg-danger';

            const avatarHtml = sv.anh_url
                ? `<img src="${escapeHtml(sv.anh_url)}" alt="${escapeHtml(sv.ho_ten)}" class="rounded-circle object-fit-cover border" width="40" height="40">`
                : `<div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center border" style="width: 40px; height: 40px; flex-shrink: 0;"><i class="bi bi-person-fill"></i></div>`;

            const lopHtml = sv.ma_lop
                ? `<span class="badge bg-light text-dark border fw-semibold">${escapeHtml(sv.ma_lop)}</span>
                   <div class="small text-muted mt-1">
                       CVHT: ${sv.ten_co_van ? escapeHtml((sv.hoc_vi_co_van || '') + ' ' + sv.ten_co_van) : 'Chưa phân công'}
                   </div>`
                : `<span class="text-muted fst-italic">Chưa xếp lớp</span>`;

            const thaoTacHtml = res.isAdmin
                ? `<td class="text-end pe-3">
                       <a href="${suaBaseUrl + sv.id}" class="btn btn-sm btn-outline-warning">
                           <i class="bi bi-pencil"></i> Sửa
                       </a>
                       ${taoFormXoa(xoaBaseUrl + sv.id, 'Chuyển sinh viên này vào thùng rác? Hồ sơ, ảnh đại diện và bảng điểm vẫn được giữ lại để khôi phục.')}
                   </td>`
                : '';

            return `
                <tr>
                    <td class="ps-3">${index + 1}</td>
                    <td><span class="fw-semibold text-primary">${escapeHtml(sv.ma_sinh_vien)}</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            ${avatarHtml}
                            <div>
                                <div class="fw-semibold">${escapeHtml(sv.ho_ten)}</div>
                                <small class="text-muted">${escapeHtml(sv.gioi_tinh)} • ${formatDateVN(sv.ngay_sinh)}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div>${escapeHtml(sv.email)}</div>
                        <small class="text-muted">${escapeHtml(sv.so_dien_thoai || '—')}</small>
                    </td>
                    <td>${lopHtml}</td>
                    <td class="text-center">
                        <span class="badge ${gpaBadge} fs-6">${gpa.toFixed(2)}</span>
                    </td>
                    <td>
                        <span class="badge ${statusBadge}">${escapeHtml(sv.trang_thai)}</span>
                    </td>
                    ${thaoTacHtml}
                </tr>
            `;
        }
    });
});
</script>
<?= $this->endSection() ?>