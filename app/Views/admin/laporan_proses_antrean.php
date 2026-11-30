<?= $this->extend('layouts/admin') ?>

<?= $this->section('styles') ?>
<style>
    /* =========================
       PAGE HEADING
       ========================= */
    .page-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 20px;
    }

    .heading-main {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .page-heading h1 {
        margin: 0;
        color: var(--navy);
        font-size: 23px;
        line-height: 1.25;
        font-weight: 700;
    }

    .page-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 12.5px;
    }

    .report-date {
        color: var(--muted);
        font-size: 12px;
        padding-top: 5px;
        white-space: nowrap;
    }

    /* =========================
       FILTER
       ========================= */
    .filter-box {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 11px;
        padding: 17px 18px 18px;
        margin-bottom: 18px;
    }

    .filter-title {
        display: flex;
        align-items: center;
        gap: 7px;
        color: var(--navy);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .filter-title i {
        font-size: 14px;
        color: #64748b;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
        gap: 12px;
        align-items: end;
    }

    .field label {
        display: block;
        margin-bottom: 6px;
        color: #667085;
        font-size: 11px;
        font-weight: 600;
    }

    .filter-box .form-control,
    .filter-box .form-select {
        height: 39px;
        border: 1px solid #dfe4ea;
        border-radius: 7px;
        color: var(--text);
        font-size: 12.5px;
        box-shadow: none;
    }

    .filter-box .form-control:focus,
    .filter-box .form-select:focus {
        border-color: #aab7c8;
    }

    .btn-filter,
    .btn-export {
        height: 39px;
        border-radius: 7px;
        border: none;
        padding: 0 16px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        text-decoration: none;
        width: auto;
        flex-shrink: 0;
    }

    .btn-filter {
        background: var(--navy);
        color: #fff;
    }

    .btn-filter:hover {
        background: var(--navy-light);
        color: #fff;
    }

    .btn-export {
        background: #5fb967;
        color: #fff;
        cursor: pointer;
    }

    .btn-export:hover {
        background: rgb(52, 116, 57);
        color: #fff;
    }

    /* =========================
       TABLE
       ========================= */
    .table-panel {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 11px;
        overflow: hidden;
    }

    .table-toolbar {
        min-height: 54px;
        padding: 10px 17px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid var(--border);
    }

    .table-toolbar-title {
        color: var(--navy);
        font-size: 13px;
        font-weight: 700;
    }

    .table-toolbar-info {
        color: var(--muted);
        font-size: 11px;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 1120px;
        border-collapse: collapse;
    }

    .report-table th {
        background: #f8f9fb;
        color: #475467;
        border-bottom: 1px solid #dfe4ea;
        border-right: 1px solid #edf0f3;
        padding: 12px 9px;
        font-size: 11px;
        font-weight: 700;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }

    .report-table th:nth-child(2),
    .report-table td:nth-child(2) {
        white-space: nowrap;
        min-width: 95px;
    }

    .report-table td {
        height: 50px;
        padding: 9px;
        border-bottom: 1px solid #edf0f3;
        border-right: 1px solid #f0f2f5;
        color: #344054;
        font-size: 12px;
        text-align: center;
        vertical-align: middle;
    }

    .report-table tbody tr.data-row:hover {
        background: #fbfcfd;
    }

    .date-row td {
        height: 39px;
        padding: 8px 13px;
        background: #fff8dc;
        color: #735d09;
        border-bottom: 1px solid #eee2ae;
        text-align: left;
        font-weight: 700;
        font-size: 12px;
    }

    .date-row i {
        margin-right: 7px;
    }

    .queue-number {
        color: var(--navy);
        font-weight: 700;
        font-size: 13px;
    }

    .petugas {
        text-align: center !important;
    }

    .instansi {
        font-weight: 700;
        color: var(--navy) !important;
        text-align: center !important;
    }

    .booking {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #667085;
    }

    .booking.yes {
        color: var(--green);
        font-weight: 600;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 68px;
        height: 24px;
        padding: 0 8px;
        border-radius: 5px;
        font-size: 10.5px;
        font-weight: 700;
    }

    .status-selesai {
        color: #176b42;
        background: #e8f5ed;
    }

    .status-proses {
        color: #7a5c00;
        background: #fff4cf;
    }

    .status-menunggu {
        color: #5b6472;
        background: #eef1f4;
    }

    /* EMPTY STATE */
    .table-empty {
        padding: 35px 20px !important;
        text-align: center !important;
        border-right: none !important;
    }

    .empty-content i {
        display: block;
        color: #b4beca;
        font-size: 30px;
        margin-bottom: 9px;
    }

    .empty-content strong {
        display: block;
        color: #667085;
        font-size: 13px;
    }

    .empty-content span {
        display: block;
        color: #98a2b3;
        font-size: 11px;
        margin-top: 5px;
    }

    /* =========================
       TABLE FOOTER
       ========================= */
    .table-footer {
        padding: 13px 17px;
        border-top: 1px solid var(--border);
        color: #98a2b3;
        font-size: 11px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    /* =========================
       PAGINATION
       ========================= */
    .pagination-wrapper {
        padding: 12px 17px;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 5px;
    }

    .pagination-link {
        min-width: 32px;
        height: 32px;
        padding: 0 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e1e6ed;
        border-radius: 6px;
        background: #fff;
        color: #667085;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s ease;
    }

    .pagination-link:hover {
        background: #f3f5f8;
        color: var(--navy);
        border-color: #cbd3df;
    }

    .pagination-link.active {
        background: var(--navy);
        color: #fff;
        border-color: var(--navy);
    }

    .pagination-link.disabled {
        color: #c4cad3;
        background: #f8f9fb;
        border-color: #edf0f3;
        pointer-events: none;
    }

    .pagination-ellipsis {
        padding: 0 4px;
        color: #98a2b3;
        font-size: 12px;
    }

    /* =========================
       RESPONSIVE
       ========================= */
    @media (max-width: 1250px) {
        .filter-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .btn-filter,
        .btn-export {
            width: 100%;
        }
    }

    @media (max-width: 900px) {
        .page-heading {
            display: block;
        }

        .report-date {
            margin-top: 8px;
        }
    }

    @media (max-width: 700px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }

        .page-heading h1 {
            font-size: 20px;
        }

        .table-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .table-toolbar .btn-export {
            width: auto;
        }

        .table-footer {
            flex-direction: column;
        }

        .pagination-wrapper {
            justify-content: center;
            flex-wrap: wrap;
        }
    }
</style>
<?= $this->endSection() ?>


<?= $this->section('pageTitle') ?>
<div class="page-heading">
    <div class="heading-main">
        <div>
            <h1>Laporan Proses Antrean</h1>
            <p>
                Menampilkan riwayat proses antrean berdasarkan periode
                dan status antrean.
            </p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>


<?= $this->section('content') ?>

<?php
$namaBulan = [
    1  => 'Januari',
    2  => 'Februari',
    3  => 'Maret',
    4  => 'April',
    5  => 'Mei',
    6  => 'Juni',
    7  => 'Juli',
    8  => 'Agustus',
    9  => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];

$formatTanggal = static function ($tanggal) {
    if (empty($tanggal)) {
        return '—';
    }

    $timestamp = strtotime($tanggal);

    if ($timestamp === false) {
        return '—';
    }

    return date('d/m/Y', $timestamp);
};

$formatWaktu = static function ($waktu) {
    if (empty($waktu)) {
        return '—';
    }

    $timestamp = strtotime($waktu);

    return $timestamp === false
        ? '—'
        : date('H:i:s', $timestamp);
};

$statusLabel = static function ($status) {
    switch (strtoupper((string) $status)) {
        case 'SELESAI':
            return 'Selesai';

        case 'DIPANGGIL':
            return 'Dipanggil';

        case 'DILAYANI':
            return 'Dilayani';

        case 'PENDING':
            return 'Pending';

        case 'MENUNGGU':
        default:
            return 'Menunggu';
    }
};

$statusClass = static function ($status) {
    switch (strtoupper((string) $status)) {
        case 'SELESAI':
            return 'status-selesai';

        case 'DIPANGGIL':
        case 'DILAYANI':
        case 'PENDING':
            return 'status-proses';

        case 'MENUNGGU':
        default:
            return 'status-menunggu';
    }
};

/*
 * DATA PAGINATION
 * Maksimal 10 baris setiap halaman.
 */
$requestFilter = service('request')->getGet();

$semuaLaporan = array_values((array) ($laporan ?? []));

$totalLaporan = count($semuaLaporan);
$batasData = 10;

$totalHalaman = (int) ceil($totalLaporan / $batasData);

$halamanAktif = max(1, (int) ($requestFilter['page'] ?? 1));

if ($totalHalaman > 0) {
    $halamanAktif = min($halamanAktif, $totalHalaman);
} else {
    $halamanAktif = 1;
}

$offset = ($halamanAktif - 1) * $batasData;

$dataHalaman = array_slice(
    $semuaLaporan,
    $offset,
    $batasData
);

$nomorAwal = $totalLaporan > 0 ? $offset + 1 : 0;
$nomorAkhir = min($offset + $batasData, $totalLaporan);

/*
 * Parameter filter dipertahankan saat berpindah halaman.
 */
$parameterPagination = $requestFilter;
unset($parameterPagination['page']);

$urlPagination = static function ($halaman) use ($parameterPagination) {
    $parameter = $parameterPagination;
    $parameter['page'] = $halaman;

    return site_url('admin/laporan-proses-antrean')
        . '?' . http_build_query($parameter);
};

/*
 * Kelompokkan data halaman berdasarkan tanggal tiket antrean.
 */
$kelompokLaporan = [];

foreach ($dataHalaman as $item) {
    $tanggal = $item['tanggal_antrean']
        ?? $item['waktu_masuk']
        ?? '';

    $kunciTanggal = $tanggal !== ''
        ? date('Y-m-d', strtotime($tanggal))
        : 'tanpa-tanggal';

    $kelompokLaporan[$kunciTanggal][] = $item;
}

/*
 * Periksa apakah pengguna benar-benar menerapkan filter.
 */
$filterDigunakan =
    !empty($requestFilter['tanggal_mulai']) ||
    !empty($requestFilter['tanggal_selesai']) ||
    !empty($requestFilter['status']) ||
    !empty($requestFilter['instansi']);
?>

<!-- FILTER -->
<div class="filter-box">
    <div class="filter-title">
        <i class="bi bi-funnel"></i>
        Filter Laporan
    </div>

    <form
        id="filterForm"
        method="get"
        action="<?= site_url('admin/laporan-proses-antrean') ?>"
    >
        <div class="filter-grid">

            <div class="field">
                <label for="tanggalMulai">Tanggal Mulai</label>
                <input
                    type="date"
                    id="tanggalMulai"
                    name="tanggal_mulai"
                    class="form-control"
                    value="<?= esc($tanggalMulai ?? date('Y-m-d')) ?>"
                >
            </div>

            <div class="field">
                <label for="tanggalSelesai">Tanggal Selesai</label>
                <input
                    type="date"
                    id="tanggalSelesai"
                    name="tanggal_selesai"
                    class="form-control"
                    value="<?= esc($tanggalSelesai ?? date('Y-m-d')) ?>"
                >
            </div>

            <div class="field">
                <label for="statusAntrean">Status Antrean</label>
                <select
                    id="statusAntrean"
                    name="status"
                    class="form-select"
                >
                    <option value="">Semua Antrean</option>

                    <option
                        value="menunggu"
                        <?= ($filterStatus ?? '') === 'menunggu' ? 'selected' : '' ?>
                    >
                        Menunggu
                    </option>

                    <option
                        value="dilayani"
                        <?= ($filterStatus ?? '') === 'dilayani' ? 'selected' : '' ?>
                    >
                        Dilayani
                    </option>

                    <option
                        value="pending"
                        <?= ($filterStatus ?? '') === 'pending' ? 'selected' : '' ?>
                    >
                        Pending
                    </option>

                    <option
                        value="selesai"
                        <?= ($filterStatus ?? '') === 'selesai' ? 'selected' : '' ?>
                    >
                        Selesai
                    </option>
                </select>
            </div>

            <div class="field">
                <label for="instansi">Instansi</label>
                <select
                    id="instansi"
                    name="instansi"
                    class="form-select"
                >
                    <option value="">Semua Instansi</option>

                    <?php foreach (($daftarInstansi ?? []) as $itemInstansi): ?>
                        <?php $namaInstansi = $itemInstansi['nama_instansi'] ?? ''; ?>

                        <option
                            value="<?= esc($namaInstansi) ?>"
                            <?= ($filterInstansi ?? '') === $namaInstansi ? 'selected' : '' ?>
                        >
                            <?= esc($namaInstansi) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <button type="submit" class="btn-filter w-100">
                    <i class="bi bi-search"></i>
                    Cari Data
                </button>
            </div>

        </div>
    </form>
</div>


<!-- TABLE -->
<div class="table-panel">

    <div class="table-toolbar">
        <div>
            <div class="table-toolbar-title">Data Proses Antrean</div>
            <div class="table-toolbar-info">
                Riwayat pengambilan, pemanggilan, dan penyelesaian antrean
            </div>
        </div>

        <button
            type="button"
            class="btn-export"
            id="exportExcel"
        >
            <i class="bi bi-file-earmark-excel"></i>
            Ekspor Excel
        </button>
    </div>

    <div class="table-wrap">
        <table class="report-table" id="reportTable">
            <thead>
                <tr>
                    <th style="width:45px;">No</th>
                    <th>Tanggal</th>
                    <th>Petugas</th>
                    <th>Nomor<br>Antrean</th>
                    <th>Waktu<br>Ambil</th>
                    <th>Waktu<br>Panggil</th>
                    <th>Waktu<br>Selesai</th>
                    <th>Instansi</th>
                    <th>Layanan</th>
                    <th>Kategori<br>Antrean</th>
                    <th>Booking</th>
                    <th>Diteruskan<br>Dari</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($totalLaporan === 0): ?>
                    <tr>
                        <td colspan="13" class="table-empty">
                            <div class="empty-content">
                                <i class="bi bi-calendar2-x"></i>

                                <?php if ($filterDigunakan): ?>
                                    <strong>
                                        Data antrean tidak ditemukan
                                    </strong>
                                    <span>
                                        Tidak ada riwayat proses antrean yang sesuai
                                        dengan periode dan filter yang dipilih.
                                    </span>
                                <?php else: ?>
                                    <strong>
                                        Belum ada data proses antrean
                                    </strong>
                                    <span>
                                        Riwayat pengambilan, pemanggilan, dan
                                        penyelesaian antrean belum tersedia.
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>

                    <?php $nomor = $nomorAwal; ?>

                    <?php foreach ($kelompokLaporan as $tanggal => $barisTanggal): ?>

                        <?php foreach ($barisTanggal as $row): ?>
                            <?php
                            $status = strtoupper(
                                (string) ($row['status_layanan'] ?? 'MENUNGGU')
                            );

                            $nomorAntrean = $row['nomor_antrean'] ?? null;

                            $waktuAmbil = $row['waktu_ambil']
                                ?? $row['waktu_masuk']
                                ?? null;

                            $waktuPanggil = $row['waktu_mulai'] ?? null;
                            $waktuSelesai = $row['waktu_selesai'] ?? null;

                            $jenisAntrean = strtoupper(
                                (string) ($row['jenis_antrean'] ?? '')
                            );

                            $kategoriAntrean = $jenisAntrean === 'PRIORITAS'
                                ? 'Prioritas'
                                : ($jenisAntrean === 'BIASA' ? 'Umum' : '—');
                            ?>

                            <tr class="data-row">
                                <td><?= $nomor++ ?></td>

                                <td>
                                    <?= $tanggal === 'tanpa-tanggal'
                                        ? 'Tidak diketahui'
                                        : esc($formatTanggal($tanggal)) ?>
                                </td>

                                <td class="petugas">
                                    <?= esc($row['nama_petugas'] ?? '—') ?>
                                </td>

                                <td class="queue-number">
                                    <?= $nomorAntrean !== null
                                        ? esc((string) $nomorAntrean)
                                        : '—' ?>
                                </td>

                                <td><?= esc($formatWaktu($waktuAmbil)) ?></td>
                                <td><?= esc($formatWaktu($waktuPanggil)) ?></td>
                                <td><?= esc($formatWaktu($waktuSelesai)) ?></td>

                                <td class="instansi">
                                    <?= esc($row['nama_instansi'] ?? '—') ?>
                                </td>

                                <td><?= esc($row['nama_layanan'] ?? '—') ?></td>
                                <td><?= esc($kategoriAntrean) ?></td>

                                <td>
                                    <span class="booking">—</span>
                                </td>

                                <td>
                                    <?= esc($row['nama_instansi_asal'] ?? '—') ?>
                                </td>

                                <td>
                                    <span class="status-badge <?= esc($statusClass($status)) ?>">
                                        <?= esc($statusLabel($status)) ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endforeach; ?>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- FOOTNOTE TABEL -->
    <div class="table-footer">
        <span>
            Menampilkan
            <?= number_format($nomorAwal, 0, ',', '.') ?>–<?= number_format($nomorAkhir, 0, ',', '.') ?>
            dari <?= number_format($totalLaporan, 0, ',', '.') ?>
            data proses antrean
        </span>

        <span>
            Data berdasarkan riwayat pengambilan, pemanggilan, dan penyelesaian antrean
        </span>
    </div>

    <!-- PAGINATION -->
    <?php if ($totalLaporan > $batasData): ?>
        <div class="pagination-wrapper">

            <!-- SEBELUMNYA -->
            <a
                href="<?= $halamanAktif > 1 ? esc($urlPagination($halamanAktif - 1)) : '#' ?>"
                class="pagination-link <?= $halamanAktif <= 1 ? 'disabled' : '' ?>"
                aria-label="Halaman sebelumnya"
            >
                <i class="bi bi-chevron-left"></i>
            </a>

            <?php
            $rentangHalaman = [];

            for ($i = 1; $i <= $totalHalaman; $i++) {
                if (
                    $i === 1 ||
                    $i === $totalHalaman ||
                    abs($i - $halamanAktif) <= 1
                ) {
                    $rentangHalaman[] = $i;
                }
            }

            $halamanSebelumnya = 0;

            foreach ($rentangHalaman as $i):
                if ($halamanSebelumnya > 0 && $i - $halamanSebelumnya > 1):
            ?>
                    <span class="pagination-ellipsis">...</span>
                <?php endif; ?>

                <a
                    href="<?= esc($urlPagination($i)) ?>"
                    class="pagination-link <?= $i === $halamanAktif ? 'active' : '' ?>"
                    <?= $i === $halamanAktif ? 'aria-current="page"' : '' ?>
                >
                    <?= $i ?>
                </a>

            <?php
                $halamanSebelumnya = $i;
            endforeach;
            ?>

            <!-- SELANJUTNYA -->
            <a
                href="<?= $halamanAktif < $totalHalaman ? esc($urlPagination($halamanAktif + 1)) : '#' ?>"
                class="pagination-link <?= $halamanAktif >= $totalHalaman ? 'disabled' : '' ?>"
                aria-label="Halaman selanjutnya"
            >
                <i class="bi bi-chevron-right"></i>
            </a>

        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('filterForm');
    const exportButton = document.getElementById('exportExcel');

    const tanggalMulai = document.getElementById('tanggalMulai');
    const tanggalSelesai = document.getElementById('tanggalSelesai');
    const status = document.getElementById('statusAntrean');
    const instansi = document.getElementById('instansi');

    // Validasi tanggal sebelum filter diterapkan.
    if (filterForm) {
        filterForm.addEventListener('submit', function (event) {
            const mulai = tanggalMulai ? tanggalMulai.value : '';
            const selesai = tanggalSelesai ? tanggalSelesai.value : '';

            if (mulai && selesai && mulai > selesai) {
                event.preventDefault();
                alert('Tanggal mulai tidak boleh lebih besar dari tanggal selesai.');
            }
        });
    }

    // Ekspor Excel tetap mengikuti nilai filter yang sedang dipilih.
    if (exportButton) {
        exportButton.addEventListener('click', function () {
            const params = new URLSearchParams();

            if (tanggalMulai && tanggalMulai.value) {
                params.set('tanggal_mulai', tanggalMulai.value);
            }

            if (tanggalSelesai && tanggalSelesai.value) {
                params.set('tanggal_selesai', tanggalSelesai.value);
            }

            if (status && status.value) {
                params.set('status', status.value);
            }

            if (instansi && instansi.value) {
                params.set('instansi', instansi.value);
            }

            const baseUrl = '<?= site_url('admin/laporan-proses-antrean/export') ?>';

            window.location.assign(
                baseUrl + (params.toString() ? '?' + params.toString() : '')
            );
        });
    }
});
</script>
<?= $this->endSection() ?>