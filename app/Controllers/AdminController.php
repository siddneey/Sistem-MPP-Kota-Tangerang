<?php

namespace App\Controllers;

use App\Services\DisplayService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use RuntimeException;
use Throwable;

class AdminController extends BaseController
{
    protected DisplayService $displayService;

    public function __construct()
    {
        $this->displayService = new DisplayService();
    }


    /**
     * Dashboard khusus Admin.
     */
    public function dashboard()
    {
        $db = \Config\Database::connect();

        $tanggalHariIni = date('Y-m-d');
        $tanggalInput = $this->request->getGet('tanggal');

        // Validasi tanggal yang dipilih.
        $tanggalDipilih = $this->validasiTanggal($tanggalInput)
            ? $tanggalInput
            : $tanggalHariIni;

        // Rekap jumlah layanan yang selesai berdasarkan tanggal antrean.
        // LEFT JOIN memastikan semua instansi tetap muncul,
        // meskipun belum memiliki antrean pada tanggal tersebut.
        $sql = "
            SELECT
                i.id,
                i.nama_instansi,
                i.logo,
                i.status,
                COALESCE(rekap.total_selesai, 0) AS total_selesai
            FROM instansi i
            LEFT JOIN (
                SELECT
                    rl.instansi_id,
                    COUNT(rl.id) AS total_selesai
                FROM riwayat_layanan rl
                INNER JOIN antrean a
                    ON a.id = rl.antrean_id
                WHERE a.tanggal_antrean = ?
                AND rl.status_layanan = 'SELESAI'
                GROUP BY rl.instansi_id
            ) rekap ON rekap.instansi_id = i.id
            ORDER BY i.nama_instansi ASC
        ";

        $instansi = $db->query($sql, [$tanggalDipilih])
            ->getResultArray();

        $totalInstansi = count($instansi);
        $totalAktif = 0;
        $totalNonaktif = 0;
        $totalSelesai = 0;

        foreach ($instansi as $item) {
            $status = strtolower(trim((string) ($item['status'] ?? 'aktif')));

            if ($status === 'aktif') {
                $totalAktif++;
            } else {
                $totalNonaktif++;
            }

            $totalSelesai += (int) $item['total_selesai'];
        }

        return view('admin/dashboard', [
            'activeMenu'     => 'dashboard',
            'tanggalHariIni' => $tanggalHariIni,
            'tanggalDipilih' => $tanggalDipilih,
            'instansi'       => $instansi,
            'totalInstansi'  => $totalInstansi,
            'totalAktif'     => $totalAktif,
            'totalNonaktif'  => $totalNonaktif,
            'totalSelesai'   => $totalSelesai,
        ]);
    }

    /**
     * Simpan status aktual instansi.
     * Hanya menerima request POST dari Admin.
     */
    public function updateStatusInstansi($id)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Request tidak valid.',
            ]);
        }

        $status = $this->request->getPost('status');

        if (! in_array($status, ['Aktif', 'Nonaktif'], true)) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Status tidak valid.',
                'status'   => $status,
                'csrfHash' => csrf_hash(),
            ]);
        }

        $db = \Config\Database::connect();
        $builder = $db->table('instansi');

        $instansi = $builder->where('id', (int) $id)->get()->getRowArray();

        if (! $instansi) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Instansi tidak ditemukan.',
            ]);
        }

        $berhasil = $db->table('instansi')
            ->where('id', (int) $id)
            ->update(['status' => $status]);

        if (! $berhasil) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Status gagal disimpan.',
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Status instansi berhasil diperbarui.',
            'status'  => $status,
            'csrfHash' => csrf_hash(),
        ]);
    }

    /** GET /display — pilih kelompok. */
    public function index()
    {

try {
            $db = db_connect();
            $kelompok = $db->table('kelompok')
                ->select('id, nama_kelompok, suara')
                ->orderBy('id', 'ASC')->get()->getResultArray();
            $grup = $db->table('grup')
                ->select('id, nama_grup, kelompok_id')
                ->orderBy('kelompok_id', 'ASC')->orderBy('id', 'ASC')
                ->get()->getResultArray();
            return view('display/pilih_kelompok', compact('kelompok', 'grup'));
        } catch (Throwable $e) {
            log_message('error', 'DisplayController::index | ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setBody('Gagal memuat pilihan display.');
        }
    }


    /** Mengambil dan memvalidasi filter laporan antrean. */
    private function getFilterLaporan(): array
    {

$tanggalHariIni = date('Y-m-d');

        $mulai = $this->request->getGet('tanggal_mulai');
        $selesai = $this->request->getGet('tanggal_selesai');
        $statusInput = $this->request->getGet('status');
        $instansiInput = $this->request->getGet('instansi');
        $keywordInput = $this->request->getGet('keyword');

        $tanggalMulai = $this->validasiTanggal($mulai)
            ? $mulai
            : $tanggalHariIni;

        $tanggalSelesai = $this->validasiTanggal($selesai)
            ? $selesai
            : $tanggalHariIni;

        // Pastikan rentang tanggal tidak terbalik.
        if ($tanggalMulai > $tanggalSelesai) {
            [$tanggalMulai, $tanggalSelesai] = [
                $tanggalSelesai,
                $tanggalMulai,
            ];
        }

        $status = is_string($statusInput)
            ? strtolower(trim($statusInput))
            : '';

        if (!in_array($status, ['', 'menunggu', 'dilayani', 'pending', 'selesai'], true)) {
            $status = '';
        }

        return [
            'tanggalMulai'   => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'filterStatus'   => $status,
            'filterInstansi' => is_string($instansiInput)
                ? trim($instansiInput)
                : '',
            'keyword'        => is_string($keywordInput)
                ? trim($keywordInput)
                : '',
        ];
    }


/**
     * Memastikan tanggal menggunakan format YYYY-MM-DD yang valid.
     */
    private function validasiTanggal($tanggal): bool
    {
        if (!is_string($tanggal)) {
            return false;
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return false;
        }

        [$tahun, $bulan, $hari] = array_map(
            'intval',
            explode('-', $tanggal)
        );

        return checkdate($bulan, $hari, $tahun);
    }


/**
     * Membuat query laporan berdasarkan filter yang sama
     * untuk halaman laporan maupun ekspor Excel.
     */
    private function queryLaporan(array $filter)
    {
        $db = \Config\Database::connect();

        $builder = $db->table('riwayat_layanan rl');

        $builder->select([
            'rl.id AS riwayat_id',
            'rl.status_layanan',
            'rl.keterangan',
            'rl.waktu_masuk',
            'rl.waktu_mulai',
            'rl.waktu_selesai',

            'a.id AS antrean_id',
            'a.nomor_antrean',
            'a.jenis_antrean',
            'a.tanggal_antrean',
            'a.waktu_ambil',

            'i.nama_instansi',
            'asal.nama_instansi AS nama_instansi_asal',
            'l.nama_layanan',
            'u.username AS nama_petugas',
        ]);

        $builder->join(
            'antrean a',
            'a.id = rl.antrean_id'
        );

        $builder->join(
            'instansi i',
            'i.id = rl.instansi_id'
        );

        // Mengambil instansi asal yang meneruskan antrean.
        $builder->join(
            'instansi asal',
            'asal.id = rl.diteruskan_dari_id',
            'left'
        );

        $builder->join(
            'layanan l',
            'l.id = rl.layanan_id',
            'left'
        );

        $builder->join(
            'users u',
            'u.id = rl.petugas_id',
            'left'
        );

        // Filter periode berdasarkan tanggal tiket antrean.
        $builder->where(
            'a.tanggal_antrean >=',
            $filter['tanggalMulai']
        );

        $builder->where(
            'a.tanggal_antrean <=',
            $filter['tanggalSelesai']
        );

        // Filter status.
        if ($filter['filterStatus'] === 'menunggu') {
            $builder->where(
                'rl.status_layanan',
                'MENUNGGU'
            );
        } elseif ($filter['filterStatus'] === 'dilayani') {
            $builder->whereIn(
                'rl.status_layanan',
                ['DIPANGGIL', 'DILAYANI']
            );
        } elseif ($filter['filterStatus'] === 'pending') {
            $builder->where(
                'rl.status_layanan',
                'PENDING'
            );
        } elseif ($filter['filterStatus'] === 'selesai') {
            $builder->where(
                'rl.status_layanan',
                'SELESAI'
            );
        }

        // Filter instansi.
        if ($filter['filterInstansi'] !== '') {
            if (ctype_digit((string) $filter['filterInstansi'])) {
                $builder->where('i.id', (int) $filter['filterInstansi']);
            } else {
                $builder->where('i.nama_instansi', $filter['filterInstansi']);
            }
        }

        // Pencarian kata kunci.
        if ($filter['keyword'] !== '') {
            $keyword = $filter['keyword'];

            $builder->groupStart()
                ->like('a.nomor_antrean', $keyword)
                ->orLike('i.nama_instansi', $keyword)
                ->orLike('asal.nama_instansi', $keyword)
                ->orLike('l.nama_layanan', $keyword)
                ->orLike('u.username', $keyword)
                ->groupEnd();
        }

        return $builder
        ->orderBy('a.tanggal_antrean', 'DESC')
        ->orderBy('rl.updated_at', 'DESC')
        ->orderBy('a.nomor_antrean', 'ASC');
    }


/**
     * Halaman laporan proses antrean.
     */
    public function laporanProsesAntrean()
    {
        $filter = $this->getFilterLaporan();
        $db = \Config\Database::connect();

        $laporan = $this->queryLaporan($filter)
            ->get()
            ->getResultArray();

        $daftarInstansi = $db->table('instansi')
            ->select('nama_instansi')
            ->orderBy('nama_instansi', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/laporan_proses_antrean', array_merge(
            $filter,
            [
                'activeMenu'    => 'laporan-proses-antrean',
                'laporan'       => $laporan,
                'daftarInstansi' => $daftarInstansi,
            ]
        ));
    }

    /**
     * Ekspor laporan proses antrean ke Excel.
     */
 
