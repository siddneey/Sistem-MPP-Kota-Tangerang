<?= $this->extend('layouts/admin') ?>

<?= $this->section('styles') ?>
<style>
    /* PAGE HEADING */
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

    /* FILTER */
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
        grid-template-columns: minmax(180px, 1fr) minmax(180px, 1fr) minmax(180px, 1fr) minmax(110px, 0.55fr);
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
        width: 100%;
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

    .filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .filter-actions .btn-filter {
        width: 100%;
        min-width: 0;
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
    }

    .btn-export:hover {
        background: rgb(52, 116, 57);
        color: #fff;
    }

    .btn-export.secondary {
        background: #64748b;
    }

    .btn-export.secondary:hover {
        background: #475467;
        color: #fff;
    }

    /* TABLE */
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
        margin-top: 3px;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .report-table th {
        height: 45px;
        background: #f8f9fb;
        color: #475467;
        border-bottom: 1px solid #dfe4ea;
        padding: 10px 12px;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        vertical-align: middle;
    }

    .report-table th:nth-child(2),
    .report-table td:nth-child(2) {
        width: 210px;
        text-align: center;
    }

    .report-table th:nth-child(3),
    .report-table td:nth-child(3) {
        width: 140px;
        text-align: center;
    }

    .report-table td {
        min-height: 42px;
        padding: 10px 12px;
        border-bottom: 1px solid #edf0f3;
        color: #475467;
        font-size: 12px;
        vertical-align: middle;
    }

    .report-table tbody tr:hover {
        background: #fbfcfd;
    }

    .instansi-row td {
        background: #fafafa;
        color: var(--navy);
        font-weight: 700;
    }

    .service-name {
        padding-left: 30px !important;
    }

    .total-row td {
        background: #eaf5e3;
        color: #344054;
        font-weight: 700;
        border-top: 1px solid #dcebd3;
        border-bottom: none;
    }

    .btn-detail {
        min-height: 30px;
        padding: 0 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        background: rgb(43, 99, 47);
        color: #fff;
        border: none;
        cursor: pointer;
        transition: background-color .15s ease;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-detail:hover {
        background: rgb(71, 162, 77);
        color: #fff;
    }

    /* EMPTY STATE */
    .empty-row {
        padding: 35px 20px !important;
        text-align: center;
        border-bottom: none !important;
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

    /* TABLE FOOTER */
    .table-footer {
        padding: 13px 17px;
        border-top: 1px solid var(--border);
        color: #98a2b3;
        font-size: 11px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    /* PAGINATION */
    .pagination-wrapper {
        padding: 13px 17px;
        border-top: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 5px;
        flex-wrap: wrap;
    }

    .pagination-link {
        min-width: 31px;
        height: 31px;
        padding: 0 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e7ed;
        border-radius: 6px;
        color: #475467;
        background: #fff;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
        transition: all .15s ease;
    }

    .pagination-link:hover {
        background: #f3f6fa;
        border-color: #cbd5e1;
        color: var(--navy);
    }

    .pagination-link.active {
        background: var(--navy);
        border-color: var(--navy);
        color: #fff;
        cursor: default;
    }

    .pagination-link.disabled {
        color: #c0c7d0;
        background: #f8f9fb;
        border-color: #edf0f3;
        pointer-events: none;
        cursor: default;
    }

    .pagination-ellipsis {
        min-width: 22px;
        text-align: center;
        color: #98a2b3;
        font-size: 11px;
    }

    /* RESPONSIVE */
    @media (max-width: 1250px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-actions {
            grid-column: 1 / -1;
        }

        .filter-actions button {
            flex: 1;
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

        .filter-actions {
            grid-column: auto;
            flex-direction: column;
        }

        .filter-actions button {
            width: 100%;
        }

        .filter-actions .btn-filter {
            min-width: 0;
        }

        .page-heading h1 {
            font-size: 20px;
        }

        .table-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .table-footer {
            flex-direction: column;
        }

        .pagination-wrapper {
            justify-content: center;
        }
    }
</style>
<?= $this->endSection() ?>


<?= $this->section('pageTitle') ?>
<div class="page-heading">
    <div class="heading-main">
        <div>
            <h1>Laporan Ringkasan Antrean</h1>
            <p>
                Menampilkan ringkasan jumlah antrean selesai berdasarkan
                periode dan instansi layanan.
            </p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>


<?= $this->section('content') ?>

<?php
/*
 * Kelompokkan ringkasan berdasarkan instansi.
 * Struktur dan perhitungan data tetap mengikuti controller.
 */
$ringkasanPerInstansi = [];
$totalAntreanLaporan = 0;

foreach (($ringkasan ?? []) as $row) {
    $key = (string) ($row['instansi_id'] ?? '');

    if (!isset($ringkasanPerInstansi[$key])) {
        $ringkasanPerInstansi[$key] = [
            'instansi_id'   => $row['instansi_id'] ?? '',
            'nama_instansi' => $row['nama_instansi'] ?? 'Instansi',
            'total'         => 0,
            'layanan'       => [],
        ];
    }

    // Gunakan alias yang dikirim oleh controller.
    $jumlah = (int) ($row['total_riwayat'] ?? 0);

    $ringkasanPerInstansi[$key]['total'] += $jumlah;
    $totalAntreanLaporan += $jumlah;

    $ringkasanPerInstansi[$key]['layanan'][] = [
        'nama_layanan' => $row['nama_layanan'] ?? 'Layanan tidak diketahui',
        'jumlah_antrean' => $jumlah,
    ];
}

$totalInstansiDitampilkan = count($ringkasanPerInstansi);

/*
 * PAGINATION
 * Pagination dihitung berdasarkan jumlah instansi,
 * sehingga seluruh layanan milik satu instansi tetap satu kelompok.
 */
$batasData = 10;
$totalHalaman = (int) ceil($totalInstansiDitampilkan / $batasData);

$halamanAktif = max(
    1,
    (int) (service('request')->getGet('page') ?? 1)
);

if ($totalHalaman > 0) {
    $halamanAktif = min($halamanAktif, $totalHalaman);
}

$offset = ($halamanAktif - 1) * $batasData;

$ringkasanPerInstansiHalaman = array_slice(
    $ringkasanPerInstansi,
    $offset,
    $batasData,
    true
);

$nomorMulai = $totalInstansiDitampilkan > 0 ? $offset + 1 : 0;
$nomorSelesai = min(
    $offset + $batasData,
    $totalInstansiDitampilkan
);

/*
 * Siapkan parameter URL pagination.
 * Filter tetap dibawa, tetapi parameter page diganti sesuai halaman tujuan.
 */
$parameterPagination = service('request')->getGet();
unset($parameterPagination['page']);

/*
 * Periksa apakah pengguna benar-benar menerapkan filter.
 */
$requestFilter = service('request')->getGet();

$filterDigunakan =
    !empty($requestFilter['tanggal_mulai']) ||
    !empty($requestFilter['tanggal_selesai']) ||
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
        action="<?= site_url('admin/laporan-ringkasan-antrean') ?>"
    >
        <div class="filter-grid">

            <div class="field">
                <label for="tanggalMulai">Tanggal Mulai</label>
                <input
                    type="date"
                    id="tanggalMulai"
                    name="tanggal_mulai"
                    class="form-control"
                    value="<?= esc($tanggalMulai ?? ($_GET['tanggal_mulai'] ?? date('Y-m-d'))) ?>"
                >
            </div>

            <div class="field">
                <label for="tanggalSelesai">Tanggal Selesai</label>
                <input
                    type="date"
                    id="tanggalSelesai"
                    name="tanggal_selesai"
                    class="form-control"
                    value="<?= esc($tanggalSelesai ?? ($_GET['tanggal_selesai'] ?? date('Y-m-d'))) ?>"
                >
            </div>

            <div class="field">
                <label for="instansi">Instansi</label>
                <select id="instansi" name="instansi" class="form-select">
                    <option value="">Semua Instansi</option>

                    <?php foreach (($daftarInstansi ?? []) as $item): ?>
                        <option
                            value="<?= esc($item['id']) ?>"
                            <?= (string) ($filterInstansi ?? ($_GET['instansi'] ?? '')) === (string) $item['id'] ? 'selected' : '' ?>
                        >
                            <?= esc($item['nama_instansi']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-filter">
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
            <div class="table-toolbar-title">Ringkasan Riwayat Layanan</div>
            <div class="table-toolbar-info">
                Rekap jumlah antrean selesai berdasarkan instansi dan layanan
            </div>
        </div>

        <a
            href="<?= site_url('admin/laporan-ringkasan-antrean/export') . '?' . http_build_query([
                'tanggal_mulai' => $tanggalMulai ?? date('Y-m-d'),
                'tanggal_selesai' => $tanggalSelesai ?? date('Y-m-d'),
                'instansi' => $filterInstansi ?? '',
            ]) ?>"
            class="btn-export"
        >
            <i class="bi bi-file-earmark-excel"></i>
            Ekspor Excel
        </a>
    </div>

    <div class="table-wrap">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Instansi</th>
                    <th>Jumlah Riwayat Layanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($ringkasanPerInstansi)): ?>
                    <tr>
                        <td colspan="3" class="empty-row">
                            <div class="empty-content">
                                <i class="bi bi-calendar2-x"></i>

                                <?php if ($filterDigunakan): ?>
                                    <strong>
                                        Data ringkasan antrean tidak ditemukan
                                    </strong>
                                    <span>
                                        Tidak ada riwayat antrean selesai yang sesuai
                                        dengan periode dan instansi yang dipilih.
                                    </span>
                                <?php else: ?>
                                    <strong>
                                        Belum ada data ringkasan antrean
                                    </strong>
                                    <span>
                                        Data riwayat antrean selesai belum tersedia
                                        untuk ditampilkan dalam laporan.
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($ringkasanPerInstansiHalaman as $instansi): ?>
                        <tr class="instansi-row">
                            <td><?= esc($instansi['nama_instansi']) ?></td>

                            <td>
                                <?= number_format($instansi['total'], 0, ',', '.') ?>
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="btn-detail"
                                    onclick="toggleDetail('detail-instansi-<?= esc($instansi['instansi_id']) ?>', this)"
                                    aria-expanded="false"
                                >
                                    Lihat Detail
                                </button>
                            </td>
                        </tr>

                        <?php foreach ($instansi['layanan'] as $index => $layanan): ?>
                            <tr
                                class="service-detail-row detail-instansi-<?= esc($instansi['instansi_id']) ?>"
                                hidden
                            >
                                <td class="service-name">
                                    – <?= esc($layanan['nama_layanan'] ?: 'Layanan tidak diketahui') ?>
                                </td>

                                <td>
                                    <?= number_format($layanan['jumlah_antrean'], 0, ',', '.') ?>
                                </td>

                                <td></td>
                            </tr>
                        <?php endforeach; ?>

                    <?php endforeach; ?>

                <?php endif; ?>
            </tbody>

            <?php if (!empty($ringkasanPerInstansi)): ?>
                <tfoot>
                    <tr class="total-row">
                        <td>TOTAL</td>
                        <td>
                            <?= number_format($totalAntreanLaporan, 0, ',', '.') ?>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            <?php endif; ?>

        </table>
    </div>

    <!-- FOOTNOTE TABEL -->
    <div class="table-footer">
        <span>
            Menampilkan
            <?= number_format($nomorMulai, 0, ',', '.') ?>–<?= number_format($nomorSelesai, 0, ',', '.') ?>
            dari <?= number_format($totalInstansiDitampilkan, 0, ',', '.') ?> instansi
        </span>

        <span>
            Total <?= number_format($totalAntreanLaporan, 0, ',', '.') ?>
            antrean selesai berdasarkan riwayat layanan
        </span>
    </div>

    <!-- PAGINATION -->
    <?php if ($totalInstansiDitampilkan > $batasData): ?>
        <?php
        $daftarHalaman = [];

        // Halaman pertama.
        $daftarHalaman[] = 1;

        // Halaman di sekitar halaman aktif.
        for (
            $i = max(2, $halamanAktif - 1);
            $i <= min($totalHalaman - 1, $halamanAktif + 1);
            $i++
        ) {
            $daftarHalaman[] = $i;
        }

        // Halaman terakhir.
        if ($totalHalaman > 1) {
            $daftarHalaman[] = $totalHalaman;
        }

        $daftarHalaman = array_values(array_unique($daftarHalaman));
        sort($daftarHalaman);

        $halamanSebelumnya = $halamanAktif - 1;
        $halamanBerikutnya = $halamanAktif + 1;
        ?>

        <div class="pagination-wrapper">

            <!-- PREVIOUS -->
            <?php if ($halamanAktif > 1): ?>
                <?php
                $urlSebelumnya = site_url('admin/laporan-ringkasan-antrean')
                    . '?' . http_build_query(array_merge(
                        $parameterPagination,
                        ['page' => $halamanSebelumnya]
                    ));
                ?>

                <a href="<?= esc($urlSebelumnya) ?>" class="pagination-link">
                    <i class="bi bi-chevron-left"></i>
                </a>
            <?php else: ?>
                <span class="pagination-link disabled">
                    <i class="bi bi-chevron-left"></i>
                </span>
            <?php endif; ?>

            <!-- NOMOR HALAMAN -->
            <?php
            $halamanTerakhirDitampilkan = 0;

            foreach ($daftarHalaman as $nomorHalaman):
                if (
                    $halamanTerakhirDitampilkan > 0 &&
                    $nomorHalaman - $halamanTerakhirDitampilkan > 1
                ):
            ?>
                    <span class="pagination-ellipsis">...</span>
                <?php endif; ?>

                <?php if ($nomorHalaman === $halamanAktif): ?>
                    <span class="pagination-link active">
                        <?= $nomorHalaman ?>
                    </span>
                <?php else: ?>
                    <?php
                    $urlHalaman = site_url('admin/laporan-ringkasan-antrean')
                        . '?' . http_build_query(array_merge(
                            $parameterPagination,
                            ['page' => $nomorHalaman]
                        ));
                    ?>

                    <a href="<?= esc($urlHalaman) ?>" class="pagination-link">
                        <?= $nomorHalaman ?>
                    </a>
                <?php endif; ?>

                <?php
                $halamanTerakhirDitampilkan = $nomorHalaman;
            endforeach;
            ?>

            <!-- NEXT -->
            <?php if ($halamanAktif < $totalHalaman): ?>
                <?php
                $urlBerikutnya = site_url('admin/laporan-ringkasan-antrean')
                    . '?' . http_build_query(array_merge(
                        $parameterPagination,
                        ['page' => $halamanBerikutnya]
                    ));
                ?>

                <a href="<?= esc($urlBerikutnya) ?>" class="pagination-link">
                    <i class="bi bi-chevron-right"></i>
                </a>
            <?php else: ?>
                <span class="pagination-link disabled">
                    <i class="bi bi-chevron-right"></i>
                </span>
            <?php endif; ?>

        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
function toggleDetail(className, button) {
    document.querySelectorAll('.' + className).forEach(function (row) {
        row.hidden = !row.hidden;
    });

    const expanded = button.getAttribute('aria-expanded') === 'true';

    button.setAttribute('aria-expanded', String(!expanded));
    button.textContent = expanded ? 'Lihat Detail' : 'Tutup Detail';
}

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('filterForm');
    const mulai = document.getElementById('tanggalMulai');
    const selesai = document.getElementById('tanggalSelesai');

    // Validasi tanggal sebelum filter diterapkan.
    if (form && mulai && selesai) {
        form.addEventListener('submit', function (event) {
            if (mulai.value && selesai.value && mulai.value > selesai.value) {
                event.preventDefault();
                alert('Tanggal mulai tidak boleh lebih besar dari tanggal selesai.');
            }
        });
    }
});
</script>
<?= $this->endSection() ?>