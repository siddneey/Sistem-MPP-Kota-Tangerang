<?= $this->extend('layouts/admin') ?>

<?= $this->section('pageTitle') ?>
<div class="pk-heading">
    <div>
        <h1>Log User Login</h1>
        <p>Pantau riwayat login, logout, dan aktivitas akses pengguna pada sistem MPP Kota Tangerang.</p>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
/* ==================== HEADER ==================== */

.pk-heading {
    margin-bottom: 22px;
}

.pk-heading h1 {
    font-size: 23px;
    font-weight: 700;
    color: var(--navy);
    margin: 0;
}

.pk-heading p {
    color: var(--muted);
    font-size: 12.5px;
    margin: 5px 0 0;
}

/* ==================== STATISTIK ==================== */

.log-stat-grid {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:15px;
    margin-bottom:20px;
}

.log-stat-card {
    background:#fff;
    border:1px solid var(--border);
    border-radius:9px;
    min-height:94px;
    padding:16px;
    display:flex;
    align-items:center;
    gap:13px;
}

.log-stat-icon {
    width:43px;
    height:43px;
    min-width:43px;
    border-radius:9px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:var(--yellow-soft);
    color:var(--navy);
    font-size:18px;
}

.log-stat-icon.green {
    background:#eaf7ef;
    color:var(--green);
}

.log-stat-icon.blue {
    background:#eef5ff;
    color:#3976b8;
}

.log-stat-icon.red {
    background:#fff0ef;
    color:var(--red);
}

.log-stat-info span {
    display:block;
    color:var(--muted);
    font-size:11px;
    margin-bottom:5px;
}

.log-stat-info strong {
    color:var(--navy);
    font-size:22px;
}

/* ==================== FILTER ==================== */

.log-filter-card {
    background:#fff;
    border:1px solid var(--border);
    border-radius:9px;
    padding:17px;
    margin-bottom:20px;
}

.log-filter-heading {
    color:var(--navy);
    font-size:13px;
    font-weight:700;
    margin-bottom:14px;
}

.log-filter-heading i {
    margin-right:6px;
}

.log-filter-grid {
    display:grid;
    grid-template-columns:minmax(220px,1.5fr) repeat(3,minmax(140px,1fr)) auto;
    align-items:end;
    gap:13px;
}

.log-filter-group label {
    display:block;
    color:var(--muted);
    font-size:11px;
    font-weight:700;
    margin-bottom:6px;
}

.log-filter-control {
    width:100%;
    height:39px;
    padding:0 10px;
    border:1px solid #dfe4ea;
    border-radius:7px;
    background:#fff;
    color:var(--text);
    outline:none;
    font-size:12.5px;
}

.log-filter-control.form-select {
    width:100%;
    height:39px;
    padding:0.375rem 2.25rem 0.375rem 0.75rem;
    color:#475467;
    background-color:#fff;
    background-image:var(--bs-form-select-bg-img);
    background-repeat:no-repeat;
    background-position:right 0.75rem center;
    background-size:16px 12px;
    appearance:none;
    -webkit-appearance:none;
    cursor:pointer;
}

.log-filter-control:focus {
    border-color:var(--navy);
    box-shadow:0 0 0 3px rgba(16,35,63,.06);
}

.log-btn-search {
    align-self:end;
    height:39px;
    padding:0 18px;
    border:0;
    border-radius:7px;
    background:var(--navy);
    color:#fff;
    font-size:12px;
    font-weight:600;
    cursor:pointer;
    white-space:nowrap;
    transition:.2s ease;
}

.log-btn-search:hover {
    background:#1c3558;
}

/* ==================== TABEL ==================== */

.log-table-card {
    background:#fff;
    border:1px solid var(--border);
    border-radius:9px;
    overflow:hidden;
}

.log-table-header {
    padding:13px 18px;
    border-bottom:1px solid var(--border);
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
}

.log-table-header h3 {
    color:var(--navy);
    font-size:14px;
    font-weight:700;
    margin:0;
}

.log-table-header p {
    color:var(--muted);
    font-size:11.5px;
    margin:5px 0 0;
}