public function exportLaporanProsesAntrean()
{
    $filter = $this->getFilterLaporan();

    $laporan = $this->queryLaporan($filter)
        ->get()
        ->getResultArray();

    /*
    |--------------------------------------------------------------------------
    | Persiapan data ringkasan
    |--------------------------------------------------------------------------
    */

    $totalRiwayat = count($laporan);

    $rekapStatus = [];
    $rekapInstansi = [];

    $totalBooking = 0;
    $totalBukanBooking = 0;

    $totalDurasiMenunggu = 0;
    $jumlahDurasiMenunggu = 0;

    $totalDurasiPelayanan = 0;
    $jumlahDurasiPelayanan = 0;

    // Mengubah selisih waktu menjadi detik.
    $hitungDurasi = static function ($mulai, $selesai): ?int {
        if (empty($mulai) || empty($selesai)) {
            return null;
        }

        $awal = strtotime($mulai);
        $akhir = strtotime($selesai);

        if ($awal === false || $akhir === false || $akhir < $awal) {
            return null;
        }

        return $akhir - $awal;
    };

    // Format durasi agar tetap benar meskipun lebih dari 24 jam.
    $formatDurasi = static function (?int $detik): string {
        if ($detik === null) {
            return '—';
        }

        $jam = intdiv($detik, 3600);
        $menit = intdiv($detik % 3600, 60);
        $detikSisa = $detik % 60;

        return sprintf('%02d:%02d:%02d', $jam, $menit, $detikSisa);
    };

    foreach ($laporan as $row) {
        $status = strtoupper(trim(
            (string) ($row['status_layanan'] ?? 'TIDAK DIKETAHUI')
        ));

        if ($status === '') {
            $status = 'TIDAK DIKETAHUI';
        }

        $rekapStatus[$status] = ($rekapStatus[$status] ?? 0) + 1;

        $instansi = trim((string) ($row['nama_instansi'] ?? ''));

        if ($instansi === '') {
            $instansi = 'Tidak diketahui';
        }

        $rekapInstansi[$instansi] =
            ($rekapInstansi[$instansi] ?? 0) + 1;

        // Status booking berdasarkan keterangan saat antrean dibuat.
        $keterangan = trim((string) ($row['keterangan'] ?? ''));

        if ($keterangan === 'Booking antrean hari selanjutnya') {
            $totalBooking++;
        } elseif ($keterangan === 'Antrean hari ini') {
            $totalBukanBooking++;
        }

        // Durasi menunggu: waktu masuk sampai waktu panggil.
        $durasiMenunggu = $hitungDurasi(
            $row['waktu_masuk'] ?? null,
            $row['waktu_mulai'] ?? null
        );

        if ($durasiMenunggu !== null) {
            $totalDurasiMenunggu += $durasiMenunggu;
            $jumlahDurasiMenunggu++;
        }

        // Durasi pelayanan: waktu panggil sampai waktu selesai.
        $durasiPelayanan = $hitungDurasi(
            $row['waktu_mulai'] ?? null,
            $row['waktu_selesai'] ?? null
        );

        if ($durasiPelayanan !== null) {
            $totalDurasiPelayanan += $durasiPelayanan;
            $jumlahDurasiPelayanan++;
        }
    }

    ksort($rekapStatus);
    ksort($rekapInstansi);

    $rataMenunggu = $jumlahDurasiMenunggu > 0
        ? (int) round($totalDurasiMenunggu / $jumlahDurasiMenunggu)
        : null;

    $rataPelayanan = $jumlahDurasiPelayanan > 0
        ? (int) round($totalDurasiPelayanan / $jumlahDurasiPelayanan)
        : null;

    /*
    |--------------------------------------------------------------------------
    | Buat workbook
    |--------------------------------------------------------------------------
    */

    $spreadsheet = new Spreadsheet();

    /*
    |--------------------------------------------------------------------------
    | SHEET 1: RINGKASAN LAPORAN
    |--------------------------------------------------------------------------
    */

    $ringkasan = $spreadsheet->getActiveSheet();
    $ringkasan->setTitle('Ringkasan Laporan');

    $ringkasan->setCellValue('A1', 'RINGKASAN LAPORAN PROSES ANTREAN');
    $ringkasan->mergeCells('A1:B1');

    $ringkasan->getStyle('A1:B1')->applyFromArray([
        'font' => [
            'bold' => true,
            'size' => 16,
            'color' => ['rgb' => 'FFFFFF'],
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '1F4E78'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
        ],
    ]);

    $ringkasan->getRowDimension(1)->setRowHeight(30);

 // Informasi filter sesuai pilihan pada halaman web.
    $statusAntrean = [
        ''          => 'Semua Antrean',
        'menunggu'  => 'Menunggu',
        'dilayani'  => 'Dilayani',
        'pending'   => 'Pending',
        'selesai'   => 'Selesai',
    ];

    $labelStatus = $statusAntrean[$filter['filterStatus']]
        ?? 'Semua Antrean';

    $labelInstansi = $filter['filterInstansi'] !== ''
        ? $filter['filterInstansi']
        : 'Semua Instansi';

    $informasi = [
        ['Periode', $filter['tanggalMulai'] . ' s.d. ' . $filter['tanggalSelesai']],
        ['Status Antrean', $labelStatus],
        ['Instansi', $labelInstansi],
    ];

    $baris = 3;

    foreach ($informasi as $item) {
        $ringkasan->setCellValue('A' . $baris, $item[0]);
        $ringkasan->setCellValue('B' . $baris, $item[1]);
        $baris++;
    }

    // Styling informasi filter.
    $ringkasan->getStyle('A3:A5')->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => '344054'],
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'EAF0F6'],
        ],
    ]);

    $ringkasan->getStyle('A3:B5')->applyFromArray([
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'D9E0E8'],
            ],
        ],
        'alignment' => [
            'vertical' => Alignment::VERTICAL_CENTER,
        ],
    ]);

    $ringkasan->getRowDimension(3)->setRowHeight(23);
    $ringkasan->getRowDimension(4)->setRowHeight(23);
    $ringkasan->getRowDimension(5)->setRowHeight(23);

    // Ringkasan utama.
    $baris += 1;

    $ringkasan->setCellValue('A' . $baris, 'INDIKATOR LAPORAN');
    $ringkasan->mergeCells('A' . $baris . ':B' . $baris);

    $ringkasan->getStyle('A' . $baris . ':B' . $baris)
    ->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => 'FFFFFF'],
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '4472C4'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
        ],
    ]);

    $ringkasan->getRowDimension($baris)->setRowHeight(24);

    $baris++;

    $indikator = [
        ['Total Riwayat Antrean', $totalRiwayat],
        ['Total Booking', $totalBooking],
        ['Total Bukan Booking', $totalBukanBooking],
        ['Rata-rata Durasi Menunggu', $formatDurasi($rataMenunggu)],
        ['Rata-rata Durasi Pelayanan', $formatDurasi($rataPelayanan)],
    ];

    foreach ($indikator as $item) {
        $ringkasan->setCellValue('A' . $baris, $item[0]);
        $ringkasan->setCellValue('B' . $baris, $item[1]);
        $baris++;
    }

    // Styling indikator laporan.
    $ringkasan->getStyle('A8:B12')->applyFromArray([
        'font' => [
            'color' => ['rgb' => '344054'],
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'D9E0E8'],
            ],
        ],
        'alignment' => [
            'vertical' => Alignment::VERTICAL_CENTER,
        ],
    ]);

    // Label indikator: putih tanpa warna biru.
    $ringkasan->getStyle('A8:A12')->applyFromArray([
        'font' => [
            'bold' => true,
        ],
        'fill' => [
            'fillType' => Fill::FILL_NONE,
        ],
    ]);

    // Nilai indikator: biru muda.
    $ringkasan->getStyle('B8:B12')->applyFromArray([
        'font' => [
            'bold' => true,
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'D9EAF7'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_RIGHT,
            'vertical' => Alignment::VERTICAL_CENTER,
        ],
    ]);

   // Rekap status.
    $baris += 1;

    $ringkasan->setCellValue('A' . $baris, 'REKAP BERDASARKAN STATUS');
    $ringkasan->mergeCells('A' . $baris . ':B' . $baris);

    $ringkasan->getStyle('A' . $baris . ':B' . $baris)
        ->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

    $baris++;

    $ringkasan->fromArray(
        ['Status', 'Jumlah Riwayat'],
        null,
        'A' . $baris
    );

    $ringkasan->getStyle('A' . $baris . ':B' . $baris)
        ->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D9EAF7'],
            ],
        ]);

    $baris++;

    foreach ($rekapStatus as $status => $jumlah) {
        $ringkasan->setCellValue('A' . $baris, $status);
        $ringkasan->setCellValue('B' . $baris, $jumlah);
        $baris++;
    }

    if (empty($rekapStatus)) {
        $ringkasan->setCellValue('A' . $baris, 'Belum ada data');
        $baris++;
    }
    // Rekap instansi.
    $baris += 1;

    $ringkasan->setCellValue('A' . $baris, 'REKAP BERDASARKAN INSTANSI');
    $ringkasan->mergeCells('A' . $baris . ':B' . $baris);

    $ringkasan->getStyle('A' . $baris . ':B' . $baris)
    ->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => 'FFFFFF'],
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '4472C4'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
        ],
    ]);

