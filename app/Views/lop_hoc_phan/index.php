<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold">Quản lý Lớp học phần</h4>
        <p class="text-muted mb-0">Mở lớp theo môn học, phân công giảng viên giảng dạy, phòng học và sĩ số</p>
    </div>
    <?php if (session('vai_tro') === 'admin'): ?>
        <a href="<?= site_url('lop-hoc-phan/them') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Mở lớp học phần
        </a>
    <?php endif; ?>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form id="form-loc-lop-hp" method="get" action="<?= site_url('lop-hoc-phan') ?>" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Mã lớp HP, môn, GV, phòng..."
                    value="<?= esc($boLoc['q'] ?? '') ?>"
                >
            </div>

            <div class="col-md-3">
                <select name="id_mon_hoc" class="form-select">
                    <option value="">-- Tất cả môn học --</option>
                    <?php foreach ($dsMonHoc as $mh): ?>
                        <option value="<?= $mh['id'] ?>" <?= (string) ($boLoc['id_mon_hoc'] ?? '') === (string) $mh['id'] ? 'selected' : '' ?>>
                            <?= esc($mh['ma_mon_hoc'] . ' — ' . $mh['ten_mon_hoc']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <select name="id_giang_vien" class="form-select">
                    <option value="">-- Giảng viên --</option>
                    <?php foreach ($dsGiangVien as $gv): ?>
                        <option value="<?= $gv['id'] ?>" <?= (string) ($boLoc['id_giang_vien'] ?? '') === (string) $gv['id'] ? 'selected' : '' ?>>
                            <?= esc($gv['hoc_vi'] . ' ' . $gv['ho_ten']) ?>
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

            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-funnel me-1"></i> Lọc
                </button>
                <button type="button" id="btn-xoa-loc" class="btn btn-outline-secondary <?= (($boLoc['q'] ?? '') === '' && ($boLoc['id_mon_hoc'] ?? '') === '' && ($boLoc['id_giang_vien'] ?? '') === '' && ($boLoc['hoc_ky'] ?? '') === '') ? 'd-none' : '' ?>">
                    Xóa lọc
                </button>
            </div>

            <div class="col-12">
                <small id="trang-thai-loc" class="text-muted">
                    Hiển thị <strong><?= count($dsLopHp) ?></strong> lớp học phần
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
                        <th>Mã lớp HP</th>
                        <th>Môn học</th>
                        <th>Giảng viên dạy</th>
                        <th>Học kỳ</th>
                        <th>Phòng / Lịch học</th>
                        <th class="text-center">Sĩ số</th>
                        <th>Trạng thái</th>
                        <?php if (session('vai_tro') === 'admin'): ?>
                            <th class="text-end pe-3">Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody id="tbody-lop-hp">
                    <?php if (empty($dsLopHp)): ?>
                        <tr>
                            <td colspan="<?= session('vai_tro') === 'admin' ? 9 : 8 ?>" class="text-center text-muted py-4">
                                Không tìm thấy lớp học phần nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dsLopHp as $index => $lhp): ?>
                            <?php
                            $daDangKy  = (int) $lhp['so_sv_dang_ky'];
                            $toiDa     = (int) $lhp['si_so_toi_da'];
                            $siSoBadge = $daDangKy >= $toiDa ? 'bg-danger' : 'bg-info text-dark';

                            $statusBadge = match ($lhp['trang_thai']) {
                                'Đang mở'     => 'bg-primary',
                                'Đang học'    => 'bg-success',
                                'Đã kết thúc' => 'bg-secondary',
                                default       => 'bg-danger',
                            };
                            ?>
                            <tr>
                                <td class="ps-3"><?= $index + 1 ?></td>
                                <td><span class="fw-semibold text-primary"><?= esc($lhp['ma_lop_hp']) ?></span></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($lhp['ten_mon_hoc']) ?></div>
                                    <small class="text-muted"><?= esc($lhp['ma_mon_hoc']) ?> • <?= (int) $lhp['so_tin_chi'] ?> tín chỉ</small>
                                </td>
                                <td>
                                    <?php if (!empty($lhp['ten_giang_vien'])): ?>
                                        <div><?= esc($lhp['hoc_vi_gv'] . ' ' . $lhp['ten_giang_vien']) ?></div>
                                        <small class="text-muted"><?= esc($lhp['ma_giang_vien']) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">Chưa phân công</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= esc($lhp['hoc_ky']) ?></span></td>
                                <td>
                                    <div><?= esc($lhp['phong_hoc'] ?? '—') ?></div>
                                    <small class="text-muted"><?= esc($lhp['lich_hoc'] ?? '—') ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= $siSoBadge ?>"><?= $daDangKy ?> / <?= $toiDa ?></span>
                                </td>
                                <td>
                                    <span class="badge <?= $statusBadge ?>"><?= esc($lhp['trang_thai']) ?></span>
                                </td>
                                <?php if (session('vai_tro') === 'admin'): ?>
                                    <td class="text-end pe-3">
                                        <a href="<?= site_url('lop-hoc-phan/sua/' . $lhp['id']) ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i> Sửa
                                        </a>
                                        <form method="post" action="<?= site_url('lop-hoc-phan/xoa/' . $lhp['id']) ?>" class="d-inline" data-confirm="Xóa lớp học phần này sẽ xóa toàn bộ danh sách đăng ký/điểm của lớp. Bạn chắc chắn?">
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
    const suaBaseUrl = <?= json_encode(site_url('lop-hoc-phan/sua/')) ?>;
    const xoaBaseUrl = <?= json_encode(site_url('lop-hoc-phan/xoa/')) ?>;
    const isAdminInit = <?= session('vai_tro') === 'admin' ? 'true' : 'false' ?>;

    khoiTaoLocAjax({
        formId: 'form-loc-lop-hp',
        tbodyId: 'tbody-lop-hp',
        clearBtnId: 'btn-xoa-loc',
        statusId: 'trang-thai-loc',
        apiUrl: <?= json_encode(site_url('lop-hoc-phan/tim-kiem')) ?>,
        colCount: isAdminInit ? 9 : 8,
        emptyText: 'Không tìm thấy lớp học phần nào.',
        unitLabel: 'lớp học phần',
        renderRow: (lhp, index, res) => {
            const daDangKy = Number(lhp.so_sv_dang_ky || 0);
            const toiDa = Number(lhp.si_so_toi_da || 0);
            const siSoBadge = daDangKy >= toiDa ? 'bg-danger' : 'bg-info text-dark';

            const statusMap = {
                'Đang mở': 'bg-primary',
                'Đang học': 'bg-success',
                'Đã kết thúc': 'bg-secondary',
            };
            const statusBadge = statusMap[lhp.trang_thai] || 'bg-danger';

            const gvHtml = lhp.ten_giang_vien
                ? `<div>${escapeHtml((lhp.hoc_vi_gv || '') + ' ' + lhp.ten_giang_vien)}</div>
                   <small class="text-muted">${escapeHtml(lhp.ma_giang_vien || '')}</small>`
                : `<span class="text-muted fst-italic">Chưa phân công</span>`;

            const thaoTacHtml = res.isAdmin
                ? `<td class="text-end pe-3">
                       <a href="${suaBaseUrl + lhp.id}" class="btn btn-sm btn-outline-warning">
                           <i class="bi bi-pencil"></i> Sửa
                       </a>
                       ${taoFormXoa(xoaBaseUrl + lhp.id, 'Xóa lớp học phần này sẽ xóa toàn bộ danh sách đăng ký/điểm của lớp. Bạn chắc chắn?')}
                   </td>`
                : '';

            return `
                <tr>
                    <td class="ps-3">${index + 1}</td>
                    <td><span class="fw-semibold text-primary">${escapeHtml(lhp.ma_lop_hp)}</span></td>
                    <td>
                        <div class="fw-semibold">${escapeHtml(lhp.ten_mon_hoc)}</div>
                        <small class="text-muted">${escapeHtml(lhp.ma_mon_hoc)} • ${Number(lhp.so_tin_chi || 0)} tín chỉ</small>
                    </td>
                    <td>${gvHtml}</td>
                    <td><span class="badge bg-light text-dark border">${escapeHtml(lhp.hoc_ky)}</span></td>
                    <td>
                        <div>${escapeHtml(lhp.phong_hoc || '—')}</div>
                        <small class="text-muted">${escapeHtml(lhp.lich_hoc || '—')}</small>
                    </td>
                    <td class="text-center">
                        <span class="badge ${siSoBadge}">${daDangKy} / ${toiDa}</span>
                    </td>
                    <td><span class="badge ${statusBadge}">${escapeHtml(lhp.trang_thai)}</span></td>
                    ${thaoTacHtml}
                </tr>
            `;
        }
    });
});
</script>
<?= $this->endSection() ?>