.log-table-responsive {
    overflow-x:auto;
}

.log-table {
    width:100%;
    min-width:1000px;
    border-collapse:collapse;
}

.log-table th {
    height:47px;
    padding:0 14px;
    background:#fafafa;
    color:#667085;
    border-bottom:1px solid var(--border);
    font-size:11px;
    font-weight:700;
    text-align:center;
    white-space:nowrap;
}

.log-table td {
    padding:13px 14px;
    color:#667085;
    border-bottom:1px solid #edf0f3;
    font-size:12px;
    vertical-align:middle;
    text-align:center;
}

.log-table td:nth-child(2) {
    text-align:left;
    padding-left:22px;
}

.log-table tbody tr:hover td {
    background:#fcfcfc;
}

.log-table tbody tr:last-child td {
    border-bottom:none;
}

.log-user {
    display:flex;
    align-items:center;
    justify-content:flex-start;
    gap:10px;
}

.log-user-avatar {
    width:36px;
    height:36px;
    min-width:36px;
    border-radius:9px;
    background:var(--yellow-soft);
    color:var(--navy);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:12px;
    font-weight:700;
}

.log-user-name {
    display:block;
    color:var(--text);
    font-size:12px;
    font-weight:600;
}

.log-user-desc {
    display:block;
    color:#98a2b3;
    font-size:10px;
    margin-top:3px;
}

.log-instansi-badge {
    display:inline-block;
    padding:5px 8px;
    border-radius:5px;
    background:#f1f3f5;
    color:#667085;
    font-size:10px;
}

.log-activity {
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:5px 8px;
    border-radius:5px;
    font-size:10px;
    font-weight:600;
    white-space:nowrap;
}

.log-activity.login {
    background:#eaf7ef;
    color:var(--green);
}

.log-activity.logout {
    background:#eef5ff;
    color:#3976b8;
}

.log-activity.failed {
    background:#fff0ef;
    color:var(--red);
}

.log-time-main {
    display:block;
    color:var(--text);
    font-weight:600;
    font-size:12px;
    white-space:nowrap;
}

.log-time-sub {
    display:block;
    color:#98a2b3;
    font-size:10px;
    margin-top:3px;
    white-space:nowrap;
}

.log-ip-address {
    font-family:Consolas,monospace;
    font-size:11px;
    color:#667085;
}

.log-action-btn {
    width:32px;
    height:32px;
    border:1px solid var(--border);
    border-radius:7px;
    background:#fff;
    color:var(--navy);
    display:inline-flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    transition:.2s ease;
}

.log-action-btn:hover {
    background:var(--yellow-soft);
    border-color:#eadfbd;
}

.log-empty-content {
    padding:35px 20px;
    text-align:center;
}

.log-empty-content i {
    display:block;
    color:#b4beca;
    font-size:30px;
    margin-bottom:9px;
}

.log-empty-content strong {
    display:block;
    color:#667085;
    font-size:13px;
}

.log-empty-content span {
    display:block;
    color:#98a2b3;
    font-size:11px;
    margin-top:5px;
}

.log-table-footer {
    display:flex;
    flex-direction:row;
    align-items:center;
    justify-content:space-between;
    width:100%;
    box-sizing:border-box;
    gap:12px;
    padding:13px 17px;
    border-top:1px solid var(--border);
    color:#98a2b3;
    font-size:11px;
}

.log-table-footer span:first-child {
    flex:0 0 auto;
    margin-right:auto;
    text-align:left;
}

.log-table-footer span:last-child {
    flex:0 1 auto;
    margin-left:auto;
    text-align:right;
}

/* ==================== PAGINATION ==================== */

.log-pagination {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    flex-wrap:wrap;
    gap:6px;
    padding:12px 17px;
    border-top:1px solid var(--border);
}

.log-pagination:empty {
    display: none;
}

.log-pagination-link {
    min-width:32px;
    height:32px;
    padding:0 9px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border:1px solid #dfe4ea;
    border-radius:6px;
    background:#fff;
    color:var(--navy);
    font-size:11px;
    font-weight:600;
    text-decoration:none;
    transition:.2s ease;
}