$ringkasan->getRowDimension($baris)->setRowHeight(24);

    $baris++;

    $ringkasan->fromArray(
        ['Instansi', 'Jumlah Riwayat'],
        null,
        'A' . $baris
    );

    $ringkasan->getStyle('A' . $baris . ':B' . $baris)
    ->applyFromArray([
        'font' => ['bold' => true],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'D9EAF7'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
        ],
    ]);

    $baris++;

    foreach ($rekapInstansi as $instansi => $jumlah) {
        $ringkasan->setCellValue('A' . $baris, $instansi);
        $ringkasan->setCellValue('B' . $baris, $jumlah);
        $baris++;
    }

    if (empty($rekapInstansi)) {
        $ringkasan->setCellValue('A' . $baris, 'Belum ada data');
        $baris++;
    }  

    // Styling akhir sheet.
    $ringkasan->getStyle('A1:B' . $baris)
        ->getAlignment()
        ->setVertical(Alignment::VERTICAL_CENTER);

    $ringkasan->getColumnDimension('A')->setWidth(36);
    $ringkasan->getColumnDimension('B')->setWidth(42);

    $ringkasan->getDefaultRowDimension()->setRowHeight(22);
    $ringkasan->getRowDimension(1)->setRowHeight(34);

    $ringkasan->freezePane('A3');

    /*
    |--------------------------------------------------------------------------
    | SHEET 2: DETAIL PROSES ANTREAN
    |--------------------------------------------------------------------------
    */

    $detail = $spreadsheet->createSheet();
    $detail->setTitle('Detail Proses Antrean');

    $detail->setCellValue('A1', 'DETAIL LAPORAN PROSES ANTREAN');
    $detail->mergeCells('A1:P1');

    $detail->getStyle('A1:P1')->applyFromArray([
        'font' => [
            'bold' => true,
            'size' => 16,
            'color' => ['rgb' => 'FFFFFF'],
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '1F4E78'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
        ],
        
    ]);

    $detail->getRowDimension(1)->setRowHeight(30);

    // Informasi periode
    $detail->mergeCells('A2:B2');
    $detail->setCellValue('A2', 'Periode');
    $detail->setCellValue(
        'C2',
        $filter['tanggalMulai'] . ' s.d. ' . $filter['tanggalSelesai']
    );

    // Informasi total riwayat
    $detail->mergeCells('A3:B3');
    $detail->setCellValue('A3', 'Total Riwayat');
    $detail->setCellValue('C3', $totalRiwayat);

    // Rata kiri khusus angka Total Riwayat
    $detail->getStyle('C3')->getAlignment()->setHorizontal(
    Alignment::HORIZONTAL_LEFT
);

    // Styling label informasi
    $detail->getStyle('A2:B3')->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => '344054'],
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'EAF0F6'],
        ],
    ]);
    $headers = [
        'No.',
        'Tanggal Antrean',
        'Nomor Antrean',
        'Kategori Antrean',
        'Instansi',
        'Layanan',
        'Petugas',
        'Diteruskan Dari',
        'Waktu Ambil',
        'Waktu Masuk',
        'Waktu Panggil',
        'Waktu Selesai',
        'Durasi Menunggu',
        'Durasi Pelayanan',
        'Status',
        'Booking',
    ];

    $detail->fromArray($headers, null, 'A5');

    $detail->getStyle('A5:P5')->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => 'FFFFFF'],
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '4472C4'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
            'wrapText' => true,
        ],
    ]);

    $detail->getRowDimension(5)->setRowHeight(35);

    $baris = 6;

    foreach ($laporan as $index => $row) {
        $jenisAntrean = strtoupper(
            trim((string) ($row['jenis_antrean'] ?? ''))
        );

        $kategoriAntrean = $jenisAntrean === 'PRIORITAS'
            ? 'Prioritas'
            : ($jenisAntrean === 'BIASA' ? 'Umum' : '—');

        $keterangan = trim((string) ($row['keterangan'] ?? ''));

        if ($keterangan === 'Booking antrean hari selanjutnya') {
            $booking = 'Ya';
        } elseif ($keterangan === 'Antrean hari ini') {
            $booking = 'Tidak';
        } else {
            $booking = '—';
        }

        $durasiMenunggu = $hitungDurasi(
            $row['waktu_masuk'] ?? null,
            $row['waktu_mulai'] ?? null
        );

        $durasiPelayanan = $hitungDurasi(
            $row['waktu_mulai'] ?? null,
            $row['waktu_selesai'] ?? null
        );

        $detail->fromArray([
            $index + 1,
            $row['tanggal_antrean'] ?? '',
            $row['nomor_antrean'] ?? '',
            $kategoriAntrean,
            $row['nama_instansi'] ?? '—',
            $row['nama_layanan'] ?? '—',
            $row['nama_petugas'] ?? '—',
            $row['nama_instansi_asal'] ?? '—',
            $row['waktu_ambil'] ?? '—',
            $row['waktu_masuk'] ?? '—',
            $row['waktu_mulai'] ?? '—',
            $row['waktu_selesai'] ?? '—',
            $formatDurasi($durasiMenunggu),
            $formatDurasi($durasiPelayanan),
            $row['status_layanan'] ?? '—',
            $booking,
        ], null, 'A' . $baris);

        $baris++;
    }

    $barisTerakhir = empty($laporan)
    ? 6
    : $baris - 1;

    if (empty($laporan)) {
        $detail->mergeCells('A6:P6');
        $detail->setCellValue(
            'A6',
            'Tidak ada data pada periode dan filter yang dipilih.'
        );

        $detail->getStyle('A6:P6')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }

    $detail->getStyle('A5:P' . $barisTerakhir)
        ->getBorders()
        ->getAllBorders()
        ->setBorderStyle(Border::BORDER_THIN);

    $detail->getStyle('A5:P' . $barisTerakhir)
        ->getAlignment()
        ->setVertical(Alignment::VERTICAL_CENTER);

    if (!empty($laporan)) {
        $detail->getStyle('C6:C' . $barisTerakhir)
            ->getNumberFormat()
            ->setFormatCode('@');

        $detail->setAutoFilter('A5:P' . $barisTerakhir);
    }

    $lebarKolom = [
       'A' => 9,
       'B' => 16,
       'C' => 17,
       'D' => 18,
       'E' => 27,
       'F' => 25,
       'G' => 20,
       'H' => 27,
       'I' => 21,
       'J' => 21,
       'K' => 21,
       'L' => 21,
       'M' => 20,
       'N' => 20,
       'O' => 16,
       'P' => 12,
    ];

    foreach ($lebarKolom as $kolom => $lebar) {
        $detail->getColumnDimension($kolom)->setWidth($lebar);
    }

    $detail->freezePane('A6');

    /*
    |--------------------------------------------------------------------------
    | Download Excel
    |--------------------------------------------------------------------------
    */

    $spreadsheet->setActiveSheetIndex(0);

    $namaFile = 'laporan-proses-antrean-'
        . $filter['tanggalMulai'] . '-'
        . $filter['tanggalSelesai'] . '.xlsx';

    $tempFile = tempnam(sys_get_temp_dir(), 'laporan_antrean_');

    if ($tempFile === false) {
        $spreadsheet->disconnectWorksheets();

        throw new RuntimeException(
            'Gagal membuat file sementara untuk ekspor Excel.'
        );
    }

    try {
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempFile);

        $isiFile = file_get_contents($tempFile);

        if ($isiFile === false) {
            throw new RuntimeException('Gagal membaca file Excel.');
        }
    } finally {
        if (is_file($tempFile)) {
            unlink($tempFile);
        }

        $spreadsheet->disconnectWorksheets();
    }

    return $this->response
        ->download($namaFile, $isiFile, true)
        ->setFileName($namaFile);
}

 /** GET /display/layar/{kelompokId}/{grupId} */
