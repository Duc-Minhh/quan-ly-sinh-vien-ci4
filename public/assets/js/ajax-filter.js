function escapeHtml(value) {
    if (value === null || value === undefined) return '';
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function formatDateVN(dateStr) {
    if (!dateStr) return '—';
    const parts = String(dateStr).split('-');
    if (parts.length !== 3) return escapeHtml(dateStr);
    return `${parts[2]}/${parts[1]}/${parts[0]}`;
}

function formatDateTimeVN(dtStr) {
    if (!dtStr) return '—';
    const [datePart, timePart] = String(dtStr).split(' ');
    const d = formatDateVN(datePart);
    if (!timePart) return d;
    return `${d} ${timePart.slice(0, 5)}`;
}

function taoFormXoa(actionUrl, confirmMsg) {
    const csrfName = document.querySelector('meta[name="csrf-name"]')?.getAttribute('content') || '';
    const csrfHash = document.querySelector('meta[name="csrf-hash"]')?.getAttribute('content') || '';
    const csrfInput = csrfName
        ? `<input type="hidden" name="${escapeHtml(csrfName)}" value="${escapeHtml(csrfHash)}">`
        : '';

    return `
        <form method="post" action="${escapeHtml(actionUrl)}" class="d-inline" data-confirm="${escapeHtml(confirmMsg)}">
            ${csrfInput}
            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-trash"></i> Xóa
            </button>
        </form>
    `;
}

document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('modalXacNhanXoa');
    const noiDungEl = document.getElementById('noi-dung-xac-nhan-xoa');
    const btnXacNhan = document.getElementById('btn-xac-nhan-xoa');

    if (!modalEl || !noiDungEl || !btnXacNhan || typeof bootstrap === 'undefined') {
        return;
    }

    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    let formChoXoa = null;

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) {
            return;
        }

        e.preventDefault();
        formChoXoa = form;
        noiDungEl.textContent = form.getAttribute('data-confirm') || 'Bạn có chắc chắn muốn xóa dữ liệu này không?';
        btnXacNhan.disabled = false;
        modal.show();
    });

    btnXacNhan.addEventListener('click', () => {
        if (!formChoXoa) return;
        btnXacNhan.disabled = true;
        formChoXoa.submit();
    });

    modalEl.addEventListener('hidden.bs.modal', () => {
        formChoXoa = null;
        btnXacNhan.disabled = false;
    });
});

function khoiTaoLocAjax(config) {
    const form = document.getElementById(config.formId);
    const tbody = document.getElementById(config.tbodyId);
    const clearBtn = config.clearBtnId ? document.getElementById(config.clearBtnId) : null;
    const statusEl = config.statusId ? document.getElementById(config.statusId) : null;

    if (!form || !tbody) return;

    let debounceTimer = null;
    let currentController = null;

    const coBoLoc = () => {
        const formData = new FormData(form);
        for (const [, val] of formData.entries()) {
            if (String(val).trim() !== '') return true;
        }
        return false;
    };

    const capNhatNutXoaLoc = () => {
        if (!clearBtn) return;
        clearBtn.classList.toggle('d-none', !coBoLoc());
    };

    const taiDuLieu = async () => {
        if (currentController) {
            currentController.abort();
        }
        currentController = new AbortController();

        const params = new URLSearchParams();
        const formData = new FormData(form);
        for (const [key, val] of formData.entries()) {
            const trimmed = String(val).trim();
            if (trimmed !== '') {
                params.set(key, trimmed);
            }
        }

        capNhatNutXoaLoc();

        const queryString = params.toString();
        const pageUrl = window.location.pathname + (queryString ? '?' + queryString : '');
        window.history.replaceState(null, '', pageUrl);

        if (statusEl) {
            statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang tìm kiếm...';
        }

        try {
            const fetchUrl = config.apiUrl + (queryString ? '?' + queryString : '');
            const response = await fetch(fetchUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                signal: currentController.signal,
            });

            if (response.status === 401) {
                const loginUrl = document.querySelector('meta[name="login-url"]')?.getAttribute('content') || '/login';
                window.location.href = loginUrl;
                return;
            }

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const result = await response.json();
            const items = Array.isArray(result.data) ? result.data : [];

            if (items.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="${config.colCount}" class="text-center text-muted py-4">
                            ${escapeHtml(config.emptyText || 'Không tìm thấy dữ liệu phù hợp.')}
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = items
                    .map((item, idx) => config.renderRow(item, idx, result))
                    .join('');
            }

            if (statusEl) {
                const total = typeof result.total === 'number' ? result.total : items.length;
                statusEl.innerHTML = `Hiển thị <strong>${total}</strong> ${escapeHtml(config.unitLabel || 'kết quả')}`;
            }
        } catch (err) {
            if (err.name === 'AbortError') return;
            if (statusEl) {
                statusEl.innerHTML = '<span class="text-danger">Lỗi tải dữ liệu. Vui lòng thử lại.</span>';
            }
        }
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearTimeout(debounceTimer);
        taiDuLieu();
    });

    form.querySelectorAll('input[type="text"], input[type="search"]').forEach((input) => {
        input.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(taiDuLieu, 250);
        });
    });

    form.querySelectorAll('select').forEach((select) => {
        select.addEventListener('change', () => {
            clearTimeout(debounceTimer);
            taiDuLieu();
        });
    });

    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            form.querySelectorAll('input[type="text"], input[type="search"]').forEach((el) => {
                el.value = '';
            });
            form.querySelectorAll('select').forEach((el) => {
                el.value = '';
            });
            clearTimeout(debounceTimer);
            taiDuLieu();
        });
    }
}