.log-pagination-link:hover {
    background:#f1f4f8;
    border-color:#cbd5e1;
    color:var(--navy);
}

.log-pagination-link.active {
    background:var(--navy);
    border-color:var(--navy);
    color:#fff;
}

.log-pagination-link.disabled {
    color:#b8c0cc;
    background:#f8f9fa;
    border-color:#e8ebef;
    pointer-events:none;
}

/* ==================== MODAL DETAIL ==================== */

#logDetailModal .modal-content {
    border:none;
    border-radius:10px;
    overflow:hidden;
}

#logDetailModal .modal-header {
    background:var(--navy);
    color:#fff;
    border:none;
    padding:16px 20px;
}

#logDetailModal .modal-title {
    font-size:16px;
    font-weight:700;
}

#logDetailModal .btn-close {
    filter:brightness(0) invert(1);
}

#logDetailModal .modal-body {
    padding:22px;
}

#logDetailModal .detail-item {
    padding:12px 0;
    border-bottom:1px solid var(--border);
}

#logDetailModal .detail-item:last-child {
    border-bottom:none;
}

#logDetailModal .detail-label {
    display:block;
    color:var(--muted);
    font-size:11px;
    margin-bottom:5px;
}

#logDetailModal .detail-value {
    color:var(--text);
    font-size:13px;
    font-weight:600;
    overflow-wrap:anywhere;
}

/* ==================== RESPONSIVE ==================== */