public function layar($kelompokId, $grupId)
{
    $kelompokId = filter_var($kelompokId, FILTER_VALIDATE_INT);
    $grupId = filter_var($grupId, FILTER_VALIDATE_INT);

    if (
        $kelompokId === false || $kelompokId < 1 ||
        $grupId === false || $grupId < 1
    ) {
        return $this->response
            ->setStatusCode(400)
            ->setBody('ID kelompok atau grup tidak valid.');
    }

    try {
        $data = $this->displayService
            ->getDisplayByKelompokDanGrup(
                (int) $kelompokId,
                (int) $grupId
            );

        return view('display/index', [
            'kelompokId' => (int) $kelompokId,
            'grupId' => (int) $grupId,
            'initialData' => $data,
        ]);

    } catch (RuntimeException $e) {
        return $this->response
            ->setStatusCode(404)
            ->setBody(esc($e->getMessage()));

    } catch (Throwable $e) {
        log_message(
            'error',
            'AdminController::layar | ' . $e->getMessage()
        );

        return $this->response
            ->setStatusCode(500)
            ->setBody('Gagal memuat layar display.');
    }
}

/** GET /display/kelompok/{kelompokId}/grup/{grupId} */
public function kelompok($kelompokId, $grupId)
{
    $kelompokId = filter_var($kelompokId, FILTER_VALIDATE_INT);
    $grupId = filter_var($grupId, FILTER_VALIDATE_INT);

    if (
        $kelompokId === false || $kelompokId < 1 ||
        $grupId === false || $grupId < 1
    ) {
        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status' => false,
                'message' => 'ID kelompok atau grup tidak valid.',
            ]);
    }

    try {
        $data = $this->displayService
            ->getDisplayByKelompokDanGrup(
                (int) $kelompokId,
                (int) $grupId
            );

        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
        ]);

    } catch (RuntimeException $e) {
        return $this->response
            ->setStatusCode(404)
            ->setJSON([
                'status' => false,
                'message' => $e->getMessage(),
            ]);

    } catch (Throwable $e) {
        log_message(
            'error',
            'AdminController::kelompok | ' . $e->getMessage()
        );

        return $this->response
            ->setStatusCode(500)
            ->setJSON([
                'status' => false,
                'message' => 'Gagal mengambil data display.',
            ]);
    }
}

    /**
     * Halaman ringkasan laporan antrean.
     */
    public function laporanRingkasanAntrean()
    {
        $filter = $this->getFilterLaporan();
        $db = \Config\Database::connect();

        $builder = $db->table('riwayat_layanan rl');

        $builder->select([
            'i.id AS instansi_id',
            'i.nama_instansi',
            'l.nama_layanan',
            'COUNT(rl.id) AS total_riwayat',
        ]);

        $builder->join(
            'antrean a',
            'a.id = rl.antrean_id',
            'inner'
        );

        $builder->join(
            'instansi i',
            'i.id = rl.instansi_id',
            'inner'
        );

        $builder->join(
            'layanan l',
            'l.id = rl.layanan_id',
            'left'
        );

        $builder->where(
            "UPPER(TRIM(rl.status_layanan)) = 'SELESAI'",
            null,
            false
        );
        $builder->where(
            'a.tanggal_antrean >=',
            $filter['tanggalMulai']
        );
        $builder->where(
            'a.tanggal_antrean <=',
            $filter['tanggalSelesai']
        );

        if ($filter['filterInstansi'] !== '') {
            if (ctype_digit((string) $filter['filterInstansi'])) {
                $builder->where('i.id', (int) $filter['filterInstansi']);
            } else {
                $builder->where('i.nama_instansi', $filter['filterInstansi']);
            }
        }

        $builder->groupBy([
            'i.id',
            'i.nama_instansi',
            'l.nama_layanan',
        ]);

        $builder->orderBy('i.nama_instansi', 'ASC');
        $builder->orderBy('l.nama_layanan', 'ASC');

        $ringkasan = $builder->get()->getResultArray();

        $daftarInstansi = $db->table('instansi')
            ->select('id, nama_instansi')
            ->orderBy('nama_instansi', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/laporan_ringkasan_antrean', array_merge(
            $filter,
            [
                'activeMenu'     => 'laporan-ringkasan-antrean',
                'ringkasan'      => $ringkasan,
                'daftarInstansi' => $daftarInstansi,
            ]
        ));
    }

    /**
     * Ekspor ringkasan laporan ringkasan antrean ke Excel.
     */