@media(max-width:1200px) {
    .log-filter-grid {
        grid-template-columns:repeat(2,minmax(0,1fr));
    }

    .log-stat-grid {
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media(max-width:800px) {
    .page-header {
        align-items:flex-start;
        flex-direction:column;
    }

    .log-filter-grid {
        grid-template-columns:1fr;
    }

    .log-btn-search {
        width:100%;
    }
}

@media(max-width:550px) {
    .log-stat-grid {
        grid-template-columns:1fr;
    }

    .log-table-footer {
        flex-direction:row;
        align-items:flex-start;
    }

    .log-table-footer span:last-child {
        max-width:50%;
    }

    .log-pagination {
        justify-content:center;
    }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- STATISTIK -->
<div class="log-stat-grid">
    <div class="log-stat-card">
        <div class="log-stat-icon">
            <i class="bi bi-clock-history"></i>
        </div>
        <div class="log-stat-info">
            <span>Total Aktivitas</span>
            <strong id="logTotal">0</strong>
        </div>
    </div>

    <div class="log-stat-card">
        <div class="log-stat-icon green">
            <i class="bi bi-box-arrow-in-right"></i>
        </div>
        <div class="log-stat-info">
            <span>Login Berhasil</span>
            <strong id="logLogin">0</strong>
        </div>
    </div>

    <div class="log-stat-card">
        <div class="log-stat-icon blue">
            <i class="bi bi-box-arrow-right"></i>
        </div>
        <div class="log-stat-info">
            <span>Aktivitas Logout</span>
            <strong id="logLogout">0</strong>
        </div>
    </div>

    <div class="log-stat-card">
        <div class="log-stat-icon red">
            <i class="bi bi-shield-exclamation"></i>
        </div>
        <div class="log-stat-info">
            <span>Login Gagal</span>
            <strong id="logGagal">0</strong>
        </div>
    </div>
</div>

<!-- FILTER -->
<div class="log-filter-card">
    <div class="log-filter-heading">
        <i class="bi bi-funnel"></i>
        Filter Riwayat Aktivitas
    </div>

    <div class="log-filter-grid">
        <div class="log-filter-group">
            <label for="logSearch">Cari Pengguna</label>
            <input type="search" id="logSearch" class="log-filter-control"
                placeholder="Username atau alamat IP...">
        </div>

        <div class="log-filter-group">
            <label for="logFilterInstansi">Instansi</label>
            <select id="logFilterInstansi" class="form-select log-filter-control">
                <option value="">Semua Instansi</option>
            </select>
        </div>

        <div class="log-filter-group">
            <label for="logFilterAktivitas">Jenis Aktivitas</label>
            <select id="logFilterAktivitas" class="form-select log-filter-control">
                <option value="">Semua Aktivitas</option>
                <option value="Login Berhasil">Login Berhasil</option>
                <option value="Logout">Logout</option>
                <option value="Login Gagal">Login Gagal</option>
            </select>
        </div>

        <div class="log-filter-group">
            <label for="logFilterTanggal">Tanggal</label>
            <input type="date" id="logFilterTanggal" class="log-filter-control">
        </div>

        <button type="button" class="log-btn-search" id="logSearchBtn">
            <i class="bi bi-search"></i>
            Cari Data
        </button>
    </div>
</div>

<!-- TABEL RIWAYAT LOGIN -->
<div class="log-table-card">
    <div class="log-table-header">
        <div>
            <h3>Riwayat Login Pengguna</h3>
            <p>Catatan aktivitas masuk dan keluar dari sistem.</p>
        </div>
    </div>

    <div class="log-table-responsive">
        <table class="log-table">
            <thead>
                <tr>
                    <th width="55">No</th>
                    <th>Pengguna</th>
                    <th>Instansi</th>
                    <th>Aktivitas</th>
                    <th>Waktu</th>
                    <th>Alamat IP</th>
                    <th>Perangkat</th>
                    <th width="75">Detail</th>
                </tr>
            </thead>
            <tbody id="logTableBody">
                <tr>
                    <td colspan="8">
                        <div class="log-empty-content">
                            <i class="bi bi-hourglass-split"></i>
                            <strong>Memuat riwayat aktivitas...</strong>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="log-table-footer">
        <span id="logResultInfo">Memuat data...</span>
        <span>Data aktivitas pengguna berdasarkan riwayat login, logout, dan percobaan akses</span>
    </div>

    <div class="log-pagination" id="logPagination"></div>
</div>

<!-- MODAL DETAIL AKTIVITAS -->
<div class="modal fade" id="logDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-clock-history me-2"></i>
                    Detail Aktivitas
                </h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <?php
                $detailLabels = [
                    'Username'  => 'Username',
                    'Instansi'  => 'Instansi',
                    'Aktivitas' => 'Jenis Aktivitas',
                    'Waktu'     => 'Waktu Aktivitas',
                    'IP'        => 'Alamat IP',
                    'Perangkat' => 'Perangkat',
                    'Status'    => 'Status',
                    'Logout'    => 'Waktu Logout',
                ];
                ?>

                <?php foreach ($detailLabels as $id => $label): ?>
                    <div class="detail-item">
                        <span class="detail-label"><?= esc($label) ?></span>
                        <div class="detail-value" id="logDetail<?= esc($id) ?>">-</div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm"
                        data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
    'use strict';

    const endpoint = <?= json_encode(
        site_url('admin/log-user-login/data'),
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ) ?>;

    const el = id => document.getElementById(id);
    const body = el('logTableBody');

    const JUMLAH_PER_HALAMAN = 10;

    let semuaLog = [];
    let hasilFilter = [];

    let filterAktif = {
        kata: '',
        instansi: '',
        aktivitas: '',
        tanggal: ''
    };

    // ==================== TANGGAL HARI INI ====================

    function tanggalLokalHariIni() {
        const sekarang = new Date();

        const tahun = sekarang.getFullYear();
        const bulan = String(sekarang.getMonth() + 1).padStart(2, '0');
        const tanggal = String(sekarang.getDate()).padStart(2, '0');

        return `${tahun}-${bulan}-${tanggal}`;
    }

    const tanggalHariIni = tanggalLokalHariIni();

    el('logFilterTanggal').value = tanggalHariIni;

    // ==================== UTILITAS ====================

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, ch => ({
            '&':'&amp;',
            '<':'&lt;',
            '>':'&gt;',
            '"':'&quot;',
            "'":'&#039;'
        }[ch]));
    }

    function formatTanggal(tanggal) {
        if (!/^\d{4}-\d{2}-\d{2}$/.test(tanggal || '')) {
            return '-';
        }

        return new Date(tanggal + 'T00:00:00').toLocaleDateString(
            'id-ID',
            {
                day:'2-digit',
                month:'short',
                year:'numeric'
            }
        );
    }

    function ambilIP(log) {
        return (
            log.ip ??
            log.ip_address ??
            log.alamat_ip ??
            log.ipAddress ??
            log.client_ip ??
            log.remote_addr ??
            '-'
        );
    }

    // ==================== STATISTIK SESUAI FILTER ====================

    function isiStatistik(data) {
        el('logTotal').textContent = data.length;

        el('logLogin').textContent = data.filter(
            x => x.aktivitas === 'Login Berhasil'
        ).length;

        el('logLogout').textContent = data.filter(
            x => x.aktivitas === 'Logout'
        ).length;

        el('logGagal').textContent = data.filter(
            x => x.aktivitas === 'Login Gagal'
        ).length;
    }

    // ==================== FILTER INSTANSI ====================

    function isiInstansi() {
        const select = el('logFilterInstansi');
        const lama = select.value;

        const daftar = [
            ...new Set(
                semuaLog
                    .map(x => x.instansi)
                    .filter(x => x && x !== '-')
            )
        ].sort((a, b) => a.localeCompare(b, 'id'));

        select.replaceChildren(
            new Option('Semua Instansi', '')
        );

        daftar.forEach(nama => {
            select.add(new Option(nama, nama));
        });

        if (daftar.includes(lama)) {
            select.value = lama;
        }
    }

    // ==================== URL PAGINATION ====================

    function halamanDariURL() {
        const params = new URLSearchParams(window.location.search);
        const halaman = parseInt(params.get('page') || '1', 10);

        return Number.isFinite(halaman) && halaman > 0
            ? halaman
            : 1;
    }

    function resetHalamanURL() {
        const url = new URL(window.location.href);

        url.searchParams.delete('page');

        window.history.replaceState({}, '', url.toString());
    }

    function buatLinkHalaman(halaman, label, opsi = {}) {
        const url = new URL(window.location.href);

        url.searchParams.set('page', halaman);

        const kelas = [
            'log-pagination-link',
            opsi.active ? 'active' : '',
            opsi.disabled ? 'disabled' : ''
        ].filter(Boolean).join(' ');

        return `
            <a
                href="${escapeHTML(url.toString())}"
                class="${kelas}"
                ${opsi.active ? 'aria-current="page"' : ''}
                ${opsi.disabled ? 'aria-disabled="true" tabindex="-1"' : ''}
            >
                ${label}
            </a>
        `;
    }

    function renderPagination(totalData, totalHalaman, halamanAktif) {
        const container = el('logPagination');

        if (
            totalData <= JUMLAH_PER_HALAMAN ||
            totalHalaman <= 1
        ) {
            container.innerHTML = '';
            return;
        }

        let html = '';

        html += buatLinkHalaman(
            Math.max(1, halamanAktif - 1),
            '<i class="bi bi-chevron-left"></i>',
            {disabled: halamanAktif === 1}
        );

        for (let i = 1; i <= totalHalaman; i++) {
            html += buatLinkHalaman(
                i,
                i,
                {active: i === halamanAktif}
            );
        }

        html += buatLinkHalaman(
            Math.min(totalHalaman, halamanAktif + 1),
            '<i class="bi bi-chevron-right"></i>',
            {disabled: halamanAktif === totalHalaman}
        );

        container.innerHTML = html;
    }

    // ==================== FILTER DATA ====================

    function cariLog() {
        filterAktif = {
            kata: el('logSearch').value.toLowerCase().trim(),
            instansi: el('logFilterInstansi').value,
            aktivitas: el('logFilterAktivitas').value,
            tanggal: el('logFilterTanggal').value
        };

        // Pencarian baru selalu dimulai dari halaman pertama.
        resetHalamanURL();

        // Simpan filter yang diterapkan.
        window.adminStayOnPage?.saveAppliedState?.();

        filterLog();
    }

    function filterLog() {
        const {kata, instansi, aktivitas, tanggal} = filterAktif;

        hasilFilter = semuaLog.filter(x => {
            const username = String(x.username ?? '').toLowerCase();
            const ip = String(ambilIP(x) ?? '').toLowerCase();

            return (
                (
                    username.includes(kata) ||
                    ip.includes(kata)
                ) &&
                (!instansi || x.instansi === instansi) &&
                (!aktivitas || x.aktivitas === aktivitas) &&
                (!tanggal || x.tanggal === tanggal)
            );
        });

        // Perbarui statistik berdasarkan seluruh hasil filter.
        isiStatistik(hasilFilter);

        tampilkanTabel();
    }

    // ==================== TAMPILKAN TABEL ====================

    function tampilkanTabel() {
        const totalData = hasilFilter.length;

        if (!totalData) {
            const databaseKosong = semuaLog.length === 0;

            const judulKosong = databaseKosong
                ? 'Belum ada riwayat aktivitas'
                : 'Data log tidak ditemukan';

            const keteranganKosong = databaseKosong
                ? 'Belum ada catatan aktivitas pengguna yang tersimpan dalam sistem.'
                : 'Coba ubah kata pencarian atau filter yang digunakan.';

            body.innerHTML = `
                <tr>
                    <td colspan="8">
                        <div class="log-empty-content">
                            <i class="bi ${databaseKosong ? 'bi-clock-history' : 'bi-search'}"></i>
                            <strong>${judulKosong}</strong>
                            <span>${keteranganKosong}</span>
                        </div>
                    </td>
                </tr>
            `;

            el('logResultInfo').textContent =
                'Menampilkan 0 dari 0 aktivitas';

            el('logPagination').innerHTML = '';
            return;
        }

        const totalHalaman = Math.ceil(
            totalData / JUMLAH_PER_HALAMAN
        );

        let halamanAktif = halamanDariURL();

        if (halamanAktif > totalHalaman) {
            halamanAktif = totalHalaman;

            const url = new URL(window.location.href);
            url.searchParams.set('page', halamanAktif);

            window.history.replaceState({}, '', url.toString());
        }

        const indeksAwal = (halamanAktif - 1) * JUMLAH_PER_HALAMAN;

        const indeksAkhir = Math.min(
            indeksAwal + JUMLAH_PER_HALAMAN,
            totalData
        );

        const dataHalaman = hasilFilter.slice(
            indeksAwal,
            indeksAkhir
        );

        el('logResultInfo').textContent =
            `Menampilkan ${indeksAwal + 1}–${indeksAkhir} dari ${totalData} aktivitas`;

        body.innerHTML = dataHalaman.map((x, i) => {
            const cls = x.aktivitas === 'Logout'
                ? 'logout'
                : (x.aktivitas === 'Login Gagal' ? 'failed' : 'login');

            const ikon = cls === 'logout'
                ? 'bi-box-arrow-right'
                : (cls === 'failed'
                    ? 'bi-shield-exclamation'
                    : 'bi-box-arrow-in-right');

            const nama = String(x.username || '-');
            const ip = ambilIP(x);

            const nomorUrut = indeksAwal + i + 1;

            return `
                <tr>
                    <td>${nomorUrut}</td>
                    <td>
                        <div class="log-user">
                            <div class="log-user-avatar">
                                ${escapeHTML(nama.charAt(0).toUpperCase())}
                            </div>
                            <div>
                                <span class="log-user-name">${escapeHTML(nama)}</span>
                                <span class="log-user-desc">Akun pengguna</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="log-instansi-badge">${escapeHTML(x.instansi)}</span>
                    </td>
                    <td>
                        <span class="log-activity ${cls}">
                            <i class="bi ${ikon}"></i>
                            ${escapeHTML(x.aktivitas)}
                        </span>
                    </td>
                    <td>
                        <span class="log-time-main">
                            ${escapeHTML(x.waktu)} WIB
                        </span>
                        <span class="log-time-sub">
                            ${escapeHTML(formatTanggal(x.tanggal))}
                        </span>
                    </td>
                    <td>
                        <span class="log-ip-address">${escapeHTML(ip)}</span>
                    </td>
                    <td>${escapeHTML(x.perangkat)}</td>
                    <td>
                        <button
                            type="button"
                            class="log-action-btn"
                            data-log-id="${Number(x.id)}"
                            title="Lihat detail"
                            aria-label="Lihat detail log"
                        >
                            <i class="bi bi-eye"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

        renderPagination(
            totalData,
            totalHalaman,
            halamanAktif
        );
    }

    // ==================== AMBIL DATA API ====================

    async function muatLog() {
        try {
            const res = await fetch(endpoint, {
                headers: {
                    'Accept':'application/json'
                },
                credentials:'same-origin',
                cache:'no-store'
            });

            if (!res.ok) {
                throw new Error(
                    res.status === 403
                        ? 'Akses ditolak. Login sebagai admin.'
                        : 'HTTP ' + res.status
                );
            }

            const json = await res.json();

            if (!json.status || !Array.isArray(json.data)) {
                throw new Error(
                    json.message || 'Format data tidak valid.'
                );
            }

            semuaLog = json.data;

            isiInstansi();

            const stay = window.adminStayOnPage;

            stay?.restoreField('logFilterInstansi', 'draft');

            if (stay?.hasAppliedState()) {
                filterAktif = {
                    kata: String(
                        stay.getValue('logSearch', 'applied') ?? ''
                    ).toLowerCase().trim(),

                    instansi: String(
                        stay.getValue('logFilterInstansi', 'applied') ?? ''
                    ),

                    aktivitas: String(
                        stay.getValue('logFilterAktivitas', 'applied') ?? ''
                    ),

                    tanggal: String(
                        stay.getValue('logFilterTanggal', 'applied') || tanggalHariIni
                    )
                };
            } else {
                // Default awal halaman: aktivitas hari ini.
                filterAktif = {
                    kata: '',
                    instansi: '',
                    aktivitas: '',
                    tanggal: tanggalHariIni
                };
            }

            // Isi nilai filter sesuai filter yang diterapkan.
            el('logSearch').value = filterAktif.kata;
            el('logFilterInstansi').value = filterAktif.instansi;
            el('logFilterAktivitas').value = filterAktif.aktivitas;
            el('logFilterTanggal').value = filterAktif.tanggal;

            filterLog();

        } catch (error) {
            console.error('Gagal memuat log:', error);

            body.innerHTML = `
                <tr>
                    <td colspan="8">
                        <div class="log-empty-content">
                            <i class="bi bi-exclamation-triangle"></i>
                            <strong>Gagal mengambil riwayat login</strong>
                            <span>${escapeHTML(error.message)}</span>
                        </div>
                    </td>
                </tr>
            `;

            el('logResultInfo').textContent = 'Gagal memuat data';
            el('logPagination').innerHTML = '';

            isiStatistik([]);
        }
    }

    // ==================== EVENT FILTER ====================

    el('logSearchBtn').addEventListener('click', cariLog);

    el('logSearch').addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            cariLog();
        }
    });

    // ==================== DETAIL AKTIVITAS ====================

    body.addEventListener('click', event => {
        const btn = event.target.closest('[data-log-id]');

        if (!btn) return;

        const log = semuaLog.find(
            x => Number(x.id) === Number(btn.dataset.logId)
        );

        if (!log) return;

        const ip = ambilIP(log);

        const data = {
            Username: log.username,
            Instansi: log.instansi,
            Aktivitas: log.aktivitas,
            Waktu: `${formatTanggal(log.tanggal)}, ${log.waktu} WIB`,
            IP: ip,
            Perangkat: log.perangkat,
            Status: log.status,
            Logout: log.aktivitas === 'Logout'
                ? `${formatTanggal(log.tanggal)}, ${log.waktu} WIB`
                : '-'
        };

        Object.entries(data).forEach(([id, value]) => {
            el('logDetail' + id).textContent = value || '-';
        });

        bootstrap.Modal
            .getOrCreateInstance(el('logDetailModal'))
            .show();
    });

    // ==================== INISIALISASI ====================

    muatLog();

})();
</script>

<?= $this->endSection() ?>