public function exportLaporanRingkasanAntrean()
{
    $filter = $this->getFilterLaporan();

    $tanggalMulai   = $filter['tanggalMulai'];
    $tanggalSelesai = $filter['tanggalSelesai'];
    $filterInstansi = $filter['filterInstansi'];

    $db = \Config\Database::connect();

    /*
    |--------------------------------------------------------------------------
    | Ambil data ringkasan
    |--------------------------------------------------------------------------
    */

    $builder = $db->table('riwayat_layanan rl');

    $builder->select([
        'i.id AS instansi_id',
        'i.nama_instansi',
        'l.nama_layanan',
        'COUNT(rl.id) AS total_riwayat',
    ]);

    $builder->join(
        'antrean a',
        'a.id = rl.antrean_id',
        'inner'
    );

    $builder->join(
        'instansi i',
        'i.id = rl.instansi_id',
        'inner'
    );

    $builder->join(
        'layanan l',
        'l.id = rl.layanan_id',
        'left'
    );

    $builder->where(
        "UPPER(TRIM(rl.status_layanan)) = 'SELESAI'",
        null,
        false
    );

    $builder->where(
        'a.tanggal_antrean >=',
        $tanggalMulai
    );

    $builder->where(
        'a.tanggal_antrean <=',
        $tanggalSelesai
    );

    if ($filterInstansi !== '' && $filterInstansi !== null) {
        if (ctype_digit((string) $filterInstansi)) {
            $builder->where('i.id', (int) $filterInstansi);
        } else {
            $builder->where('i.nama_instansi', $filterInstansi);
        }
    }

    $builder->groupBy([
        'i.id',
        'i.nama_instansi',
        'l.nama_layanan',
    ]);

    $builder->orderBy('i.nama_instansi', 'ASC');
    $builder->orderBy('l.nama_layanan', 'ASC');

    $ringkasan = $builder->get()->getResultArray();

    /*
    |--------------------------------------------------------------------------
    | Kelompokkan data per instansi
    |--------------------------------------------------------------------------
    */

    $ringkasanPerInstansi = [];
    $totalRiwayat = 0;

    foreach ($ringkasan as $row) {
        $key = (string) $row['instansi_id'];
        $jumlah = (int) ($row['total_riwayat'] ?? 0);

        if (!isset($ringkasanPerInstansi[$key])) {
            $ringkasanPerInstansi[$key] = [
                'instansi_id'   => $row['instansi_id'],
                'nama_instansi' => $row['nama_instansi'],
                'total'         => 0,
                'layanan'       => [],
            ];
        }

        $ringkasanPerInstansi[$key]['total'] += $jumlah;
        $totalRiwayat += $jumlah;

        $ringkasanPerInstansi[$key]['layanan'][] = [
            'nama_layanan' => $row['nama_layanan']
                ?: 'Layanan tidak diketahui',
            'jumlah' => $jumlah,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Nama instansi pada filter
    |--------------------------------------------------------------------------
    */

    $namaInstansiFilter = 'Semua Instansi';

    if ($filterInstansi !== '' && $filterInstansi !== null) {
        if (ctype_digit((string) $filterInstansi)) {
            $instansi = $db->table('instansi')
                ->select('nama_instansi')
                ->where('id', (int) $filterInstansi)
                ->get()
                ->getRowArray();
        } else {
            $instansi = $db->table('instansi')
                ->select('nama_instansi')
                ->where('nama_instansi', $filterInstansi)
                ->get()
                ->getRowArray();
        }

        $namaInstansiFilter = $instansi['nama_instansi']
            ?? 'Tidak ditemukan';
    }

    /*
    |--------------------------------------------------------------------------
    | Buat workbook
    |--------------------------------------------------------------------------
    */

    $spreadsheet = new Spreadsheet();

    /*
    |--------------------------------------------------------------------------
    | SHEET 1: RINGKASAN ANTREAN
    |--------------------------------------------------------------------------
    */

    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Ringkasan Antrean');

    // Judul laporan.
    $sheet->setCellValue('A1', 'RINGKASAN LAPORAN ANTREAN');
    $sheet->mergeCells('A1:C1');

    $sheet->getStyle('A1:C1')->applyFromArray([
        'font' => [
            'bold'  => true,
            'size'  => 16,
            'color' => ['rgb' => 'FFFFFF'],
        ],
        'fill' => [
            'fillType'   => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '1F4E78'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical'   => Alignment::VERTICAL_CENTER,
        ],
    ]);

    $sheet->getRowDimension(1)->setRowHeight(30);

    // Informasi laporan.
    $sheet->mergeCells('A3:B3');
    $sheet->setCellValue('A3', 'Periode');
    $sheet->setCellValue(
        'C3',
        $tanggalMulai . ' s.d. ' . $tanggalSelesai
    );

    $sheet->mergeCells('A4:B4');
    $sheet->setCellValue('A4', 'Instansi');
    $sheet->setCellValue('C4', $namaInstansiFilter);

    $sheet->mergeCells('A5:B5');
    $sheet->setCellValue('A5', 'Total Riwayat Layanan Selesai');
    $sheet->setCellValue('C5', $totalRiwayat);

    // Styling label informasi.
    $sheet->getStyle('A3:B5')->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => '344054'],
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'EAF0F6'],
        ],
    ]);

    $sheet->getStyle('C3:C5')
        ->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_LEFT);

    $sheet->getStyle('C5')->getFont()->setBold(true);

    // Header tabel ringkasan.
    $sheet->fromArray([
        'No.',
        'Instansi',
        'Jumlah Riwayat Layanan',
    ], null, 'A7');

    $sheet->getStyle('A7:C7')->applyFromArray([
        'font' => [
            'bold'  => true,
            'color' => ['rgb' => 'FFFFFF'],
        ],
        'fill' => [
            'fillType'   => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '4472C4'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical'   => Alignment::VERTICAL_CENTER,
            'wrapText'   => true,
        ],
    ]);

    $sheet->getRowDimension(7)->setRowHeight(30);

    // Isi ringkasan per instansi.
    $baris = 8;
    $nomor = 1;

    foreach ($ringkasanPerInstansi as $instansi) {
        $sheet->fromArray([
            $nomor,
            $instansi['nama_instansi'],
            $instansi['total'],
        ], null, 'A' . $baris);

        $nomor++;
        $baris++;
    }

    // Kondisi tanpa data.
    if (empty($ringkasanPerInstansi)) {
        $sheet->mergeCells('A8:C8');
        $sheet->setCellValue(
            'A8',
            'Tidak ada data riwayat layanan untuk filter yang dipilih.'
        );

        $sheet->getStyle('A8:C8')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $baris = 9;
    }

    // Total keseluruhan.
    $sheet->setCellValue('A' . $baris, 'TOTAL');
    $sheet->mergeCells('A' . $baris . ':B' . $baris);
    $sheet->setCellValue('C' . $baris, $totalRiwayat);

    $sheet->getStyle('A' . $baris . ':C' . $baris)->applyFromArray([
        'font' => [
            'bold' => true,
        ],
        'fill' => [
            'fillType'   => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'D9EAF7'],
        ],
    ]);

    // Border tabel ringkasan.
    $sheet->getStyle('A7:C' . $baris)
        ->getBorders()
        ->getAllBorders()
        ->setBorderStyle(Border::BORDER_THIN);

    $sheet->getStyle('A7:C' . $baris)
        ->getAlignment()
        ->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->getStyle('A8:A' . $baris)
        ->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

    $sheet->getStyle('C8:C' . $baris)
        ->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

    // Lebar kolom.
    $sheet->getColumnDimension('A')->setWidth(10);
    $sheet->getColumnDimension('B')->setWidth(38);
    $sheet->getColumnDimension('C')->setWidth(30);

    $sheet->freezePane('A8');

    if (!empty($ringkasanPerInstansi)) {
        $sheet->setAutoFilter('A7:C' . ($baris - 1));
    }

    /*
    |--------------------------------------------------------------------------
    | SHEET 2: DETAIL LAYANAN
    |--------------------------------------------------------------------------
    */

    $detailSheet = $spreadsheet->createSheet();
    $detailSheet->setTitle('Detail Layanan');

    // Judul.
    $detailSheet->setCellValue('A1', 'DETAIL RINGKASAN LAYANAN');
    $detailSheet->mergeCells('A1:D1');

    $detailSheet->getStyle('A1:D1')->applyFromArray([
        'font' => [
            'bold'  => true,
            'size'  => 16,
            'color' => ['rgb' => 'FFFFFF'],
        ],
        'fill' => [
            'fillType'   => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '1F4E78'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical'   => Alignment::VERTICAL_CENTER,
        ],
    ]);

    $detailSheet->getRowDimension(1)->setRowHeight(30);

    // Informasi periode dan filter.
    $detailSheet->mergeCells('A3:B3');
    $detailSheet->setCellValue('A3', 'Periode');
    $detailSheet->setCellValue(
        'C3',
        $tanggalMulai . ' s.d. ' . $tanggalSelesai
    );

    $detailSheet->mergeCells('A4:B4');
    $detailSheet->setCellValue('A4', 'Instansi');
    $detailSheet->setCellValue('C4', $namaInstansiFilter);

    // Styling label informasi.
    $detailSheet->getStyle('A3:B4')->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => '344054'],
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'EAF0F6'],
        ],
    ]);

    $detailSheet->getStyle('C3:C4')
        ->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_LEFT);

    // Header tabel detail.
    $detailSheet->fromArray([
        'No.',
        'Instansi',
        'Layanan',
        'Jumlah Riwayat Layanan',
    ], null, 'A6');

    $detailSheet->getStyle('A6:D6')->applyFromArray([
        'font' => [
            'bold'  => true,
            'color' => ['rgb' => 'FFFFFF'],
        ],
        'fill' => [
            'fillType'   => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '4472C4'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical'   => Alignment::VERTICAL_CENTER,
            'wrapText'   => true,
        ],
    ]);

    $detailSheet->getRowDimension(6)->setRowHeight(30);

    // Isi detail per instansi dan layanan.
    $barisDetail = 7;
    $nomorDetail = 1;

    foreach ($ringkasanPerInstansi as $instansi) {
        foreach ($instansi['layanan'] as $layanan) {
            $detailSheet->fromArray([
                $nomorDetail,
                $instansi['nama_instansi'],
                $layanan['nama_layanan'],
                $layanan['jumlah'],
            ], null, 'A' . $barisDetail);

            $nomorDetail++;
            $barisDetail++;
        }

        // Subtotal instansi.
        $detailSheet->setCellValue(
            'A' . $barisDetail,
            'SUBTOTAL ' . strtoupper($instansi['nama_instansi'])
        );

        $detailSheet->mergeCells(
            'A' . $barisDetail . ':C' . $barisDetail
        );

        $detailSheet->setCellValue(
            'D' . $barisDetail,
            $instansi['total']
        );

        $detailSheet->getStyle(
            'A' . $barisDetail . ':D' . $barisDetail
        )->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'EAF2F8'],
            ],
        ]);

        $barisDetail++;
    }

    // Kondisi tanpa data.
    if (empty($ringkasanPerInstansi)) {
        $detailSheet->mergeCells('A7:D7');
        $detailSheet->setCellValue(
            'A7',
            'Tidak ada data riwayat layanan untuk filter yang dipilih.'
        );

        $detailSheet->getStyle('A7:D7')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $barisDetail = 8;
    }

    // Total keseluruhan.
    $detailSheet->setCellValue('A' . $barisDetail, 'TOTAL KESELURUHAN');
    $detailSheet->mergeCells(
        'A' . $barisDetail . ':C' . $barisDetail
    );

    $detailSheet->setCellValue(
        'D' . $barisDetail,
        $totalRiwayat
    );

    $detailSheet->getStyle(
        'A' . $barisDetail . ':D' . $barisDetail
    )->applyFromArray([
        'font' => [
            'bold' => true,
        ],
        'fill' => [
            'fillType'   => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'D9EAF7'],
        ],
    ]);

    // Border tabel detail.
    $detailSheet->getStyle(
        'A6:D' . $barisDetail
    )->getBorders()
        ->getAllBorders()
        ->setBorderStyle(Border::BORDER_THIN);

    $detailSheet->getStyle(
        'A6:D' . $barisDetail
    )->getAlignment()
        ->setVertical(Alignment::VERTICAL_CENTER);

    $detailSheet->getStyle(
        'A7:A' . $barisDetail
    )->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

    $detailSheet->getStyle(
        'D7:D' . $barisDetail
    )->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

    // Lebar kolom.
    $detailSheet->getColumnDimension('A')->setWidth(12);
    $detailSheet->getColumnDimension('B')->setWidth(35);
    $detailSheet->getColumnDimension('C')->setWidth(35);
    $detailSheet->getColumnDimension('D')->setWidth(30);

    $detailSheet->freezePane('A7');

    /*
    |--------------------------------------------------------------------------
    | Download Excel
    |--------------------------------------------------------------------------
    */

    $namaFile = 'ringkasan-laporan-antrean-'
        . $tanggalMulai . '-'
        . $tanggalSelesai . '.xlsx';

    try {
        $writer = new Xlsx($spreadsheet);

        ob_start();
        $writer->save('php://output');
        $isiFile = ob_get_clean();

        if ($isiFile === false) {
            throw new \RuntimeException(
                'Gagal membuat file Excel.'
            );
        }
    } finally {
        $spreadsheet->disconnectWorksheets();
    }

    return $this->response
        ->download($namaFile, $isiFile, true)
        ->setFileName($namaFile);
}



    /**
     * Halaman pengaturan layar.
     */
    public function pengaturanLayar()
    {
        return view('admin/pengaturan_layar', [
            'activeMenu' => 'pengaturan-layar',
        ]);
    }

    /**
     * Halaman log user login.
     */
    public function logUserLogin()
    {
        return view('admin/log_user_login', [
            'activeMenu' => 'log-user-login',
        ]);
    }

    /**
     * ============================================================
     * DATA ABSENSI PETUGAS
     * ============================================================
     *
     * Absensi dihitung berdasarkan aktivitas pada log_user_login:
     *
     * - Login Berhasil pertama = jam masuk.
     * - Logout terakhir = jam pulang.
     * - Petugas yang memiliki Login Berhasil = Hadir.
     * - Petugas tanpa Login Berhasil = Tidak Hadir.
     *
     * Hanya user dengan role_id = 2 yang ditampilkan.
     */
    private function getDataAbsensiPetugas(array $filter): array
    {
        $db = \Config\Database::connect();

        /*
        |--------------------------------------------------------------------------
        | Ambil seluruh petugas
        |--------------------------------------------------------------------------
        */

        $builderPetugas = $db->table('users u');

        $builderPetugas->select([
            'u.id',
            'u.username',
            'u.instansi_id',
            'i.nama_instansi',
        ]);

        $builderPetugas->join(
            'instansi i',
            'i.id = u.instansi_id',
            'left'
        );

        $builderPetugas->where('u.role_id', 2);

        /*
        |--------------------------------------------------------------------------
        | Filter instansi
        |--------------------------------------------------------------------------
        */

        if ($filter['instansi_id'] !== '') {
            $builderPetugas->where(
                'u.instansi_id',
                (int) $filter['instansi_id']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Filter username petugas
        |--------------------------------------------------------------------------
        */

        if ($filter['keyword'] !== '') {
            $builderPetugas->like(
                'u.username',
                $filter['keyword']
            );
        }

        $petugas = $builderPetugas
            ->orderBy('u.username', 'ASC')
            ->get()
            ->getResultArray();

        /*
        |--------------------------------------------------------------------------
        | Ambil log login pertama
        |--------------------------------------------------------------------------
        */

        $tanggal = $filter['tanggal'];

        $loginPertama = $db->table('log_user_login')
            ->select([
                'user_id',
                'MIN(waktu) AS waktu_login',
            ])
            ->where('aktivitas', 'Login Berhasil')
            ->where('waktu >=', $tanggal . ' 00:00:00')
            ->where('waktu <=', $tanggal . ' 23:59:59')
            ->groupBy('user_id')
            ->get()
            ->getResultArray();

        $loginMap = [];

        foreach ($loginPertama as $login) {
            $loginMap[(int) $login['user_id']] =
                $login['waktu_login'];
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil log logout terakhir
        |--------------------------------------------------------------------------
        */

        $logoutTerakhir = $db->table('log_user_login')
            ->select([
                'user_id',
                'MAX(waktu) AS waktu_logout',
            ])
            ->where('aktivitas', 'Logout')
            ->where('waktu >=', $tanggal . ' 00:00:00')
            ->where('waktu <=', $tanggal . ' 23:59:59')
            ->groupBy('user_id')
            ->get()
            ->getResultArray();

        $logoutMap = [];

        foreach ($logoutTerakhir as $logout) {
            $logoutMap[(int) $logout['user_id']] =
                $logout['waktu_logout'];
        }

        /*
        |--------------------------------------------------------------------------
        | Susun data absensi
        |--------------------------------------------------------------------------
        */

        $data = [];

        foreach ($petugas as $item) {
            $userId = (int) $item['id'];

            $waktuLogin = $loginMap[$userId] ?? null;
            $waktuLogout = $logoutMap[$userId] ?? null;

            $hadir = $waktuLogin !== null;

            $data[] = [
                'id'        => $userId,
                'username'  => (string) ($item['username'] ?? '-'),
                'instansi'  => (string) (
                    $item['nama_instansi'] ?? 'Belum memiliki instansi'
                ),
                'tanggal'   => $tanggal,
                'jam_masuk' => $waktuLogin
                    ? date('H:i:s', strtotime($waktuLogin))
                    : '-',
                'jam_pulang' => $waktuLogout
                    ? date('H:i:s', strtotime($waktuLogout))
                    : '-',
                'status' => $hadir
                    ? 'Hadir'
                    : 'Tidak Hadir',
                'keterangan' => $hadir
                    ? 'Tercatat login pada tanggal absensi.'
                    : 'Tidak ada aktivitas login pada tanggal absensi.',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Filter status
        |--------------------------------------------------------------------------
        */

        if ($filter['status'] !== '') {
            $data = array_values(
                array_filter(
                    $data,
                    static fn ($item) =>
                        $item['status'] === $filter['status']
                )
            );
        }

        return $data;
    }


    /**
     * ============================================================
     * HALAMAN ABSENSI PETUGAS
     * ============================================================
     */
    public function absensiPetugas()
    {
        $tanggalInput = $this->request->getGet('tanggal');

        $tanggal = $this->validasiTanggal($tanggalInput)
            ? $tanggalInput
            : date('Y-m-d');

        $keyword = trim(
            (string) $this->request->getGet('keyword')
        );

        $instansiId = trim(
            (string) $this->request->getGet('instansi')
        );

        $status = trim(
            (string) $this->request->getGet('status')
        );

        if (!in_array(
            $status,
            ['', 'Hadir', 'Tidak Hadir'],
            true
        )) {
            $status = '';
        }

        $filter = [
            'tanggal'     => $tanggal,
            'keyword'     => $keyword,
            'instansi_id' => $instansiId,
            'status'      => $status,
        ];

        /*
        |--------------------------------------------------------------------------
        | Data absensi
        |--------------------------------------------------------------------------
        */

        $absensi = $this->getDataAbsensiPetugas(
            $filter
        );

        /*
        |--------------------------------------------------------------------------
        | Summary
        |--------------------------------------------------------------------------
        */

        $totalHadir = count(
            array_filter(
                $absensi,
                static fn ($item) =>
                    $item['status'] === 'Hadir'
            )
        );

        $totalTidakHadir = count(
            array_filter(
                $absensi,
                static fn ($item) =>
                    $item['status'] === 'Tidak Hadir'
            )
        );

        /*
        |--------------------------------------------------------------------------
        | Daftar instansi untuk filter
        |--------------------------------------------------------------------------
        */

        $db = \Config\Database::connect();

        $daftarInstansi = $db->table('instansi')
            ->select([
                'id',
                'nama_instansi',
            ])
            ->orderBy('nama_instansi', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/absensi_petugas', [
            'activeMenu'       => 'absensi-petugas',
            'absensi'          => $absensi,
            'totalHadir'       => $totalHadir,
            'totalTidakHadir'  => $totalTidakHadir,
            'daftarInstansi'   => $daftarInstansi,
            'filterTanggal'    => $tanggal,
            'filterKeyword'    => $keyword,
            'filterInstansi'   => $instansiId,
            'filterStatus'     => $status,
        ]);
    }


    
/**
 * ============================================================
 * EKSPOR ABSENSI PETUGAS KE EXCEL
 * ============================================================
 */
public function exportAbsensiPetugas()
{
    $tanggalInput = $this->request->getGet('tanggal');

    $tanggal = $this->validasiTanggal($tanggalInput)
        ? $tanggalInput
        : date('Y-m-d');

    $keyword = trim(
        (string) $this->request->getGet('keyword')
    );

    $instansiId = trim(
        (string) $this->request->getGet('instansi')
    );

    $status = trim(
        (string) $this->request->getGet('status')
    );

    if (!in_array(
        $status,
        ['', 'Hadir', 'Tidak Hadir'],
        true
    )) {
        $status = '';
    }

    $filter = [
        'tanggal'     => $tanggal,
        'keyword'     => $keyword,
        'instansi_id' => $instansiId,
        'status'      => $status,
    ];

    $absensi = $this->getDataAbsensiPetugas($filter);

    /*
    |--------------------------------------------------------------------------
    | Nama instansi untuk informasi filter
    |--------------------------------------------------------------------------
    */

    $namaInstansi = 'Semua Instansi';

    if ($instansiId !== '' && ctype_digit($instansiId)) {
        $instansi = \Config\Database::connect()
            ->table('instansi')
            ->select('nama_instansi')
            ->where('id', (int) $instansiId)
            ->get()
            ->getRowArray();

        $namaInstansi = $instansi['nama_instansi']
            ?? 'Tidak ditemukan';
    }

    $namaPetugas = $keyword !== ''
        ? $keyword
        : 'Semua Petugas';

    $statusLabel = $status !== ''
        ? $status
        : 'Semua Status';

    /*
    |--------------------------------------------------------------------------
    | Buat Spreadsheet
    |--------------------------------------------------------------------------
    */

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setTitle('Absensi Petugas');

    /*
    |--------------------------------------------------------------------------
    | JUDUL LAPORAN
    |--------------------------------------------------------------------------
    */

    $sheet->setCellValue(
        'A1',
        'LAPORAN ABSENSI PETUGAS'
    );

    $sheet->mergeCells('A1:H1');

    $sheet->getStyle('A1:H1')->applyFromArray([
        'font' => [
            'bold'  => true,
            'size'  => 16,
            'color' => ['rgb' => 'FFFFFF'],
        ],
        'fill' => [
            'fillType'   => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '1F4E78'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical'   => Alignment::VERTICAL_CENTER,
        ],
    ]);

    $sheet->getRowDimension(1)->setRowHeight(30);

    /*
    |--------------------------------------------------------------------------
    | INFORMASI FILTER
    |--------------------------------------------------------------------------
    */

    $informasiFilter = [
        3 => [
            'label' => 'Tanggal',
            'nilai' => date('d-m-Y', strtotime($tanggal)),
        ],
        4 => [
            'label' => 'Petugas',
            'nilai' => $namaPetugas,
        ],
        5 => [
            'label' => 'Instansi',
            'nilai' => $namaInstansi,
        ],
        6 => [
            'label' => 'Status Kehadiran',
            'nilai' => $statusLabel,
        ],
        7 => [
            'label' => 'Total Data Absensi',
            'nilai' => count($absensi),
        ],
    ];

    foreach ($informasiFilter as $baris => $informasi) {
        $sheet->mergeCells("A{$baris}:B{$baris}");
        $sheet->mergeCells("C{$baris}:H{$baris}");

        $sheet->setCellValue(
            "A{$baris}",
            $informasi['label']
        );

        $sheet->setCellValue(
            "C{$baris}",
            $informasi['nilai']
        );
    }

    // Styling label informasi.
    $sheet->getStyle('A3:B7')->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => '344054'],
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'EAF0F6'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_LEFT,
            'vertical' => Alignment::VERTICAL_CENTER,
        ],
    ]);

    // Styling nilai informasi.
    $sheet->getStyle('C3:H7')->applyFromArray([
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_LEFT,
            'vertical' => Alignment::VERTICAL_CENTER,
        ],
    ]);

    $sheet->getStyle('C7')->getFont()->setBold(true);

    /*
    |--------------------------------------------------------------------------
    | HEADER TABEL
    |--------------------------------------------------------------------------
    */

    $headers = [
        'No.',
        'Username Petugas',
        'Instansi',
        'Tanggal',
        'Jam Masuk',
        'Jam Pulang',
        'Status Kehadiran',
        'Keterangan',
    ];

    $sheet->fromArray(
        $headers,
        null,
        'A9'
    );

    $sheet->getStyle('A9:H9')->applyFromArray([
        'font' => [
            'bold'  => true,
            'color' => ['rgb' => 'FFFFFF'],
        ],
        'fill' => [
            'fillType'   => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '4472C4'],
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical'   => Alignment::VERTICAL_CENTER,
            'wrapText'   => true,
        ],
    ]);

    $sheet->getRowDimension(9)->setRowHeight(30);

    /*
    |--------------------------------------------------------------------------
    | ISI TABEL
    |--------------------------------------------------------------------------
    */

    $baris = 10;

    foreach ($absensi as $index => $item) {
        $sheet->fromArray([
            $index + 1,
            $item['username'],
            $item['instansi'],
            date(
                'd-m-Y',
                strtotime($item['tanggal'])
            ),
            $item['jam_masuk'],
            $item['jam_pulang'],
            $item['status'],
            $item['keterangan'],
        ], null, 'A' . $baris);

        $baris++;
    }

    /*
    |--------------------------------------------------------------------------
    | KONDISI TANPA DATA
    |--------------------------------------------------------------------------
    */

    if (empty($absensi)) {
        $sheet->mergeCells('A10:H10');

        $sheet->setCellValue(
            'A10',
            'Tidak ada data absensi untuk filter yang dipilih.'
        );

        $sheet->getStyle('A10:H10')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $baris = 11;
    }

    $barisTerakhir = $baris - 1;

    /*
    |--------------------------------------------------------------------------
    | STYLE TABEL
    |--------------------------------------------------------------------------
    */

    $sheet->getStyle(
        'A9:H' . $barisTerakhir
    )->getBorders()
        ->getAllBorders()
        ->setBorderStyle(Border::BORDER_THIN);

    $sheet->getStyle(
        'A9:H' . $barisTerakhir
    )->getAlignment()
        ->setVertical(Alignment::VERTICAL_CENTER);

    // Nomor urut rata tengah.
    $sheet->getStyle(
        'A10:A' . $barisTerakhir
    )->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

    // Tanggal, jam, dan status rata tengah.
    $sheet->getStyle(
        'D10:G' . $barisTerakhir
    )->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

    // Keterangan rata kiri dan bisa turun baris.
    $sheet->getStyle(
        'H10:H' . $barisTerakhir
    )->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_LEFT)
        ->setWrapText(true);

    /*
    |--------------------------------------------------------------------------
    | LEBAR KOLOM
    |--------------------------------------------------------------------------
    */

    $sheet->getColumnDimension('A')->setWidth(10);
    $sheet->getColumnDimension('B')->setWidth(25);
    $sheet->getColumnDimension('C')->setWidth(30);
    $sheet->getColumnDimension('D')->setWidth(16);
    $sheet->getColumnDimension('E')->setWidth(16);
    $sheet->getColumnDimension('F')->setWidth(16);
    $sheet->getColumnDimension('G')->setWidth(22);
    $sheet->getColumnDimension('H')->setWidth(48);

    /*
    |--------------------------------------------------------------------------
    | PENGATURAN TABEL
    |--------------------------------------------------------------------------
    */

    $sheet->freezePane('A10');

    if (!empty($absensi)) {
        $sheet->setAutoFilter(
            'A9:H' . $barisTerakhir
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD EXCEL
    |--------------------------------------------------------------------------
    */

    $namaFile = 'absensi-petugas-'
        . $tanggal
        . '.xlsx';

    $tempFile = tempnam(
        sys_get_temp_dir(),
        'absensi_petugas_'
    );

    if ($tempFile === false) {
        $spreadsheet->disconnectWorksheets();

        throw new RuntimeException(
            'Gagal membuat file sementara.'
        );
    }

    try {
        $writer = new Xlsx($spreadsheet);

        $writer->save($tempFile);

        $isiFile = file_get_contents($tempFile);

        if ($isiFile === false) {
            throw new RuntimeException(
                'Gagal membaca file Excel.'
            );
        }
    } finally {
        if (is_file($tempFile)) {
            unlink($tempFile);
        }

        $spreadsheet->disconnectWorksheets();
    }

    return $this->response
        ->download($namaFile, $isiFile, true)
        ->setFileName($namaFile);
    }
}